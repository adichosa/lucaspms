<?php

namespace App\Controllers;

use App\Models\UnitModel;
use CodeIgniter\Controller;
use Config\Database;

class Units extends Controller
{
    protected $unitModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->unitModel = new UnitModel();
    }

    public function index()
    {
        $data['title'] = 'Units List';
       

        // Load Customer Model
        $model = new unitModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['units'] = $model->search($searchTerm)->paginate(10);

        

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Unit';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        $data['search'] = $searchTerm;

        // dd($data);

        // Return the view with the data
        return view('units/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Unit';

        $data['page_name'] = 'Unit';
        return view('units/create', $data);
    }

    public function store()
    {
        $this->unitModel->save([
            'name' => $this->request->getPost('name'),          
            'description' => $this->request->getPost('description')
            
        ]);

        $search = $this->request->getPost('search') ?? '';
        $page = $this->request->getPost('page') ?? 1;

        return redirect()->to(base_url('/units/?page='.$page.'&search='.$search))->with('success', 'Unit added successfully');
    }    

    public function edit($id,$page,$search='')
    {

    
        $data['title'] = 'Edit Unit';
        $data['unit'] = $this->unitModel->find($id);
        $data['page_name'] = 'Unit';
        $data['page'] = $page;
        $data['search'] = $search;
        // dd($data);

        

        return view('units/edit', $data);
    }

    public function update($id)
    {
        $this->unitModel->update($id, [
            'name' => $this->request->getPost('name'),           
            'description' => $this->request->getPost('description')
            
        ]);

        $search = $this->request->getPost('search') ?? '';
        $page = $this->request->getPost('page') ?? 1;

        return redirect()->to(base_url('/units/?page='.$page.'&search='.$search))->with('success', 'Unit updated successfully');
    }

    public function delete($id)
    {
        $this->unitModel->delete($id);
        return redirect()->to(base_url('/units'))->with('success', 'Unit deleted successfully');
    }
    
    

    public function search()
    {
        return redirect()->to(base_url('/units?search=' . $this->request->getVar('search')));
    }

    public function fetchUnits()
    {
        $search = $this->request->getVar('search');

        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'results' => []
            ]);
        }

        $builder = $this->unitModel
            ->select('id, name as text')
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->like('name', $search);
        }

        $data = $builder
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'results' => $data
        ]);
    }

    
}
