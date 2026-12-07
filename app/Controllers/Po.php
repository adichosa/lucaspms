<?php
namespace App\Controllers;
use App\Models\poModel;
use App\Models\podetailModel;
use App\Models\rsModel;
use App\Models\rsdetailModel;
use App\Models\projectModel;
use App\Models\clientModel;
use App\Models\contractorModel;
use App\Models\itemModel;
use App\Models\UnitModel;
use App\Models\brandModel;
use App\Models\categoryModel;
use App\Models\UserModel;
use App\Models\SupplierModel;
use App\Models\projectmaterialModel;
use CodeIgniter\Controller;
use Config\Database;

class PO extends Controller
{   
    protected $poModel;
    protected $podetailModel;
    protected $rsModel;
    protected $rsdetailModel;
    protected $projectModel;   
    protected $clientModel;
    protected $contractorModel;
    protected $itemModel;
    protected $unitModel;
    protected $brandModel;
    protected $categoryModel;
    protected $userModel;
    protected $supplierModel; 
    protected $projectmaterialModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->poModel = new poModel();
        $this->podetailModel = new podetailModel();
        $this->rsModel = new rsModel();
        $this->rsdetailModel = new rsdetailModel();
        $this->projectModel = new projectModel();
        $this->clientModel = new clientModel();
        $this->contractorModel = new contractorModel();
        $this->itemModel = new itemModel();
        $this->unitModel = new UnitModel();
        $this->brandModel = new brandModel();
        $this->categoryModel = new categoryModel();
        $this->userModel = new UserModel();
        $this->supplierModel = new SupplierModel();
        $this->projectmaterialModel = new projectmaterialModel();
    }

    public function search()
    {
        $status = '';

        //status is array. used implode to transform into a delimited string 
        if (!empty($this->request->getVar('status')))
            $status = implode(",",$this->request->getVar('status'));

        return redirect()->to(base_url('/po?search=' . $this->request->getVar('search') . 
           "&status=". $status));
    }

    

    public function index()
    {
        $data['title'] = 'Purchase Order List';

        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Load PO Model
        $model = new PoModel();

        $searchTerm = $this->request->getGet('search') ?? '';
        $statusFilter = $this->request->getGet('status') ?? '';

        $data['status'] = explode(',', $statusFilter);

        // Tenant-scoped PO results
        $data['po'] = $model->search($searchTerm, $statusFilter, $tenantId);
        log_message('debug', 'PO SEARCH RESULT: ' . json_encode($data));

        foreach ($data['po'] as $key => $value) {

            // Fetch associated RS within tenant
            $data['po'][$key]['rs'] = $this->rsModel
                ->where('tenant_id', $tenantId)
                ->find($value['rs_id']);

            // Fetch associated project within tenant
            $projectId = $data['po'][$key]['rs']['project_id'] ?? 0;

            $data['po'][$key]['project'] = $projectId
                ? $this->projectModel
                    ->where('tenant_id', $tenantId)
                    ->find($projectId)
                : null;

            $rs = [];
            $projects = [];

            

            $rs_temp = $this->rsModel
                ->select('rs.*')
                ->join('po_rs', 'po_rs.rs_id = rs.id')
                ->where('po_rs.po_id', $value['id'])
                ->where('po_rs.tenant_id', $tenantId)
                ->where('rs.tenant_id', $tenantId)
                ->orderBy('rs.rs_no', 'ASC')
                ->findAll();

            // Calculate PO item usage within tenant
            $result = $this->podetailModel
                ->select('COUNT(DISTINCT po_detail.item_id) AS total_items,
                        COUNT(DISTINCT rir_detail.item_id) AS used_items')
                ->join('rir', 'rir.po_id = po_detail.po_id AND rir.tenant_id = ' . (int) $tenantId, 'LEFT')
                ->join(
                    'rir_detail',
                    'rir_detail.rir_id = rir.id
                    AND rir_detail.item_id = po_detail.item_id
                    AND rir_detail.tenant_id = ' . (int) $tenantId,
                    'LEFT'
                )
                ->where('po_detail.po_id', $value['id'])
                ->where('po_detail.tenant_id', $tenantId)
                ->findAll();

            $status = getStatus($result, $value['cancelled']);

            if ($status == "Completed") {
                $color = 'green';
            } elseif ($status == "Pending") {
                $color = 'orange';
            } else {
                $color = 'red';
            }

            foreach ($rs_temp as $key2 => $value2) {

                $rs[] = '<a href="' . base_url('rs/edit/' . $value2['id']) . '/1">'
                    . $value2['rs_no'] . '</a>';

                $project_temp = $this->projectModel
                    ->where('tenant_id', $tenantId)
                    ->find($value2['project_id']);

                if ($project_temp) {
                    $projects[] = '<a href="' . base_url('projects/edit/' . $project_temp['id']) . '">'
                        . $project_temp['code'] . '</a>';
                }
            }

            $data['po'][$key]['rs_nos'] = $rs;

            $projects = array_unique($projects);
            $data['po'][$key]['projects'] = $projects;

            // Fetch supplier within tenant
            $data['po'][$key]['supplier'] = $this->supplierModel
                ->where('tenant_id', $tenantId)
                ->find($value['supplier_id']);

            $data['po'][$key]['status'] = $status;
            $data['po'][$key]['color'] = $color;
        }

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page'] = $this->request->getGet('page') ?? 1;
        $data['search'] = $searchTerm;
        $data['page_name'] = 'PO';

        return view('po/index', $data);
    }


    

    public function fetch()
    {
        $po_id = $this->request->getGet('po_id');  
        
        $po = $this->poModel->find($po_id);
        $po_detail = $this->podetailModel->search('po_id',$po_id);
        $po['rs']          = $this->rsModel->find(@$po['rs_id']);

        foreach ($po_detail as $key => $value) {
            $po_detail[$key]['item']        = $this->itemModel->find($value['item_id']);
            
            $rs_detail = $this->rsdetailModel
            ->where(['rs_id'=>$po['rs']['id'], 'item_id'=>$value['item_id']])
            ->findAll();

            $po_detail[$key]['item']['category']    = $this->categoryModel->find($po_detail[$key]['item']['category_id']);

            if ($rs_detail[0]['unit_id']){
                $po_detail[$key]['item']['unit']        = $this->unitModel->find($rs_detail[0]['unit_id']);
            }else{
                $po_detail[$key]['item']['unit']        = $this->unitModel->find($po_detail[$key]['item']['unit_id']);
            }
            
            $po_detail[$key]['item']['brand']       = $this->brandModel->find($po_detail[$key]['item']['brand_id']);
        }
        

       
        return $this->response->setJSON( $po_detail );

    }

    // public function fetch2()
    // {
    //     $rs_id = $this->request->getGet('rs_id');  
    //     $po_no = $this->request->getGet('po_no');
        
    //     // $po = $this->poModel->find($po_id);

    //     $pos = $this->poModel->where(['po_no'=>$po_no,'rs_id'=>$rs_id])->findAll();

    //     $po_details=[];
    //     foreach ($pos as $key2 => $value2) {
    //         $po_detail = $this->podetailModel->where(['po_id'=>$value2['id']])->findAll();

    //         $po['rs'] = $this->rsModel->find(@$value2['rs_id']);

    //         foreach ($po_detail as $key => $value) {
    //             $po_detail[$key]['item']        = $this->itemModel->find($value['item_id']);
                
    //             $rs_detail = $this->rsdetailModel
    //             ->where(['rs_id'=>$po['rs']['id'], 'item_id'=>$value['item_id']])
    //             ->findAll();

    //             $po_detail[$key]['item']['category']    = $this->categoryModel->find($po_detail[$key]['item']['category_id']);

    //             if (@$rs_detail[0]['unit_id']){
    //                 $po_detail[$key]['item']['unit']        = $this->unitModel->find($rs_detail[0]['unit_id']);
    //             }else{
    //                 $po_detail[$key]['item']['unit']        = $this->unitModel->find($po_detail[$key]['item']['unit_id']);
    //             }
                
    //             $po_detail[$key]['item']['brand']       = $this->brandModel->find($po_detail[$key]['item']['brand_id']);


    //             array_push($po_details, $po_detail[$key]);
    //         }
            

            
    //     }

       
    //     return $this->response->setJSON( $po_details );

    // }


    public function fetch2()
    {
        $rsId = (int) $this->request->getGet('rs_id');
        $poNo = $this->request->getGet('po_no');

        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0 || $rsId <= 0 || empty($poNo)) {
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

        // Fetch PO headers belonging to this tenant and RS
        // $pos = $this->poModel
        //     ->where('po_no', $poNo)
        //     ->where('rs_id', $rsId)
        //     ->where('tenant_id', $tenantId)
        //     ->findAll();
        $pos = $this->poModel
            ->select('po.*')
            ->join('po_rs', 'po_rs.po_id = po.id')
            ->where('po.po_no', $poNo)
            ->where('po_rs.rs_id', $rsId)
            ->where('po_rs.tenant_id', $tenantId)
            ->where('po.tenant_id', $tenantId)
            ->findAll();

        $poDetails = [];

        foreach ($pos as $po) {

            // Fetch PO details within tenant            
            $details = $this->podetailModel
                ->where('po_id', $po['id'])
                ->where('rs_id', $rsId)
                ->where('tenant_id', $tenantId)
                ->findAll();

            foreach ($details as $detail) {

                // Fetch item within tenant
                $item = $this->itemModel
                    ->where('id', $detail['item_id'])
                    ->where('tenant_id', $tenantId)
                    ->first();

                if (!$item) {
                    continue;
                }

                // Fetch category
                $item['category'] = $this->categoryModel
                    ->where('id', $item['category_id'])
                    ->where('tenant_id', $tenantId)
                    ->first();

                // Fetch RS detail for unit reference
                $rsDetail = $this->rsdetailModel
                    ->where('rs_id', $rsId)
                    ->where('item_id', $detail['item_id'])
                    ->where('tenant_id', $tenantId)
                    ->first();

                // Unit: use RS detail unit first, otherwise item's default unit
                $unitId = !empty($rsDetail['unit_id'])
                    ? $rsDetail['unit_id']
                    : $item['unit_id'];

                $item['unit'] = $this->unitModel
                    ->where('id', $unitId)
                    ->where('tenant_id', $tenantId)
                    ->first();

                // Fetch brand
                $item['brand'] = $this->brandModel
                    ->where('id', $item['brand_id'])
                    ->where('tenant_id', $tenantId)
                    ->first();

                // Preserve existing response structure
                $detail['item'] = $item;

                $poDetails[] = $detail;
            }
        }

        return $this->response->setJSON($poDetails);
    }


    public function fetchProject()
    {
        $po_id = $this->request->getGet('po_id');        
        $po = $this->poModel->find($po_id); 
        $rs = $this->rsModel->find(@$po['rs_id']);            
        $project = $this->projectModel->find(@$rs['project_id']);
        $supplier = $this->supplierModel->find(@$po['supplier_id']);

        return $this->response->setJSON( ['project'=>$project, 'supplier'=>$supplier, 'po'=>$po, 'rs'=>$rs] );
    }

    // public function fetchProject2()
    // {
    //     $po_no = $this->request->getGet('po_no');   
    //     $project_id = $this->request->getGet('project_id');
 
        
    //     $pos = $this->poModel
    //         ->join('rs', 'rs.id=po.rs_id', 'RIGHT')
    //         ->where(['po.po_no'=>$po_no, 'rs.project_id'=>$project_id])
    //         ->findAll(); 

    //     $projects=[];
    //     $suppliers=[];
    //     $rss=[];
    //     $po_dates=[];
    //     $rs_dates=[];
    //     foreach ($pos as $key => $po) {
    //         $rs=$this->rsModel->find($po['rs_id']);            
    //         array_push($rss, $rs['rs_no']);

    //         $project= $this->projectModel->find($rs['project_id']);
    //         array_push($projects, $project['code']);

    //         $supplier= $this->supplierModel->find($po['supplier_id']);
    //         array_push($suppliers, $supplier['name']);

    //         array_push($po_dates, $po['date']);
    //         array_push($rs_dates, $rs['date_requested']);
    //     }
        
    //     return $this->response->setJSON( ['pos'=>$pos, 
    //     'projects'=>$projects, 
    //     'rss'=>implode(", ", array_unique($rss)), 
    //     'po_dates'=>implode(", ", array_unique($po_dates)),
    //     'rs_dates'=>implode(", ", array_unique($rs_dates)),
    //     'suppliers'=>implode(", ", array_unique($suppliers)) ]);
    // }


    public function fetchProject2()
    {
        $po_no = $this->request->getGet('po_no');

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0 || empty($po_no)) {
            return $this->response->setJSON([
                'pos' => [],
                'projects' => [],
                'rss' => '',
                'po_dates' => '',
                'rs_dates' => '',
                'suppliers' => ''
            ]);
        }

        // Retrieve ALL RS linked to this PO, regardless of project.
        $pos = $this->poModel
            ->select([
                'po.id AS po_id',
                'po.po_no',
                'po.supplier_id',
                'po.date',
                'rs.id AS rs_id',
                'rs.project_id',
                'rs.rs_no',
                'rs.date_requested',
                'projects.code AS project_code',
                'suppliers.name AS supplier_name'
            ])
            ->join('po_rs', 'po_rs.po_id = po.id')
            ->join('rs', 'rs.id = po_rs.rs_id')
            ->join('projects', 'projects.id = rs.project_id')
            ->join('suppliers', 'suppliers.id = po.supplier_id', 'left')
            ->where('po.po_no', $po_no)
            ->where('po.tenant_id', $tenantId)
            ->where('po_rs.tenant_id', $tenantId)
            ->where('rs.tenant_id', $tenantId)
            ->where('projects.tenant_id', $tenantId)
            ->orderBy('rs.rs_no', 'ASC')
            ->findAll();

        $projects = [];
        $suppliers = [];
        $rss = [];
        $po_dates = [];
        $rs_dates = [];

        foreach ($pos as $po) {

            if (!empty($po['project_code'])) {
                $projects[] = $po['project_code'];
            }

            if (!empty($po['supplier_name'])) {
                $suppliers[] = $po['supplier_name'];
            }

            $rss[] = $po['rs_no'];
            $po_dates[] = $po['date'];
            $rs_dates[] = $po['date_requested'];
        }

        return $this->response->setJSON([
            'pos' => $pos,
            'projects' => implode(', ', array_unique($projects)),
            'rss' => implode(', ', array_unique($rss)),
            'po_dates' => implode(', ', array_unique($po_dates)),
            'rs_dates' => implode(', ', array_unique($rs_dates)),
            'suppliers' => implode(', ', array_unique($suppliers))
        ]);
    }

  

    
    public function create()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['title'] = 'Add Purchase Order';
        $data['page_name'] = 'PO';

        return view('po/create', $data);
    }

    
    // public function store()
    // {  
    //     $data=  $this->request->getJSON(); 
    //     $multiple_rs=false;

    //     //this section will determine if PO is bind to multiple RS
    //     $rs_ids = [];
    //     foreach ($data as $key => $value) {
    //         if ($value->name=="rs_no"){
    //             array_push($rs_ids,$value->value);

    //             $multiple_rs=true;
    //         }
    //     }
    //     // return $this->response->setJSON(['status' => 'success', 'res'=>$rs_ids]);
    //     //end of script
        

    //     $po_no = $this->getValueByName($data, 'po_no');       
    //     $exists = $this->poModel->where(['po_no'=> $po_no])->countAllResults() > 0;

    //     if ($exists && !$multiple_rs) { 
    //         return $this->response->setJSON(['status' => 'error','msg'=>'PO no. is already in used! Please select a unique one.']);
    //     } else {

    //         foreach ($rs_ids as $key => $rs_id) {
    //             $prepared_by = $this->getValueByName($data, 'prepared_by');
    //             $approved_by = $this->getValueByName($data, 'approved_by');
    //             if (!$prepared_by || !$approved_by)
    //                 return $this->response->setJSON(['status' => 'error','msg'=>'Prepared By and Approved By fields are mandatory!']);
                
    //             $this->poModel->save([
    //                 'document_no'               => $this->getValueByName($data, 'document_no'),  
    //                 'revision_no'               => $this->getValueByName($data, 'revision_no'),           
    //                 'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
    //                 'date'                      => $this->getValueByName($data, 'date'),
    //                 'delivery_date'             => $this->getValueByName($data, 'delivery_date'),
    //                 'supplier_id'               => $this->getValueByName($data, 'supplier'),
    //                 'terms'                     => $this->getValueByName($data, 'terms'),
    //                 'rs_id'                     => $rs_id,
    //                 'po_no'                     => $this->getValueByName($data, 'po_no'),       
    //                 'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
    //                 'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
    //                 'remarks'                   => $this->getValueByName($data, 'remarks'),  
    //                 'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
    //                 'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'),  
    //                 'created_by'                => (int) session()->get('user_id'),
    //                 'discount'                  => $this->getValueByName($data, 'discount'),
    //                 'other_fees'                => $this->getValueByName($data, 'other_fees')
    //             ]);

    //             $po_id = $this->poModel->getInsertID();
    //             $materials =  $this->getValueByName($data, 'materials');
            
    //             $res=$this->storeMaterials($po_id, $rs_id, $materials ); 
    //         }
                
    //         return $this->response->setJSON(['status' => 'success', 'res'=>$res]);
    //     }
    // }


    
    public function store()
    {
        $data = $this->request->getJSON();

        if (empty($data)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid request data.'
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
                'msg' => 'Invalid tenant.'
            ]);
        }

        // Collect selected RS IDs
        $rs_ids = [];

        foreach ($data as $value) {
            if (isset($value->name) && $value->name === 'rs_no') {
                $rs_ids[] = (int) $value->value;
            }
        }

        $rs_ids = array_values(array_unique(array_filter($rs_ids)));

        if (empty($rs_ids)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Please select at least one Request Slip.'
            ]);
        }

        $po_no = $this->getValueByName($data, 'po_no');
        $supplierId = (int) $this->getValueByName($data, 'supplier');
        $preparedBy = (int) $this->getValueByName($data, 'prepared_by');
        $approvedBy = (int) $this->getValueByName($data, 'approved_by');

        if (!$preparedBy || !$approvedBy) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Prepared By and Approved By fields are mandatory!'
            ]);
        }

        if (!$po_no || !$supplierId) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'PO number and supplier are required.'
            ]);
        }

        // Validate supplier ownership
        $supplier = $this->supplierModel
            ->where('id', $supplierId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$supplier) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid supplier selected.'
            ]);
        }

        // Validate selected RS records
        $validRs = $this->rsModel
            ->whereIn('id', $rs_ids)
            ->where('tenant_id', $tenantId)
            ->findAll();

        if (count($validRs) !== count($rs_ids)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'One or more selected Request Slips are invalid.'
            ]);
        }

        // Validate PO number uniqueness within tenant
        $exists = $this->poModel
            ->where('po_no', $po_no)
            ->where('tenant_id', $tenantId)
            ->countAllResults() > 0;

        if ($exists) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'PO no. is already in use! Please select a unique one.'
            ]);
        }

        $materials = $this->getValueByName($data, 'materials');
        if (empty($materials) || !is_array($materials)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Cannot create Purchase Order without line items.'
            ]);
        }

        if (!is_array($materials)) {
            $materials = [];
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {

            // Create ONE PO header.
            // Keep rs_id pointing to the first RS for backward compatibility.
            $saved = $this->poModel->save([
                'document_no'      => $this->getValueByName($data, 'document_no'),
                'revision_no'      => $this->getValueByName($data, 'revision_no'),
                'effectivity_date' => $this->getValueByName($data, 'effectivity_date'),
                'date'             => $this->getValueByName($data, 'date'),
                'delivery_date'    => $this->getValueByName($data, 'delivery_date'),
                'supplier_id'      => $supplierId,
                'terms'            => $this->getValueByName($data, 'terms'),
                'rs_id'            => $rs_ids[0],
                'po_no'            => $po_no,
                'prepared_by'      => $preparedBy,
                'approved_by'      => $approvedBy,
                'remarks'          => $this->getValueByName($data, 'remarks'),
                'cancelled'        => $this->getValueByName($data, 'cancelled') ? 1 : 0,
                'date_cancelled'   => $this->getValueByName($data, 'date_cancelled'),
                'created_by'       => (int) session()->get('user_id'),
                'discount'         => $this->getValueByName($data, 'discount'),
                'other_fees'       => $this->getValueByName($data, 'other_fees'),
                'tenant_id'        => $tenantId
            ]);

            if (!$saved) {
                throw new \RuntimeException('Unable to save PO header.');
            }

            $po_id = $this->poModel->getInsertID();

            if (!$po_id) {
                throw new \RuntimeException('Unable to retrieve the new PO ID.');
            }

            // Link all selected RS records to this PO
            $poRsRows = [];

            foreach ($rs_ids as $rs_id) {
                $poRsRows[] = [
                    'po_id' => $po_id,
                    'rs_id' => $rs_id,
                    'tenant_id' => $tenantId
                ];
            }

            $db->table('po_rs')->insertBatch($poRsRows);

            // Save materials belonging to each RS
            foreach ($rs_ids as $rs_id) {

                $rsMaterials = array_values(array_filter(
                    $materials,
                    function ($row) use ($rs_id) {
                        return isset($row->rs_id)
                            && (int) $row->rs_id === (int) $rs_id;
                    }
                ));

                $materialResponse = $this->storeMaterials(
                    $po_id,
                    $rs_id,
                    $rsMaterials
                );

                $materialResult = json_decode(
                    $materialResponse->getJSON(),
                    true
                );

                if (
                    !$materialResult ||
                    ($materialResult['status'] ?? '') !== 'success'
                ) {
                    throw new \RuntimeException(
                        $materialResult['msg'] ?? 'Unable to save PO materials.'
                    );
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success',
                'po_id' => $po_id,
                'msg' => 'Purchase Order saved successfully.'
            ]);

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message('error', 'PO store failed: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => $e->getMessage()
            ]);
        }
    }




    //PO sometimes could be associated with multiple RS. If such event happen, they use the same PO No but,
    //being saved individually
    // public function update($po_no)
    // {
    //     $data=  $this->request->getJSON(); 
    //     $multiple_rs=false;

    //     //this section will determine if PO is bind to multiple RS
    //     $rs_ids = [];
    //     foreach ($data as $key => $value) {
    //         if ($value->name=="rs_no"){
    //             array_push($rs_ids,$value->value);

    //             $multiple_rs=true;
    //         }
    //     }        
    //     //end of script
        
    //     //delete excluded rs
    //     $pos = $this->poModel->where(['po_no'=>$po_no])->findAll();
    //     foreach ($pos as $key => $po) {


    //         if (!in_array($po['rs_id'],$rs_ids)){
    //             //If RS ID was deselected
    //             $podetail = $this->podetailModel->where(['po_id'=>$po['id']])->findAll();
    //             foreach ($podetail as $key => $item) {
    //                 $rsdetail_id = $this->rsdetailModel->where(['rs_id'=>$po['rs_id'],'item_id'=>$item['item_id']])->findAll();
                    

    //                 if (@$rsdetail_id[0]['id']){
    //                     $this->rsdetailModel->update( @$rsdetail_id[0]['id'],
    //                     [
    //                         'qty_ordered'=> (@$rsdetail_id[0]['qty_ordered'] - @$item['qty']) 
    //                     ]);
    //                 }
    //             }

    //             $this->poModel->where(['id'=>$po['id']])->delete();
               
    //         }else{
    //             //If RS ID contains no lineitem(s)


    //         }
    //     }
    //     //end of script

       
    //     foreach ($rs_ids as $key => $rs_id) {

    //         // $rs_id = $this->getValueByName($data, 'rs_no');
    //         $po_id = @$this->poModel->where(['po_no'=>$po_no, 'rs_id'=>$rs_id])->findAll()[0]['id'];

    //         if ($po_id){

    //             $res = $this->poModel->update($po_id, [
    //                 'document_no'               => $this->getValueByName($data, 'document_no'),  
    //                 'revision_no'               => $this->getValueByName($data, 'revision_no'),           
    //                 'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
    //                 'date'                      => $this->getValueByName($data, 'date'),
    //                 'delivery_date'             => $this->getValueByName($data, 'delivery_date'),
    //                 'supplier_id'               => $this->getValueByName($data, 'supplier'),
    //                 'terms'                     => $this->getValueByName($data, 'terms'),
    //                 'rs_id'                     => $rs_id,
    //                 'po_no'                     => $this->getValueByName($data, 'po_no'),  
    //                 'remarks'                   => $this->getValueByName($data, 'remarks'),  
    //                 'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
    //                 'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'),       
    //                 'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
    //                 'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
    //                 'updated_by'                => (int) session()->get('user_id'),
    //                 'discount'                  => $this->getValueByName($data, 'discount'),
    //                 'other_fees'                => $this->getValueByName($data, 'other_fees'),
    //                 'editable' => 0

    //             ]);
    //         }else{
    //             $res = $this->poModel->save([
    //                 'document_no'               => $this->getValueByName($data, 'document_no'),  
    //                 'revision_no'               => $this->getValueByName($data, 'revision_no'),           
    //                 'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
    //                 'date'                      => $this->getValueByName($data, 'date'),
    //                 'delivery_date'             => $this->getValueByName($data, 'delivery_date'),
    //                 'supplier_id'               => $this->getValueByName($data, 'supplier'),
    //                 'terms'                     => $this->getValueByName($data, 'terms'),
    //                 'rs_id'                     => $rs_id,
    //                 'po_no'                     => $this->getValueByName($data, 'po_no'),       
    //                 'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
    //                 'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
    //                 'remarks'                   => $this->getValueByName($data, 'remarks'),  
    //                 'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
    //                 'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'),  
    //                 'created_by'                => (int) session()->get('user_id'),
    //                 'editable' => 0
    //             ]);

    //             $po_id = $this->poModel->getInsertID();
    //         }

    //         if ($res){
    //             $materials = $this->getValueByName($data, 'materials');
    //             $res_1[]=$this->storeMaterials($po_id, $rs_id, $materials );
    //         }


    //         //Remove PO that doesn't have detail
    //         $ctr_det = $this->podetailModel->where(['po_id'=>$po_id])->countAllResults();
    //         if ($ctr_det==0){
    //             $this->poModel->where(['id'=>$po_id])->delete();
    //         }
    //     }

        
        
    //     return $this->response->setJSON(['status' => 'success','res'=>@$res_1]);
    // }

    public function update($po_no)
    {
        
         $data = $this->request->getJSON();

        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid tenant.'
            ]);
        }

        // Collect selected RS IDs
        $rs_ids = [];

        foreach ($data as $value) {
            if ($value->name === 'rs_no') {
                $rsId = (int) $value->value;

                if ($rsId > 0) {
                    $rs_ids[] = $rsId;
                }
            }
        }

        $rs_ids = array_values(array_unique($rs_ids));

        if (empty($rs_ids)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Please select at least one Request Slip.'
            ]);
        }

        // Retrieve ONE PO header
        $po = $this->poModel
            ->where('po_no', $po_no)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$po) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Purchase Order not found.'
            ]);
        }

        $po_id = (int) $po['id'];

        // Validate all selected RS records
        foreach ($rs_ids as $rs_id) {

            $rs = $this->rsModel
                ->where('id', $rs_id)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$rs) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => 'Invalid Request Slip selected.'
                ]);
            }
        }

        // Database connection
        $db = \Config\Database::connect();

        // Transaction starts here
        $db->transBegin();
       
       
        
        // Validate supplier belongs to active tenant
        $supplierId = (int) $this->getValueByName($data, 'supplier');

        $supplier = $this->supplierModel
            ->where('id', $supplierId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$supplier) {
            $db->transRollback();

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid supplier.'
            ]);
        }

        // Update the single PO header
        $res = $this->poModel
            ->where('id', $po_id)
            ->where('tenant_id', $tenantId)
            ->set([
                'document_no'      => $this->getValueByName($data, 'document_no'),
                'revision_no'      => $this->getValueByName($data, 'revision_no'),
                'effectivity_date' => $this->getValueByName($data, 'effectivity_date'),
                'date'             => $this->getValueByName($data, 'date'),
                'delivery_date'    => $this->getValueByName($data, 'delivery_date'),
                'supplier_id'      => $supplierId,
                'terms'            => $this->getValueByName($data, 'terms'),
                'rs_id'            => $rs_ids[0], // Legacy compatibility
                'po_no'            => $this->getValueByName($data, 'po_no'),
                'remarks'          => $this->getValueByName($data, 'remarks'),
                'cancelled'        => $this->getValueByName($data, 'cancelled') ? 1 : 0,
                'date_cancelled'   => $this->getValueByName($data, 'date_cancelled'),
                'prepared_by'      => (int) $this->getValueByName($data, 'prepared_by'),
                'approved_by'      => (int) $this->getValueByName($data, 'approved_by'),
                'modified_by'      => (int) session()->get('user_id'),
                'modified_at'      => date('Y-m-d'),
                'discount'         => $this->getValueByName($data, 'discount'),
                'other_fees'       => $this->getValueByName($data, 'other_fees'),
                'editable'         => 0
            ])
            ->update();

        if (!$res) {
            throw new \RuntimeException('Unable to update Purchase Order header.');
        }

        // Existing RS links
        $existingLinks = $db->table('po_rs')
            ->where('po_id', $po_id)
            ->where('tenant_id', $tenantId)
            ->get()
            ->getResultArray();

        $existingRsIds = array_map(
            'intval',
            array_column($existingLinks, 'rs_id')
        );

        // Identify RS records that were removed from this PO
        $removedRsIds = array_diff($existingRsIds, $rs_ids);

        if (!empty($removedRsIds)) {

            // Do not allow removing RS links if the PO already has an RIR
            $hasRir = $db->table('rir')
                ->where('po_id', $po_id)
                ->where('tenant_id', $tenantId)
                ->countAllResults() > 0;

            if ($hasRir) {
                $db->transRollback();

                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => 'Cannot remove an RS from this PO because an RIR has already been recorded.'
                ]);
            }

            foreach ($removedRsIds as $removedRsId) {

                // Get active PO details belonging to this RS
                $details = $db->table('po_detail')
                    ->where('po_id', $po_id)
                    ->where('rs_id', $removedRsId)
                    ->where('tenant_id', $tenantId)
                    ->where('is_removed', 0)
                    ->get()
                    ->getResultArray();

                foreach ($details as $detail) {

                    // Prevent removing details with delivered quantities
                    if ((float) $detail['qty_delivered'] > 0) {
                        $db->transRollback();

                        return $this->response->setJSON([
                            'status' => 'error',
                            'msg' => 'Cannot remove an RS that has PO items with delivered quantities.'
                        ]);
                    }

                    // Find the corresponding RS detail
                    $rsDetail = $db->table('rs_detail')
                        ->where('rs_id', $removedRsId)
                        ->where('item_id', $detail['item_id'])
                        ->where('tenant_id', $tenantId)
                        ->get()
                        ->getRowArray();

                    if (!$rsDetail) {
                        $db->transRollback();

                        return $this->response->setJSON([
                            'status' => 'error',
                            'msg' => 'Unable to locate the corresponding RS item.'
                        ]);
                    }

                    // Restore the ordered quantity
                    $db->table('rs_detail')
                        ->where('id', $rsDetail['id'])
                        ->where('tenant_id', $tenantId)
                        ->set(
                            'qty_ordered',
                            'GREATEST(qty_ordered - ' . (float) $detail['qty'] . ', 0)',
                            false
                        )
                        ->update();
                }

                // Soft-delete the PO details belonging to this removed RS
                $db->table('po_detail')
                    ->where('po_id', $po_id)
                    ->where('rs_id', $removedRsId)
                    ->where('tenant_id', $tenantId)
                    ->update(['is_removed' => 1]);

                // Remove the RS association
                $db->table('po_rs')
                    ->where('po_id', $po_id)
                    ->where('rs_id', $removedRsId)
                    ->where('tenant_id', $tenantId)
                    ->delete();
            }
        }

        // Add newly selected RS links
        foreach ($rs_ids as $rs_id) {

            if (!in_array($rs_id, $existingRsIds, true)) {
                $db->table('po_rs')->insert([
                    'po_id' => $po_id,
                    'rs_id' => $rs_id,
                    'tenant_id' => $tenantId
                ]);
            }
        }

        // Process materials for each selected RS
        $materials = $this->getValueByName($data, 'materials');

        if (!is_array($materials)) {
            $db->transRollback();

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid PO materials data.'
            ]);
        }

        foreach ($rs_ids as $rs_id) {

            // Only pass materials belonging to this RS
            $rsMaterials = array_values(array_filter($materials, function ($item) use ($rs_id) {
                return (int) ($item->rs_id ?? 0) === (int) $rs_id;
            }));

            $result = $this->storeMaterials($po_id, $rs_id, $rsMaterials);

            // Check the JSON response returned by storeMaterials()
            $responseData = json_decode($result->getBody(), true);

            if (($responseData['status'] ?? '') !== 'success') {
                $db->transRollback();

                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => $responseData['msg'] ?? 'Unable to save PO materials.'
                ]);
            }
        }

        // Verify and commit transaction
        if (!$db->transStatus()) {
            $db->transRollback();

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Unable to update Purchase Order.'
            ]);
        }

        $db->transCommit();

        return $this->response->setJSON([
            'status' => 'success',
            'msg' => 'Purchase Order updated successfully.'
        ]);

        
        
    }

    
    public function storeMaterials($po_id, $rs_id, $rows)
    {
        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid tenant.'
            ]);
        }

        // Verify PO belongs to active tenant
        $po = $this->poModel
            ->where('id', $po_id)
            ->where('tenant_id', $tenantId)
            ->first();

        // Verify RS belongs to active tenant
        $rs = $this->rsModel
            ->where('id', $rs_id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$po || !$rs) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid PO or Request Slip.'
            ]);
        }

        // Verify PO is linked to this RS
        $db = \Config\Database::connect();

        $poRs = $db->table('po_rs')
            ->where('po_id', $po_id)
            ->where('rs_id', $rs_id)
            ->where('tenant_id', $tenantId)
            ->get()
            ->getRowArray();

        if (!$poRs) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'This Request Slip is not linked to the selected PO.'
            ]);
        }

        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)) {
            foreach ($rows as $row) {

                if (
                    !isset($row->qty, $row->price, $row->item_id) ||
                    !is_numeric($row->qty) ||
                    (float) $row->qty == 0 ||
                    !is_numeric($row->price) ||
                    (float) $row->price == 0
                ) {
                    continue;
                }

                // Prevent materials from another RS being saved here
                if (
                    isset($row->rs_id) &&
                    (int) $row->rs_id !== (int) $rs_id
                ) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg' => 'Material belongs to a different Request Slip.'
                    ]);
                }

                $itemId = (int) $row->item_id;

                // Verify item belongs to active tenant
                $item = $this->itemModel
                    ->where('id', $itemId)
                    ->where('tenant_id', $tenantId)
                    ->first();

                if (!$item) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg' => 'Invalid item selected.'
                    ]);
                }






                $isNew = empty($row->id) || $row->id === '—';
                $existingDetail = null;

                if (!$isNew) {
                    $existingDetail = $this->podetailModel
                        ->where('id', $row->id)
                        ->where('po_id', $po_id)
                        ->where('rs_id', $rs_id)
                        ->where('tenant_id', $tenantId)
                        ->where('is_removed', 0)
                        ->first();

                    if (!$existingDetail) {
                        return $this->response->setJSON([
                            'status' => 'error',
                            'msg' => 'Invalid PO detail record.'
                        ]);
                    }
                }
                // Verify item exists in this RS
                $rsDetail = $this->rsdetailModel
                    ->where('rs_id', $rs_id)
                    ->where('item_id', $itemId)
                    ->where('tenant_id', $tenantId)
                    ->first();

                if (!$rsDetail) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg' => 'Selected item does not belong to this Request Slip.'
                    ]);
                }

                // Prevent duplicate items within the same RS and PO
                $duplicateQuery = $this->podetailModel
                    ->where('po_id', $po_id)
                    ->where('rs_id', $rs_id)
                    ->where('item_id', $itemId)
                    ->where('tenant_id', $tenantId);

                if (!$isNew) {
                    $duplicateQuery->where('id !=', $existingDetail['id']);
                }

                $duplicate = $duplicateQuery->first();

                if ($duplicate) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg' => 'This item already exists in the selected Request Slip.'
                    ]);
                }

                

                // Determine whether this is a new or existing PO detail
                // $isNew = empty($row->id) || $row->id === '—';

                // $existingDetail = null;

                // if (!$isNew) {
                //     $existingDetail = $this->podetailModel
                //         ->where('id', $row->id)
                //         ->where('po_id', $po_id)
                //         ->where('rs_id', $rs_id)
                //         ->where('tenant_id', $tenantId)
                //         ->first();

                //     if (!$existingDetail) {
                //         return $this->response->setJSON([
                //             'status' => 'error',
                //             'msg' => 'Invalid PO detail record.'
                //         ]);
                //     }
                // }

                // Get actual original quantity from database
                $origQty = $existingDetail
                    ? (float) $existingDetail['qty']
                    : 0;

                // Calculate remaining allowable quantity
                $requestedQty = (float) $rsDetail['qty'];
                $alreadyOrdered = (float) ($rsDetail['qty_ordered'] ?? 0);
                $newQty = (float) $row->qty;

                $availableQty = $requestedQty - $alreadyOrdered + $origQty;

                // Prevent exceeding RS requested quantity
                if ($newQty > $availableQty + 0.00001) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg' => 'Insufficient remaining quantity for item: '
                            . $item['name']
                            . '. Available quantity: '
                            . max(0, $availableQty)
                    ]);
                }

                // Update RS ordered quantity
                $it_belong = $this->updateQtyOrdered(
                    (int) $rs_id,
                    $itemId,
                    $newQty,
                    $origQty
                );

                if (!$it_belong) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg' => 'Unable to update Request Slip quantity.'
                    ]);
                }

                // Include originating RS ID in PO detail
                $detailData = [
                    'po_id' => $po_id,
                    'rs_id' => $rs_id,
                    'item_id' => $itemId,
                    'qty' => $row->qty,
                    'amount' => $row->amount,
                    'price' => $row->price,
                    'tenant_id' => $tenantId
                ];

                
                if ($isNew) {
                    $toInsert[] = $detailData;
                } else {
                    $detailData['id'] = $existingDetail['id'];
                    $toUpdate[] = $detailData;
                }
            }

            if (!empty($toInsert)) {
                $inserted = $this->podetailModel->insertBatch($toInsert);

                if ($inserted === false) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg' => 'Unable to insert PO materials.'
                    ]);
                }
            }

            if (!empty($toUpdate)) {
                $updated = $this->podetailModel->updateBatch($toUpdate, 'id');

                if ($updated === false) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg' => 'Unable to update PO materials.'
                    ]);
                }
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'toInsert' => $toInsert,
            'toUpdate' => $toUpdate
        ]);
    }


    

    public function updateQtyOrdered($rs_id, $item_id, $qty, $orig_qty = 0)
    {
        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return false;
        }

        // Verify RS belongs to active tenant
        $rs = $this->rsModel
            ->where('id', $rs_id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$rs) {
            return false;
        }

        // Verify item belongs to active tenant
        $item = $this->itemModel
            ->where('id', $item_id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$item) {
            return false;
        }

        // Get RS detail belonging to the active tenant
        $rs_detail = $this->rsdetailModel
            ->where([
                'rs_id' => $rs_id,
                'item_id' => $item_id,
                'tenant_id' => $tenantId
            ])
            ->first();

        if ($rs_detail) {

            $qty_ordered = ((float) $rs_detail['qty_ordered'] - (float) $orig_qty)
                        + (float) $qty;

            if ($qty_ordered < 0 || $qty_ordered > (float) $rs_detail['qty'] + 0.00001) {
                return false;
            }

            return $this->rsdetailModel->update($rs_detail['id'], [
                'qty_ordered' => $qty_ordered
            ]);
        }

        return false;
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

    // public function edit($id,$page,$search='')
    // {
    //     $data['title'] = 'Edit Purchase Order Slip';
    //     $data['po'] = $this->poModel->find($id);       

    //     $data['po']['rs'] =  $this->rsModel->find( $data['po']['rs_id']);     
    //     $data['po']['project'] =  @$this->projectModel->find( @$data['po']['rs']['project_id']);  
    //     $data['po']['supplier'] =  $this->supplierModel->find( $data['po']['supplier_id']); 
    //     // $data['po']['rs'] =  $this->rsModel->find( $data['po']['rs_id']); 
    //     $data['po']['prepared_by'] =  $this->userModel->find( $data['po']['prepared_by']);  
    //     if ($data['po']['prepared_by']) $data['po']['prepared_by']['formatted_name'] =  formatEmployeeName($data['po']['prepared_by']); 
    //     $data['po']['approved_by'] =  $this->userModel->find( $data['po']['approved_by']); 
    //     if ($data['po']['approved_by']) $data['po']['approved_by']['formatted_name'] =  formatEmployeeName($data['po']['approved_by']); 

    //     $rs=[];
    //     $projects=[];
    //     $rs_temp = $this->rsModel
    //         ->select('rs.*')
    //         ->join('po','po.rs_id=rs.id','LEFT')
    //         // ->where(['po.po_no'=>$data['po']['po_no']])
    //         ->where(['po.po_no'=>$data['po']['po_no'], 'rs.project_id'=>$data['po']['project']['id']])
    //         ->findAll();

    //     foreach ($rs_temp as $key2 => $value2) {
    //         array_push($rs,['id'=>$value2['id'],'rs_no'=>$value2['rs_no']]);
    //         $project_temp =  $this->projectModel->find($value2['project_id']);
    //         array_push($projects,$project_temp['code']);
    //     }

    //     // $po['rs'] = [
    //     //     ['id' => 1, 'rs_no' => 'RS-001'],
    //     //     ['id' => 2, 'rs_no' => 'RS-002'],
    //     //     ['id' => 3, 'rs_no' => 'RS-003']
    //     // ];

    //     $data['po']['rs_nos'] = $rs;
    //     $projects = array_unique($projects);
    //     $data['po']['projects'] = $projects;
    //     // dd($data);

    //     $data['page_name'] = 'PO';
    //     $data['page'] = $page;
    //     $data['search'] = $search;
        
    //     return view('po/edit', $data);
    // }


    public function edit($id, $page, $search = '')
    {
        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Verify PO belongs to active tenant
        $data['po'] = $this->poModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$data['po']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['title'] = 'Edit Purchase Order Slip';

        // Fetch RS within tenant
        $data['po']['rs'] = $this->rsModel
            ->where('tenant_id', $tenantId)
            ->find($data['po']['rs_id']);

        if (!$data['po']['rs']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Fetch project within tenant
        $data['po']['project'] = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->find($data['po']['rs']['project_id']);

        // Fetch supplier within tenant
        $data['po']['supplier'] = $this->supplierModel
            ->where('tenant_id', $tenantId)
            ->find($data['po']['supplier_id']);

        // Fetch prepared by user
        $data['po']['prepared_by'] = $this->userModel
            ->where('tenant_id', $tenantId)
            ->find($data['po']['prepared_by']);

        if ($data['po']['prepared_by']) {
            $data['po']['prepared_by']['formatted_name'] =
                formatEmployeeName($data['po']['prepared_by']);
        }

        // Fetch approved by user
        $data['po']['approved_by'] = $this->userModel
            ->where('tenant_id', $tenantId)
            ->find($data['po']['approved_by']);

        if ($data['po']['approved_by']) {
            $data['po']['approved_by']['formatted_name'] =
                formatEmployeeName($data['po']['approved_by']);
        }

        $rs = [];
        $projects = [];

        // Fetch ALL RS records linked to this PO
        $rs_temp = $this->rsModel
            ->select('rs.*')
            ->join('po_rs', 'po_rs.rs_id = rs.id')
            ->where('po_rs.po_id', $id)
            ->where('po_rs.tenant_id', $tenantId)
            ->where('rs.tenant_id', $tenantId)
            ->orderBy('rs.rs_no', 'ASC')
            ->findAll();

        foreach ($rs_temp as $value2) {

            $rs[] = [
                'id' => $value2['id'],
                'rs_no' => $value2['rs_no']
            ];

            $project_temp = $this->projectModel
                ->where('tenant_id', $tenantId)
                ->find($value2['project_id']);

            if ($project_temp) {
                $projects[] = $project_temp['code'];
            }
        }

        $data['po']['rs_nos'] = $rs;
        $data['po']['projects'] = array_unique($projects);
        // foreach ($rs_temp as $value2) {

        //     $rs[] = [
        //         'id' => $value2['id'],
        //         'rs_no' => $value2['rs_no']
        //     ];

        //     $project_temp = $this->projectModel
        //         ->where('tenant_id', $tenantId)
        //         ->find($value2['project_id']);

        //     if ($project_temp) {
        //         $projects[] = $project_temp['code'];
        //     }
        // }

        // $data['po']['rs_nos'] = $rs;
        // $data['po']['projects'] = array_unique($projects);

        $data['page_name'] = 'PO';
        $data['page'] = $page;
        $data['search'] = $search;

        return view('po/edit', $data);
    }


    // public function view($id,$page,$search='')
    // {
    //     $data['title'] = 'View Purchase Order Slip';
    //     $data['po'] = $this->poModel->find($id);       

    //     $data['po']['rs'] =  $this->rsModel->find( $data['po']['rs_id']);     
    //     $data['po']['project'] =  @$this->projectModel->find( @$data['po']['rs']['project_id']);  
    //     $data['po']['supplier'] =  $this->supplierModel->find( $data['po']['supplier_id']); 
    //     // $data['po']['rs'] =  $this->rsModel->find( $data['po']['rs_id']); 
    //     // $data['po']['prepared_by'] =  $this->userModel->find( $data['po']['prepared_by']);  
    //     // $data['po']['prepared_by']['formatted_name'] =  formatEmployeeName($data['po']['prepared_by']); 
    //     // $data['po']['approved_by'] =  $this->userModel->find( $data['po']['approved_by']); 
    //     // $data['po']['approved_by']['formatted_name'] =  formatEmployeeName($data['po']['approved_by']); 

    //     $data['po']['prepared_by'] =  $this->userModel->find( $data['po']['prepared_by']);  
    //     if ($data['po']['prepared_by']) $data['po']['prepared_by']['formatted_name'] =  formatEmployeeName($data['po']['prepared_by']); 
    //     $data['po']['approved_by'] =  $this->userModel->find( $data['po']['approved_by']); 
    //     if ($data['po']['approved_by']) $data['po']['approved_by']['formatted_name'] =  formatEmployeeName($data['po']['approved_by']); 

    //     $rs=[];
    //     $projects=[];
    //     $rs_temp = $this->rsModel
    //         ->select('rs.*')
    //         ->join('po','po.rs_id=rs.id','LEFT')
    //         ->where(['po.po_no'=>$data['po']['po_no']])
    //         ->findAll();

    //     foreach ($rs_temp as $key2 => $value2) {
    //         array_push($rs,['id'=>$value2['id'],'rs_no'=>$value2['rs_no']]);
    //         $project_temp =  $this->projectModel->find($value2['project_id']);
    //         array_push($projects,$project_temp['code']);
    //     }

    //     // $po['rs'] = [
    //     //     ['id' => 1, 'rs_no' => 'RS-001'],
    //     //     ['id' => 2, 'rs_no' => 'RS-002'],
    //     //     ['id' => 3, 'rs_no' => 'RS-003']
    //     // ];

    //     $data['po']['rs_nos'] = $rs;
    //     $projects = array_unique($projects);
    //     $data['po']['projects'] = $projects;
    //     // dd($data);

    //     $data['page_name'] = 'PO';
    //     $data['page'] = $page;
    //     $data['search'] = $search;
        
    //     return view('po/view', $data);
    // }


    public function view($id, $page, $search = '')
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('po'))
                ->with('error', 'Invalid tenant.');
        }

        $data['title'] = 'View Purchase Order Slip';

        // Get PO header
        $po = $this->poModel
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$po) {
            return redirect()->to(base_url('po'))
                ->with('error', 'Purchase Order not found.');
        }

        // Supplier
        $po['supplier'] = $this->supplierModel
            ->where('tenant_id', $tenantId)
            ->find($po['supplier_id']);

        // Prepared by
        $po['prepared_by'] = $this->userModel
            ->find($po['prepared_by']);

        if ($po['prepared_by']) {
            $po['prepared_by']['formatted_name'] =
                formatEmployeeName($po['prepared_by']);
        }

        // Approved by
        $po['approved_by'] = $this->userModel
            ->find($po['approved_by']);

        if ($po['approved_by']) {
            $po['approved_by']['formatted_name'] =
                formatEmployeeName($po['approved_by']);
        }

        // Get all RS linked to this PO
        $rs_temp = $this->rsModel
            ->select('rs.*')
            ->join('po_rs', 'po_rs.rs_id = rs.id')
            ->where('po_rs.po_id', $po['id'])
            ->where('po_rs.tenant_id', $tenantId)
            ->where('rs.tenant_id', $tenantId)
            ->orderBy('rs.rs_no', 'ASC')
            ->findAll();

        $rs = [];
        $projects = [];

        foreach ($rs_temp as $value) {

            $rs[] = [
                'id' => $value['id'],
                'rs_no' => $value['rs_no']
            ];

            // Get associated project
            $project = $this->projectModel
                ->where('id', $value['project_id'])
                ->where('tenant_id', $tenantId)
                ->first();

            if ($project && !empty($project['code'])) {
                $projects[] = $project['code'];
            }
        }

        $po['rs_nos'] = $rs;
        $po['projects'] = array_values(array_unique($projects));

        $data['po'] = $po;

        $data['page_name'] = 'PO';
        $data['page'] = $page;
        $data['search'] = $search;

        return view('po/view', $data);
    }

    

    public function test()
    {
        $data['title'] = 'Add PO';
        $data['page_name'] = 'PO'; 

        return view('po/test', $data);
    }

    // public function delete($po_no,$page='',$search='')
    // {
    //     //Deduct to qty_ordered field under rsdetail first before deleting     
    //     $pos = $this->poModel->where(['po_no'=>$po_no])->findAll();

    //     foreach ($pos as $key => $po) {
         
    //         $podetail = $this->podetailModel->where(['po_id'=>$po['id']])->findAll();
    //         foreach ($podetail as $key => $item) {
    //             $rsdetail_id = $this->rsdetailModel->where(['rs_id'=>$po['rs_id'],'item_id'=>$item['item_id']])->findAll();
                

    //             if (@$rsdetail_id[0]['id']){
    //                 $this->rsdetailModel->update( @$rsdetail_id[0]['id'],
    //                 [
    //                     'qty_ordered'=> (@$rsdetail_id[0]['qty_ordered'] - @$item['qty']) 
    //                 ]);
    //             }
    //         }

    //         //Delete PO
    //         $this->poModel->delete($po['id']);
    //         //Delete items that belong to PO
    //         $this->podetailModel->where('po_id',$po['id'])->delete();
    //     }

    //     return redirect()->to(base_url('/po/?page='.$page.'&search='.$search))->with('success', 'Purchase order deleted successfully');
    // }   



    public function delete($po_no, $page = '', $search = '')
    {
        // Resolve effective tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->back()->with('error', 'Invalid tenant.');
        }

        $db = \Config\Database::connect();

        // Fetch PO records belonging to active tenant
        $pos = $this->poModel
            ->where('po_no', $po_no)
            ->where('tenant_id', $tenantId)
            ->findAll();

        if (empty($pos)) {
            return redirect()->back()->with('error', 'Purchase order not found.');
        }

        // Protect POs with receiving records
        foreach ($pos as $po) {
            $hasRir = $db->table('rir')
                ->where('po_id', $po['id'])
                ->where('tenant_id', $tenantId)
                ->countAllResults();

            if ($hasRir > 0) {
                return redirect()->back()->with(
                    'error',
                    'Cannot delete this Purchase Order because it has existing Receiving Inspection Reports.'
                );
            }
        }

        $db->transBegin();

        try {

            foreach ($pos as $po) {

                // Fetch PO details
                $details = $this->podetailModel
                    ->where('po_id', $po['id'])
                    ->where('tenant_id', $tenantId)
                    ->findAll();

                foreach ($details as $detail) {

                    // Use the originating RS stored in PO detail
                    $rsDetail = $this->rsdetailModel
                        ->where('rs_id', $detail['rs_id'])
                        ->where('item_id', $detail['item_id'])
                        ->where('tenant_id', $tenantId)
                        ->first();

                    if (!$rsDetail) {
                        throw new \RuntimeException(
                            'Unable to locate the corresponding Request Slip item.'
                        );
                    }

                    // Restore ordered quantity
                    $newQtyOrdered = max(
                        0,
                        (float) ($rsDetail['qty_ordered'] ?? 0)
                        - (float) $detail['qty']
                    );

                    $this->rsdetailModel->update(
                        $rsDetail['id'],
                        ['qty_ordered' => $newQtyOrdered]
                    );
                }

                // Delete PO details
                $db->table('po_detail')
                    ->where('po_id', $po['id'])
                    ->where('tenant_id', $tenantId)
                    ->delete();

                // Delete PO-RS relationships
                $db->table('po_rs')
                    ->where('po_id', $po['id'])
                    ->where('tenant_id', $tenantId)
                    ->delete();

                // Delete PO header
                $this->poModel
                    ->where('id', $po['id'])
                    ->where('tenant_id', $tenantId)
                    ->delete();
            }

            if (!$db->transStatus()) {
                throw new \RuntimeException('Database transaction failed.');
            }

            $db->transCommit();

            return redirect()->to(
                base_url('/po/?page=' . $page . '&search=' . $search)
            )->with('success', 'Purchase order deleted successfully.');

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message('error', 'PO deletion failed: ' . $e->getMessage());

            return redirect()->back()->with(
                'error',
                'Unable to delete Purchase Order: ' . $e->getMessage()
            );
        }
    }

    
    

    public function fetchItems()
    {
        $model = new ItemModel();
        $data = $model->select('id, name as text')->orderBy('name', 'ASC')->findAll(); // for Select2 format
        return $this->response->setJSON(['results' => $data]);
    }

    
    public function delete_selected()
    {
        $ids = $this->request->getJSON(true);

        if (empty($ids) || !is_array($ids)) {
            return $this->response->setJSON([
                'status' => 'no_selection'
            ]);
        }

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid tenant context.'
            ]);
        }

        $ids = array_values(array_unique(array_map('intval', $ids)));

        if (in_array(0, $ids, true)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid PO detail selection.'
            ]);
        }

        $db = \Config\Database::connect();

        try {
            $db->transBegin();

            $qtyToRestore = [];
            $detailsToDelete = [];

            // Validate all selected PO details first.
            foreach ($ids as $id) {

                
                
                $detail = $db->table('po_detail')
                    ->where('id', $id)
                    ->where('tenant_id', $tenantId)
                    ->where('is_removed', 0)
                    ->get()
                    ->getRowArray();

                if (!$detail) {
                    throw new \RuntimeException(
                        'Invalid PO detail or tenant ownership.'
                    );
                }

                $po = $db->table('po')
                    ->where('id', $detail['po_id'])
                    ->where('tenant_id', $tenantId)
                    ->get()
                    ->getRowArray();

                if (!$po) {
                    throw new \RuntimeException(
                        'Purchase Order not found.'
                    );
                }

                // Do not delete details from a PO that already has an RIR.
                $hasRir = $db->table('rir')
                    ->where('po_id', $po['id'])
                    ->where('tenant_id', $tenantId)
                    ->countAllResults();

                if ($hasRir > 0 || (float) $detail['qty_delivered'] > 0) {
                    throw new \RuntimeException(
                        'Cannot delete selected items because the Purchase Order already has received or delivered quantities.'
                    );
                }

                $rsId = (int) $detail['rs_id'];
                $itemId = (int) $detail['item_id'];

                if ($rsId <= 0 || $itemId <= 0) {
                    throw new \RuntimeException(
                        'Invalid Request Slip or item reference.'
                    );
                }

                // Find the exact RS detail belonging to this tenant.
                $rsDetail = $db->table('rs_detail')
                    ->where('rs_id', $rsId)
                    ->where('item_id', $itemId)
                    ->where('tenant_id', $tenantId)
                    ->get()
                    ->getRowArray();

                if (!$rsDetail) {
                    throw new \RuntimeException(
                        'Matching Request Slip detail not found.'
                    );
                }

                $rsDetailId = (int) $rsDetail['id'];

                // Aggregate quantities in case multiple selected rows
                // refer to the same RS detail.
                if (!isset($qtyToRestore[$rsDetailId])) {
                    $qtyToRestore[$rsDetailId] = [
                        'qty' => 0,
                        'current_qty_ordered' => (float) $rsDetail['qty_ordered']
                    ];
                }

                $qtyToRestore[$rsDetailId]['qty'] += (float) $detail['qty'];

                $detailsToDelete[] = $id;
            }

            // Restore the ordered quantities.
            foreach ($qtyToRestore as $rsDetailId => $restore) {

                $newQtyOrdered = max(
                    0,
                    $restore['current_qty_ordered'] - $restore['qty']
                );

                $updated = $db->table('rs_detail')
                    ->where('id', $rsDetailId)
                    ->where('tenant_id', $tenantId)
                    ->update([
                        'qty_ordered' => $newQtyOrdered
                    ]);

                if (!$updated && $db->affectedRows() === 0) {
                    // A zero affected-row count can also mean the value
                    // was already equal, so verify the record still exists.
                    $exists = $db->table('rs_detail')
                        ->where('id', $rsDetailId)
                        ->where('tenant_id', $tenantId)
                        ->countAllResults();

                    if (!$exists) {
                        throw new \RuntimeException(
                            'Failed to restore Request Slip quantity.'
                        );
                    }
                }
            }

            // Delete selected PO details only.
            
            $deleted = $db->table('po_detail')
                ->whereIn('id', $detailsToDelete)
                ->where('tenant_id', $tenantId)
                ->where('is_removed', 0)
                ->update([
                    'is_removed' => 1
                ]);

            if ($deleted === false) {
                throw new \RuntimeException(
                    'Failed to delete selected PO details.'
                );
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Database transaction failed.'
                );
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success'
            ]);

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'PO delete_selected failed: ' . $e->getMessage()
            );

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => $e->getMessage()
            ]);
        }
    }


    public function getPO()
    {
        $search = $this->request->getVar('search');
        // $rsModel = new rsModel();

        if ($search) {
            $data = $this->poModel   
                   
            ->like('po_no', $search)
            ->orderBy('po_no', 'ASC')
            ->findAll();
        } else {
            $data = $this->poModel      
        
            ->orderBy('po_no', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }

    
    public function getPO2()
    {
        $search = trim($this->request->getVar('search') ?? '');

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $builder = $this->poModel
            ->select('
                po.po_no,
                projects.code,
                projects.id AS project_id
            ')
            ->join('po_rs', 'po_rs.po_id = po.id')
            ->join('rs', 'rs.id = po_rs.rs_id')
            ->join('projects', 'projects.id = rs.project_id')
            ->where('po.tenant_id', $tenantId)
            ->where('po_rs.tenant_id', $tenantId)
            ->where('rs.tenant_id', $tenantId)
            ->where('projects.tenant_id', $tenantId)
            ->where('po.po_no !=', '')
            ->where('projects.code IS NOT NULL', null, false)
            ->groupBy([
                'po.po_no',
                'projects.id',
                'projects.code'
            ])
            ->orderBy('po.po_no', 'ASC');

        if ($search !== '') {
            $builder->like('po.po_no', $search);
        }

        $data = $builder->findAll();

        return $this->response->setJSON($data);
    }

}
