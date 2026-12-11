<?php

namespace App\Controllers;

use App\Models\gasstationModel;
use CodeIgniter\Controller;
use Config\Database;

class GasStations extends Controller
{
    use TenantContextTrait;
    protected $gasstationModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->gasstationModel = new gasstationModel();
    }

    public function index()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Gas Stations List';
       

        // Load Customer Model
        $model = new gasstationModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['gasstations'] = $model->search($searchTerm, $tenantId)->paginate(10);

        

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Gas Station';

        // Return the view with the data
        return view('gas-stations/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Gas Station';
        $data['page_name'] = 'Gas Station';

        return view('gas-stations/create', $data);
    }

    public function store()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $this->gasstationModel->save([
            'name' => $this->request->getPost('name'),          
            'description' => $this->request->getPost('description'),
            'tenant_id' => $tenantId
            
        ]);

        return redirect()->to(base_url('/gas-stations'))->with('success', 'Gas station added successfully');
    }    

    public function edit($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Edit Gas Station';
        $data['gasstation'] = $this->gasstationModel->where('tenant_id', $tenantId)->find($id);
        if (!$data['gasstation']) return redirect()->to(base_url('/gas-stations'))->with('error', 'Gas station not found.');
        $data['page_name'] = 'Gas Station';
        
        return view('gas-stations/edit', $data);
    }

    public function update($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->gasstationModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/gas-stations'))->with('error', 'Gas station not found.');
        $this->gasstationModel->where('tenant_id', $tenantId)->update($id, [
            'name' => $this->request->getPost('name'),           
            'description' => $this->request->getPost('description')
            
        ]);

        return redirect()->to(base_url('/gas-stations'))->with('success', 'Gas station updated successfully');
    }

    public function delete($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->gasstationModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/gas-stations'))->with('error', 'Gas station not found.');
        $this->gasstationModel->where('tenant_id', $tenantId)->delete($id);
        return redirect()->to(base_url('/gas-stations'))->with('success', 'Gas station deleted successfully');
    }
    
    

    public function search()
    {
        return redirect()->to(base_url('/gas-stations?search=' . $this->request->getVar('search')));
    }

    public function getGasStations()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setJSON([]);
        $search = $this->request->getVar('search');
        $gasstationModel = new gasstationModel();

        $data = $gasstationModel->search($search ?? '', $tenantId)
            ->orderBy('name', 'ASC')->findAll();

        // Return JSON
        return $this->response->setJSON($data);
    }
}
