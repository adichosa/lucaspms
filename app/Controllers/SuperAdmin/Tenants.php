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

        $brandingError = $this->validateBrandingUploads();
        if ($brandingError) {
            return redirect()->back()->withInput()->with('error', $brandingError);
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
            'subscription_plan' => 'Trial',
            'subscription_status' => 'trialing',
            'subscription_expires_at' => date('Y-m-d', strtotime('+14 days')),
            'created_by'     => session()->get('user_id')
        ]);

        $tenantId = (int) $this->db->insertID();
        $paths = $this->saveBrandingUploads($tenantId);
        if ($paths) {
            $this->db->table('tenants')->where('id', $tenantId)->update($paths);
        }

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
            'address'      => 'permit_empty',
            'subscription_plan' => 'required|max_length[80]',
            'subscription_status' => 'required|in_list[trialing,active,past_due,suspended,cancelled]',
            'subscription_expires_at' => 'permit_empty|valid_date[Y-m-d]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $brandingError = $this->validateBrandingUploads();
        if ($brandingError) {
            return redirect()->back()->withInput()->with('error', $brandingError);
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

        $oldPaths = ['logo_path' => $tenant['logo_path'] ?? null, 'letterhead_path' => $tenant['letterhead_path'] ?? null];
        $newPaths = $this->saveBrandingUploads((int) $id);
        $update = [
                'company_name'   => trim($this->request->getPost('company_name')),
                'company_code'   => $companyCode,
                'email'          => $this->request->getPost('email') ?: null,
                'contact_number' => $this->request->getPost('contact_number') ?: null,
                'address'        => $this->request->getPost('address') ?: null,
                'subscription_plan' => trim($this->request->getPost('subscription_plan')),
                'subscription_status' => $this->request->getPost('subscription_status'),
                'subscription_expires_at' => $this->request->getPost('subscription_expires_at') ?: null
            ] + $newPaths;

        $this->db->table('tenants')
            ->where('id', $id)
            ->update($update);

        foreach ($newPaths as $field => $path) {
            $this->removeTenantBrandingFile($oldPaths[$field]);
        }

        return redirect()->to(base_url('superadmin/tenants'))
            ->with('success', 'Tenant successfully updated.');
    }

    private function validateBrandingUploads(): ?string
    {
        $rules = [
            'logo' => ['Logo', 1024 * 1024, 100, 50, 1200, 800],
            'letterhead' => ['Letterhead', 3 * 1024 * 1024, 800, 120, 2400, 600],
        ];
        foreach ($rules as $field => [$label, $maxBytes, $minWidth, $minHeight, $maxWidth, $maxHeight]) {
            $file = $this->request->getFile($field);
            if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) continue;
            if (!$file->isValid()) return $label . ' upload failed. Please choose the image again.';
            if ($file->getSize() > $maxBytes) return $label . ' must be no larger than ' . ($field === 'logo' ? '1 MB' : '3 MB') . '.';
            $image = @getimagesize($file->getTempName());
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!$image || !in_array($image['mime'] ?? '', $allowed, true)) return $label . ' must be a JPEG, PNG, or WebP image.';
            [$width, $height] = $image;
            if ($width < $minWidth || $height < $minHeight || $width > $maxWidth || $height > $maxHeight) {
                return $label . ' dimensions must be between ' . $minWidth . '×' . $minHeight . ' and ' . $maxWidth . '×' . $maxHeight . ' pixels.';
            }
        }
        return null;
    }

    private function saveBrandingUploads(int $tenantId): array
    {
        $saved = [];
        $directory = rtrim(WRITEPATH, '/\\') . '/uploads/tenants/' . $tenantId;
        foreach (['logo' => 'logo_path', 'letterhead' => 'letterhead_path'] as $field => $column) {
            $file = $this->request->getFile($field);
            if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE || !$file->isValid()) continue;
            $image = @getimagesize($file->getTempName());
            $extension = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$image['mime'] ?? ''] ?? null;
            if (!$extension) continue;
            if (!is_dir($directory) && !@mkdir($directory, 0775, true) && !is_dir($directory)) {
                log_message('error', 'Could not create tenant branding directory: {directory}', ['directory' => $directory]);
                continue;
            }
            $name = $field . '-' . bin2hex(random_bytes(12)) . '.' . $extension;
            if ($file->move($directory, $name)) $saved[$column] = 'uploads/tenants/' . $tenantId . '/' . $name;
        }
        return $saved;
    }

    private function removeTenantBrandingFile(?string $path): void
    {
        if (!$path || !str_starts_with($path, 'uploads/tenants/')) return;
        foreach ([WRITEPATH, FCPATH] as $root) {
            $fullPath = rtrim($root, '/\\') . '/' . $path;
            if (is_file($fullPath)) {
                @unlink($fullPath);
                return;
            }
        }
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
