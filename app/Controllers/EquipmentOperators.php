<?php

namespace App\Controllers;

use App\Models\equipmentoperatorModel;
use App\Models\clientModel;
use CodeIgniter\Controller;
use Config\Database;

class EquipmentOperators extends Controller
{
    protected $equipmentoperatorModel;   
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->equipmentoperatorModel = new equipmentoperatorModel();
        $this->clientModel = new clientModel();
    }

    public function index()
    {
        $data['title'] = 'Equipment Operators List';
       

        // Load Equipment Operators Model
        $model = new equipmentoperatorModel();
   

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['equipmentoperators'] = $model->search($searchTerm)->paginate(10);
        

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
        $this->equipmentoperatorModel->save([
            'name' => $this->request->getPost('name'),          
            'address' => $this->request->getPost('address'),
            'contact_no' => $this->request->getPost('contact_no')
        ]);

        return redirect()->to(base_url('/equipment-operators'))->with('success', 'Equipment oeprator added successfully');
    }    

    public function edit($id)
    {
        $data['title'] = 'Edit equipment operator';
        $data['equipmentoperator'] = $this->equipmentoperatorModel->find($id);
        $data['page_name'] = 'Equipment Operartor';
        
        return view('equipment-operators/edit', $data);
    }

    public function update($id)
    {
        $this->equipmentoperatorModel->update($id, [
            'name' => $this->request->getPost('name'),           
            'address' => $this->request->getPost('address'),
            'contact_no' => $this->request->getPost('contact_no')
        ]);

        return redirect()->to(base_url('/equipment-operators'))->with('success', 'Equipment operator updated successfully');
    }

    public function delete($id)
    {
        $this->equipmentoperatorModel->delete($id);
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
