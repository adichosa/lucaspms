<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class SuperAdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Check authentication
        if (!$session->get('logged_in') || !$session->get('user_id')) {
            return redirect()->to('/login');
        }

        // Verify Super Admin privilege directly from database
        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->select('id, is_super_admin, status')
            ->where('id', $session->get('user_id'))
            ->get()
            ->getRowArray();

        if (
            !$user ||
            (int) $user['is_super_admin'] !== 1 ||
            $user['status'] !== 'active'
        ) {
            return Services::response()
                ->setStatusCode(403)
                ->setBody('Access denied. Super Admin privileges required.');
        }

        return null;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Nothing required here
    }
}
