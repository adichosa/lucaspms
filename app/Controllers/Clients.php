<?php

namespace App\Controllers;

use App\Models\clientModel;
use CodeIgniter\Controller;
use Config\Database;

class Clients extends Controller
{
    use TenantContextTrait;
    protected $clientModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->clientModel = new clientModel();
    }

    public function index() 
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Clients List';
       

        // Load Client Model
        $model = new clientModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['clients'] = $model->search($searchTerm, $tenantId)->orderBy('name', 'ASC')->paginate(10);

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Client';
        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;

        // Return the view with the data
        return view('clients/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Client';
        $data['page_name'] = 'Client';
        return view('clients/create', $data);
    }

    public function create_modal()
    {
        $data['title'] = 'Add Client';
        $data['page_name'] = 'Client';
        return view('clients/create-modal', $data);
    }

    public function store()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $this->clientModel->save([
            'name' => $this->request->getPost('name'),          
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'contact_person' => $this->request->getPost('contact_person'),
            'tenant_id' => $tenantId,
        ]);

        return redirect()->to(base_url('/clients'))->with('success', 'Client added successfully');
    }  
    
    public function store_modal()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid tenant context.']);
        $this->clientModel->save([
            'name' => $this->request->getPost('name'),          
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'contact_person' => $this->request->getPost('contact_person'),
            'tenant_id' => $tenantId,
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Client saved successfully!'
        ]);

        // return redirect()->to('/clients')->with('success', 'Client added successfully');
    }  

    public function edit($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Edit Client';
        $data['client'] = $this->clientModel->where('tenant_id', $tenantId)->find($id);
        if (!$data['client']) return redirect()->to(base_url('/clients'))->with('error', 'Client not found.');
        $data['page_name'] = 'Client';
        
        return view('clients/edit', $data);
    }

    public function update($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->clientModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/clients'))->with('error', 'Client not found.');
        $this->clientModel->where('tenant_id', $tenantId)->update($id, [
            'name' => $this->request->getPost('name'),           
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'contact_person' => $this->request->getPost('contact_person')
        ]);

        return redirect()->to(base_url('/clients'))->with('success', 'Client updated successfully');
    }

    public function delete($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->clientModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/clients'))->with('error', 'Client not found.');
        $this->clientModel->where('tenant_id', $tenantId)->delete($id);
        return redirect()->to(base_url('/clients'))->with('success', 'Client deleted successfully');
    }
    
    public function populate()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $db = Database::connect();

        for ($i = 0; $i < 100; $i++) {
            $sql = "INSERT INTO clients (name, email, phone, address, created_at, tenant_id) SELECT
            CONCAT('Client ', FLOOR(RAND() * 1000)) AS name,           
            CONCAT('contact', FLOOR(RAND() * 1000), '@example.com') AS email,
            CONCAT('+1 (', FLOOR(RAND() * 10) + 100, ') ', FLOOR(RAND() * 10000000)) AS phone,
            CONCAT('Address ', FLOOR(RAND() * 100), ' Street, City, Country') AS address,
            NOW() AS created_at, {$tenantId} AS tenant_id FROM     (SELECT 1 FROM dual LIMIT 100) AS t;";

            $db->query($sql);

            // Check if the insert was successful
            if ($db->affectedRows() > 0) {
                echo 'Client added successfully. <br />';
            } else {
                echo 'Failed to add client.<br />';
            }
        }
    }

    public function search()
    {
        return redirect()->to(base_url('/clients?search=' . $this->request->getVar('search')));
    }

    // public function getClients()
    // {
    //     $search = $this->request->getVar('search');
    //     $clientModel = new clientModel();

    //     if ($search) {
    //         $data = $clientModel->like('name', $search)->orderBy('name', 'ASC')->findAll();
    //     } else {
    //         $data = $clientModel->orderBy('name', 'ASC')->findAll();
    //     }

    //     // Return JSON
    //     return $this->response->setJSON($data);
    // }


    public function getClients()
    {
        $search = $this->request->getVar('search');

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON([
                    'error' => 'Please select a tenant first.'
                ]);
        }

        $clientModel = new \App\Models\ClientModel();

        $builder = $clientModel
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->like('name', $search);
        }

        $data = $builder
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }

}
