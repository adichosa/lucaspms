<?php

namespace App\Controllers;

use App\Models\equipmentoperatorModel;
use App\Models\clientModel;
use CodeIgniter\Controller;
use Config\Database;

class EquipmentOperators extends Controller
{
    use TenantContextTrait;
    protected $equipmentoperatorModel;   
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->equipmentoperatorModel = new equipmentoperatorModel();
        $this->clientModel = new clientModel();
    }

    public function index()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Equipment Operators List';
       

        // Load Equipment Operators Model
        $model = new equipmentoperatorModel();
   

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['equipmentoperators'] = $model->search($searchTerm, $tenantId)->paginate(10);
        

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Equipment Operator';
        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;

        // Return the view with the data
        return view('equipment-operators/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Equipment Operator';
        $data['page_name'] = 'Equipment Operator';
        

        
        return view('equipment-operators/create', $data);
    }

    public function store()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $this->equipmentoperatorModel->save([
            'name' => $this->request->getPost('name'),          
            'address' => $this->request->getPost('address'),
            'contact_no' => $this->request->getPost('contact_no'),
            'tenant_id' => $tenantId
        ]);

        return redirect()->to(base_url('/equipment-operators'))->with('success', 'Equipment oeprator added successfully');
    }    

    public function edit($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Edit equipment operator';
        $data['equipmentoperator'] = $this->equipmentoperatorModel->where('tenant_id', $tenantId)->find($id);
        if (!$data['equipmentoperator']) return redirect()->to(base_url('/equipment-operators'))->with('error', 'Equipment operator not found.');
        $data['page_name'] = 'Equipment Operartor';
        
        return view('equipment-operators/edit', $data);
    }

    public function update($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->equipmentoperatorModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/equipment-operators'))->with('error', 'Equipment operator not found.');
        $this->equipmentoperatorModel->where('tenant_id', $tenantId)->update($id, [
            'name' => $this->request->getPost('name'),           
            'address' => $this->request->getPost('address'),
            'contact_no' => $this->request->getPost('contact_no')
        ]);

        return redirect()->to(base_url('/equipment-operators'))->with('success', 'Equipment operator updated successfully');
    }

    public function delete($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->equipmentoperatorModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/equipment-operators'))->with('error', 'Equipment operator not found.');
        $this->equipmentoperatorModel->where('tenant_id', $tenantId)->delete($id);
        return redirect()->to(base_url('/equipment-operators'))->with('success', 'Equipment oeprator deleted successfully');
    }  
    
    public function search()
    {
        return redirect()->to(base_url('/equipment-operators?search=' . $this->request->getVar('search')));
    }

    
    public function getEquipmentOperators()
    {
        $search = $this->request->getVar('search');

        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $equipmentoperatorModel = new equipmentoperatorModel();

        $builder = $equipmentoperatorModel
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
