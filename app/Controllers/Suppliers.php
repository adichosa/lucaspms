<?php

namespace App\Controllers;

use App\Models\SupplierModel;
use CodeIgniter\Controller;
use Config\Database;

class Suppliers extends Controller
{
    use TenantContextTrait;
    protected $supplierModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Supplier List';        

        // Load Supplier Model
        $model = new SupplierModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['suppliers'] = $model->search($searchTerm, $tenantId)->paginate(10);

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Supplier';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;

        // Return the view with the data
        return view('suppliers/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Supplier';

        $data['page_name'] = 'Supplier';
        return view('suppliers/create', $data);
    }

    public function store()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $this->supplierModel->save([
            'name' => $this->request->getPost('name'),
            'contact_person' => $this->request->getPost('contact_person'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'terms' => $this->request->getPost('terms'),
            'tenant_id' => $tenantId
        ]);

        return redirect()->to(base_url('/suppliers'))->with('success', 'Supplier added successfully');
    }    

    public function edit($id) 
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Edit Supplier';
        $data['supplier'] = $this->supplierModel->where('tenant_id', $tenantId)->find($id);
        if (!$data['supplier']) return redirect()->to(base_url('/suppliers'))->with('error', 'Supplier not found.');
        $data['page_name'] = 'Supplier';
        
        return view('suppliers/edit', $data);
    }

    public function update($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $supplier = $this->supplierModel->where('tenant_id', $tenantId)->find($id);
        if (!$supplier) return redirect()->to(base_url('/suppliers'))->with('error', 'Supplier not found.');
        $this->supplierModel->where('tenant_id', $tenantId)->update($id, [
            'name' => $this->request->getPost('name'),
            'contact_person' => $this->request->getPost('contact_person'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'terms' => $this->request->getPost('terms')
        ]);

        return redirect()->to(base_url('/suppliers'))->with('success', 'Supplier updated successfully');
    }

    public function delete($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->supplierModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/suppliers'))->with('error', 'Supplier not found.');
        $this->supplierModel->where('tenant_id', $tenantId)->delete($id);
        return redirect()->to(base_url('/suppliers'))->with('success', 'Supplier deleted successfully');
    }
    
    public function populate()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $db = Database::connect();

        for ($i = 0; $i < 100; $i++) {
            $sql = "INSERT INTO suppliers (name, contact_person, email, phone, address, created_at, tenant_id) SELECT
            CONCAT('Supplier ', FLOOR(RAND() * 1000)) AS name,
            CONCAT('Contact ', FLOOR(RAND() * 100)) AS contact_person,
            CONCAT('contact', FLOOR(RAND() * 1000), '@example.com') AS email,
            CONCAT('+1 (', FLOOR(RAND() * 10) + 100, ') ', FLOOR(RAND() * 10000000)) AS phone,
            CONCAT('Address ', FLOOR(RAND() * 100), ' Street, City, Country') AS address,
            NOW() AS created_at, {$tenantId} AS tenant_id FROM     (SELECT 1 FROM dual LIMIT 100) AS t;";

            $db->query($sql);

            // Check if the insert was successful
            if ($db->affectedRows() > 0) {
                echo 'Supplier added successfully. <br />';
            } else {
                echo 'Failed to add supplier.<br />';
            }
        }
    }

    public function search()
    {
        return redirect()->to(base_url('/suppliers?search=' . $this->request->getVar('search')));
    }
 
    // public function getSuppliers()
    // {
    //     $search = $this->request->getVar('search');
    //     $supplierModel = new supplierModel();

    //     if ($search) {
    //         $data = $supplierModel           
    //         ->like('name', $search)
    //         ->findAll();
    //     } else {
    //         $data = $supplierModel         
    //         ->orderBy('name', 'ASC')
    //         ->findAll();
    //     }

    //     // Return JSON
    //     return $this->response->setJSON($data);
    // }


    public function getSuppliers()
    {
        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $search = $this->request->getVar('search');

        $supplierModel = new supplierModel();

        $builder = $supplierModel
            ->where('tenant_id', $tenantId);

        if ($search) {
            $builder->like('name', $search);
        }

        $data = $builder
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }


    public function getSuppliers2()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setJSON(['results' => []]);
         $search = $this->request->getVar('search');
        
        if ($search) {
            $data = $this->supplierModel
            ->select('id, name as text')
            ->where('tenant_id', $tenantId)
            ->like('name', $search)
            ->orderBy('name', 'ASC')
            ->findAll();
        } else {
            $data = $this->supplierModel
            ->select('id, name as text')
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON(['results'=>$data]);
    }

    public function getSuppliers3()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setJSON(null);
        $id = $this->request->getVar('id');
        $data = $this->supplierModel->select('terms')->where('tenant_id', $tenantId)->find($id);
       
        // Return JSON
        return $this->response->setJSON($data);
    }
}
