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
        $data['title'] = 'Users List';

        $model = new UserModel();
        $searchTerm = $this->request->getGet('search') ?? '';

        $data['users'] = $model->search($searchTerm)->paginate(10);
 
        foreach ($data['users'] as $key => $value) {            
            $data['users'][$key]['role'] = $this->roleModel->find($value['role_id']);
        }      

        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'User';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        
        return view('users/index', $data);
    }

    public function grant_form_edit()
    {
        $data['title'] = 'Grant Form Edit';

        
        $data['page_name'] = 'User';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        
        return view('grant-form-edit', $data);
    }

    public function create()
    {     
        $data['title'] = 'Add User';
        $data['page_name'] = 'User';

        $data['roles'] = $this->roleModel->where(['special'=>0])->findAll();
        $data['forms']= $this->formModel->findAll();

        return view('users/create', $data);
    }

    public function edit($id)
    {
        if(session()->get('role_id')==1 || session()->get('role_id')==4){
            $data['title'] = 'Edit User';
        }else{
            $data['title'] = 'Edit Profile';
        }


        $data['page_name'] = 'User';

        $data['user']  = $this->userModel->find($id);
        $data['roles'] = $this->roleModel->where(['special'=>0])->findAll();
        $data['forms']= $this->formModel->findAll();

        // dd(unserialize($data['user']['access_rights']));

        return view('users/edit', $data);
    }

    public function store()
    {     
        $data=  $this->request->getJSON(); 

        $passwrd = $this->getValueByName($data, 'passwrd');
        $verify_pass = $this->getValueByName($data, 'verify_pass');
        $passwrd_enc = password_hash($passwrd,PASSWORD_DEFAULT);

        if ($passwrd !== $verify_pass){
            return $this->response->setJSON(['status' => 'error','msg'=>'User/s password verification failed!']);
        }
        
        $this->userModel->save([
            'username' => $this->getValueByName($data, 'username'),
            'fullname' => $this->getValueByName($data, 'fullname'),
            'name_suffix' => $this->getValueByName($data, 'name_suffix'),
            'title_prefix' => $this->getValueByName($data, 'title_prefix'),
            'title_suffix' => $this->getValueByName($data, 'title_suffix'),
            'position' => $this->getValueByName($data, 'position'),
            'email'    => $this->getValueByName($data, 'email'),
            'password' => $passwrd_enc,
            'extra' => $passwrd_enc,
            'role_id'  => $this->getValueByName($data, 'role'),
            'status'   => $this->getValueByName($data, 'status'),
            'access_rights'  => serialize($this->getValueByName($data, 'access_rights'))
        ]);

        return $this->response->setJSON(['status' => 'success','msg'=>'User created successfully']);
    }

    public function getValueByName($array, $name) 
    {
        foreach ($array as $item) {
            if ($item->name === $name) {
                return $item->value;
            }
        }
        return null; // return null if not found
    }

    public function update($id)
    {
        $data=  $this->request->getJSON();

        $passwrd = $this->getValueByName($data, 'passwrd');
        $verify_pass = $this->getValueByName($data, 'verify_pass');
        $passwrd_enc = password_hash($passwrd,PASSWORD_DEFAULT);

        if(session()->get('role_id')==1 || session()->get('role_id')==4){     
            $d = [
                    'username' => $this->getValueByName($data, 'username'),
                    'fullname' => $this->getValueByName($data, 'fullname'),
                    'name_suffix' => $this->getValueByName($data, 'name_suffix'),
                    'title_prefix' => $this->getValueByName($data, 'title_prefix'),
                    'title_suffix' => $this->getValueByName($data, 'title_suffix'),
                    'position' => $this->getValueByName($data, 'position'),
                    'email'    => $this->getValueByName($data, 'email'),
                    'extra'     => $passwrd_enc,
                    'role_id'  => $this->getValueByName($data, 'role'),
                    'status'   => $this->getValueByName($data, 'status'),
                    'access_rights'  => serialize($this->getValueByName($data, 'access_rights'))
            ];
        }else{
            $d = [
                    'username' => $this->getValueByName($data, 'username'),
                    'fullname' => $this->getValueByName($data, 'fullname'),
                    'email'    => $this->getValueByName($data, 'email'),
                    'extra'     => $passwrd_enc
                    
                    
            ];
        }

        if (!empty($passwrd) && $passwrd!=''){
            $this->userModel->update($id, $d);
        }else{
            unset($d["extra"]);  //don't include password from saving
            $this->userModel->update($id, $d);
        }
        return $this->response->setJSON(['status' => 'success','msg'=>'User updated successfully']);
    }

    public function update_editable()
    {
        $data=  $this->request->getJSON();
        $form = $this->getValueByName($data, 'form');
        $control_no = $this->getValueByName($data, 'control_no');
        $project = $this->getValueByName($data, 'project');
        $editable = !empty($this->getValueByName($data, 'editable')) ? 1 : 0;       

        
        
        if ($form == "JO"){
            $this->joModel
                ->where(['jo_no'=>$control_no, 'project_id'=>$project])
                ->set(['editable' => $editable])
                ->update();

        }else if($form == "RS"){
            $rs = $this->rsModel
                ->where(['project_id'=>$project, "rs_no"=>$control_no])                
                ->first();
           

            if (!$rs){
                $rs = $this->rsModel
                    ->select('rs.id')
                    ->join('jo', 'jo.id=rs.jo_id', 'LEFT')
                    ->where(['jo.project_id'=>$project, 'rs.rs_no'=>$control_no])
                    ->first();
            }
            $this->rsModel
                    ->set(['editable'=>$editable])
                    ->where(['id'=>$rs['id']])
                    ->update();

        }else if($form == "PO"){
            $po = $this->poModel
                ->select('po.id')
                ->join('rs', 'rs.id=po.rs_id', 'LEFT')
                ->where(['rs.project_id'=>$project, 'po.po_no'=>$control_no])
                ->first();
            if (!$po){
                $po = $this->poModel
                    ->select('po.id')
                    ->join('rs', 'rs.id=po.rs_id', 'LEFT')
                    ->join('jo', 'jo.id=rs.jo_id', 'LEFT')
                    ->where(['jo.project_id'=>$project, 'po.po_no'=>$control_no])
                    ->first();
            }

            $this->poModel
                ->set(['editable'=>$editable])
                ->where(['id'=>$po['id']])
                ->update();
           
        }else if($form == "RIR"){
            $rir = $this->rirModel
                ->select('rir.id')
                ->join('po', 'po.id=rir.po_id', 'LEFT')
                ->join('rs', 'rs.id=po.rs_id', 'LEFT')
                ->where(['rs.project_id'=>$project, 'rir.control_no'=>$control_no])
                ->first();
            if (!$rir){
                $rir = $this->rirModel
                    ->select('rir.id')
                    ->join('po', 'po.id=rir.po_id', 'LEFT')
                    ->join('rs', 'rs.id=po.rs_id', 'LEFT')
                    ->join('jo', 'jo.id=rs.jo_id', 'LEFT')
                    ->where(['jo.project_id'=>$project, 'rir.control_no'=>$control_no])
                    ->first();
            }
            $this->rirModel
                ->set(['editable'=>$editable])
                ->where(['id'=>$rir['id']])
                ->update();
            
        }else if($form == "WRS"){
            $r = $this->wrsModel
                ->where(['wrs_no'=>$control_no, 'origin_project_id'=>$project])
                ->set(['editable' => $editable])
                ->update();
        }

                
        return $this->response->setJSON(['status' => 'success','msg'=>'User updated successfully']);
    }

    public function delete($id)
    {
        $userModel = new UserModel();
        $userModel->delete($id);

        return redirect()->to('/users')->with('success', 'User deleted successfully');
    }

    public function search()
    {
        return redirect()->to(base_url('/users?search=' . $this->request->getVar('search')));
    }


    // public function getUsers()
    // {
    //     $search = $this->request->getVar('search');
    //     $userModel = new userModel();

    //     if ($search) {
    //         $data = $userModel
    //         ->where('status','active')
    //         ->like('username', $search)
    //         ->orlike('fullname', $search)            
    //         ->orderBy('fullname', 'ASC')
    //         ->findAll();
    //     } else {
    //         $data = $userModel
    //         ->where('status','active')
    //         ->orderBy('fullname', 'ASC')
    //         ->findAll();
    //     }

    //     foreach ($data as $key => $value) {
    //         $data[$key]['formatted_name'] = formatEmployeeName($value);
    //     }

    //     // Return JSON
    //     return $this->response->setJSON($data);
    // }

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
        $userModel = new userModel();

        if ($search) {
            $data = $this->userModel
            ->select('id, fullname as text')            
            ->like('status', 'active')
            ->like('role_id', '5')            
            ->orderBy('text', 'ASC')
            ->findAll();
        } else {
            $data = $this->userModel
            ->select('id, fullname as text')            
            ->like('status', 'active')
            ->like('role_id', '5')      
            ->orderBy('text', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON(['results'=>$data]);
    }
}
