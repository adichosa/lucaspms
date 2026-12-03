<?php

namespace App\Controllers;
use App\Models\projectModel;
use App\Models\rsModel;
use App\Models\rirModel;
use App\Models\poModel;

class Home extends BaseController
{
    protected $projectModel;
    protected $rsModel;
    protected $rirModel;
    protected $poModel;
    protected $db;

    public function __construct()
    {
        $this->projectModel = new projectModel();
        $this->rsModel = new rsModel();
        $this->rirModel = new rirModel();
        $this->poModel = new poModel();

        $this->db = \Config\Database::connect();
    }

    public function index(): string
    {
        // Redirect superadmin to their dashboard
        if ((int) session()->get('is_super_admin') === 1) {
            $tenants = $this->db->table('tenants')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

            return view('superadmin/tenants/index', [
                'title'   => 'Tenant Management',
                'tenants' => $tenants,
                'title'     => '',
                'page_name' => 'Tenant Management'

            ]);
        }

        $data['title'] = 'Dashboard';
        $data['page_name'] = "Dashboard";

        $data['new_projects'] = $this->projectModel->where('status', 'On-going')->countAllResults();
        $data['new_rs'] = $this->rsModel
            ->join('po', 'po.rs_id = rs.id', 'left')
            ->where('po.rs_id IS NULL')
            ->countAllResults();
        $data['new_po'] = $this->poModel
            ->join('rir', 'rir.po_id = po.id', 'left')
            ->where('rir.po_id IS NULL')
            ->countAllResults();
        $data['new_rir'] = $this->rirModel
            ->where('date_received >=', date('Y-m-d 00:00:00'))
            ->where('date_received <', date('Y-m-d 23:59:59'))
            ->countAllResults();
            
            

        $projects['months'] = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];

        $projects['villamonteGym'] = [
            1200000,
            1850000,
            2400000,
            3100000,
            3950000,
            4700000
        ];

        $projects['project6310OG52'] = [
            950000,
            1250000,
            1700000,
            2350000,
            2900000,
            3550000
        ];

        $data['projects'] = $projects;

        

        
        return view('dashboard', $data);
        
    }
}

