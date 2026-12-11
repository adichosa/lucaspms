<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Check if the user is logged in
        if (! $session->get('logged_in')) {
            // Redirect to login page if not logged in
            return redirect()->to(base_url('/logout'));
        }

        // Super Admin routes use their own filter and can manage tenants whose
        // subscriptions are past due.
        if ((int) $session->get('is_super_admin') === 1) {
            return null;
        }

        $tenantId = (int) $session->get('tenant_id');
        if ($tenantId <= 0) {
            return redirect()->to(base_url('/logout'));
        }

        $tenant = \Config\Database::connect()->table('tenants')
            ->select('status, subscription_status, subscription_expires_at')
            ->where('id', $tenantId)
            ->get()
            ->getRowArray();

        $path = trim($request->getUri()->getPath(), '/');
        $isBillingPage = preg_match('~(?:^|/)billing/?$~', $path) === 1;

        if (!$tenant) {
            return redirect()->to(base_url('/logout'));
        }

        if (($tenant['status'] ?? '') !== 'active' && !$isBillingPage) {
            return redirect()->to(base_url('/billing'));
        }

        $subscriptionStatus = $tenant['subscription_status'] ?? 'active';
        $expiresAt = $tenant['subscription_expires_at'] ?? null;
        $isBlockedStatus = in_array($subscriptionStatus, ['suspended', 'cancelled', 'canceled'], true);
        $pastGracePeriod = false;

        if ($expiresAt && in_array($subscriptionStatus, ['active', 'trialing', 'past_due'], true)) {
            $graceEndsAt = (new \DateTimeImmutable($expiresAt))->modify('+7 days');
            $pastGracePeriod = new \DateTimeImmutable('today') > $graceEndsAt;
        }

        if (($isBlockedStatus || !in_array($subscriptionStatus, ['active', 'trialing', 'past_due'], true) || $pastGracePeriod)
            && !$isBillingPage) {
            return redirect()->to(base_url('/billing'))
                ->with('error', 'Your subscription needs attention. Contact LucasPMS support to restore access.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action after controller
    }
}
