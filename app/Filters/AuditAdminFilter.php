<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuditAdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('logged_in') || !$session->get('user_id')) {
            return redirect()->to(base_url('/login'));
        }

        $user = \Config\Database::connect()->table('users')
            ->select('id, role_id, is_super_admin, status, tenant_id')
            ->where('id', (int) $session->get('user_id'))
            ->get()->getRowArray();

        if (!$user || ($user['status'] ?? '') !== 'active') {
            return service('response')->setStatusCode(403)->setBody('Active administrator access required.');
        }

        if ((int) $user['is_super_admin'] === 1) {
            $session->set('audit_is_super_admin', 1);
            return null;
        }

        if ((int) $user['role_id'] === 1 && (int) $user['tenant_id'] > 0) {
            $session->set('audit_tenant_id', (int) $user['tenant_id']);
            $session->set('audit_is_super_admin', 0);
            return null;
        }

        return service('response')->setStatusCode(403)->setBody('Administrator access required.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
