<?php

namespace App\Controllers;

use App\Libraries\PayPalClient;
use App\Libraries\AuditLogger;
use Config\Database;

class SubscriptionWebhooks extends BaseController
{
    private $db;
    private array $plans;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->plans = config('SubscriptionPlans')->plans;
    }

    public function paymongo()
    {
        $raw = (string) $this->request->getBody();
        $payload = json_decode($raw, true);
        if (!is_array($payload)) return $this->response->setStatusCode(400)->setBody('Invalid payload.');

        $secret = trim((string) env('PAYMONGO_WEBHOOK_SECRET', ''));
        $header = $this->request->getHeaderLine('Paymongo-Signature');
        if ($secret === '' || !$this->validPayMongoSignature($raw, $header, $secret, !empty($payload['data']['attributes']['livemode']))) {
            return $this->response->setStatusCode(400)->setBody('Invalid signature.');
        }

        $event = $payload['data'] ?? [];
        $attributes = $event['attributes'] ?? [];
        $eventId = (string) ($event['id'] ?? '');
        $eventType = (string) ($attributes['type'] ?? '');
        if ($eventId === '' || $eventType === '') return $this->response->setStatusCode(400)->setBody('Invalid event.');
        if ($this->eventExists('paymongo', $eventId)) return $this->response->setJSON(['received' => true, 'duplicate' => true]);
        if ($eventType !== 'checkout_session.payment.paid') {
            $this->recordIgnoredEvent('paymongo', $eventId, $eventType, $raw);
            return $this->response->setJSON(['received' => true]);
        }

        $sessionResource = $attributes['data'] ?? [];
        $sessionAttributes = $sessionResource['attributes'] ?? [];
        $reference = (string) ($sessionAttributes['reference_number'] ?? '');
        $attempt = $reference !== ''
            ? $this->db->table('subscription_payments')->where('reference', $reference)->where('provider', 'paymongo')->get()->getRowArray()
            : null;
        if (!$attempt || (!empty($attempt['provider_checkout_id']) && ($sessionResource['id'] ?? '') !== $attempt['provider_checkout_id'])) {
            log_message('error', 'PayMongo paid event {event} did not match an internal subscription checkout.', ['event' => $eventId]);
            return $this->response->setStatusCode(503)->setJSON(['received' => false, 'matched' => false]);
        }

        $paid = $this->paidCheckoutDetails($sessionAttributes);
        if (!$paid || $paid['amount_cents'] !== (int) $attempt['amount_cents'] || $paid['currency'] !== 'PHP') {
            log_message('error', 'PayMongo checkout amount mismatch for internal reference {reference}.', ['reference' => $reference]);
            $this->markPaymentFailed($attempt, 'paymongo', $eventId, $eventType, $raw);
            return $this->response->setJSON(['received' => true, 'matched' => true]);
        }

        $this->applySuccessfulPayment($attempt, 'paymongo', $eventId, $eventType, $raw, $paid['payment_id'], new \DateTimeImmutable('now'));
        return $this->response->setJSON(['received' => true]);
    }

    public function paypal()
    {
        $raw = (string) $this->request->getBody();
        $event = json_decode($raw, true);
        if (!is_array($event)) return $this->response->setStatusCode(400)->setBody('Invalid payload.');

        try {
            if (!(new PayPalClient())->verifyWebhook($this->paypalHeaders(), $event)) {
                return $this->response->setStatusCode(400)->setBody('Invalid signature.');
            }
        } catch (\Throwable $exception) {
            log_message('error', 'PayPal webhook verification failed: ' . $exception->getMessage());
            return $this->response->setStatusCode(503)->setBody('Webhook verification unavailable.');
        }

        $eventId = (string) ($event['id'] ?? '');
        $eventType = (string) ($event['event_type'] ?? '');
        $resource = $event['resource'] ?? [];
        if ($eventId === '' || $eventType === '' || !is_array($resource)) return $this->response->setStatusCode(400)->setBody('Invalid event.');

        try {
            $handled = $this->processPayPalEvent($eventId, $eventType, $resource, $raw);
            if (!$handled) return $this->response->setStatusCode(503)->setBody('Event could not be matched yet.');
        } catch (\Throwable $exception) {
            log_message('error', 'PayPal webhook processing failed for event {event}: {message}', ['event' => $eventId, 'message' => $exception->getMessage()]);
            return $this->response->setStatusCode(503)->setBody('Event processing failed.');
        }
        return $this->response->setJSON(['received' => true, 'handled' => $handled]);
    }

    private function processPayPalEvent(string $eventId, string $eventType, array $resource, string $raw): bool
    {
        if ($this->eventExists('paypal', $eventId)) return true;
        $subscriptionId = (string) ($resource['billing_agreement_id'] ?? $resource['id'] ?? '');
        $attempt = null;

        if (str_starts_with($eventType, 'BILLING.SUBSCRIPTION.')) {
            $reference = (string) ($resource['custom_id'] ?? '');
            if ($reference !== '') {
                $attempt = $this->db->table('subscription_payments')->where('reference', $reference)->where('provider', 'paypal')->get()->getRowArray();
            }
            if (!$attempt && $subscriptionId !== '') {
                $attempt = $this->db->table('subscription_payments')->where('provider_subscription_id', $subscriptionId)->where('provider', 'paypal')->orderBy('id', 'ASC')->get()->getRowArray();
            }
            if (!$attempt) {
                log_message('error', 'PayPal subscription event {event} could not be matched.', ['event' => $eventId]);
                return false;
            }
            $this->db->transBegin();
            $this->insertEvent('paypal', $eventId, $eventType, $raw);
            if ($eventType === 'BILLING.SUBSCRIPTION.ACTIVATED') {
                $this->db->table('subscription_payments')->where('id', $attempt['id'])->update([
                    'provider_subscription_id' => $subscriptionId,
                    'status' => in_array($attempt['status'], ['paid', 'failed'], true) ? $attempt['status'] : 'approved',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                $this->db->table('tenants')->where('id', $attempt['tenant_id'])->update([
                    'subscription_provider' => 'paypal',
                    'provider_subscription_id' => $subscriptionId,
                    'subscription_cancel_at_period_end' => 0,
                ]);
            } elseif ($eventType === 'BILLING.SUBSCRIPTION.CANCELLED') {
                $this->db->table('tenants')->where('id', $attempt['tenant_id'])->update([
                    'subscription_cancel_at_period_end' => 1,
                ]);
            } elseif (in_array($eventType, ['BILLING.SUBSCRIPTION.SUSPENDED', 'BILLING.SUBSCRIPTION.PAYMENT.FAILED'], true)) {
                $this->db->table('tenants')->where('id', $attempt['tenant_id'])->update(['subscription_status' => 'past_due']);
            }
            $this->finishEvent('paypal', $eventId);
            $this->db->transCommit();
            return true;
        }

        if ($eventType === 'PAYMENT.SALE.COMPLETED') {
            if ($subscriptionId === '') return false;
            $attempt = $this->db->table('subscription_payments')->where('provider', 'paypal')
                ->where('provider_subscription_id', $subscriptionId)->orderBy('id', 'ASC')->get()->getRowArray();
            if (!$attempt) {
                $subscription = (new PayPalClient())->getSubscription($subscriptionId);
                $reference = (string) ($subscription['custom_id'] ?? '');
                if ($reference !== '') {
                    $attempt = $this->db->table('subscription_payments')->where('provider', 'paypal')->where('reference', $reference)->get()->getRowArray();
                }
            }
            if (!$attempt) {
                log_message('error', 'PayPal sale event {event} could not be matched to a subscription.', ['event' => $eventId]);
                return false;
            }
            $amount = $resource['amount'] ?? [];
            $amountValue = $amount['total'] ?? $amount['value'] ?? null;
            $currency = $amount['currency'] ?? $amount['currency_code'] ?? '';
            if (!is_numeric($amountValue) || (int) round((float) $amountValue * 100) !== (int) $attempt['amount_cents'] || $currency !== 'PHP') {
                log_message('error', 'PayPal sale amount mismatch for event {event}.', ['event' => $eventId]);
                $this->markPaymentFailed($attempt, 'paypal', $eventId, $eventType, $raw);
                return true;
            }

            $paymentDate = new \DateTimeImmutable((string) ($resource['create_time'] ?? 'now'));
            try {
                $subscription = (new PayPalClient())->getSubscription($subscriptionId);
                $nextBilling = $subscription['billing_info']['next_billing_time'] ?? null;
                $periodEnd = $nextBilling ? new \DateTimeImmutable($nextBilling) : $paymentDate->modify('+1 month');
            } catch (\Throwable $exception) {
                $periodEnd = $paymentDate->modify('+1 month');
            }

            $this->applySuccessfulPayment($attempt, 'paypal', $eventId, $eventType, $raw, (string) ($resource['id'] ?? ''), $periodEnd, $subscriptionId, $paymentDate);
            return true;
        }

        if ($eventType === 'PAYMENT.SALE.REFUNDED' || $eventType === 'PAYMENT.SALE.REVERSED') {
            $paymentId = (string) ($resource['sale_id'] ?? $resource['id'] ?? '');
            $payment = $this->db->table('subscription_payments')->where('provider', 'paypal')->where('provider_payment_id', $paymentId)->get()->getRowArray();
            $this->db->transBegin();
            $this->insertEvent('paypal', $eventId, $eventType, $raw);
            if ($payment) $this->db->table('subscription_payments')->where('id', $payment['id'])->update(['status' => 'refunded', 'updated_at' => date('Y-m-d H:i:s')]);
            $this->finishEvent('paypal', $eventId);
            $this->db->transCommit();
            return true;
        }

        $this->recordIgnoredEvent('paypal', $eventId, $eventType, $raw);
        return true;
    }

    private function applySuccessfulPayment(array $attempt, string $provider, string $eventId, string $eventType, string $raw, string $providerPaymentId, \DateTimeImmutable $periodEnd, ?string $subscriptionId = null, ?\DateTimeImmutable $paidAt = null): void
    {
        if (!isset($this->plans[$attempt['plan_key']])) throw new \RuntimeException('Payment refers to an unknown plan.');
        $tenant = $this->db->table('tenants')->where('id', $attempt['tenant_id'])->get()->getRowArray();
        if (!$tenant) throw new \RuntimeException('Payment tenant was not found.');
        $paidAt = $paidAt ?? new \DateTimeImmutable('now');
        if ($provider === 'paymongo' && !empty($tenant['subscription_expires_at'])) {
            try {
                $existingExpiry = new \DateTimeImmutable($tenant['subscription_expires_at']);
                if ($existingExpiry > $paidAt) $periodEnd = $existingExpiry->modify('+1 month');
            } catch (\Throwable $exception) {
                log_message('warning', 'Could not parse existing subscription expiry for tenant {tenant}.', ['tenant' => $tenant['id']]);
            }
        }
        $paidAtString = $paidAt->format('Y-m-d H:i:s');
        $periodEndDate = $periodEnd->format('Y-m-d');

        $this->db->transBegin();
        $this->insertEvent($provider, $eventId, $eventType, $raw);
        if ($attempt['status'] === 'paid') {
            $reference = $provider . '-renewal-' . substr(hash('sha256', $providerPaymentId . $eventId), 0, 32);
            $this->db->table('subscription_payments')->insert([
                'tenant_id' => $attempt['tenant_id'],
                'reference' => $reference,
                'provider' => $provider,
                'plan_key' => $attempt['plan_key'],
                'billing_interval' => 'monthly',
                'amount_cents' => $attempt['amount_cents'],
                'currency' => 'PHP',
                'status' => 'paid',
                'provider_subscription_id' => $subscriptionId ?: ($attempt['provider_subscription_id'] ?? null),
                'provider_payment_id' => $providerPaymentId !== '' ? $providerPaymentId : null,
                'period_end' => $periodEndDate,
                'paid_at' => $paidAtString,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        } else {
            $this->db->table('subscription_payments')->where('id', $attempt['id'])->update([
                'status' => 'paid',
                'provider_subscription_id' => $subscriptionId ?: ($attempt['provider_subscription_id'] ?? null),
                'provider_payment_id' => $providerPaymentId !== '' ? $providerPaymentId : null,
                'period_end' => $periodEndDate,
                'paid_at' => $paidAtString,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $this->db->table('tenants')->where('id', $tenant['id'])->update([
            'subscription_plan' => $this->plans[$attempt['plan_key']]['name'],
            'subscription_status' => 'active',
            'subscription_expires_at' => $periodEndDate,
            'subscription_provider' => $provider,
            'provider_subscription_id' => $subscriptionId ?: ($tenant['provider_subscription_id'] ?? null),
            'subscription_cancel_at_period_end' => 0,
        ]);
        AuditLogger::record('subscription_payment_applied', 'tenants', $tenant['id'], [
            'subscription_plan' => $tenant['subscription_plan'] ?? null,
            'subscription_status' => $tenant['subscription_status'] ?? null,
            'subscription_expires_at' => $tenant['subscription_expires_at'] ?? null,
        ], [
            'subscription_plan' => $this->plans[$attempt['plan_key']]['name'],
            'subscription_status' => 'active',
            'subscription_expires_at' => $periodEndDate,
        ], 'Verified ' . strtoupper($provider) . ' payment applied', (int) $tenant['id']);
        $this->finishEvent($provider, $eventId);
        $this->db->transCommit();
    }

    private function markPaymentFailed(array $attempt, string $provider, string $eventId, string $eventType, string $raw): void
    {
        $this->db->transBegin();
        $this->insertEvent($provider, $eventId, $eventType, $raw);
        $this->db->table('subscription_payments')->where('id', $attempt['id'])->update([
            'status' => 'failed', 'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->finishEvent($provider, $eventId);
        $this->db->transCommit();
    }

    private function paidCheckoutDetails(array $attributes): ?array
    {
        foreach (($attributes['payments'] ?? []) as $payment) {
            $paymentAttributes = $payment['attributes'] ?? [];
            if (($paymentAttributes['status'] ?? '') !== 'paid') continue;
            return [
                'amount_cents' => (int) ($paymentAttributes['amount'] ?? 0),
                'currency' => strtoupper((string) ($paymentAttributes['currency'] ?? '')),
                'payment_id' => (string) ($payment['id'] ?? ''),
            ];
        }
        return null;
    }

    private function validPayMongoSignature(string $raw, string $header, string $secret, bool $liveMode): bool
    {
        $parts = [];
        foreach (explode(',', $header) as $part) {
            $pair = explode('=', trim($part), 2);
            if (count($pair) === 2) $parts[$pair[0]] = $pair[1];
        }
        $timestamp = $parts['t'] ?? '';
        $provided = $liveMode ? ($parts['li'] ?? '') : ($parts['te'] ?? '');
        if ($timestamp === '' || $provided === '') return false;
        $expected = hash_hmac('sha256', $timestamp . '.' . $raw, $secret);
        return hash_equals($expected, $provided);
    }

    private function paypalHeaders(): array
    {
        return [
            'paypal-transmission-id' => $this->request->getHeaderLine('PAYPAL-TRANSMISSION-ID'),
            'paypal-transmission-time' => $this->request->getHeaderLine('PAYPAL-TRANSMISSION-TIME'),
            'paypal-cert-url' => $this->request->getHeaderLine('PAYPAL-CERT-URL'),
            'paypal-auth-algo' => $this->request->getHeaderLine('PAYPAL-AUTH-ALGO'),
            'paypal-transmission-sig' => $this->request->getHeaderLine('PAYPAL-TRANSMISSION-SIG'),
        ];
    }

    private function eventExists(string $provider, string $eventId): bool
    {
        return $this->db->table('subscription_payment_events')->where('provider', $provider)
            ->where('provider_event_id', $eventId)->countAllResults() > 0;
    }

    private function insertEvent(string $provider, string $eventId, string $eventType, string $raw): void
    {
        $this->db->table('subscription_payment_events')->insert([
            'provider' => $provider,
            'provider_event_id' => $eventId,
            'event_type' => $eventType,
            'payload_hash' => hash('sha256', $raw),
            'processing_status' => 'received',
            'received_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function finishEvent(string $provider, string $eventId): void
    {
        $this->db->table('subscription_payment_events')->where('provider', $provider)
            ->where('provider_event_id', $eventId)->update([
                'processing_status' => 'processed', 'processed_at' => date('Y-m-d H:i:s'),
            ]);
    }

    private function recordIgnoredEvent(string $provider, string $eventId, string $eventType, string $raw): void
    {
        if ($this->eventExists($provider, $eventId)) return;
        $this->db->table('subscription_payment_events')->insert([
            'provider' => $provider,
            'provider_event_id' => $eventId,
            'event_type' => $eventType,
            'payload_hash' => hash('sha256', $raw),
            'processing_status' => 'ignored',
            'received_at' => date('Y-m-d H:i:s'),
            'processed_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
