<?php
namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\FormModel;

class TenantUsers extends BaseController
{
    protected $db;
    protected $userModel;
    protected $roleModel;
    protected $formModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->formModel = new FormModel();
    }

    public function index($tenantId)
    {
        $tenant = $this->db->table('tenants')
            ->where('id', $tenantId)
            ->get()
            ->getRowArray();

        if (!$tenant) {
            return redirect()->to(base_url('superadmin/tenants'))
                ->with('error', 'Tenant not found.');
        }

        $users = $this->userModel
            ->select('users.*, roles.name AS role_name')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->where('users.tenant_id', $tenantId)
            ->where('users.is_super_admin', 0)
            ->orderBy('users.fullname', 'ASC')
            ->findAll();

        return view('superadmin/tenant_users/index', [
            'title'  => 'Tenant Users',
            'tenant' => $tenant,
            'users'  => $users,
            'title'     => '',
            'page_name' => 'Tenant Users'
        ]);
    }

    // public function create($tenantId)
    // {
    //     $tenant = $this->db->table('tenants')
    //         ->where('id', $tenantId)
    //         ->get()
    //         ->getRowArray();

    //     if (!$tenant) {
    //         return redirect()->to(base_url('superadmin/tenants'))
    //             ->with('error', 'Tenant not found.');
    //     }

    //     $roles = $this->db->table('roles')
    //         ->orderBy('name', 'ASC')
    //         ->get()
    //         ->getResultArray();

    //     return view('superadmin/tenant_users/form', [
    //         'title'  => 'Create Tenant User',
    //         'tenant' => $tenant,
    //         'roles'  => $roles,
    //         'title'     => '',
    //         'page_name' => 'Create Tenant User'
    //     ]);
    // }

    public function create($tenantId)
    {
        $tenant = $this->db->table('tenants')
            ->where('id', $tenantId)
            ->get()
            ->getRowArray();

        if (!$tenant) {
            return redirect()->to(base_url('superadmin/tenants'))
                ->with('error', 'Tenant not found.');
        }

        $data = [
            'title'  => 'Create Tenant User',
            'tenant' => $tenant,
            'roles'  => $this->roleModel
                            ->where(['special' => 0])
                            ->findAll(),
            'forms'  => $this->formModel->findAll(),
            'title'     => '',
            'page_name' => 'Create Tenant User'
        ];

        return view('superadmin/tenant_users/form', $data);
    }

    
    public function store($tenantId)
    {
        $tenant = $this->db->table('tenants')
            ->where('id', $tenantId)
            ->where('status', 'active')
            ->get()
            ->getRowArray();

        if (!$tenant) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Tenant not found or inactive.'
            ]);
        }

        $payload = $this->request->getJSON(true);

        // Convert serializeArray() JSON into normal form data.
        $data = [];

        foreach ($payload ?? [] as $item) {
            if (isset($item['name'])) {
                $data[$item['name']] = $item['value'] ?? null;
            }
        }

        $password = $data['passwrd'] ?? '';
        $verifyPassword = $data['verify_pass'] ?? '';

        if (empty($password) || $password !== $verifyPassword) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'User password verification failed!'
            ]);
        }

        if (strlen($password) < 8) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Password must contain at least 8 characters.'
            ]);
        }

        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');

        if ($username === '' || $email === '') {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Username and email are required.'
            ]);
        }

        // Check unique username and email.
        $exists = $this->db->table('users')
            ->groupStart()
                ->where('username', $username)
                ->orWhere('email', $email)
            ->groupEnd()
            ->countAllResults();

        if ($exists) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Username or email already exists.'
            ]);
        }

        // Validate role.
        $roleId = (int) ($data['role'] ?? 0);

        $roleExists = $this->db->table('roles')
            ->where('id', $roleId)
            ->countAllResults();

        if (!$roleExists) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid role selected.'
            ]);
        }

        // Process access rights.      
        $rights = $data['access_rights'] ?? [];

        if (!is_array($rights)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid access rights.'
            ]);
        }

        $validForms = $this->formModel->findAll();
        $allowedForms = array_column($validForms, 'name');

        $allowedPermissions = ['none', 'read', 'read/write'];

        $accessRights = [];

        foreach ($rights as $right) {

            $formName = trim($right['form'] ?? '');
            $permission = $right['access_right'] ?? 'none';

            if (!in_array($formName, $allowedForms, true)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => 'Invalid module: ' . $formName
                ]);
            }

            if (!in_array($permission, $allowedPermissions, true)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => 'Invalid permission.'
                ]);
            }

            $accessRights[] = (object) [
                'form' => $formName,
                'access_right' => $permission
            ];
        }

        $serializedRights = serialize($accessRights);

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $this->userModel->insert([
            'username'       => $username,
            'fullname'       => trim($data['fullname'] ?? ''),
            'name_suffix'    => $data['name_suffix'] ?? '',
            'title_prefix'   => $data['title_prefix'] ?? '',
            'title_suffix'   => $data['title_suffix'] ?? '',
            'position'       => $data['position'] ?? '',
            'email'          => $email,
            'password'       => $password,
            'extra'          => $passwordHash,
            'role_id'        => $roleId,
            'status'         => $data['status'] ?? 'active',
            'access_rights'     => $serializedRights,
            'tenant_id'      => (int) $tenantId,
            'is_super_admin' => 0,
            'created_by'     => session()->get('user_id')
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'msg' => 'User created successfully'
        ]);


    }
}
