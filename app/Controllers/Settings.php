<?php
namespace App\Controllers;
use App\Models\SettingsModel;
use App\Libraries\AuditLogger;
use CodeIgniter\Controller;
use Config\Database;

class Settings extends Controller
{
    use TenantContextTrait;
    protected $settingsModel;  
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
        
    }

    public function index()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Settings';       

        // Load Misc Cost Model
        $model = new Settings();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $settings = $this->settingsModel->getTenantSettings($tenantId);

        $forms=[];
        foreach ($settings as $key => $value) {
            switch($value['form_name']){
                case 'JO':
                    $forms['jo']= $value;
                    break;
                case 'RS':
                    $forms['rs']= $value;
                    break;
                case 'PO':
                    $forms['po']= $value;
                    break;
                case 'RIR':
                    $forms['rir']= $value;
                    break;
                case 'WRS':
                    $forms['wrs']= $value;
                    break;
                case 'Stock Cards':
                    $forms['stock-cards']= $value;
                    break;
            }
        }
        $data['settings'] = $settings;
        $data['forms'] = $forms;
        $data['tenant'] = Database::connect()->table('tenants')->where('id', $tenantId)->get()->getRowArray();
        $data['canEditTenant'] = $this->tenantAdminId() === $tenantId;
        
        $data['page_name'] = 'Settings';

        // dd($data);
        
        // Return the view with the data
        return view('settings/index', $data);
    }

    

    public function fetch()
    {
        $misccost_id = $this->request->getGet('misccost_id');  
        $misccost_detail = $this->misccostdetailModel->where(['misc_cost_id'=>$misccost_id])->findAll();         
        
       
        return $this->response->setJSON($misccost_detail );
    }    
    
    public function saveForms()
    {  
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Invalid tenant context.'
            ]);
        }

        $form = $this->request->getPost('form');
        $rev_no = $this->request->getPost('rev_no');
        $doc_no = $this->request->getPost('doc_no');
        $eff_date = $this->request->getPost('eff_date');
        
        if (!is_array($form) || !is_array($rev_no) || !is_array($doc_no) || !is_array($eff_date)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Invalid forms settings data.'
            ]);
        }


        $validation = \Config\Services::validation();

        $rules = [
            
            'rev_no.*' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Revision number is required.'
                ]
            ],
            'doc_no.*' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Document number is required.'
                ]
            ],
            'eff_date.*' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Effectivity date is required.'
                ]
            ]
        ];

        if (! $this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $allowedForms = ['JO', 'RS', 'PO', 'RIR', 'WRS', 'Stock Cards'];
        $db = Database::connect();
        $db->transBegin();
        foreach ($form as $i => $f) {
            if (!in_array($f, $allowedForms, true)
                || !array_key_exists($i, $rev_no)
                || !array_key_exists($i, $doc_no)
                || !array_key_exists($i, $eff_date)) {
                $db->transRollback();
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => false,
                    'message' => 'Invalid forms settings data.'
                ]);
            }

            $data = [
                'form_name'      => $f,
                'rev_no'    => $rev_no[$i],
                'doc_no'    => $doc_no[$i],
                'eff_date'  => $eff_date[$i],
                'tenant_id' => $tenantId,
            ];

            $existing = $this->settingsModel
                ->where('tenant_id', $tenantId)
                ->where('form_name', $f)
                ->first();

            if ($existing) {

                // Update
                $this->settingsModel->update($existing['id'], $data);

            } else {

                // Insert
                $this->settingsModel->insert($data);

            }
        }

        if (!$db->transStatus()) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Unable to update forms settings.'
            ]);
        }
        $db->transCommit();

        
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Forms document information updated successfully.'
        ]);

        
       
    }    

    

    
 
    
    public function search()
    {
        return redirect()->to(base_url('/settings'));
    }

    public function saveTenant()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0 || $this->tenantAdminId() !== $tenantId) {
            return redirect()->to(base_url('/settings'))->with('error', 'Only the tenant administrator can update workspace information.');
        }

        $rules = [
            'company_name' => 'required|max_length[150]',
            'email' => 'permit_empty|valid_email|max_length[100]',
            'address' => 'permit_empty|max_length[500]',
            'contact_number' => 'permit_empty|max_length[30]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tenant = Database::connect()->table('tenants')->where('id', $tenantId)->get()->getRowArray();
        if (!$tenant) return $this->invalidTenantResponse();

        $uploadError = $this->validateTenantBrandingUploads();
        if ($uploadError) return redirect()->back()->withInput()->with('error', $uploadError);

        $oldPaths = [
            'logo_path' => $tenant['logo_path'] ?? null,
            'letterhead_path' => $tenant['letterhead_path'] ?? null,
        ];
        $newPaths = $this->saveTenantBrandingUploads($tenantId, $uploadError);
        if ($uploadError) return redirect()->back()->withInput()->with('error', $uploadError);

        $update = [
            'company_name' => trim((string) $this->request->getPost('company_name')),
            'email' => trim((string) $this->request->getPost('email')) ?: null,
            'address' => trim((string) $this->request->getPost('address')) ?: null,
            'contact_number' => trim((string) $this->request->getPost('contact_number')) ?: null,
        ] + $newPaths;

        $db = Database::connect();
        $db->transBegin();
        $db->table('tenants')->where('id', $tenantId)->update($update);
        if (!$db->transStatus()) {
            $db->transRollback();
            foreach ($newPaths as $path) $this->removeTenantBrandingFile($path);
            return redirect()->back()->withInput()->with('error', 'Workspace information could not be saved. Please try again.');
        }
        $db->transCommit();

        foreach ($newPaths as $field => $path) {
            if (!empty($oldPaths[$field]) && $oldPaths[$field] !== $path) {
                $this->removeTenantBrandingFile($oldPaths[$field]);
            }
        }

        AuditLogger::record('tenant_profile_updated', 'tenants', $tenantId, $oldPaths + [
            'company_name' => $tenant['company_name'] ?? null,
            'email' => $tenant['email'] ?? null,
            'address' => $tenant['address'] ?? null,
            'contact_number' => $tenant['contact_number'] ?? null,
        ], $update, 'Tenant profile updated', $tenantId);

        return redirect()->to(base_url('/settings'))->with('success', 'Workspace information updated successfully.');
    }

    private function validateTenantBrandingUploads(): ?string
    {
        $rules = [
            'logo' => ['Logo', 1024 * 1024, 100, 50, 1200, 800],
            'letterhead' => ['Letterhead', 3 * 1024 * 1024, 800, 120, 2400, 600],
        ];
        foreach ($rules as $field => [$label, $maxBytes, $minWidth, $minHeight, $maxWidth, $maxHeight]) {
            $file = $this->request->getFile($field);
            if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) continue;
            if (!$file->isValid()) return $label . ' upload failed. Please choose the image again.';
            if ($file->getSize() > $maxBytes) return $label . ' exceeds the maximum file size.';
            $image = @getimagesize($file->getTempName());
            if (!$image || !in_array($image['mime'] ?? '', ['image/jpeg', 'image/png', 'image/webp'], true)) {
                return $label . ' must be a JPEG, PNG, or WebP image.';
            }
            [$width, $height] = $image;
            if ($width < $minWidth || $height < $minHeight || $width > $maxWidth || $height > $maxHeight) {
                return $label . ' dimensions must be between ' . $minWidth . '×' . $minHeight . ' and ' . $maxWidth . '×' . $maxHeight . ' pixels.';
            }
        }
        return null;
    }

    private function saveTenantBrandingUploads(int $tenantId, ?string &$error): array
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
                $error = 'Branding upload storage is unavailable. Please contact support.';
                foreach ($saved as $path) $this->removeTenantBrandingFile($path);
                return [];
            }
            if (!is_writable($directory)) {
                $error = 'Branding upload storage is not writable. Please contact support.';
                foreach ($saved as $path) $this->removeTenantBrandingFile($path);
                return [];
            }
            $name = $field . '-' . bin2hex(random_bytes(12)) . '.' . $extension;
            try {
                $moved = $file->move($directory, $name);
            } catch (\Throwable $exception) {
                log_message('error', 'Tenant branding upload failed: {message}', ['message' => $exception->getMessage()]);
                $moved = false;
            }
            if (!$moved) {
                $error = $field === 'logo' ? 'Logo could not be saved.' : 'Letterhead could not be saved.';
                foreach ($saved as $path) $this->removeTenantBrandingFile($path);
                return [];
            }
            $saved[$column] = 'uploads/tenants/' . $tenantId . '/' . $name;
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

    private function tenantAdminId(): int
    {
        $userId = (int) session()->get('user_id');
        if ($userId <= 0) return 0;

        $user = Database::connect()->table('users')
            ->select('role_id, is_super_admin, status, tenant_id')
            ->where('id', $userId)
            ->get()->getRowArray();

        if (!$user || ($user['status'] ?? '') !== 'active'
            || (int) $user['role_id'] !== 1
            || (int) $user['is_super_admin'] === 1) {
            return 0;
        }

        return (int) $user['tenant_id'];
    }

  

    
}
