<?php
namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {


        

        $db = \Config\Database::connect();

        $data = [
            'title' => 'Super Admin Dashboard',

            'total_tenants' => $db->table('tenants')
                ->countAllResults(),

            'active_tenants' => $db->table('tenants')
                ->where('status', 'active')
                ->countAllResults(),

            'total_users' => $db->table('users')
                ->where('is_super_admin', 0)
                ->countAllResults()
        ];

        $data['title'] = 'Dashboard';
        $data['page_name'] = "Dashboard";

        return view('superadmin/dashboard', $data);
    }
}
