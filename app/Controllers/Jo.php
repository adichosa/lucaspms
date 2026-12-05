<?php
namespace App\Controllers;
use App\Models\projectModel;
use App\Models\clientModel;
use App\Models\itemModel;
use App\Models\categoryModel;
use App\Models\UnitModel;
use App\Models\UserModel;
use App\Models\projectmaterialModel;
use App\Models\stockcardModel;
use App\Models\stockcarddetailModel;
use App\Models\joModel;
use App\Models\jodetailModel;
use App\Models\equipmentModel;
use App\Models\equipmentoperatorModel;
use CodeIgniter\Controller; 
use Config\Database;

class Jo extends Controller
{   
    protected $projectModel;   
    protected $clientModel;   
    protected $itemModel;   
    protected $categoryModel;  
    protected $unitModel;  
    protected $userModel;   
    protected $projectmaterialModel;
    protected $stockcardModel;
    protected $stockcarddetailModel;
    protected $joModel;  
    protected $equipmentModel;  
    protected $equipmentoperatorModel; 
    protected $jodetailModel; 
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->projectModel = new projectModel();
        $this->clientModel = new clientModel();        
        $this->itemModel = new itemModel();        
        $this->categoryModel = new categoryModel();  
        $this->unitModel = new UnitModel();  
        $this->userModel = new UserModel();       
        $this->projectmaterialModel = new projectmaterialModel();
        $this->stockcardModel = new stockcardModel();
        $this->stockcarddetailModel = new stockcarddetailModel();
        $this->joModel = new joModel();
        $this->jodetailModel = new jodetailModel();
        $this->equipmentModel = new equipmentModel();
        $this->equipmentoperatorModel = new equipmentoperatorModel();
    }

    public function search()
    {
        $status = '';

        //status is array. used implode to transform into a delimited string 
        if (!empty($this->request->getVar('status')))
            $status = implode(",",$this->request->getVar('status'));
        
        return redirect()->to(base_url('/jo?search=' . $this->request->getVar('search') . 
            "&status=". $status));
    }   

    // public function index()
    // {
    //     $data['title'] = 'JO List';       

    //     // Load Jo Model
    //     $model = new JoModel();

    //     // Default search term is empty
    //     $searchTerm = $this->request->getGet('search') ?? '';
    //     $status = $this->request->getGet('status') ?? '';
    //     $data['status'] = explode(',',$status);

    //     // Paginate results, passing search term as filter
    //     // $data['jo'] = $model->search($searchTerm, $status);


    //     $tenantId = (int) session()->get('is_super_admin') === 1
    //         ? (int) session()->get('active_tenant_id')
    //         : (int) session()->get('tenant_id');

    //     $data['jo'] = $this->joModel->search($searchTerm, $status, $tenantId);

    //     foreach ($data['jo'] as $key => $value) {
    //         $data['jo'][$key]['project'] = $this->projectModel->find($value['project_id']);
    //         $data['jo'][$key]['equipment'] = $this->equipmentModel->find($value['equipment_id']);


    //         $data['jo'][$key]['color'] = ($value['status']=='cancelled') ? 'red' : '';
    //     }

    //     // dd($data);
        
    //     // Pass pager
    //     $data['pager'] = $model->pager;
    //     $data['page_name'] = 'JO';
    //     $data['search'] = $searchTerm;
    //     $page = $this->request->getGet('page') ?? 1;
    //     $data['page'] = $page;
        

    //     // dd($data);

    //     // Return the view with the data
    //     return view('jo/index', $data);
    // }


    public function index()
    {
        $data['title'] = 'Job Order List';

        $searchTerm = $this->request->getGet('search') ?? '';
        $status = $this->request->getGet('status') ?? '';

        $data['status'] = explode(',', $status);

        // Resolve active tenant
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Fetch tenant-scoped JO records
        $data['jo'] = $this->joModel->search(
            $searchTerm,
            $status,
            $tenantId
        );

        // Collect project and equipment IDs
        $projectIds = array_values(array_unique(array_filter(
            array_column($data['jo'], 'project_id')
        )));

        $equipmentIds = array_values(array_unique(array_filter(
            array_column($data['jo'], 'equipment_id')
        )));

        // Fetch projects in one query
        $projects = [];

        if (!empty($projectIds)) {
            $projectRecords = $this->projectModel
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $projectIds)
                ->findAll();

            foreach ($projectRecords as $project) {
                $projects[$project['id']] = $project;
            }
        }

        // Fetch equipment in one query
        $equipments = [];

        if (!empty($equipmentIds)) {
            $equipmentRecords = $this->equipmentModel
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $equipmentIds)
                ->findAll();

            foreach ($equipmentRecords as $equipment) {
                $equipments[$equipment['id']] = $equipment;
            }
        }

        // Attach related records
        foreach ($data['jo'] as $key => $value) {

            $data['jo'][$key]['project'] =
                $projects[$value['project_id']] ?? [];

            $data['jo'][$key]['equipment'] =
                $equipments[$value['equipment_id']] ?? [];

            $data['jo'][$key]['color'] =
                ($value['status'] === 'cancelled') ? 'red' : '';
        }

        // Pagination
        $data['pager'] = $this->joModel->pager;

        $data['page_name'] = 'JO';
        $data['search'] = $searchTerm;

        $data['page'] = $this->request->getGet('page') ?? 1;

        return view('jo/index', $data);
    }

    function getValueByName($array, $name) 
    {
        foreach ($array as $item) {
            if ($item->name === $name) {
                return $item->value;
            }
        }
        return null; // return null if not found
    } 

        
    public function fetch()
    {
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $joId = $this->request->getGet('jo_id');

        if (!$joId) {
            return $this->response->setJSON([]);
        }

        // Verify that the JO belongs to the active tenant
        $jo = $this->joModel
            ->where('tenant_id', $tenantId)
            ->find($joId);

        if (!$jo) {
            return $this->response->setJSON([]);
        }

        // Fetch JO details belonging to this tenant and JO
        $joDetail = $this->jodetailModel
            ->where('tenant_id', $tenantId)
            ->where('jo_id', $joId)
            ->findAll();

        foreach ($joDetail as $key => $value) {

            $item = $this->itemModel
                ->where('tenant_id', $tenantId)
                ->find($value['item_id']);

            if (!$item) {
                $joDetail[$key]['item'] = [];
                continue;
            }

            $item['category'] = $this->categoryModel
                ->where('tenant_id', $tenantId)
                ->find($item['category_id']) ?? [];

            $item['unit'] = $this->unitModel
                ->where('tenant_id', $tenantId)
                ->find($item['unit_id']) ?? [];

            $joDetail[$key]['item'] = $item;
        }

        return $this->response->setJSON($joDetail);
    }


    public function fetchProject()
    {
        $jo_id = $this->request->getGet('jo_id');        
        $jo = $this->joModel->find($jo_id);       
        $project = $this->projectModel->find(@$jo['project_id']);
        $project['equipment'] = $this->equipmentModel->find( $jo['equipment_id']);
        $project['driver'] = $this->equipmentoperatorModel->find( $jo['driver_id']);

        return $this->response->setJSON( $project );
    }  

   
    public function create()
    {
        $data['title'] = 'Add Job Order';
        $data['page_name'] = 'JO';

        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['projects'] = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->orderBy('code', 'ASC')
            ->findAll();

        return view('jo/create', $data);
    }
    
    
    // public function store()
    // {  
    //     $data=  $this->request->getJSON(); 
    //     $jo_no = $this->getValueByName($data, 'jo_no');

    //     $exists = $this->joModel->where(['jo_no'=> $jo_no])->countAllResults() > 0;

    //     if ($exists) {     
            
    //         return $this->response->setJSON(['status' => 'error','msg'=>'JO No. is already in used! Please select a unique one.']);
    //     } else {
    //         $inspected_by = $this->getValueByName($data, 'inspected_by');
    //         $conducted_by = $this->getValueByName($data, 'conducted_by');
    //         $inspected_by2 = $this->getValueByName($data, 'inspected_by2');
    //         $conducted_by2 = $this->getValueByName($data, 'conducted_by2');

    //         if (!$inspected_by || !$conducted_by || !$inspected_by2 || !$conducted_by2)
    //             return $this->response->setJSON(['status' => 'error','msg'=>'Inspected By and Conducted By fields are mandatory!']);

    //         $project_id = $this->getValueByName($data, 'project');            
    //         $date = $this->getValueByName($data, 'date');
    //         $trial_run = serialize([
    //             'conducted_by'      => $this->getValueByName($data, 'conducted_by2'),
    //             'conducted_date'    => $this->getValueByName($data, 'conducted_by2_date'),
    //             'results'           => $this->getValueByName($data, 'results'),
    //             'inspected_by'      => $this->getValueByName($data, 'inspected_by2'),
    //             'inspected_date'    => $this->getValueByName($data, 'inspected_by2_date'),
    //         ]);

    //         $this->joModel->save([
    //             'document_no'               => $this->getValueByName($data, 'document_no'),
    //             'revision_no'               => $this->getValueByName($data, 'revision_no'),
    //             'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),
    //             'date'                      => $date,
    //             'project_id'                => $project_id,
    //             'driver_id'                 => $this->getValueByName($data, 'driver'),
    //             'jo_no'                     => $this->getValueByName($data, 'jo_no'),                
    //             'equipment_id'              => $this->getValueByName($data, 'plate_no'),
    //             'project_engineer_id'       => $this->getValueByName($data, 'project_engineer'),
    //             'problems_encountered'      => $this->getValueByName($data, 'problem'),
    //             'inspected_by'              => $this->getValueByName($data, 'inspected_by'),
    //             'est_days_for_repair'       => $this->getValueByName($data, 'est_days_for_repair'),
    //             'est_days_for_repair_unit'  => $this->getValueByName($data, 'est_days_for_repair_unit'),
    //             'details_of_work_done'      => $this->getValueByName($data, 'details_of_work_done'),
    //             'conducted_by'              => $this->getValueByName($data, 'conducted_by'),
    //             'date_started'              => $this->getValueByName($data, 'date_started'),
    //             'date_completed'            => $this->getValueByName($data, 'date_completed'),
    //             'time_started'              => $this->getValueByName($data, 'time_started'),
    //             'time_completed'            => $this->getValueByName($data, 'time_completed'),
    //             'trial_run'                 => $trial_run,
    //             'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
    //             'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'),  
    //             'created_by'                => (int) session()->get('user_id')
                
    //         ]);

    //         $jo_id = $this->joModel->getInsertID();     
    //         $materials = $this->getValueByName($data, 'materials');
    //         $this->storeMaterials($project_id, $jo_id, $date, '', $materials );

    //         return $this->response->setJSON(['status' => 'success']);
    //     }
    // }    


    public function store()
    {
        $data = $this->request->getJSON();

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid request data.'
            ]);
        }

        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

            log_message('debug', 'JO STORE tenant check: ' . json_encode([
                'user_id'          => session()->get('user_id'),
                'is_super_admin'   => session()->get('is_super_admin'),
                'tenant_id'        => session()->get('tenant_id'),
                'active_tenant_id' => session()->get('active_tenant_id'),
                'resolved_tenant'  => $tenantId,
            ]));

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'No active tenant workspace.'
            ]);
        }

        $joNo = $this->getValueByName($data, 'jo_no');

        // Check duplicate JO number within this tenant only
        $exists = $this->joModel
            ->where('tenant_id', $tenantId)
            ->where('jo_no', $joNo)
            ->countAllResults() > 0;

        if ($exists) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'JO No. is already in used! Please select a unique one.'
            ]);
        }

        $inspectedBy = $this->getValueByName($data, 'inspected_by');
        $conductedBy = $this->getValueByName($data, 'conducted_by');
        $inspectedBy2 = $this->getValueByName($data, 'inspected_by2');
        $conductedBy2 = $this->getValueByName($data, 'conducted_by2');

        if (!$inspectedBy || !$conductedBy || !$inspectedBy2 || !$conductedBy2) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Inspected By and Conducted By fields are mandatory!'
            ]);
        }

        // Validate project, equipment, operator and employee references
        $referenceError = $this->validateJoReferences($data, $tenantId);

        if ($referenceError !== null) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => $referenceError
            ]);
        }

        $projectId = $this->getValueByName($data, 'project');
        $date = $this->getValueByName($data, 'date');

        $trialRun = serialize([
            'conducted_by'   => $conductedBy2,
            'conducted_date' => $this->getValueByName($data, 'conducted_by2_date'),
            'results'        => $this->getValueByName($data, 'results'),
            'inspected_by'   => $inspectedBy2,
            'inspected_date' => $this->getValueByName($data, 'inspected_by2_date'),
        ]);

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $this->joModel->insert([
                'tenant_id'                => $tenantId,
                'document_no'              => $this->getValueByName($data, 'document_no'),
                'revision_no'              => $this->getValueByName($data, 'revision_no'),
                'effectivity_date'         => $this->getValueByName($data, 'effectivity_date'),
                'date'                     => $date,
                'project_id'               => $projectId,
                'driver_id'                => $this->getValueByName($data, 'driver'),
                'jo_no'                    => $joNo,
                'equipment_id'             => $this->getValueByName($data, 'plate_no'),
                'project_engineer_id'      => $this->getValueByName($data, 'project_engineer'),
                'problems_encountered'     => $this->getValueByName($data, 'problem'),
                'inspected_by'             => $inspectedBy,
                'est_days_for_repair'      => $this->getValueByName($data, 'est_days_for_repair'),
                'est_days_for_repair_unit' => $this->getValueByName($data, 'est_days_for_repair_unit'),
                'details_of_work_done'     => $this->getValueByName($data, 'details_of_work_done'),
                'conducted_by'             => $conductedBy,
                'date_started'             => $this->getValueByName($data, 'date_started'),
                'date_completed'           => $this->getValueByName($data, 'date_completed'),
                'time_started'             => $this->getValueByName($data, 'time_started'),
                'time_completed'           => $this->getValueByName($data, 'time_completed'),
                'trial_run'                => $trialRun,
                'cancelled'                => $this->getValueByName($data, 'cancelled') ? 1 : 0,
                'date_cancelled'           => $this->getValueByName($data, 'date_cancelled'),
                'created_by'               => (int) session()->get('user_id'),
            ]);

            $joId = $this->joModel->getInsertID();

            if (!$joId) {
                throw new \RuntimeException('Unable to save JO.');
            }

            $materials = $this->getValueByName($data, 'materials');

            if (!$this->storeMaterials($tenantId, $joId, $materials)) {
                throw new \RuntimeException('Unable to save JO materials. Please check the selected items.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }

            $db->transCommit();

            return $this->response->setJSON(['status' => 'success']);

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'JO store failed: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Unable to save JO and its materials.'
            ]);
        }
    }


    public function update($id)
    {
        $data = $this->request->getJSON();

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid request data.'
            ]);
        }

        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'No active tenant workspace.'
            ]);
        }

        // Verify JO belongs to the active tenant
        $jo = $this->joModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$jo) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'JO not found.'
            ]);
        }

        $joNo = $this->getValueByName($data, 'jo_no');

        // Check duplicate JO number, excluding this JO
        $exists = $this->joModel
            ->where('tenant_id', $tenantId)
            ->where('jo_no', $joNo)
            ->where('id !=', $id)
            ->countAllResults() > 0;

        if ($exists) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'JO No. is already in used! Please select a unique one.'
            ]);
        }

        $inspectedBy = $this->getValueByName($data, 'inspected_by');
        $conductedBy = $this->getValueByName($data, 'conducted_by');
        $inspectedBy2 = $this->getValueByName($data, 'inspected_by2');
        $conductedBy2 = $this->getValueByName($data, 'conducted_by2');

        if (!$inspectedBy || !$conductedBy || !$inspectedBy2 || !$conductedBy2) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Inspected By and Conducted By fields are mandatory!'
            ]);
        }

        $referenceError = $this->validateJoReferences($data, $tenantId);

        if ($referenceError !== null) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => $referenceError
            ]);
        }

        $projectId = $this->getValueByName($data, 'project');
        $date = $this->getValueByName($data, 'date');

        $trialRun = serialize([
            'conducted_by'   => $conductedBy2,
            'conducted_date' => $this->getValueByName($data, 'conducted_by2_date'),
            'results'        => $this->getValueByName($data, 'results'),
            'inspected_by'   => $inspectedBy2,
            'inspected_date' => $this->getValueByName($data, 'inspected_by2_date'),
        ]);

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $updated = $this->joModel
                ->where('tenant_id', $tenantId)
                ->update($id, [
                    'document_no'              => $this->getValueByName($data, 'document_no'),
                    'revision_no'              => $this->getValueByName($data, 'revision_no'),
                    'effectivity_date'         => $this->getValueByName($data, 'effectivity_date'),
                    'date'                     => $date,
                    'project_id'               => $projectId,
                    'driver_id'                => $this->getValueByName($data, 'driver'),
                    'jo_no'                    => $joNo,
                    'equipment_id'             => $this->getValueByName($data, 'plate_no'),
                    'project_engineer_id'      => $this->getValueByName($data, 'project_engineer'),
                    'problems_encountered'     => $this->getValueByName($data, 'problem'),
                    'inspected_by'             => $inspectedBy,
                    'est_days_for_repair'      => $this->getValueByName($data, 'est_days_for_repair'),
                    'est_days_for_repair_unit' => $this->getValueByName($data, 'est_days_for_repair_unit'),
                    'details_of_work_done'     => $this->getValueByName($data, 'details_of_work_done'),
                    'conducted_by'             => $conductedBy,
                    'date_started'             => $this->getValueByName($data, 'date_started'),
                    'date_completed'           => $this->getValueByName($data, 'date_completed'),
                    'time_started'             => $this->getValueByName($data, 'time_started'),
                    'time_completed'           => $this->getValueByName($data, 'time_completed'),
                    'trial_run'                => $trialRun,
                    'cancelled'                => $this->getValueByName($data, 'cancelled') ? 1 : 0,
                    'date_cancelled'           => $this->getValueByName($data, 'date_cancelled'),
                    'modified_by'              => (int) session()->get('user_id'),
                    'editable'                 => 0,
                ]);

            if ($updated === false) {
                throw new \RuntimeException('Unable to update JO.');
            }

            $materials = $this->getValueByName($data, 'materials');

            if (!$this->storeMaterials($tenantId, $id, $materials)) {
                throw new \RuntimeException('Unable to update JO materials. Please check the selected items.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }

            $db->transCommit();

            return $this->response->setJSON(['status' => 'success']);

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'JO update failed: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Unable to update JO and its materials.'
            ]);
        }
    }

    
    private function validateJoReferences($data, $tenantId)
    {
        $projectId = $this->getValueByName($data, 'project');
        $equipmentId = $this->getValueByName($data, 'plate_no');
        $driverId = $this->getValueByName($data, 'driver');

        if (!$projectId || !$this->projectModel
            ->where('tenant_id', $tenantId)
            ->find($projectId)) {
            return 'Please select a valid project.';
        }

        if ($equipmentId && !$this->equipmentModel
            ->where('tenant_id', $tenantId)
            ->find($equipmentId)) {
            return 'The selected equipment is invalid.';
        }

        if ($driverId && !$this->equipmentoperatorModel
            ->where('tenant_id', $tenantId)
            ->find($driverId)) {
            return 'The selected driver/operator is invalid.';
        }

        $userIds = [
            $this->getValueByName($data, 'project_engineer'),
            $this->getValueByName($data, 'inspected_by'),
            $this->getValueByName($data, 'conducted_by'),
            $this->getValueByName($data, 'inspected_by2'),
            $this->getValueByName($data, 'conducted_by2'),
        ];

        foreach (array_unique(array_filter($userIds)) as $userId) {
            if (!$this->userModel
                ->where('tenant_id', $tenantId)
                ->find($userId)) {
                return 'One or more selected employees are invalid.';
            }
        }

        return null;
    }



    // public function storeMaterials($project_id, $jo_id, $date, $reference, $rows, $update=false)
    // {        
    //     $toInsert = [];
    //     $toUpdate = [];

    //     if (!empty($rows)){
    //         foreach ($rows as $row) {
    //             $data = [
    //                 'jo_id'         => $jo_id,
    //                 'item_id'       => $row->item_id,                    
    //                 'qty'           => $row->qty,  
    //             ];

    //             if (empty($row->id) || $row->id === '—') {
    //                 $toInsert[] = $data;
    //             } else {
    //                 $data['id'] = $row->id;
    //                 $toUpdate[] = $data;
    //             }

                
    //         }

    //         if (!empty($toInsert)) $this->jodetailModel->insertBatch($toInsert);
    //         if (!empty($toUpdate)) $this->jodetailModel->updateBatch($toUpdate, 'id');
    //     }

    //     return $this->response->setJSON(['status' => 'success']);
    // }


    
    private function storeMaterials($tenantId, $joId, $rows)
    {
        if (empty($rows)) {
            return true;
        }

        $db = \Config\Database::connect();

        $itemIds = [];
        $detailIds = [];

        foreach ($rows as $row) {
            if (
                !isset($row->item_id, $row->qty) ||
                !is_numeric($row->item_id) ||
                !is_numeric($row->qty) ||
                (float) $row->qty <= 0
            ) {
                return false;
            }

            $itemIds[] = (int) $row->item_id;

            if (!empty($row->id) && $row->id !== '—') {
                if (!is_numeric($row->id)) {
                    return false;
                }

                $detailIds[] = (int) $row->id;
            }
        }

        // Validate all selected items belong to this tenant
        $itemIds = array_unique($itemIds);

        $validItems = $this->itemModel
            ->where('tenant_id', $tenantId)
            ->whereIn('id', $itemIds)
            ->findAll();

        if (count($validItems) !== count($itemIds)) {
            return false;
        }

        // Validate existing detail records belong to this JO and tenant
        $detailIds = array_unique($detailIds);

        if (!empty($detailIds)) {
            $validDetails = $this->jodetailModel
                ->where('tenant_id', $tenantId)
                ->where('jo_id', $joId)
                ->whereIn('id', $detailIds)
                ->findAll();

            if (count($validDetails) !== count($detailIds)) {
                return false;
            }
        }

        $toInsert = [];

        foreach ($rows as $row) {
            $detailData = [
                'tenant_id' => $tenantId,
                'jo_id'     => $joId,
                'item_id'   => (int) $row->item_id,
                'qty'       => $row->qty,
            ];

            if (empty($row->id) || $row->id === '—') {
                $toInsert[] = $detailData;
            } else {
                $result = $db->table('jo_detail')
                    ->where('tenant_id', $tenantId)
                    ->where('jo_id', $joId)
                    ->where('id', (int) $row->id)
                    ->update([
                        'item_id' => (int) $row->item_id,
                        'qty'     => $row->qty,
                    ]);

                if ($result === false) {
                    return false;
                }
            }
        }

        if (!empty($toInsert)) {
            if (!$db->table('jo_detail')->insertBatch($toInsert)) {
                return false;
            }
        }

        return true;
    }



    // public function edit($id,$page,$search='')
    // {
    //     $data['title']                      = 'Edit JO Slip';
    //     $data['jo']                         = $this->joModel->find($id);       

    //     $data['jo']['project']              =  $this->projectModel->find( @$data['jo']['project_id']);     
        
    //     $data['jo']['inspected_by']         =  $this->userModel->find( @$data['jo']['inspected_by']);  
    //     $data['jo']['conducted_by']         =  $this->userModel->find( @$data['jo']['conducted_by']); 
    //     $data['jo']['inspected_by']['formatted_name']         =  formatEmployeeName($data['jo']['inspected_by'] );  
    //     $data['jo']['conducted_by']['formatted_name']         =  formatEmployeeName($data['jo']['conducted_by']);  
    //     $data['jo']['driver']               =  $this->equipmentoperatorModel->find( @$data['jo']['driver_id']); 
    //     $data['jo']['project_engineer']     =  $this->userModel->find( @$data['jo']['project_engineer_id']);

    //     // $data['manual']['gasstation']           =  $this->gasstationModel->find( @$data['rs']['gas_station_id']); 
    //     $data['jo']['equipment']            =  $this->equipmentModel->find( @$data['jo']['equipment_id']); 
    //     $data['jo']['equipment_operator']   =  $this->equipmentoperatorModel->find( @$data['jo']['equipment_operator_id']); 

    //     $trial_run                          = unserialize(@$data['jo']['trial_run']);
    //     $data['jo']['trial_run']            = $trial_run;
    //     $data['jo']['trial_run']['inspected_by']            = $this->userModel->find( @$data['jo']['trial_run']['inspected_by']); 
    //     $data['jo']['trial_run']['conducted_by']            = $this->userModel->find( @$data['jo']['trial_run']['conducted_by']); 
    //     $data['jo']['trial_run']['inspected_by']['formatted_name']            = formatEmployeeName($data['jo']['trial_run']['inspected_by']); 
    //     $data['jo']['trial_run']['conducted_by']['formatted_name']            = formatEmployeeName($data['jo']['trial_run']['conducted_by']); 

    //     // dd($data);
    //     $data['page_name']                  = 'JO';
       
    //     $data['page'] = $page;
    //     $data['search'] = $search;

    //     // dd($data);
        
    //     return view('jo/edit', $data);
    // }


    public function edit($id, $page, $search = '')
    {
        $data['title'] = 'Edit Job Order Slip';

        // Resolve active tenant
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Fetch JO and verify ownership
        $jo = $this->joModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$jo) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Fetch project
        $jo['project'] = [];

        if (!empty($jo['project_id'])) {
            $jo['project'] = $this->projectModel
                ->where('tenant_id', $tenantId)
                ->find($jo['project_id']) ?? [];
        }

        // Safely deserialize trial run
        $trialRun = [];

        if (!empty($jo['trial_run'])) {
            $trialRun = unserialize(
                $jo['trial_run'],
                ['allowed_classes' => false]
            );

            if (!is_array($trialRun)) {
                $trialRun = [];
            }
        }

        // Collect all required user IDs
        $userIds = [
            $jo['inspected_by'] ?? null,
            $jo['conducted_by'] ?? null,
            $jo['project_engineer_id'] ?? null,
            $trialRun['inspected_by'] ?? null,
            $trialRun['conducted_by'] ?? null,
        ];

        $userIds = array_values(array_unique(array_filter($userIds)));

        // Fetch users in one query
        $users = [];

        if (!empty($userIds)) {
            $userRecords = $this->userModel
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $userIds)
                ->findAll();

            foreach ($userRecords as $user) {
                $user['formatted_name'] = formatEmployeeName($user);
                $users[$user['id']] = $user;
            }
        }

        // Assign users
        $jo['inspected_by'] = $users[$jo['inspected_by'] ?? 0] ?? [];
        $jo['conducted_by'] = $users[$jo['conducted_by'] ?? 0] ?? [];
        $jo['project_engineer'] = $users[$jo['project_engineer_id'] ?? 0] ?? [];

        // Fetch equipment operator
        $jo['driver'] = [];

        if (!empty($jo['driver_id'])) {
            $jo['driver'] = $this->equipmentoperatorModel
                ->where('tenant_id', $tenantId)
                ->find($jo['driver_id']) ?? [];
        }

        // Fetch equipment
        $jo['equipment'] = [];

        if (!empty($jo['equipment_id'])) {
            $jo['equipment'] = $this->equipmentModel
                ->where('tenant_id', $tenantId)
                ->find($jo['equipment_id']) ?? [];
        }

        // Preserve existing equipment_operator field
        $jo['equipment_operator'] = [];

        if (!empty($jo['equipment_operator_id'])) {
            $jo['equipment_operator'] = $this->equipmentoperatorModel
                ->where('tenant_id', $tenantId)
                ->find($jo['equipment_operator_id']) ?? [];
        }

        // Assign trial run users
        $trialRun['inspected_by'] =
            $users[$trialRun['inspected_by'] ?? 0] ?? [];

        $trialRun['conducted_by'] =
            $users[$trialRun['conducted_by'] ?? 0] ?? [];

        $jo['trial_run'] = $trialRun;

        // Prepare view data
        $data['jo'] = $jo;
        $data['page_name'] = 'JO';
        $data['page'] = $page;
        $data['search'] = $search;

        return view('jo/edit', $data);
    }


   
    public function view($id, $page, $search = '')
    {
        $data['title'] = 'View JO Slip';

        // Resolve active tenant
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Fetch JO and verify tenant ownership
        $jo = $this->joModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$jo) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Project
        $jo['project'] = [];

        if (!empty($jo['project_id'])) {
            $jo['project'] = $this->projectModel
                ->where('tenant_id', $tenantId)
                ->find($jo['project_id']) ?? [];
        }

        // Safely deserialize trial run
        $trialRun = [];

        if (!empty($jo['trial_run'])) {
            $trialRun = unserialize(
                $jo['trial_run'],
                ['allowed_classes' => false]
            );

            if (!is_array($trialRun)) {
                $trialRun = [];
            }
        }

        // Collect employee IDs
        $userIds = [
            $jo['inspected_by'] ?? null,
            $jo['conducted_by'] ?? null,
            $jo['project_engineer_id'] ?? null,
            $trialRun['inspected_by'] ?? null,
            $trialRun['conducted_by'] ?? null,
        ];

        $userIds = array_values(array_unique(array_filter($userIds)));

        // Fetch employees in one query
        $users = [];

        if (!empty($userIds)) {
            $userRecords = $this->userModel
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $userIds)
                ->findAll();

            foreach ($userRecords as $user) {
                $user['formatted_name'] = formatEmployeeName($user);
                $users[$user['id']] = $user;
            }
        }

        // Assign employee records
        $jo['inspected_by'] = $users[$jo['inspected_by'] ?? 0] ?? [];
        $jo['conducted_by'] = $users[$jo['conducted_by'] ?? 0] ?? [];
        $jo['project_engineer'] = $users[$jo['project_engineer_id'] ?? 0] ?? [];

        // Driver
        $jo['driver'] = [];

        if (!empty($jo['driver_id'])) {
            $jo['driver'] = $this->equipmentoperatorModel
                ->where('tenant_id', $tenantId)
                ->find($jo['driver_id']) ?? [];
        }

        // Equipment
        $jo['equipment'] = [];

        if (!empty($jo['equipment_id'])) {
            $jo['equipment'] = $this->equipmentModel
                ->where('tenant_id', $tenantId)
                ->find($jo['equipment_id']) ?? [];
        }

        // Equipment operator
        $jo['equipment_operator'] = [];

        if (!empty($jo['equipment_operator_id'])) {
            $jo['equipment_operator'] = $this->equipmentoperatorModel
                ->where('tenant_id', $tenantId)
                ->find($jo['equipment_operator_id']) ?? [];
        }

        // Trial run employees
        $trialRun['inspected_by'] =
            $users[$trialRun['inspected_by'] ?? 0] ?? [];

        $trialRun['conducted_by'] =
            $users[$trialRun['conducted_by'] ?? 0] ?? [];

        $jo['trial_run'] = $trialRun;

        // View data
        $data['jo'] = $jo;
        $data['page_name'] = 'JO';
        $data['page'] = $page;
        $data['search'] = $search;

        return view('jo/view', $data);
    }


    // public function update($id)
    // {
    //     $data=  $this->request->getJSON(); 
        
    //     $project_id = $this->getValueByName($data, 'project');
    //     // $reference = $this->getValueByName($data, 'reference');
    //     $date = $this->getValueByName($data, 'date');
    //     $trial_run = serialize([
    //         'conducted_by'      => $this->getValueByName($data, 'conducted_by2'),
    //         'conducted_date'    => $this->getValueByName($data, 'conducted_by2_date'),
    //         'results'           => $this->getValueByName($data, 'results'),
    //         'inspected_by'      => $this->getValueByName($data, 'inspected_by2'),
    //         'inspected_date'    => $this->getValueByName($data, 'inspected_by2_date'),
    //     ]);

    //     $res = $this->joModel->update($id, [
            
    //         'document_no'               => $this->getValueByName($data, 'document_no'),
    //             'revision_no'               => $this->getValueByName($data, 'revision_no'),
    //             'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),
    //             'date'                      => $date,
    //             'project_id'                => $project_id,
    //             'driver_id'                 => $this->getValueByName($data, 'driver'),
    //             'jo_no'                     => $this->getValueByName($data, 'jo_no'),                
    //             'equipment_id'              => $this->getValueByName($data, 'plate_no'),
    //             'project_engineer_id'       => $this->getValueByName($data, 'project_engineer'),
    //             'problems_encountered'      => $this->getValueByName($data, 'problem'),
    //             'inspected_by'              => $this->getValueByName($data, 'inspected_by'),
    //             'est_days_for_repair'       => $this->getValueByName($data, 'est_days_for_repair'),
    //             'est_days_for_repair_unit'  => $this->getValueByName($data, 'est_days_for_repair_unit'),
    //             'details_of_work_done'      => $this->getValueByName($data, 'details_of_work_done'),
    //             'conducted_by'              => $this->getValueByName($data, 'conducted_by'),
    //             'date_started'              => $this->getValueByName($data, 'date_started'),
    //             'date_completed'            => $this->getValueByName($data, 'date_completed'),
    //             'time_started'              => $this->getValueByName($data, 'time_started'),
    //             'time_completed'            => $this->getValueByName($data, 'time_completed'),
    //             'trial_run'                 => $trial_run,
    //             'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
    //             'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'), 
    //             'modified_by'                => (int) session()->get('user_id'),
    //             'editable' => 0
    //     ]);

    //     if ($res){            
    //         $materials = $this->getValueByName($data, 'materials');            
    //         $this->storeMaterials($project_id, $id, $date, '', $materials, true );
    //     }
        
    //     return $this->response->setJSON(['status' => 'success']);
    // }

    

    public function fetchItems()
    {
        $model = new ItemModel();
        $data = $model->select('id, name as text')->orderBy('name', 'ASC')->findAll(); // for Select2 format
        return $this->response->setJSON(['results' => $data]);
    }

    
    public function delete($id, $page = '', $search = '')
    {
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->back()->with('error', 'No active tenant workspace.');
        }

        // Verify JO ownership
        $jo = $this->joModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$jo) {
            return redirect()->back()->with('error', 'JO not found.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Delete JO details belonging to this tenant and JO
            $db->table('jo_detail')
                ->where('tenant_id', $tenantId)
                ->where('jo_id', $id)
                ->delete();

            // Delete parent JO
            $this->joModel
                ->where('tenant_id', $tenantId)
                ->delete($id);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('JO deletion failed.');
            }

            $db->transCommit();

            return redirect()->to(
                base_url('/jo/?page=' . $page . '&search=' . $search)
            )->with('success', 'JO deleted successfully');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'JO delete failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Unable to delete JO.');
        }
    }
    
    public function delete_selected()
    {
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'No active tenant workspace.'
            ]);
        }

        $ids = $this->request->getJSON(true);

        if (empty($ids) || !is_array($ids)) {
            return $this->response->setJSON([
                'status' => 'no_selection'
            ]);
        }

        // Validate IDs
        $ids = array_values(array_unique(array_filter(
            $ids,
            fn($id) => is_numeric($id) && (int) $id > 0
        )));

        if (empty($ids)) {
            return $this->response->setJSON([
                'status' => 'no_selection'
            ]);
        }

        // Verify every selected detail belongs to this tenant
        $validDetails = $this->jodetailModel
            ->where('tenant_id', $tenantId)
            ->whereIn('id', $ids)
            ->findAll();

        if (count($validDetails) !== count($ids)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'One or more selected materials are invalid.'
            ]);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $db->table('jo_detail')
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $ids)
                ->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('JO detail deletion failed.');
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success'
            ]);

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'JO delete selected failed: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Unable to delete selected materials.'
            ]);
        }
    }

   
    public function getJO()
    {
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $search = $this->request->getVar('search');

        $joModel = new JoModel();

        $joModel->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $joModel->like('jo_no', $search);
        }

        $data = $joModel
            ->orderBy('jo_no', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }

}
