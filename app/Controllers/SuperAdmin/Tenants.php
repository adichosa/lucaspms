<?php
namespace App\Controllers\SuperAdmin;
use App\Models\SettingsModel;
use App\Controllers\BaseController;

class Tenants extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // List all tenants
    public function index()
    {
        $tenants = $this->db->table('tenants')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();


        // dd($tenants);

        return view('superadmin/tenants/index', [
            'title'   => 'Tenant Management',
            'tenants' => $tenants,
            'title'     => '',
            'page_name' => 'Tenant Management'

        ]);
    }

    // Display registration form
    public function create()
    {
        return view('superadmin/tenants/form', [
            'title'  => 'Register New Tenant',
            'tenant' => null,
            // 'title'     => '',
            'page_name' => 'Register New Tenant'
        ]);
    }

    // Save new tenant
    public function store()
    {
        $rules = [
            'company_name' => 'required|max_length[150]',
            'company_code' => 'required|max_length[50]',
            'email'        => 'permit_empty|valid_email|max_length[100]',
            'contact_number' => 'permit_empty|max_length[30]',
            'address'      => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $companyCode = strtoupper(trim($this->request->getPost('company_code')));

        // Check duplicate company code
        $exists = $this->db->table('tenants')
            ->where('company_code', $companyCode)
            ->countAllResults();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Company code already exists.');
        }

        $this->db->table('tenants')->insert([
            'company_name'   => trim($this->request->getPost('company_name')),
            'company_code'   => $companyCode,
            'email'          => $this->request->getPost('email') ?: null,
            'contact_number' => $this->request->getPost('contact_number') ?: null,
            'address'        => $this->request->getPost('address') ?: null,
            'status'         => 'active',
            'created_by'     => session()->get('user_id')
        ]);

        return redirect()->to(base_url('superadmin/tenants'))
            ->with('success', 'Tenant successfully registered.');
    }

    // Display edit form
    public function edit($id)
    {
        $tenant = $this->db->table('tenants')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$tenant) {
            return redirect()->to(base_url('superadmin/tenants'))
                ->with('error', 'Tenant not found.');
        }

        return view('superadmin/tenants/form', [
            'title'  => 'Edit Tenant',
            'tenant' => $tenant,
            'title'     => '',
            'page_name' => 'Edit Tenant'
        ]);
    }

    // Update tenant
    public function update($id)
    {
        $tenant = $this->db->table('tenants')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$tenant) {
            return redirect()->to(base_url('superadmin/tenants'))
                ->with('error', 'Tenant not found.');
        }

        $rules = [
            'company_name' => 'required|max_length[150]',
            'company_code' => 'required|max_length[50]',
            'email'        => 'permit_empty|valid_email|max_length[100]',
            'contact_number' => 'permit_empty|max_length[30]',
            'address'      => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $companyCode = strtoupper(trim($this->request->getPost('company_code')));

        $exists = $this->db->table('tenants')
            ->where('company_code', $companyCode)
            ->where('id !=', $id)
            ->countAllResults();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Company code already exists.');
        }

        $this->db->table('tenants')
            ->where('id', $id)
            ->update([
                'company_name'   => trim($this->request->getPost('company_name')),
                'company_code'   => $companyCode,
                'email'          => $this->request->getPost('email') ?: null,
                'contact_number' => $this->request->getPost('contact_number') ?: null,
                'address'        => $this->request->getPost('address') ?: null
            ]);

        return redirect()->to(base_url('superadmin/tenants'))
            ->with('success', 'Tenant successfully updated.');
    }

    // Change tenant status
    public function status($id)
    {
        $tenant = $this->db->table('tenants')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$tenant) {
            return redirect()->to(base_url('superadmin/tenants'))
                ->with('error', 'Tenant not found.');
        }

        $newStatus = $tenant['status'] === 'active'
            ? 'inactive'
            : 'active';

        $this->db->table('tenants')
            ->where('id', $id)
            ->update(['status' => $newStatus]);

        return redirect()->to(base_url('superadmin/tenants'))
            ->with('success', 'Tenant status updated.');
    }


/**
 * Enter a tenant's management context
 */
public function manage($id)
{
    // Only superadmin can manage tenant contexts
    if ((int) session()->get('is_super_admin') !== 1) {
        return redirect()->to(base_url('login'));
    }

    $tenant = $this->db->table('tenants')
        ->where('id', $id)
        ->where('status', 'active')
        ->get()
        ->getRowArray();

    if (!$tenant) {
        return redirect()->to(base_url('superadmin/tenants'))
            ->with('error', 'Tenant not found or is not active.');
    }

    // Store the selected tenant separately.
    // Do NOT modify the superadmin's actual tenant_id.
    session()->set([
        'active_tenant_id'   => (int) $tenant['id'],
        'active_tenant_name' => $tenant['company_name'],
        'active_tenant_code' => $tenant['company_code']
    ]);




    $isSuperAdmin = session()->get('is_super_admin');
    // Resolve effective tenant
    $tenantId = $isSuperAdmin
        ? (int) session()->get('active_tenant_id')
        : (int) session()->get('tenant_id');

    $settingsModel = new SettingsModel();

    // Superadmin without an active tenant gets no tenant settings.
    // Normal users and superadmins managing a tenant get that tenant's settings.
    $settings = ($tenantId > 0)
        ? $settingsModel->getTenantSettings($tenantId)
        : [];

    $forms = [];

    foreach ($settings as $value) {
        switch ($value['form_name']) {
            case 'JO':
                $forms['jo'] = $value;
                break;

            case 'RS':
                $forms['rs'] = $value;
                break;

            case 'PO':
                $forms['po'] = $value;
                break;

            case 'RIR':
                $forms['rir'] = $value;
                break;

            case 'WRS':
                $forms['wrs'] = $value;
                break;

            case 'Stock Cards':
                $forms['stock-cards'] = $value;
                break;
        }
    }

    session()->set('settings', ['forms' => $forms]); 

    return redirect()->to(base_url('projects'))
        ->with('success', 'Now managing ' . $tenant['company_name']);
}

/**
 * Exit the selected tenant context
 */
public function exitManage()
{
    if ((int) session()->get('is_super_admin') !== 1) {
        return redirect()->to(base_url('login'));
    }

    session()->remove([
        'active_tenant_id',
        'active_tenant_name',
        'active_tenant_code'
    ]);

    return redirect()->to(base_url('superadmin/tenants'))
        ->with('success', 'You have exited the tenant workspace.');
}

}
