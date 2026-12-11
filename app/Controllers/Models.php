<?php

namespace App\Controllers;

use App\Models\modelModel;
use CodeIgniter\Controller;
use Config\Database;

class Models extends Controller
{
    use TenantContextTrait;
    protected $modelModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->modelModel = new modelModel();
    }

    public function index()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Models List';
       

        // Load Model Model
        $model = new modelModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['models'] = $model->search($searchTerm, $tenantId)->paginate(10);
        

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Model';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;

        // Return the view with the data
        return view('models/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Model';
        $data['page_name'] = 'Model';

        return view('models/create', $data);
    }

    public function store()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $this->modelModel->save([
            'name' => $this->request->getPost('name'),          
            'description' => $this->request->getPost('description'),
            'tenant_id' => $tenantId
            
        ]);

        return redirect()->to(base_url('/models'))->with('success', 'Model added successfully');
    }    

    public function edit($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Edit Model';
        $data['model'] = $this->modelModel->where('tenant_id', $tenantId)->find($id);
        if (!$data['model']) return redirect()->to(base_url('/models'))->with('error', 'Model not found.');
        $data['page_name'] = 'Model';
        
        return view('models/edit', $data);
    }

    public function update($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->modelModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/models'))->with('error', 'Model not found.');
        $this->modelModel->where('tenant_id', $tenantId)->update($id, [
            'name' => $this->request->getPost('name'),           
            'description' => $this->request->getPost('description')
            
        ]);

        return redirect()->to(base_url('/models'))->with('success', 'Model updated successfully');
    }

    public function delete($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->modelModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/models'))->with('error', 'Model not found.');
        $this->modelModel->where('tenant_id', $tenantId)->delete($id);
        return redirect()->to(base_url('/models'))->with('success', 'Model deleted successfully');
    }
    
    

    public function search()
    {
        return redirect()->to(base_url('/models?search=' . $this->request->getVar('search')));
    }
}
