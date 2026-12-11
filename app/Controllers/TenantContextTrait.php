<?php

namespace App\Controllers;

trait TenantContextTrait
{
    protected function currentTenantId(): int
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        return $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');
    }

    protected function invalidTenantResponse()
    {
        return redirect()->to(base_url('/'))
            ->with('error', 'Invalid tenant context.');
    }
}
