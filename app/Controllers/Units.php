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
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/'))
                ->with('error', 'Invalid tenant context.');
        }

        $data['title'] = 'Units List';

        $searchTerm = $this->request->getGet('search') ?? '';

        $data['units'] = $this->unitModel
            ->search($searchTerm, $tenantId)
            ->paginate(10);

        $data['pager'] = $this->unitModel->pager;
        $data['page_name'] = 'Unit';
        $data['page'] = $this->request->getGet('page') ?? 1;
        $data['search'] = $searchTerm;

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
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid tenant context.');
        }

        $this->unitModel->save([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'tenant_id'   => $tenantId
        ]);

        $search = $this->request->getPost('search') ?? '';
        $page = $this->request->getPost('page') ?? 1;

        return redirect()->to(
            base_url('/units/?page=' . $page . '&search=' . urlencode($search))
        )->with('success', 'Unit added successfully');
    }  

    public function edit($id, $page = 1, $search = '')
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/units'))
                ->with('error', 'Invalid tenant context.');
        }

        $unit = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$unit) {
            return redirect()->to(base_url('/units'))
                ->with('error', 'Unit not found.');
        }

        $data['title'] = 'Edit Unit';
        $data['unit'] = $unit;
        $data['page_name'] = 'Unit';
        $data['page'] = $page;
        $data['search'] = $search;

        return view('units/edit', $data);
    }

    public function update($id)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/units'))
                ->with('error', 'Invalid tenant context.');
        }

        $unit = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$unit) {
            return redirect()->to(base_url('/units'))
                ->with('error', 'Unit not found.');
        }

        $this->unitModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ]);

        $search = $this->request->getPost('search') ?? '';
        $page = $this->request->getPost('page') ?? 1;

        return redirect()->to(
            base_url('/units/?page=' . $page . '&search=' . urlencode($search))
        )->with('success', 'Unit updated successfully');
    }

    public function delete($id)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/units'))
                ->with('error', 'Invalid tenant context.');
        }

        // Verify unit ownership.
        $unit = $this->unitModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$unit) {
            return redirect()->to(base_url('/units'))
                ->with('error', 'Unit not found.');
        }

        // Check whether this unit is being used by any item.
        $itemModel = model(\App\Models\itemModel::class);

        $unitInUse = $itemModel
            ->where('tenant_id', $tenantId)
            ->where('unit_id', $id)
            ->countAllResults() > 0;

        if ($unitInUse) {
            return redirect()->to(base_url('/units'))
                ->with(
                    'error',
                    'Cannot delete this unit because it is currently being used by one or more items.'
                );
        }

        $this->unitModel->delete($id);

        return redirect()->to(base_url('/units'))
            ->with('success', 'Unit deleted successfully');
    }
        
    

    public function search()
    {
        return redirect()->to(base_url('/units?search=' . $this->request->getVar('search')));
    }

    public function fetchUnits()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'results' => [],
                'message' => 'Invalid tenant context.'
            ]);
        }

        $search = $this->request->getGet('search');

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
