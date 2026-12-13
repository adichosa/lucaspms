<?php
namespace App\Controllers;
use App\Models\rsModel;
use App\Models\rsdetailModel;
use App\Models\joModel;
use App\Models\poModel;
use App\Models\podetailModel;
use App\Models\projectModel;
use App\Models\clientModel;
use App\Models\contractorModel;
use App\Models\itemModel;
use App\Models\UnitModel;
use App\Models\brandModel;
use App\Models\categoryModel;
use App\Models\UserModel;
use App\Models\gasstationModel;
use App\Models\equipmentModel;
use App\Models\equipmentoperatorModel;
use App\Models\projectmaterialModel;
use CodeIgniter\Controller;
use Config\Database;

class Rs extends Controller
{   
    protected $rsModel;
    protected $rsdetailModel;
    protected $joModel;
    protected $poModel;
    protected $podetailModel;
    protected $projectModel;   
    protected $clientModel;
    protected $contractorModel;
    protected $itemModel;
    protected $unitModel;
    protected $brandModel;
    protected $categoryModel;
    protected $userModel;
    protected $gasstationModel;
    protected $equipmentModel;
    protected $equipmentoperatorModel;
    protected $projectmaterialModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->rsModel = new rsModel();
        $this->rsdetailModel = new rsdetailModel();
        $this->poModel = new poModel();
        $this->joModel = new joModel();
        $this->podetailModel = new podetailModel();
        $this->projectModel = new projectModel();
        $this->clientModel = new clientModel();
        $this->contractorModel = new contractorModel();
        $this->itemModel = new itemModel();
        $this->unitModel = new UnitModel();
        $this->brandModel = new brandModel();
        $this->categoryModel = new categoryModel();
        $this->userModel = new UserModel();
        $this->gasstationModel = new gasstationModel();
        $this->equipmentModel = new equipmentModel();
        $this->equipmentoperatorModel = new equipmentoperatorModel();
        $this->projectmaterialModel = new projectmaterialModel();
    }

    public function search()
    {
        $status = '';

        //status is array. used implode to transform into a delimited string 
        if (!empty($this->request->getVar('status')))
            $status = implode(",",$this->request->getVar('status'));
        
        return redirect()->to(base_url('/rs?search=' . $this->request->getVar('search') . 
            "&project=" . $this->request->getVar('project') . "&status=". $status));
    }    

    // public function index()
    // {
    //     $data['title'] = 'Requisition Slip List';       

    //     // Load Project Model
    //     $model = new RsModel();
        
    //     // $project = $this->request->getGet('project') ?? '';
    //     $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

    //     $tenantId = $isSuperAdmin
    //         ? (int) session()->get('active_tenant_id')
    //         : (int) session()->get('tenant_id');

    //     $project = $this->request->getGet('project') ?? '';

    //     $data['projects'] = $this->projectModel
    //         ->where('tenant_id', $tenantId)
    //         ->orderBy('code', 'ASC')
    //         ->findAll();

    //     $searchTerm = $this->request->getGet('search') ?? '';
    //     $searchTerm = ($searchTerm  == '00000') ? '' : $searchTerm;
    //     $status = $this->request->getGet('status') ?? '';
        
    //     $data['status'] = explode(',',$status);
        
    //     // Paginate results, passing search term as filter
    //     if (!empty($searchTerm) || !empty($project) || !empty($status)){

           
    //         // $data['rs'] = $model->search($project, $searchTerm, $status);
    //         $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

    //         $tenantId = $isSuperAdmin
    //             ? (int) session()->get('active_tenant_id')
    //             : (int) session()->get('tenant_id');

    //         $data['rs'] = $model->search(
    //             $project,
    //             $searchTerm,
    //             $status,
    //             $tenantId
    //         );

    //         // dd($data);
            
    //         if ($data['rs']){
    //             foreach ($data['rs'] as $key => $value) {
    //                 $status=[];
    //                 $data['rs'][$key]['jo'] = $this->joModel->find($value['jo_id']);            

    //                 if (empty($data['rs'][$key]['jo'])){
    //                     $data['rs'][$key]['project'] = $this->projectModel->find($value['project_id']);
    //                 }else{
    //                     $data['rs'][$key]['project'] = $this->projectModel->find(@$data['rs'][$key]['jo']['project_id']);
    //                 }

    //                 $result = $this->rsdetailModel->select('COUNT(DISTINCT rs_detail.item_id) AS total_items,
    //                         COUNT(DISTINCT po_detail.item_id) AS used_items')
    //                         ->join('po', 'po.rs_id = rs_detail.rs_id', 'LEFT')
    //                         ->join('po_detail', 'po_detail.po_id = po.id AND po_detail.item_id = rs_detail.item_id', 'LEFT')
    //                         ->where('po.rs_id', $value['id'])                        
    //                         ->findAll();
                            

                    
                
    //                 $status = strtolower(@$data['rs'][$key]['status']);
    //                 if ($status=="completed") $data['rs'][$key]['color'] = 'green';
    //                 if ($status=="pending") $data['rs'][$key]['color'] = 'orange';
    //                 if ($status=="cancelled") $data['rs'][$key]['color'] = 'red';
    //             }
    //         }
    //     }

        
        
    //     // Pass pager
    //     $data['pager'] = $model->pager;

    //     $page = $this->request->getGet('page') ?? 1;
    //     $data['page'] = $page;
    //     $data['search'] = $searchTerm;
    //     $data['project'] = $project;
        
        
    //     $data['page_name'] = 'RS';

    //     // dd($data);   
        
    //     // Return the view with the data
    //     return view('rs/index', $data);
    // }

    public function index()
    {
        $data['title'] = 'Requisition Slip List';

        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->back()
                ->with('error', 'No active tenant selected.');
        }

        $model = new RsModel();

        // Tenant-specific project dropdown
        $data['projects'] = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->orderBy('code', 'ASC')
            ->findAll();

        // Filters
        $project = $this->request->getGet('project') ?? '';
        $searchTerm = $this->request->getGet('search') ?? '';
        $searchTerm = ($searchTerm == '00000') ? '' : $searchTerm;
        $status = $this->request->getGet('status') ?? '';

        $data['status'] = explode(',', $status);

        // Always execute tenant-aware search, including when no filters are selected
        $data['rs'] = $model->search(
            $project,
            $searchTerm,
            $status,
            $tenantId
        );

        // Process RS records
        if (!empty($data['rs'])) {

            foreach ($data['rs'] as $key => $value) {

                // Get JO only if it belongs to the active tenant
                $data['rs'][$key]['jo'] = null;

                if (!empty($value['jo_id'])) {
                    $data['rs'][$key]['jo'] = $this->joModel
                        ->where('id', $value['jo_id'])
                        ->where('tenant_id', $tenantId)
                        ->first();
                }

                // Determine project ID
                $projectId = !empty($data['rs'][$key]['jo'])
                    ? $data['rs'][$key]['jo']['project_id']
                    : $value['project_id'];

                // Get project only if it belongs to the active tenant
                $data['rs'][$key]['project'] = $this->projectModel
                    ->where('id', $projectId)
                    ->where('tenant_id', $tenantId)
                    ->first();

                // Count RS items and items already used in POs
                $result = $this->rsdetailModel
                    ->select('
                        COUNT(DISTINCT rs_detail.item_id) AS total_items,
                        COUNT(DISTINCT po_detail.item_id) AS used_items
                    ')
                    ->join(
                        'po',
                        'po.rs_id = rs_detail.rs_id AND po.tenant_id = ' . (int) $tenantId,
                        'LEFT'
                    )
                    ->join(
                        'po_detail',
                        'po_detail.po_id = po.id
                        AND po_detail.item_id = rs_detail.item_id
                        AND po_detail.tenant_id = ' . (int) $tenantId,
                        'LEFT'
                    )
                    ->where('rs_detail.rs_id', $value['id'])
                    ->where('rs_detail.tenant_id', $tenantId)
                    ->findAll();

                // Assign status color
                $rsStatus = strtolower($value['status'] ?? '');

                if ($rsStatus == 'completed') {
                    $data['rs'][$key]['color'] = 'green';
                } elseif ($rsStatus == 'pending') {
                    $data['rs'][$key]['color'] = 'orange';
                } elseif ($rsStatus == 'cancelled') {
                    $data['rs'][$key]['color'] = 'red';
                }
            }
        }

        // Pagination and view data
        $data['pager'] = $model->pager;

        $data['page'] = $this->request->getGet('page') ?? 1;
        $data['search'] = $searchTerm;
        $data['project'] = $project;
        $data['page_name'] = 'RS';

        return view('rs/index', $data);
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

    // public function fetch()
    // {
    //     $rs_id = $this->request->getGet('rs_id');        
    //     $rs_detail = $this->rsdetailModel->search('rs_id',$rs_id);    
    //     $pos = $this->poModel->where(['rs_id'=>$rs_id])->findAll();   

        

    //     foreach ($rs_detail as $key => $value) {
    //         $rs_detail[$key]['item'] = $this->itemModel->find($value['item_id']);

    //         $rs_detail[$key]['item']['category'] = $this->categoryModel->find($rs_detail[$key]['item']['category_id']);
            
    //         if ($rs_detail[$key]['unit_id']){
    //             $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['unit_id']);
    //         }else{
    //             $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['item']['unit_id']);
    //         }
            


    //         $rs_detail[$key]['item']['brand'] = $this->brandModel->find($rs_detail[$key]['item']['brand_id']);
           
    //         $rs_detail[$key]['rs'] = $this->rsModel->find($value['rs_id']);
            
    //         foreach ($pos as $key2 => $po) {
                
    //             $res = $this->podetailModel->where(['po_id'=>$po['id'], 'item_id'=>$value['item_id']])->findAll();
    //             if (!empty($res)){
    //                 $rs_detail[$key]['po_no'][] = $po['po_no'];
    //             }
    //         }
    //     }

       
       
    //     return $this->response->setJSON( $rs_detail );
    // }

    public function fetch()
    {
        $rsId = (int) $this->request->getGet('rs_id');

        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0 || $rsId <= 0) {
            return $this->response->setJSON([]);
        }

        // Verify RS belongs to active tenant
        $rs = $this->rsModel
            ->where('id', $rsId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$rs) {
            return $this->response->setJSON([]);
        }

        // Fetch only details belonging to this RS and tenant
        $rs_detail = $this->rsdetailModel
            ->where('rs_id', $rsId)
            ->where('tenant_id', $tenantId)
            ->findAll();

        // Fetch related POs belonging to the same tenant
        $pos = $this->poModel
            ->where('rs_id', $rsId)
            ->where('tenant_id', $tenantId)
            ->findAll();

        foreach ($rs_detail as $key => $value) {

            // Fetch item within tenant
            $item = $this->itemModel
                ->where('id', $value['item_id'])
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$item) {
                $rs_detail[$key]['item'] = null;
                $rs_detail[$key]['rs'] = $rs;
                continue;
            }

            // Category
            $item['category'] = $this->categoryModel
                ->where('id', $item['category_id'])
                ->where('tenant_id', $tenantId)
                ->first();

            // Unit: use RS detail unit first, otherwise item's default unit
            $unitId = !empty($value['unit_id'])
                ? $value['unit_id']
                : $item['unit_id'];

            $item['unit'] = $this->unitModel
                ->where('id', $unitId)
                ->where('tenant_id', $tenantId)
                ->first();

            // Brand
            $item['brand'] = $this->brandModel
                ->where('id', $item['brand_id'])
                ->where('tenant_id', $tenantId)
                ->first();

            $rs_detail[$key]['item'] = $item;

            // Attach parent RS
            $rs_detail[$key]['rs'] = $rs;

            // Find related PO numbers
            foreach ($pos as $po) {

                $res = $this->podetailModel
                    ->where('po_id', $po['id'])
                    ->where('item_id', $value['item_id'])
                    ->where('tenant_id', $tenantId)
                    ->findAll();

                if (!empty($res)) {
                    $rs_detail[$key]['po_no'][] = $po['po_no'];
                }
            }
        }

        return $this->response->setJSON($rs_detail);
    }

    // public function fetchProject()
    // {
    //     $rs_id = $this->request->getGet('rs_id');        
    //     $rs = $this->rsModel->find($rs_id);    
         

    //     if (!empty($rs['project_id']) && $rs['project_id']!=0){
    //         $project = $this->projectModel->find(@$rs['project_id']);
    //     }else{
    //         $jo = $this->joModel->find($rs['jo_id']);
    //         $project = $this->projectModel->find(@$jo['project_id']);
    //     }

        
    //     if (empty($project)){
    //         $jo = $this->joModel->find($rs['jo_id']);
    //         $project = $this->projectModel->find($jo['project_id']);
    //     }

    //     return $this->response->setJSON( $project );
    // }  

    public function fetchProject()
    {
        $rsId = (int) $this->request->getGet('rs_id');

        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0 || $rsId <= 0) {
            return $this->response->setJSON(null);
        }

        // Verify RS belongs to active tenant
        $rs = $this->rsModel
            ->where('id', $rsId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$rs) {
            return $this->response->setJSON(null);
        }

        $project = null;

        // Try direct project association
        if (!empty($rs['project_id']) && (int) $rs['project_id'] !== 0) {

            $project = $this->projectModel
                ->where('id', $rs['project_id'])
                ->where('tenant_id', $tenantId)
                ->first();
        }

        // If no direct project, resolve through JO
        if (empty($project) && !empty($rs['jo_id'])) {

            $jo = $this->joModel
                ->where('id', $rs['jo_id'])
                ->where('tenant_id', $tenantId)
                ->first();

            if ($jo && !empty($jo['project_id'])) {

                $project = $this->projectModel
                    ->where('id', $jo['project_id'])
                    ->where('tenant_id', $tenantId)
                    ->first();
            }
        }

        return $this->response->setJSON($project);
    }

    public function create()
    {
        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->back()
                ->with('error', 'No active tenant selected.');
        }

        $data['title'] = 'Add RS';
        $data['page_name'] = 'RS';

        // $data['clients'] = $this->rsModel
        //     ->where('tenant_id', $tenantId)
        //     ->findAll();

        return view('rs/create', $data);
    } 
        
     

    public function store()
    {
        $data = $this->request->getJSON();

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Invalid request data.'
            ]);
        }

        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'No active tenant selected.'
            ]);
        }

        $rs_no = $this->getValueByName($data, 'rs_no');
        $project_id = (int) $this->getValueByName($data, 'project');
        $jo_id = (int) $this->getValueByName($data, 'jo_no');
        $jo = null;

        // Validate project ownership
        $project = $this->projectModel
            ->where('id', $project_id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$project) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Invalid project selected.'
            ]);
        }

        // Validate JO ownership if provided
        if ($jo_id > 0) {

            $jo = $this->joModel
                ->where('id', $jo_id)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$jo) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Invalid Job Order selected.'
                ]);
            }
        }

        // The equipment selector is disabled when an RS is linked to a JO,
        // so browsers omit truck_no from serializeArray(). Use the JO's equipment.
        $equipmentId = (int) $this->getValueByName($data, 'truck_no');
        if ($equipmentId <= 0 && $jo) {
            $equipmentId = (int) ($jo['equipment_id'] ?? 0);
        }
        if ($equipmentId > 0) {
            $equipment = $this->equipmentModel
                ->where('id', $equipmentId)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$equipment) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Invalid equipment selected.'
                ]);
            }
        }

        // Check duplicate RS number within tenant and project
        $exists = $this->rsModel
            ->where('tenant_id', $tenantId)
            ->where('project_id', $project_id)
            ->where('rs_no', $rs_no)
            ->countAllResults() > 0;

        if ($exists) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'RS No. is already in-used under this project.'
            ]);
        }

        // Required fields
        $requested_by = $this->getValueByName($data, 'requested_by');
        $prepared_by = $this->getValueByName($data, 'prepared_by');
        $approved_by = $this->getValueByName($data, 'approved_by');

        if (!$requested_by || !$prepared_by || !$approved_by) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Requested By, Prepared By and Approved By fields are mandatory!'
            ]);
        }

        // Save RS
        $saved = $this->rsModel->save([
            'tenant_id'                 => $tenantId,
            'document_no'               => $this->getValueByName($data, 'document_no'),
            'revision_no'               => $this->getValueByName($data, 'revision_no'),
            'rs_no'                     => $rs_no,
            'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),
            'date_requested'            => $this->getValueByName($data, 'date_requested'),
            'date_needed'               => $this->getValueByName($data, 'date_needed'),
            'project_id'                => $project_id,
            'jo_id'                     => $jo_id,
            'category_ids'              => $this->getValueByName($data, 'category_ids'),
            'purpose'                   => $this->getValueByName($data, 'purpose'),
            'requested_by'              => (int) $requested_by,
            'prepared_by'               => (int) $prepared_by,
            'approved_by'               => (int) $approved_by,
            'created_by'                => (int) session()->get('user_id'),
            'equipment_id'              => $equipmentId,
            'equipment_operator_id'     => (int) $this->getValueByName($data, 'equipment_operator'),
            'cancelled'                 => $this->getValueByName($data, 'cancelled') ? 1 : 0,
            'date_cancelled'            => $this->getValueByName($data, 'date_cancelled')
        ]);

        if (!$saved) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Unable to save RS.'
            ]);
        }

        $rs_id = $this->rsModel->getInsertID();

        // $this->storeMaterials(
        //     $rs_id,
        //     $this->getValueByName($data, 'materials')
        // );

        $materialsSaved = $this->storeMaterials(
            $rs_id,
            $this->getValueByName($data, 'materials')
        );

        if (!$materialsSaved) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Unable to save RS materials. Please verify the selected items and units.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success'
        ]);
    }

    // public function storeMaterials($rs_id, $rows)
    // {   
    //     $toInsert = [];
    //     $toUpdate = [];

    //     if (!empty($rows)){
    //         foreach ($rows as $row) {
    //             $data = [
    //                 'rs_id'         => $rs_id,
    //                 'item_id'       => $row->item_id,
    //                 'unit_id'       => @$row->unit_id,
    //                 'qty'           => $row->qty,                    
    //                 'remarks'       => $row->remarks,
                  
    //             ];

    //             if (empty($row->id) || $row->id === '—') {
    //                 $toInsert[] = $data;
    //             } else {
    //                 $data['id'] = $row->id;
    //                 $toUpdate[] = $data;
    //             }
    //         }

    //         if (!empty($toInsert)) $this->rsdetailModel->insertBatch($toInsert);
    //         if (!empty($toUpdate)) $this->rsdetailModel->updateBatch($toUpdate, 'id');
    //     }

    //     return $this->response->setJSON(['status' => 'success']);
    // }

    public function storeMaterials($rs_id, $rows)
    {
        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0 || (int) $rs_id <= 0) {
            return false;
        }

        // Verify parent RS ownership
        $rs = $this->rsModel
            ->where('id', $rs_id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$rs) {
            return false;
        }

        if (empty($rows)) {
            return true;
        }

        $toInsert = [];
        $toUpdate = [];

        // Validate every row before writing anything
        foreach ($rows as $row) {

            $itemId = (int) ($row->item_id ?? 0);
            $unitId = (int) ($row->unit_id ?? 0);
            $detailId = $row->id ?? null;

            // Validate item
            $item = $this->itemModel
                ->where('id', $itemId)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$item) {
                return false;
            }

            // Validate unit if supplied
            if ($unitId > 0) {

                $unit = $this->unitModel
                    ->where('id', $unitId)
                    ->where('tenant_id', $tenantId)
                    ->first();

                if (!$unit) {
                    return false;
                }
            }

            $data = [
                'tenant_id' => $tenantId,
                'rs_id'     => $rs_id,
                'item_id'   => $itemId,
                'unit_id'   => $unitId ?: null,
                'qty'       => $row->qty ?? 0,
                'remarks'   => $row->remarks ?? null
            ];

            // New detail
            if (empty($detailId) || $detailId === '—') {

                $toInsert[] = $data;

            } else {

                // Existing detail must belong to this RS and tenant
                $detail = $this->rsdetailModel
                    ->where('id', $detailId)
                    ->where('rs_id', $rs_id)
                    ->where('tenant_id', $tenantId)
                    ->first();

                if (!$detail) {
                    return false;
                }

                $data['id'] = (int) $detailId;
                $toUpdate[] = $data;
            }
        }

        // Save only after all rows pass validation
        $db = Database::connect();
        $db->transBegin();

        try {

            if (!empty($toInsert)) {
                $this->rsdetailModel->insertBatch($toInsert);
            }

            if (!empty($toUpdate)) {
                $this->rsdetailModel->updateBatch($toUpdate, 'id');
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return false;
            }

            $db->transCommit();

            return true;

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message('error', 'RS material save failed: ' . $e->getMessage());

            return false;
        }
    }

    // public function edit($id,$page,$search='',$project='')
    // {
    //     $data['title']                      = 'Edit Requisition Slip';
    //     $data['rs']                         = $this->rsModel->find($id);       


    //     $data['rs']['jo']                   = $this->joModel->find($data['rs']['jo_id']);
    //     if (!empty($data['rs']['project_id']) && $data['rs']['project_id']!=0){
            
    //         $data['rs']['project']          = $this->projectModel->find( @$data['rs']['project_id']);    
    //     }else{
            
    //         $data['rs']['project']          = $this->projectModel->find( @$data['rs']['jo']['project_id']);    
    //     }

        
        
    //     $data['rs']['requested_by']         =  $this->userModel->find( @$data['rs']['requested_by']);  
    //     if ($data['rs']['requested_by']) $data['rs']['requested_by']['formatted_name']         =  formatEmployeeName($data['rs']['requested_by']);
    //     $data['rs']['prepared_by']          =  $this->userModel->find( @$data['rs']['prepared_by']);  
    //     if ($data['rs']['prepared_by']) $data['rs']['prepared_by']['formatted_name']          = formatEmployeeName($data['rs']['prepared_by']);
    //     $data['rs']['approved_by']          =  $this->userModel->find( @$data['rs']['approved_by']); 
    //     if ($data['rs']['approved_by']) $data['rs']['approved_by']['formatted_name']          = formatEmployeeName($data['rs']['approved_by']);

    //     // $data['rs']['gasstation']           =  $this->gasstationModel->find( @$data['rs']['gas_station_id']); 
    //     $data['rs']['equipment']            =  $this->equipmentModel->find( @$data['rs']['equipment_id']); 
    //     $data['rs']['equipment_operator']   =  $this->equipmentoperatorModel->find( @$data['rs']['equipment_operator_id']); 

        

    //     $data['page_name']                  = 'RS';
    //     $data['page'] = $page;
    //     $data['search'] = $search;
    //     $data['project'] = $project;

    //     // dd($data);
        
    //     return view('rs/edit', $data);
    // }

    public function edit($id, $page, $search = '', $project = '')
    {
        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Verify RS belongs to active tenant
        $rs = $this->rsModel
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$rs) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['title'] = 'Edit Requisition Slip';
        $data['rs'] = $rs;

        // Fetch JO within tenant
        $data['rs']['jo'] = null;

        if (!empty($rs['jo_id'])) {
            $data['rs']['jo'] = $this->joModel
                ->where('id', $rs['jo_id'])
                ->where('tenant_id', $tenantId)
                ->first();
        }

        // Fetch associated project within tenant
        $data['rs']['project'] = null;

        if (!empty($rs['project_id']) && (int) $rs['project_id'] !== 0) {

            $data['rs']['project'] = $this->projectModel
                ->where('id', $rs['project_id'])
                ->where('tenant_id', $tenantId)
                ->first();

        } elseif (!empty($data['rs']['jo']['project_id'])) {

            $data['rs']['project'] = $this->projectModel
                ->where('id', $data['rs']['jo']['project_id'])
                ->where('tenant_id', $tenantId)
                ->first();
        }



        // // Resolve employee dropdowns using active tenant
        // $employees = $this->userModel
        //     ->where('tenant_id', $tenantId)
        //     ->where('status', 1)
        //     ->orderBy('fullname', 'ASC')
        //     ->findAll();

        // Requested by
        $data['rs']['requested_by'] = $this->userModel
            ->where('id', $rs['requested_by'])
            ->where('tenant_id', $tenantId)
            ->first();

        if ($data['rs']['requested_by']) {
            $data['rs']['requested_by']['formatted_name'] =
                formatEmployeeName($data['rs']['requested_by']);
        }

        // Prepared by
        $data['rs']['prepared_by'] = $this->userModel
            ->where('id', $rs['prepared_by'])
            ->where('tenant_id', $tenantId)
            ->first();

        if ($data['rs']['prepared_by']) {
            $data['rs']['prepared_by']['formatted_name'] =
                formatEmployeeName($data['rs']['prepared_by']);
        }

        // Approved by
        $data['rs']['approved_by'] = $this->userModel
            ->where('id', $rs['approved_by'])
            ->where('tenant_id', $tenantId)
            ->first();

        if ($data['rs']['approved_by']) {
            $data['rs']['approved_by']['formatted_name'] =
                formatEmployeeName($data['rs']['approved_by']);
        }

        

        

        // Equipment
        // $data['rs']['equipment'] = null;

        // if (!empty($rs['equipment_id'])) {
        //     $data['rs']['equipment'] = $this->equipmentModel
        //         ->where('id', $rs['equipment_id'])
        //         ->where('tenant_id', $tenantId)
        //         ->first();
        // }

        // // Equipment operator
        // $data['rs']['equipment_operator'] = null;

        // if (!empty($rs['equipment_operator_id'])) {
        //     $data['rs']['equipment_operator'] = $this->equipmentoperatorModel
        //         ->where('id', $rs['equipment_operator_id'])
        //         ->where('tenant_id', $tenantId)
        //         ->first();
        // }


        // Determine equipment ID: RS first, then associated JO
        $equipmentId = !empty($rs['equipment_id'])
            ? (int) $rs['equipment_id']
            : (int) ($data['rs']['jo']['equipment_id'] ?? 0);

        // Equipment
        $data['rs']['equipment'] = null;

        if ($equipmentId > 0) {
            $data['rs']['equipment'] = $this->equipmentModel
                ->where('id', $equipmentId)
                ->where('tenant_id', $tenantId)
                ->first();
        }

        // Determine operator ID: RS first, then JO driver_id
        $operatorId = !empty($rs['equipment_operator_id'])
            ? (int) $rs['equipment_operator_id']
            : (int) ($data['rs']['jo']['driver_id'] ?? 0);

        // Equipment operator
        $data['rs']['equipment_operator'] = null;

        if ($operatorId > 0) {
            $data['rs']['equipment_operator'] = $this->equipmentoperatorModel
                ->where('id', $operatorId)
                ->where('tenant_id', $tenantId)
                ->first();
        }


        // Preserve existing view variables
        $data['page_name'] = 'RS';
        $data['page'] = $page;
        $data['search'] = $search;
        $data['project'] = $project;

        return view('rs/edit', $data);
    }   

    public function view($id, $page, $search = '', $project = '')
    {
        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Verify RS ownership
        $rs = $this->rsModel
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$rs) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['title'] = 'View Requisition Slip';
        $data['rs'] = $rs;

        // Fetch project directly, or through JO if necessary
        $data['rs']['project'] = null;
        $data['rs']['jo'] = null;

        if (!empty($rs['project_id']) && (int) $rs['project_id'] !== 0) {

            $data['rs']['project'] = $this->projectModel
                ->where('id', $rs['project_id'])
                ->where('tenant_id', $tenantId)
                ->first();
        }

        if (!empty($rs['jo_id'])) {

            $data['rs']['jo'] = $this->joModel
                ->where('id', $rs['jo_id'])
                ->where('tenant_id', $tenantId)
                ->first();

            if (
                empty($data['rs']['project']) &&
                !empty($data['rs']['jo']['project_id'])
            ) {
                $data['rs']['project'] = $this->projectModel
                    ->where('id', $data['rs']['jo']['project_id'])
                    ->where('tenant_id', $tenantId)
                    ->first();
            }
        }

        // Requested by
        $data['rs']['requested_by'] = $this->userModel
            ->where('id', $rs['requested_by'])
            ->where('tenant_id', $tenantId)
            ->first();

        if ($data['rs']['requested_by']) {
            $data['rs']['requested_by']['formatted_name'] =
                formatEmployeeName($data['rs']['requested_by']);
        }

        // Prepared by
        $data['rs']['prepared_by'] = $this->userModel
            ->where('id', $rs['prepared_by'])
            ->where('tenant_id', $tenantId)
            ->first();

        if ($data['rs']['prepared_by']) {
            $data['rs']['prepared_by']['formatted_name'] =
                formatEmployeeName($data['rs']['prepared_by']);
        }

        // Approved by
        $data['rs']['approved_by'] = $this->userModel
            ->where('id', $rs['approved_by'])
            ->where('tenant_id', $tenantId)
            ->first();

        if ($data['rs']['approved_by']) {
            $data['rs']['approved_by']['formatted_name'] =
                formatEmployeeName($data['rs']['approved_by']);
        }

        // // Equipment
        // $data['rs']['equipment'] = null;

        // if (!empty($rs['equipment_id'])) {
        //     $data['rs']['equipment'] = $this->equipmentModel
        //         ->where('id', $rs['equipment_id'])
        //         ->where('tenant_id', $tenantId)
        //         ->first();
        // }

        // // Equipment operator
        // $data['rs']['equipment_operator'] = null;

        // if (!empty($rs['equipment_operator_id'])) {
        //     $data['rs']['equipment_operator'] = $this->equipmentoperatorModel
        //         ->where('id', $rs['equipment_operator_id'])
        //         ->where('tenant_id', $tenantId)
        //         ->first();
        // }


        // Determine equipment ID: RS first, then associated JO
        $equipmentId = !empty($rs['equipment_id'])
            ? (int) $rs['equipment_id']
            : (int) ($data['rs']['jo']['equipment_id'] ?? 0);

        // Equipment
        $data['rs']['equipment'] = null;

        if ($equipmentId > 0) {
            $data['rs']['equipment'] = $this->equipmentModel
                ->where('id', $equipmentId)
                ->where('tenant_id', $tenantId)
                ->first();
        }

        // Determine operator ID: RS first, then JO driver_id
        $operatorId = !empty($rs['equipment_operator_id'])
            ? (int) $rs['equipment_operator_id']
            : (int) ($data['rs']['jo']['driver_id'] ?? 0);

        // Equipment operator
        $data['rs']['equipment_operator'] = null;

        if ($operatorId > 0) {
            $data['rs']['equipment_operator'] = $this->equipmentoperatorModel
                ->where('id', $operatorId)
                ->where('tenant_id', $tenantId)
                ->first();
        }


        // Preserve existing view variables
        $data['page_name'] = 'RS';
        $data['page'] = $page;
        $data['search'] = $search;
        $data['project'] = $project;

        return view('rs/view', $data);
    }

    // public function update($id)
    // {
    //     $data=  $this->request->getJSON(); 
    //     $res = $this->rsModel->update($id, [
    //         'document_no'               => $this->getValueByName($data, 'document_no'),  
    //         'revision_no'               => $this->getValueByName($data, 'revision_no'),     
    //         'rs_no'                     => $this->getValueByName($data, 'rs_no'),       
    //         'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
    //         'date_requested'            => $this->getValueByName($data, 'date_requested'),
    //         'date_needed'               => $this->getValueByName($data, 'date_needed'),
    //         'project_id'                => $this->getValueByName($data, 'project'),
    //         'purpose'                   => $this->getValueByName($data, 'purpose'),
    //         'requested_by'              => $this->getValueByName($data, 'requested_by'),
    //         'prepared_by'               => $this->getValueByName($data, 'prepared_by'),
    //         'approved_by'               => $this->getValueByName($data, 'approved_by'),
    //         'gas_station_id'            => $this->getValueByName($data, 'gas_station'),
    //         'equipment_id'              => $this->getValueByName($data, 'truck_no'),
    //         'equipment_operator_id'     => $this->getValueByName($data, 'equipment_operator'),
    //         'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
    //         'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'), 
    //         'editable'                  => 0,
    //         'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
    //         'date_cancelled'            => $this->getValueByName($data, 'date_cancelled')
          
    //     ]);

    //     if ($res){            
    //         $this->storeMaterials( $id, $this->getValueByName($data, 'materials') );
    //     }
        
    //     return $this->response->setJSON(['status' => 'success']);
    // }

    public function update($id)
    {
        $data = $this->request->getJSON();

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Invalid request data.'
            ]);
        }

        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'No active tenant selected.'
            ]);
        }

        // Verify RS ownership
        $rs = $this->rsModel
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$rs) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Requisition Slip not found.'
            ]);
        }

        $projectId = (int) $this->getValueByName($data, 'project');
        $rsNo = $this->getValueByName($data, 'rs_no');

        // Validate project ownership
        $project = $this->projectModel
            ->where('id', $projectId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$project) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Invalid project selected.'
            ]);
        }

        // Check duplicate RS number within tenant/project
        $exists = $this->rsModel
            ->where('tenant_id', $tenantId)
            ->where('project_id', $projectId)
            ->where('rs_no', $rsNo)
            ->where('id !=', $id)
            ->countAllResults() > 0;

        if ($exists) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'RS No. is already in-used under this project.'
            ]);
        }

        // Validate employee ownership
        $employeeIds = [
            (int) $this->getValueByName($data, 'requested_by'),
            (int) $this->getValueByName($data, 'prepared_by'),
            (int) $this->getValueByName($data, 'approved_by')
        ];

        foreach ($employeeIds as $employeeId) {

            $employee = $this->userModel
                ->where('id', $employeeId)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$employee) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Invalid employee selected.'
                ]);
            }
        }

        // Validate equipment if selected
        $postedEquipmentId = $this->getValueByName($data, 'truck_no');
        $equipmentId = (int) $postedEquipmentId;

        // Disabled controls are omitted from serializeArray(); preserve the
        // current RS equipment or derive it from its linked JO when omitted.
        if ($postedEquipmentId === null) {
            $equipmentId = (int) ($rs['equipment_id'] ?? 0);
            if ($equipmentId <= 0 && !empty($rs['jo_id'])) {
                $linkedJo = $this->joModel
                    ->where('id', (int) $rs['jo_id'])
                    ->where('tenant_id', $tenantId)
                    ->first();
                $equipmentId = (int) ($linkedJo['equipment_id'] ?? 0);
            }
        }

        if ($equipmentId > 0) {

            $equipment = $this->equipmentModel
                ->where('id', $equipmentId)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$equipment) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Invalid equipment selected.'
                ]);
            }
        }

        // Validate equipment operator if selected
        $operatorId = (int) $this->getValueByName($data, 'equipment_operator');

        if ($operatorId > 0) {

            $operator = $this->equipmentoperatorModel
                ->where('id', $operatorId)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$operator) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Invalid equipment operator selected.'
                ]);
            }
        }

        // Validate gas station if selected
        $gasStationId = (int) $this->getValueByName($data, 'gas_station');

        if ($gasStationId > 0) {

            $gasStation = $this->gasstationModel
                ->where('id', $gasStationId)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$gasStation) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Invalid gas station selected.'
                ]);
            }
        }

        // Start transaction
        $db = Database::connect();
        $db->transBegin();

        try {

            $res = $this->rsModel->update($id, [
                'document_no'           => $this->getValueByName($data, 'document_no'),
                'revision_no'           => $this->getValueByName($data, 'revision_no'),
                'rs_no'                 => $rsNo,
                'effectivity_date'      => $this->getValueByName($data, 'effectivity_date'),
                'date_requested'        => $this->getValueByName($data, 'date_requested'),
                'date_needed'           => $this->getValueByName($data, 'date_needed'),
                'project_id'            => $projectId,
                'purpose'               => $this->getValueByName($data, 'purpose'),
                'requested_by'          => $employeeIds[0],
                'prepared_by'           => $employeeIds[1],
                'approved_by'            => $employeeIds[2],
                'gas_station_id'        => $gasStationId,
                'equipment_id'          => $equipmentId,
                'equipment_operator_id' => $operatorId,
                'cancelled'             => $this->getValueByName($data, 'cancelled') ? 1 : 0,
                'date_cancelled'        => $this->getValueByName($data, 'date_cancelled'),
                'editable'              => 0
            ]);

            if (!$res) {
                $db->transRollback();

                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Unable to update Requisition Slip.'
                ]);
            }

            // Save RS materials
            $materialsSaved = $this->storeMaterials(
                $id,
                $this->getValueByName($data, 'materials')
            );

            if (!$materialsSaved || $db->transStatus() === false) {
                $db->transRollback();

                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Unable to update RS materials. Please verify the selected items and units.'
                ]);
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success'
            ]);

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message('error', 'RS update failed: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'An error occurred while updating the RS.'
            ]);
        }
    }

    public function delete($id, $page = '', $search = '', $project = '')
    {
        $db = \Config\Database::connect();

        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->back()->with('error', 'No active tenant selected.');
        }

        // Verify RS ownership
        $rs = $db->table('rs')
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->get()
            ->getRowArray();

        if (!$rs) {
            return redirect()->back()->with('error', 'Request slip not found or access denied.');
        }

        // Prevent deletion if a PO is already linked to this RS
        $poCount = $db->table('po')
            ->where('rs_id', $id)
            ->where('tenant_id', $tenantId)
            ->countAllResults();

        if ($poCount > 0) {
            return redirect()->to(base_url('/rs/?page=' . $page . '&search=' . $search . '&project=' . $project))
                ->with('error', 'Cannot delete this Request Slip because it already has linked Purchase Orders.');
        }

        try {
            $db->transBegin();

            // Delete RS details
            $db->table('rs_detail')
                ->where('rs_id', $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            // Delete RS header
            $db->table('rs')
                ->where('id', $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            if ($db->transStatus() === false) {
                $db->transRollback();

                return redirect()->to(base_url('/rs/?page=' . $page . '&search=' . $search . '&project=' . $project))
                    ->with('error', 'Unable to delete Request Slip.');
            }

            $db->transCommit();

            return redirect()->to(base_url('/rs/?page=' . $page . '&search=' . $search . '&project=' . $project))
                ->with('success', 'Request slip deleted successfully');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'RS deletion failed: ' . $e->getMessage());

            return redirect()->to(base_url('/rs/?page=' . $page . '&search=' . $search . '&project=' . $project))
                ->with('error', 'An error occurred while deleting the Request Slip.');
        }
    }
    

    public function fetchItems()
    {
        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'results' => []
            ]);
        }

        $model = new ItemModel();

        $data = $model
            ->select('id, name as text')
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'results' => $data
        ]);
    }

    public function delete_selected()
    {
        $db = \Config\Database::connect();

        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'No active tenant selected.'
            ]);
        }

        $ids = $this->request->getJSON(true);

        if (empty($ids) || !is_array($ids)) {
            return $this->response->setJSON([
                'status' => 'no_selection'
            ]);
        }

        // Keep only valid positive integer IDs and remove duplicates
        $ids = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            fn($id) => $id > 0
        )));

        if (empty($ids)) {
            return $this->response->setJSON([
                'status' => 'no_selection'
            ]);
        }

        // Verify selected details and their parent RS belong to this tenant
        $ownedRows = $db->table('rs_detail AS rd')
            ->select('rd.id')
            ->join('rs AS r', 'r.id = rd.rs_id')
            ->where('rd.tenant_id', $tenantId)
            ->where('r.tenant_id', $tenantId)
            ->whereIn('rd.id', $ids)
            ->get()
            ->getResultArray();

        // Reject the entire request if even one selected ID is not owned
        if (count($ownedRows) !== count($ids)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'One or more selected records were not found or access was denied.'
            ]);
        }

        $ownedIds = array_column($ownedRows, 'id');

        $db->transBegin();

        try {
            $db->table('rs_detail')
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $ownedIds)
                ->delete();

            if ($db->transStatus() === false) {
                $db->transRollback();

                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Unable to delete selected records.'
                ]);
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success'
            ]);

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'RS detail deletion failed: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'An error occurred while deleting selected records.'
            ]);
        }
    }

    public function getRS()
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

        $rsModel = new rsModel();

        $builder = $rsModel
            ->select('rs.*, projects.code')
            ->join(
                'projects',
                'projects.id = rs.project_id AND projects.tenant_id = ' . (int) $tenantId,
                'LEFT'
            )
            ->where('rs.tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->like('rs.rs_no', $search);
        }

        $data = $builder
            ->orderBy('rs.rs_no', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }
}
