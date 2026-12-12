<?php
namespace App\Controllers;
use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\FormModel;
use App\Models\joModel;
use App\Models\rsModel;
use App\Models\poModel;
use App\Models\rirModel;
use App\Models\WrsModel;

class Users extends BaseController
{
    protected $helpers = ['form', 'url'];
    protected $userModel;
    protected $formModel;
    protected $roleModel;
    protected $joModel;
    protected $rsModel;
    protected $poModel; 
    protected $rirModel;
    protected $wrsModel;

    public function __construct()
    {
        $this->roleModel = new roleModel();
        $this->formModel = new formModel();
        $this->userModel = new UserModel();
        $this->joModel = new joModel();
        $this->rsModel = new rsModel();
        $this->poModel = new poModel();
        $this->rirModel = new rirModel();
        $this->wrsModel = new WrsModel();
    }

    public function index()
    {
        $tenantId = $this->activeTenantId();
        if ($tenantId <= 0 || !$this->hasManageUsersAccess(false)) {
            return $this->response->setStatusCode(403)->setBody('You do not have permission to view users.');
        }

        $data['title'] = 'Users List';
        $data['canManageUsers'] = $this->hasManageUsersAccess(true);

        $model = new UserModel();
        $searchTerm = $this->request->getGet('search') ?? '';

        $model->where('tenant_id', $tenantId)->where('is_super_admin', 0);
        if ($searchTerm !== '') {
            $model->groupStart()
                ->like('username', $searchTerm)
                ->orLike('email', $searchTerm)
                ->orLike('fullname', $searchTerm)
                ->groupEnd();
        }
        $data['users'] = $model->orderBy('fullname', 'ASC')->paginate(10);
 
        foreach ($data['users'] as $key => $value) {            
            $data['users'][$key]['role'] = $this->roleModel->find($value['role_id']);
        }      

        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'User';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        $data['search'] = $searchTerm;
        
        return view('users/index', $data);
    }

    public function grant_form_edit()
    {
        if ($this->activeTenantId() <= 0 || !$this->hasManageUsersAccess(true)) {
            return $this->response->setStatusCode(403)->setBody('You do not have permission to change document edit access.');
        }
        $data['title'] = 'Grant Form Edit';

        
        $data['page_name'] = 'User';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        
        return view('grant-form-edit', $data);
    }

    public function create()
    {     
        if ($this->activeTenantId() <= 0 || !$this->hasManageUsersAccess(true)) {
            return $this->response->setStatusCode(403)->setBody('You do not have permission to create users.');
        }
        $data['title'] = 'Add User';
        $data['page_name'] = 'User';

        $data['roles'] = $this->roleModel->where(['special'=>0])->findAll();
        $data['forms']= $this->formModel->findAll();

        return view('users/create', $data);
    }

    public function edit($id)
    {
        $tenantId = $this->activeTenantId();
        $user = $this->findTenantUser((int) $id, $tenantId);
        $isSelf = (int) session()->get('user_id') === (int) ($user['id'] ?? 0);
        if (!$user || $tenantId <= 0 || (!$isSelf && !$this->hasManageUsersAccess(false))) {
            return $this->response->setStatusCode(403)->setBody('You do not have permission to edit this user.');
        }
        if(session()->get('role_id')==1 || session()->get('role_id')==4){
            $data['title'] = 'Edit User';
        }else{
            $data['title'] = 'Edit Profile';
        }


        $data['page_name'] = 'User';

        $data['user']  = $user;
        $data['roles'] = $this->roleModel->where(['special'=>0])->findAll();
        $data['forms']= $this->formModel->findAll();

        // dd(unserialize($data['user']['access_rights']));

        return view('users/edit', $data);
    }

    public function store()
    {     
        $tenantId = $this->activeTenantId();
        if ($tenantId <= 0 || !$this->hasManageUsersAccess(true)) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'msg' => 'You do not have permission to create users.']);
        }
        $data = $this->request->getJSON();
        if (!is_array($data)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid user data.']);
        }

        $passwrd = $this->getValueByName($data, 'passwrd');
        $verify_pass = $this->getValueByName($data, 'verify_pass');
        if (!$passwrd || $passwrd !== $verify_pass || strlen((string) $passwrd) < 8) {
            return $this->response->setJSON(['status' => 'error','msg'=>'Password must match confirmation and contain at least 8 characters.']);
        }

        $username = trim((string) $this->getValueByName($data, 'username'));
        $fullname = trim((string) $this->getValueByName($data, 'fullname'));
        $email = trim((string) $this->getValueByName($data, 'email'));
        $roleId = (int) $this->getValueByName($data, 'role');
        if ($username === '' || $fullname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON(['status' => 'error','msg'=>'Full name, username, and a valid email are required.']);
        }
        if ($this->usernameOrEmailExists($username, $email)) {
            return $this->response->setJSON(['status' => 'error','msg'=>'Username or email is already in use.']);
        }
        if (!$this->validAssignableRole($roleId)) {
            return $this->response->setJSON(['status' => 'error','msg'=>'Invalid role selected.']);
        }
        $limitError = $this->rolePlanLimitError($tenantId, $roleId);
        if ($limitError !== null) {
            return $this->response->setJSON(['status' => 'error', 'msg' => $limitError]);
        }
        $rights = $this->validatedAccessRights($this->getValueByName($data, 'access_rights'));
        if ($rights === null) {
            return $this->response->setJSON(['status' => 'error','msg'=>'Invalid access rights.']);
        }
        $status = $this->getValueByName($data, 'status');
        if (!in_array($status, ['active', 'inactive'], true)) {
            return $this->response->setJSON(['status' => 'error','msg'=>'Invalid user status.']);
        }

        $this->userModel->insert([
            'username' => $username,
            'fullname' => $fullname,
            'name_suffix' => $this->getValueByName($data, 'name_suffix'),
            'title_prefix' => $this->getValueByName($data, 'title_prefix'),
            'title_suffix' => $this->getValueByName($data, 'title_suffix'),
            'position' => $this->getValueByName($data, 'position'),
            'email'    => $email,
            'password' => $passwrd,
            'extra' => password_hash($passwrd, PASSWORD_DEFAULT),
            'role_id'  => $roleId,
            'status'   => $status,
            'tenant_id' => $tenantId,
            'is_super_admin' => 0,
            'created_by' => session()->get('user_id'),
            'access_rights'  => serialize($rights)
        ]);

        return $this->response->setJSON(['status' => 'success','msg'=>'User created successfully']);
    }

    public function getValueByName($array, $name) 
    {
        foreach ((array) $array as $item) {
            $item = (array) $item;
            if (($item['name'] ?? null) === $name) {
                return $item['value'] ?? null;
            }
        }
        return null; // return null if not found
    }

    public function update($id)
    {
        $tenantId = $this->activeTenantId();
        $target = $this->findTenantUser((int) $id, $tenantId);
        $isSelf = (int) session()->get('user_id') === (int) ($target['id'] ?? 0);
        $isManager = $this->hasManageUsersAccess(true);
        if (!$target || $tenantId <= 0 || (!$isSelf && !$isManager)) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'msg' => 'You do not have permission to update this user.']);
        }
        $data = $this->request->getJSON();
        if (!is_array($data)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid user data.']);
        }

        $passwrd = $this->getValueByName($data, 'passwrd');
        $verify_pass = $this->getValueByName($data, 'verify_pass');
        if ($passwrd !== null && $passwrd !== '') {
            if ($passwrd !== $verify_pass || strlen((string) $passwrd) < 8) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Password must match confirmation and contain at least 8 characters.']);
            }
        }

        $username = trim((string) $this->getValueByName($data, 'username'));
        $fullname = trim((string) $this->getValueByName($data, 'fullname'));
        $email = trim((string) $this->getValueByName($data, 'email'));
        if ($username === '' || $fullname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $this->usernameOrEmailExists($username, $email, (int) $id)) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'Full name, username, and a unique valid email are required.']);
        }

        if ($isManager) {
            $roleId = (int) $this->getValueByName($data, 'role');
            if (!$this->validAssignableRole($roleId)) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Invalid role selected.']);
            }
            $limitError = $this->rolePlanLimitError($tenantId, $roleId, (int) $id);
            if ($limitError !== null) {
                return $this->response->setJSON(['status' => 'error', 'msg' => $limitError]);
            }
            $rights = $this->validatedAccessRights($this->getValueByName($data, 'access_rights'));
            if ($rights === null) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Invalid access rights.']);
            }
            $status = $this->getValueByName($data, 'status');
            if (!in_array($status, ['active', 'inactive'], true)) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Invalid user status.']);
            }
            $d = [
                    'username' => $username,
                    'fullname' => $fullname,
                    'name_suffix' => $this->getValueByName($data, 'name_suffix'),
                    'title_prefix' => $this->getValueByName($data, 'title_prefix'),
                    'title_suffix' => $this->getValueByName($data, 'title_suffix'),
                    'position' => $this->getValueByName($data, 'position'),
                    'email'    => $email,
                    'role_id'  => $roleId,
                    'status'   => $status,
                    'access_rights'  => serialize($rights)
            ];
        }else{
            $d = [
                    'username' => $username,
                    'fullname' => $fullname,
                    'email'    => $email
            ];
        }

        if (!empty($passwrd)) {
            $passwordHash = password_hash($passwrd, PASSWORD_DEFAULT);
            $d['password'] = $passwordHash;
            $d['extra'] = $passwordHash;
        }
        $d['updated_by'] = session()->get('user_id');
        $this->userModel->where('tenant_id', $tenantId)->update($id, $d);
        return $this->response->setJSON(['status' => 'success','msg'=>'User updated successfully']);
    }

    public function update_editable()
    {
        $tenantId = $this->activeTenantId();
        if ($tenantId <= 0 || !$this->hasManageUsersAccess(true)) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'msg' => 'You do not have permission to change document edit access.']);
        }
        $data=  $this->request->getJSON();
        $form = $this->getValueByName($data, 'form');
        $control_no = $this->getValueByName($data, 'control_no');
        $project = $this->getValueByName($data, 'project');
        $editable = !empty($this->getValueByName($data, 'editable')) ? 1 : 0;       

        $projectExists = \Config\Database::connect()->table('projects')
            ->where('id', $project)->where('tenant_id', $tenantId)->countAllResults();
        if (!$projectExists) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Project not found.']);
        }

        
        
        if ($form == "JO"){
            $this->joModel
                ->where(['jo_no'=>$control_no, 'project_id'=>$project, 'tenant_id'=>$tenantId])
                ->set(['editable' => $editable])
                ->update();

        }else if($form == "RS"){
            $rs = $this->rsModel
                    ->where(['project_id'=>$project, "rs_no"=>$control_no, 'tenant_id'=>$tenantId])
                ->first();
           

            if (!$rs){
                $rs = $this->rsModel
                    ->select('rs.id')
                    ->join('jo', 'jo.id=rs.jo_id', 'LEFT')
                    ->where(['jo.project_id'=>$project, 'rs.rs_no'=>$control_no, 'rs.tenant_id'=>$tenantId, 'jo.tenant_id'=>$tenantId])
                    ->first();
            }
            if (!$rs) return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Requisition Slip not found.']);
            $this->rsModel
                    ->set(['editable'=>$editable])
                    ->where(['id'=>$rs['id'], 'tenant_id'=>$tenantId])
                    ->update();

        }else if($form == "PO"){
            $po = $this->poModel
                ->select('po.id')
                ->join('rs', 'rs.id=po.rs_id', 'LEFT')
                ->where(['rs.project_id'=>$project, 'po.po_no'=>$control_no, 'po.tenant_id'=>$tenantId, 'rs.tenant_id'=>$tenantId])
                ->first();
            if (!$po){
                $po = $this->poModel
                    ->select('po.id')
                    ->join('rs', 'rs.id=po.rs_id', 'LEFT')
                    ->join('jo', 'jo.id=rs.jo_id', 'LEFT')
                    ->where(['jo.project_id'=>$project, 'po.po_no'=>$control_no, 'po.tenant_id'=>$tenantId, 'rs.tenant_id'=>$tenantId, 'jo.tenant_id'=>$tenantId])
                    ->first();
            }
            if (!$po) return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Purchase Order not found.']);

            $this->poModel
                ->set(['editable'=>$editable])
                ->where(['id'=>$po['id'], 'tenant_id'=>$tenantId])
                ->update();
           
        }else if($form == "RIR"){
            $rir = $this->rirModel
                ->select('rir.id')
                ->join('po', 'po.id=rir.po_id', 'LEFT')
                ->join('rs', 'rs.id=po.rs_id', 'LEFT')
                ->where(['rs.project_id'=>$project, 'rir.control_no'=>$control_no, 'rir.tenant_id'=>$tenantId, 'po.tenant_id'=>$tenantId, 'rs.tenant_id'=>$tenantId])
                ->first();
            if (!$rir){
                $rir = $this->rirModel
                    ->select('rir.id')
                    ->join('po', 'po.id=rir.po_id', 'LEFT')
                    ->join('rs', 'rs.id=po.rs_id', 'LEFT')
                    ->join('jo', 'jo.id=rs.jo_id', 'LEFT')
                    ->where(['jo.project_id'=>$project, 'rir.control_no'=>$control_no, 'rir.tenant_id'=>$tenantId, 'po.tenant_id'=>$tenantId, 'rs.tenant_id'=>$tenantId, 'jo.tenant_id'=>$tenantId])
                    ->first();
            }
            if (!$rir) return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Receipt not found.']);
            $this->rirModel
                ->set(['editable'=>$editable])
                ->where(['id'=>$rir['id'], 'tenant_id'=>$tenantId])
                ->update();
            
        }else if($form == "WRS"){
            $r = $this->wrsModel
                ->where(['wrs_no'=>$control_no, 'origin_project_id'=>$project, 'tenant_id'=>$tenantId])
                ->set(['editable' => $editable])
                ->update();
        } else {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid document type.']);
        }

                
        return $this->response->setJSON(['status' => 'success','msg'=>'User updated successfully']);
    }

    public function delete($id)
    {
        $tenantId = $this->activeTenantId();
        $user = $this->findTenantUser((int) $id, $tenantId);
        if (!$user || $tenantId <= 0 || !$this->hasManageUsersAccess(true)) {
            return $this->response->setStatusCode(403)->setBody('You do not have permission to delete this user.');
        }
        if ((int) $user['id'] === (int) session()->get('user_id') || (int) $user['role_id'] === 4) {
            return redirect()->to('/users')->with('error', 'This account cannot be deleted here.');
        }
        $this->userModel->where('tenant_id', $tenantId)->delete($id);

        return redirect()->to('/users')->with('success', 'User deleted successfully');
    }

    public function search()
    {
        return redirect()->to(base_url('/users?search=' . $this->request->getVar('search')));
    }

    public function getUsers()
    {
        $search = $this->request->getVar('search');

        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $userModel = new userModel();

        $builder = $userModel
            ->where('tenant_id', $tenantId)
            ->where('status', 'active');

        if (!empty($search)) {
            $builder->groupStart()
                ->like('username', $search)
                ->orLike('fullname', $search)
                ->groupEnd();
        }

        $data = $builder
            ->orderBy('fullname', 'ASC')
            ->findAll();

        foreach ($data as $key => $value) {
            $data[$key]['formatted_name'] = formatEmployeeName($value);
        }

        return $this->response->setJSON($data);
    }

    public function getWorkers()
    {
        $search = $this->request->getVar('search');
        $tenantId = $this->activeTenantId();
        if ($tenantId <= 0) return $this->response->setJSON(['results' => []]);

        $builder = $this->userModel
            ->select('id, fullname as text')
            ->where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->where('role_id', 5);
        if ($search !== null && $search !== '') {
            $builder->like('fullname', $search);
        }
        $data = $builder->orderBy('fullname', 'ASC')->findAll(100);

        // Return JSON
        return $this->response->setJSON(['results'=>$data]);
    }

    private function activeTenantId(): int
    {
        return (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');
    }

    private function hasManageUsersAccess(bool $write): bool
    {
        if (in_array((int) session()->get('role_id'), [1, 4], true)) return true;
        $rights = session()->get('access_rights');
        if (is_string($rights)) $rights = @unserialize($rights, ['allowed_classes' => false]);
        if (!is_array($rights)) return false;
        foreach ($rights as $right) {
            $right = (array) $right;
            if (($right['form'] ?? '') !== 'Manage Users') continue;
            return $write
                ? ($right['access_right'] ?? '') === 'read/write'
                : in_array($right['access_right'] ?? '', ['read', 'read/write'], true);
        }
        return false;
    }

    private function findTenantUser(int $userId, int $tenantId): ?array
    {
        if ($tenantId <= 0 || $userId <= 0) return null;
        return $this->userModel->where('tenant_id', $tenantId)->where('is_super_admin', 0)->find($userId) ?: null;
    }

    private function usernameOrEmailExists(string $username, string $email, int $exceptId = 0): bool
    {
        $builder = \Config\Database::connect()->table('users')->groupStart()
            ->where('username', $username)->orWhere('email', $email)->groupEnd();
        if ($exceptId > 0) $builder->where('id !=', $exceptId);
        return $builder->countAllResults() > 0;
    }

    private function validAssignableRole(int $roleId): bool
    {
        return $roleId > 0 && \Config\Database::connect()->table('roles')
            ->where('id', $roleId)->where('special', 0)->countAllResults() > 0;
    }

    private function rolePlanLimitError(int $tenantId, int $roleId, int $excludeUserId = 0): ?string
    {
        $role = $this->roleModel->find($roleId);
        $roleKey = $this->planRoleKey((string) ($role['name'] ?? ''));
        if ($roleKey === null) return null;

        $tenant = \Config\Database::connect()->table('tenants')
            ->select('subscription_plan')->where('id', $tenantId)->get()->getRowArray();
        $plans = config('SubscriptionPlans')->plans;
        $plan = null;
        foreach ($plans as $candidate) {
            if (strcasecmp($candidate['name'], (string) ($tenant['subscription_plan'] ?? '')) === 0) {
                $plan = $candidate;
                break;
            }
        }
        $limit = $plan['user_limits'][$roleKey] ?? null;
        if ($limit === null) return null;

        $matchingRoleIds = [];
        foreach ($this->roleModel->where('special', 0)->findAll() as $candidateRole) {
            if ($this->planRoleKey((string) ($candidateRole['name'] ?? '')) === $roleKey) {
                $matchingRoleIds[] = (int) $candidateRole['id'];
            }
        }
        if (!$matchingRoleIds) $matchingRoleIds = [$roleId];

        $builder = \Config\Database::connect()->table('users')
            ->where('tenant_id', $tenantId)->where('is_super_admin', 0)
            ->whereIn('role_id', $matchingRoleIds);
        if ($excludeUserId > 0) $builder->where('id !=', $excludeUserId);
        $count = $builder->countAllResults();
        if ($count < (int) $limit) return null;

        return ucfirst($roleKey) . ' account limit reached for the ' . $plan['name']
            . ' plan (' . (int) $limit . '). Upgrade your plan to add another ' . $roleKey . '.';
    }

    private function planRoleKey(string $roleName): ?string
    {
        return match (strtolower(trim($roleName))) {
            'admin', 'administrator' => 'admin',
            'editor' => 'editor',
            'viewer' => 'viewer',
            default => null,
        };
    }

    private function validatedAccessRights($rights): ?array
    {
        if (!is_array($rights)) return null;
        $forms = array_column($this->formModel->findAll(), 'name');
        $permissions = ['none', 'read', 'read/write'];
        $validated = [];
        foreach ($rights as $right) {
            $right = (array) $right;
            $form = trim((string) ($right['form'] ?? ''));
            $permission = $right['access_right'] ?? 'none';
            if (!in_array($form, $forms, true) || !in_array($permission, $permissions, true)) return null;
            $validated[] = (object) ['form' => $form, 'access_right' => $permission];
        }
        return $validated;
    }
}
