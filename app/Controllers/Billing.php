<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Billing extends Controller
{
    public function index()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/'));
        }

        $tenant = Database::connect()->table('tenants')
            ->where('id', $tenantId)
            ->get()
            ->getRowArray();

        if (!$tenant) {
            return redirect()->to(base_url('/logout'));
        }

        $today = new \DateTimeImmutable('today');
        $expiresAt = !empty($tenant['subscription_expires_at'])
            ? new \DateTimeImmutable($tenant['subscription_expires_at'])
            : null;
        $graceEndsAt = $expiresAt ? $expiresAt->modify('+7 days') : null;
        $status = $tenant['subscription_status'] ?? 'active';
        $inGracePeriod = $expiresAt
            && $today > $expiresAt
            && $today <= $graceEndsAt
            && in_array($status, ['active', 'trialing', 'past_due'], true);
        $isRestricted = ($tenant['status'] ?? '') !== 'active'
            || in_array($status, ['suspended', 'cancelled', 'canceled'], true)
            || ($expiresAt && $today > $graceEndsAt)
            || !in_array($status, ['active', 'trialing', 'past_due'], true);
        $payments = Database::connect()->table('subscription_payments')
            ->where('tenant_id', $tenantId)
            ->orderBy('id', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return view('billing/index', [
            'title' => 'Subscription & Billing',
            'page_name' => 'Subscription & Billing',
            'tenant' => $tenant,
            'inGracePeriod' => $inGracePeriod,
            'isRestricted' => $isRestricted,
            'plans' => config('SubscriptionPlans')->plans,
            'supportEmail' => trim((string) env('BILLING_SUPPORT_EMAIL', '')),
            'payments' => $payments,
            'canManageBilling' => in_array((int) session()->get('role_id'), [1, 4], true),
        ]);
    }
}
