<?php

namespace App\Controllers;

use App\Libraries\PayMongoClient;
use App\Libraries\PayPalClient;
use App\Libraries\AuditLogger;
use Config\Database;

class SubscriptionPayments extends BaseController
{
    protected $helpers = ['url'];
    private $db;
    private array $plans;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->plans = config('SubscriptionPlans')->plans;
    }

    public function checkout(string $planKey)
    {
        $tenant = $this->billingTenant();
        if (!$tenant) return redirect()->to(base_url('billing'));
        if (!isset($this->plans[$planKey])) return redirect()->to(base_url('billing'))->with('error', 'Please select a valid plan.');

        $paypalPlanId = trim((string) env('PAYPAL_PLAN_' . strtoupper($planKey) . '_MONTHLY', ''));
        $activePayPalSubscription = ($tenant['subscription_provider'] ?? '') === 'paypal'
            && !empty($tenant['provider_subscription_id'])
            && empty($tenant['subscription_cancel_at_period_end']);
        $paypalEnabled = !$activePayPalSubscription && PayPalClient::configured()
            && trim((string) env('PAYPAL_WEBHOOK_ID', '')) !== ''
            && $paypalPlanId !== '';
        $paymongoEnabled = !$activePayPalSubscription && trim((string) env('PAYMONGO_SECRET_KEY', '')) !== ''
            && trim((string) env('PAYMONGO_WEBHOOK_SECRET', '')) !== '';

        return view('billing/checkout', [
            'title' => 'Checkout',
            'page_name' => 'Subscription & Billing',
            'tenant' => $tenant,
            'planKey' => $planKey,
            'plan' => $this->plans[$planKey],
            'paypalClientId' => trim((string) env('PAYPAL_CLIENT_ID', '')),
            'paypalPlanId' => $paypalPlanId,
            'paypalMode' => strtolower(trim((string) env('PAYPAL_MODE', 'sandbox'))),
            'paypalEnabled' => $paypalEnabled,
            'paymongoEnabled' => $paymongoEnabled,
            'activePayPalSubscription' => $activePayPalSubscription,
        ]);
    }

    public function createPayPalAttempt(string $planKey)
    {
        $tenant = $this->billingTenant();
        $planId = trim((string) env('PAYPAL_PLAN_' . strtoupper($planKey) . '_MONTHLY', ''));
        if (!$tenant || !isset($this->plans[$planKey]) || !PayPalClient::configured()
            || trim((string) env('PAYPAL_WEBHOOK_ID', '')) === '' || $planId === '') {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'PayPal checkout is not configured for this plan.']);
        }
        if (($tenant['subscription_provider'] ?? '') === 'paypal' && !empty($tenant['provider_subscription_id'])
            && empty($tenant['subscription_cancel_at_period_end'])) {
            return $this->response->setStatusCode(409)->setJSON(['status' => 'error', 'message' => 'Cancel the current PayPal renewal before starting another subscription.']);
        }
        $pendingAttempt = $this->db->table('subscription_payments')->where('tenant_id', $tenant['id'])
            ->where('provider', 'paypal')->where('status', 'pending')
            ->where('created_at >=', date('Y-m-d H:i:s', time() - 48 * 60 * 60))->countAllResults();
        if ($pendingAttempt > 0) {
            return $this->response->setStatusCode(409)->setJSON(['status' => 'error', 'message' => 'A PayPal checkout is already pending for this workspace.']);
        }

        $reference = bin2hex(random_bytes(16));
        $this->db->table('subscription_payments')->insert([
            'tenant_id' => (int) $tenant['id'],
            'reference' => $reference,
            'provider' => 'paypal',
            'plan_key' => $planKey,
            'billing_interval' => 'monthly',
            'amount_cents' => (int) $this->plans[$planKey]['monthly'] * 100,
            'currency' => 'PHP',
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON(['status' => 'success', 'reference' => $reference]);
    }

    public function confirmPayPal()
    {
        $tenant = $this->billingTenant();
        $reference = trim((string) $this->request->getPost('reference'));
        $subscriptionId = trim((string) $this->request->getPost('subscription_id'));
        if (!$tenant || $reference === '' || $subscriptionId === '') {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Subscription confirmation data is missing.']);
        }
        $attempt = $this->db->table('subscription_payments')
            ->where('reference', $reference)->where('tenant_id', $tenant['id'])
            ->where('provider', 'paypal')->get()->getRowArray();
        if (!$attempt || !in_array($attempt['status'], ['pending', 'approved', 'paid'], true)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Payment attempt was not found.']);
        }

        try {
            $subscription = (new PayPalClient())->getSubscription($subscriptionId);
        } catch (\Throwable $exception) {
            log_message('error', 'PayPal subscription confirmation failed: ' . $exception->getMessage());
            return $this->response->setStatusCode(502)->setJSON(['status' => 'error', 'message' => 'PayPal has not confirmed this subscription yet.']);
        }

        $expectedPlan = trim((string) env('PAYPAL_PLAN_' . strtoupper($attempt['plan_key']) . '_MONTHLY', ''));
        if (($subscription['custom_id'] ?? '') !== $reference || ($subscription['plan_id'] ?? '') !== $expectedPlan
            || !in_array($subscription['status'] ?? '', ['APPROVAL_PENDING', 'APPROVED', 'ACTIVE'], true)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'PayPal returned a subscription that does not match this checkout.']);
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('subscription_payments')->where('id', $attempt['id'])->update([
            'provider_subscription_id' => $subscriptionId,
            'status' => $attempt['status'] === 'paid' ? 'paid' : (($subscription['status'] ?? '') === 'ACTIVE' ? 'approved' : 'pending'),
            'updated_at' => $now,
        ]);
        $this->db->table('tenants')->where('id', $tenant['id'])->update([
            'subscription_provider' => 'paypal',
            'provider_subscription_id' => $subscriptionId,
            'subscription_cancel_at_period_end' => 0,
        ]);
        AuditLogger::record('subscription_authorized', 'tenants', $tenant['id'], [
            'subscription_provider' => $tenant['subscription_provider'] ?? null,
            'provider_subscription_id' => $tenant['provider_subscription_id'] ?? null,
        ], [
            'subscription_provider' => 'paypal',
            'provider_subscription_id' => $subscriptionId,
        ], 'PayPal monthly renewal authorized', (int) $tenant['id']);

        return $this->response->setJSON(['status' => 'success', 'message' => 'PayPal approved the subscription. Your workspace will update after payment confirmation.']);
    }

    public function startGcash(string $planKey)
    {
        $tenant = $this->billingTenant();
        $webhookConfigured = trim((string) env('PAYMONGO_WEBHOOK_SECRET', '')) !== '';
        if (!$tenant || !isset($this->plans[$planKey]) || trim((string) env('PAYMONGO_SECRET_KEY', '')) === '' || !$webhookConfigured) {
            return redirect()->to(base_url('billing'))->with('error', 'GCash checkout is not configured for this plan yet.');
        }
        if (($tenant['subscription_provider'] ?? '') === 'paypal' && !empty($tenant['provider_subscription_id'])
            && empty($tenant['subscription_cancel_at_period_end'])) {
            return redirect()->to(base_url('billing'))->with('error', 'Cancel PayPal auto-renewal before starting a separate GCash renewal.');
        }
        $pendingGcash = $this->db->table('subscription_payments')->where('tenant_id', $tenant['id'])
            ->where('provider', 'paymongo')->where('status', 'pending')
            ->where('created_at >=', date('Y-m-d H:i:s', time() - 4 * 60 * 60))->countAllResults();
        if ($pendingGcash > 0) {
            return redirect()->to(base_url('billing'))->with('error', 'A GCash checkout is already pending. Complete it or wait for it to expire before starting another.');
        }

        $reference = bin2hex(random_bytes(16));
        $now = date('Y-m-d H:i:s');
        $payment = [
            'tenant_id' => (int) $tenant['id'],
            'reference' => $reference,
            'provider' => 'paymongo',
            'plan_key' => $planKey,
            'billing_interval' => 'monthly',
            'amount_cents' => (int) $this->plans[$planKey]['monthly'] * 100,
            'currency' => 'PHP',
            'status' => 'pending',
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $this->db->table('subscription_payments')->insert($payment);
        $payment['id'] = (int) $this->db->insertID();

        try {
            $result = (new PayMongoClient())->createGcashCheckout(
                $payment,
                $this->plans[$planKey],
                (int) $tenant['id'],
                base_url('billing?payment=pending'),
                base_url('billing?payment=cancelled')
            );
            $session = $result['data'] ?? [];
            $attributes = $session['attributes'] ?? [];
            $checkoutUrl = $attributes['checkout_url'] ?? '';
            $checkoutId = $session['id'] ?? '';
            if ($checkoutUrl === '' || $checkoutId === '') throw new \RuntimeException('PayMongo omitted checkout details.');
            $this->db->table('subscription_payments')->where('id', $payment['id'])->update([
                'provider_checkout_id' => $checkoutId,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            return redirect()->to($checkoutUrl);
        } catch (\Throwable $exception) {
            $this->db->table('subscription_payments')->where('id', $payment['id'])->update([
                'status' => 'failed', 'updated_at' => date('Y-m-d H:i:s'),
            ]);
            log_message('error', 'GCash checkout creation failed: ' . $exception->getMessage());
            return redirect()->to(base_url('billing'))->with('error', 'GCash checkout could not be started. Please try again.');
        }
    }

    public function cancelPayPal()
    {
        $tenant = $this->billingTenant();
        $subscriptionId = trim((string) ($tenant['provider_subscription_id'] ?? ''));
        if (!$tenant || ($tenant['subscription_provider'] ?? '') !== 'paypal' || $subscriptionId === '') {
            return redirect()->to(base_url('billing'))->with('error', 'There is no active PayPal subscription to cancel.');
        }

        try {
            (new PayPalClient())->cancelSubscription($subscriptionId, 'Cancelled by LucasPMS workspace administrator.');
            $this->db->table('tenants')->where('id', $tenant['id'])->update([
                'subscription_cancel_at_period_end' => 1,
            ]);
            AuditLogger::record('subscription_cancel_scheduled', 'tenants', $tenant['id'], [
                'subscription_cancel_at_period_end' => $tenant['subscription_cancel_at_period_end'] ?? 0,
            ], ['subscription_cancel_at_period_end' => 1], 'PayPal auto-renewal cancellation scheduled', (int) $tenant['id']);
            return redirect()->to(base_url('billing'))->with('success', 'PayPal auto-renewal has been cancelled. Access remains available through the paid-through date and grace period.');
        } catch (\Throwable $exception) {
            log_message('error', 'PayPal cancellation request failed: ' . $exception->getMessage());
            return redirect()->to(base_url('billing'))->with('error', 'PayPal could not cancel auto-renewal. Please try again.');
        }
    }

    private function billingTenant(): ?array
    {
        if (!session()->get('logged_in') || !in_array((int) session()->get('role_id'), [1, 4], true)) return null;
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');
        if ($tenantId <= 0) return null;
        return $this->db->table('tenants')->where('id', $tenantId)->get()->getRowArray() ?: null;
    }
}
