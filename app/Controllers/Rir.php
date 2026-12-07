<?php
namespace App\Controllers;

use App\Models\rirModel;
use App\Models\rirdetailModel;
use App\Models\poModel;
use App\Models\podetailModel;
use App\Models\rsModel;
use App\Models\rsdetailModel;
use App\Models\projectModel;
use App\Models\clientModel;
use App\Models\contractorModel;
use App\Models\itemModel;
use App\Models\UnitModel;
use App\Models\categoryModel;
use App\Models\UserModel;
use App\Models\SupplierModel;
use App\Models\projectmaterialModel;
use App\Models\stockcardModel;
use App\Models\stockcarddetailModel;
use App\Models\RirPoDetailModel;
use CodeIgniter\Controller;
use Config\Database;

class RIR extends Controller
{   
    protected $rirModel;
    protected $rirdetailModel;
    protected $poModel;
    protected $podetailModel;
    protected $rsModel;
    protected $rsdetailModel;
    protected $projectModel;   
    protected $clientModel;
    protected $contractorModel;
    protected $itemModel;
    protected $unitModel;
    protected $categoryModel;
    protected $userModel;
    protected $supplierModel;
    protected $projectmaterialModel;
    protected $stockcardModel;
    protected $stockcarddetailModel;
    protected $rirPoDetailModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->rirModel = new rirModel();
        $this->rirdetailModel = new rirdetailModel();
        $this->poModel = new poModel();
        $this->podetailModel = new podetailModel();
        $this->rsModel = new rsModel();
        $this->rsdetailModel = new rsdetailModel();
        $this->projectModel = new projectModel();
        $this->clientModel = new clientModel();
        $this->contractorModel = new contractorModel();
        $this->itemModel = new itemModel();
        $this->unitModel = new UnitModel();
        $this->categoryModel = new categoryModel();
        $this->userModel = new UserModel();
        $this->supplierModel = new SupplierModel();
        $this->stockcardModel = new stockcardModel();
        $this->stockcarddetailModel = new stockcarddetailModel();
        $this->projectmaterialModel = new projectmaterialModel();
        $this->rirPoDetailModel = new RirPoDetailModel();
    }

    public function search()
    {
        $status = '';

        //status is array. used implode to transform into a delimited string 
        if (!empty($this->request->getVar('status')))
            $status = implode(",",$this->request->getVar('status'));

        return redirect()->to(base_url('/rir?search=' . $this->request->getVar('search') . 
            "&project=" . $this->request->getVar('project') . "&status=". $status ));
    }

    // public function index()
    // {
    //     $data['title'] = 'RIR List';       

    //     // Load RIR Model
    //     $model = new RirModel(); 

    //     // Default search term is empty
    //     $project_ = $this->request->getGet('project') ?? '';
    //     $searchTerm = $this->request->getGet('search') ?? '';
    //     $searchTerm = ($searchTerm  == '00000') ? '' : $searchTerm; 

    //     $status = $this->request->getGet('status') ?? '';
        
    //     $data['status'] = explode(',',$status);

    //     if (!empty($searchTerm) || !empty($project_) || !empty($status)){
    //         // Paginate results, passing search term as filter
    //         // $data['rir'] = $model->search($project_,$searchTerm, $status);
    //         $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

    //         $tenantId = $isSuperAdmin
    //             ? (int) session()->get('active_tenant_id')
    //             : (int) session()->get('tenant_id');

    //         $data['rir'] = $model->search(
    //             $project_,
    //             $searchTerm,
    //             $status,
    //             $tenantId
    //         );
            
    //         // dd($data);
    //         foreach ($data['rir'] as $key => $value) {
    //             $status=[];
    //             $projects = [];
    //             // $project_ids = [];
    //             $pos = [];
    //             $rss = [];

    //             if (!empty($value['rs_project_id'])){
    //                 $data['rs'][$key]['project'] = $this->projectModel->find($value['rs_project_id']);
    //             }else{
    //                 $data['rs'][$key]['project'] = $this->projectModel->find(@$value['jo_project_id']);
    //             }

    //             $rirs = $this->rirModel->where(['control_no'=>@$value['control_no'],'po_id'=>@$value['po_id']])->findAll();
              
    //             foreach ($rirs as $key2 => $value2){
    //                 //rir_status is View
    //                 $result = $this->rirdetailModel
    //                     ->select('
    //                         rir_status.status
    //                     ')
    //                     ->join('rir_status', 'rir_status.rir_id = rir_detail.rir_id', 'LEFT')                    
    //                     ->where('rir_detail.rir_id', $value2['id'])
    //                     ->first();          


    //                 $status = $result['status'];        
    //                 $color=''; 
    //                 if ($value2['cancelled']) $status = "Cancelled";           
    //                 if ($status=="Completed")   $color = 'green';
    //                 if ($status=="Pending")     $color = 'orange';
    //                 if ($status=="Cancelled")   $color = 'red';
    //                 if (empty($status)) {
    //                     $color = 'green';
    //                     $status = 'Completed';
    //                 } 

    //                 $po = $this->poModel->find($value2['po_id']);
    //                 array_push($pos, '<a href="'.base_url('po/edit/'.@$po['id']. '/1') .'">' .@$po['po_no'] . '</a>');

    //                 $rs = $this->rsModel->find(@$po['rs_id']);
    //                 array_push($rss, '<a href="'.base_url('rs/edit/'.@$rs['id']) .'/1">' .@$rs['rs_no'] . '</a>');

    //                 $project = $this->projectModel->find(@$rs['project_id']);
    //                 // array_push($project_ids, @$rs['project_id']);
    //                 array_push($projects, '<a href="'.base_url('projects/edit/'.@$project['id']) .'">' .@$project['code'] . '</a>');
    //             }
                
    //             // dd($pos);
    //             $data['rir'][$key]['pos'] = implode(", ", array_unique( $pos));
    //             $data['rir'][$key]['rss'] = implode(", ", $rss);
    //             $data['rir'][$key]['projects'] = implode(", ", array_unique ($projects));


                
    //             // if (count($project_ids) == 1){
    //             //     $data['rir'][$key]['project_ids'] = array_unique($project_ids)[0];
    //             // }else{
    //             //     $data['rir'][$key]['project_ids'] =0; //if multiple projects, then we have a problem
    //             // }

    //             $result = $this->rirdetailModel
    //                     ->select('
    //                         rir_status.status
    //                     ')
    //                     ->join('rir_status', 'rir_status.rir_id = rir_detail.rir_id', 'LEFT')                    
    //                     ->where('rir_detail.rir_id', $value['id'])
    //                     ->first();          

    //                 $status = $result['status'];
    //                 if ($value['cancelled']) $status = "Cancelled";
    //                 if ($status=="Completed")   $color = 'green';
    //                 if ($status=="Pending")     $color = 'orange';
    //                 if ($status=="Cancelled")   $color = 'red';
    //                 if (empty($status)) {
    //                     $color = 'green';
    //                     $status = 'Completed';
    //                 }
                    
    //             $data['rir'][$key]['status'] = $status;
    //             $data['rir'][$key]['color'] = $color;
    //         }
    //     }

        

    //     // Pass pager
    //     $data['pager'] = $model->pager;
    //     $data['search'] = $searchTerm;
    //     $data['page_name'] = 'RIR';

    //     $page = $this->request->getGet('page') ?? 1;
    //     $data['page'] = $page;
    //     $data['project'] = $project_;

    //     // dd($data);
        
    //     // Return the view with the data
    //     return view('rir/index', $data);
    // }


    public function index()
    {
        $data['title'] = 'RIR List';

        // Resolve effective tenant.
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('rir'))
                ->with('error', 'Invalid tenant.');
        }

        // Search filters.
        $project_ = $this->request->getGet('project') ?? '';
        $searchTerm = $this->request->getGet('search') ?? '';
        $searchTerm = ($searchTerm == '00000') ? '' : $searchTerm;
        $statusFilter = $this->request->getGet('status') ?? '';

        $data['status'] = explode(',', $statusFilter);
        $data['rs'] = [];

        // Always load results, including when no filters are selected.
        $model = new RirModel();

        $data['rir'] = $model->search(
            $project_,
            $searchTerm,
            $statusFilter,
            $tenantId
        );

        foreach ($data['rir'] as $key => $value) {

            $pos = [];
            $rss = [];
            $projects = [];

            /*
            * Resolve the project's information.
            * Prefer the RS project; otherwise use the JO project.
            */
            $projectId = !empty($value['rs_project_id'])
                ? (int) $value['rs_project_id']
                : (int) ($value['jo_project_id'] ?? 0);

            $data['rs'][$key]['project'] = null;

            if ($projectId > 0) {
                $data['rs'][$key]['project'] = $this->projectModel
                    ->where('tenant_id', $tenantId)
                    ->find($projectId);
            }

            /*
            * Retrieve RIR records sharing the same control number
            * and PO, scoped to the current tenant.
            */
            $rirs = $this->rirModel
                ->where('control_no', $value['control_no'])
                ->where('po_id', $value['po_id'])
                ->where('tenant_id', $tenantId)
                ->findAll();

            foreach ($rirs as $value2) {

                // Get the associated PO.
                $po = $this->poModel
                    ->where('tenant_id', $tenantId)
                    ->find($value2['po_id']);

                if (!$po) {
                    continue;
                }

                // PO link.
                $pos[] = '<a href="' .
                    base_url('po/edit/' . $po['id'] . '/1') .
                    '">' . esc($po['po_no']) . '</a>';

                /*
                * Retrieve ALL RS records linked to this PO.
                * Do not rely on the legacy po.rs_id field.
                */
                $rsRecords = $this->rsModel
                    ->select('rs.*')
                    ->join(
                        'po_rs',
                        'po_rs.rs_id = rs.id'
                    )
                    ->where('po_rs.po_id', $po['id'])
                    ->where('po_rs.tenant_id', $tenantId)
                    ->where('rs.tenant_id', $tenantId)
                    ->orderBy('rs.rs_no', 'ASC')
                    ->findAll();

                foreach ($rsRecords as $rs) {

                    // RS link.
                    $rss[] = '<a href="' .
                        base_url('rs/edit/' . $rs['id'] . '/1') .
                        '">' . esc($rs['rs_no']) . '</a>';

                    // Resolve project through RS, or associated JO.
                    $rsProjectId = (int) ($rs['project_id'] ?? 0);

                    if ($rsProjectId <= 0 && !empty($rs['jo_id'])) {
                        $jo = $this->joModel
                            ->where('tenant_id', $tenantId)
                            ->find($rs['jo_id']);

                        $rsProjectId = (int) ($jo['project_id'] ?? 0);
                    }

                    if ($rsProjectId > 0) {
                        $project = $this->projectModel
                            ->where('tenant_id', $tenantId)
                            ->find($rsProjectId);

                        if ($project) {
                            $projects[] = '<a href="' .
                                base_url('projects/edit/' . $project['id']) .
                                '">' . esc($project['code']) . '</a>';
                        }
                    }
                }
            }

            // Remove duplicate links.
            $data['rir'][$key]['pos'] = implode(
                ', ',
                array_unique($pos)
            );

            $data['rir'][$key]['rss'] = implode(
                ', ',
                array_unique($rss)
            );

            $data['rir'][$key]['projects'] = implode(
                ', ',
                array_unique($projects)
            );

            /*
            * RIR status:
            * No separate status table exists.
            * Use the cancelled field from the RIR record.
            */
            if ((int) $value['cancelled'] === 1) {
                $status = 'Cancelled';
                $color = 'red';
            } else {
                $status = 'Completed';
                $color = 'green';
            }

            $data['rir'][$key]['status'] = $status;
            $data['rir'][$key]['color'] = $color;
        }

        // Pagination and view data.
        $data['pager'] = $model->pager;
        $data['search'] = $searchTerm;
        $data['page_name'] = 'RIR';

        $data['page'] = $this->request->getGet('page') ?? 1;
        $data['project'] = $project_;

        return view('rir/index', $data);
    }


    public function fetch()
    {
        $rir_id = $this->request->getGet('rir_id');  
        $project = $this->request->getGet('project'); 
        
        $temp = $this->rirModel->find($rir_id);

        $rir_detail_temp=[];
        $rir_details=[];
        // $rirs = $this->rirModel->where(['control_no'=>$temp['control_no']])->findAll();
        $rirs = $this->rirModel
            ->join('po', 'po.id=rir.po_id', 'LEFT')
            ->join('rs', 'rs.id=po.rs_id', 'LEFT')
            ->where(['rir.control_no'=>$temp['control_no'], 'rs.project_id'=>$project])
            ->findAll();

        foreach ($rirs as $key2 => $rir) {

            // $rir_id = $rir['id'];
            // $rir_detail = $this->rirdetailModel->search('rir_id',$rir_id);
            $rir_detail = $this->rirModel
                ->select('rir_detail.*')
                ->join('rir_detail', 'rir.id=rir_detail.rir_id', 'LEFT')
                ->join('po', 'po.id=rir.po_id', 'LEFT')
                ->join('rs', 'rs.id=po.rs_id', 'LEFT')
                ->where(['rir.control_no'=>$temp['control_no'], 'rs.project_id'=>$project])
                ->findAll();

            $rir['po']          = $this->poModel->find($rir['po_id']);
            $rir['po']['rs']    = $this->rsModel->find($rir['po']['rs_id']);
            
            foreach ($rir_detail as $key => $value) {
                $rir_detail[$key]['item']        = $this->itemModel->find($value['item_id']);
                
                $rs_detail = $this->rsdetailModel
                ->where(['rs_id'=>$rir['po']['rs']['id'], 'item_id'=>$value['item_id']])
                ->findAll();

                // $rir_detail[$key]['category']    = $this->categoryModel->find($rs_detail[0]['category_id']);
                // $rir_detail[$key]['unit']        = $this->unitModel->find($rs_detail[0]['unit_id']);

                $rir_detail[$key]['category']    = $this->categoryModel->find($rir_detail[$key]['item']['category_id']);

                if (@$rs_detail[$key]['unit_id']){
                    $rir_detail[$key]['unit']        = $this->unitModel->find($rs_detail[$key]['unit_id']);
                }else{
                    $rir_detail[$key]['unit']        = $this->unitModel->find($rir_detail[$key]['item']['unit_id']);
                }

                array_push($rir_detail_temp, $rir_detail[$key]);
            }

           
        }
        // array_push($rir_details, $rir_detail_temp);

        
        return $this->response->setJSON( $rir_detail_temp );

    }
  
    

    public function create() 
    {
        $data['title'] = 'Add RIR';
        $data['page_name'] = 'RIR';

        return view('rir/create', $data);
    }
    
    
    
    public function store()
    {
        $db = \Config\Database::connect();

        $data = $this->request->getJSON();

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid request payload.'
            ]);
        }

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

        $controlNo = $this->getValueByName($data, 'control_no');
        $poNo = $this->getValueByName($data, 'po_no');

        $inspectedBy = (int) $this->getValueByName($data, 'inspected_by');
        $approvedBy = (int) $this->getValueByName($data, 'approved_by');

        $materials = $this->getValueByName($data, 'materials');

        if (!$controlNo || !$poNo) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'RIR Control No. and PO No. are required.'
            ]);
        }

        if (!$inspectedBy || !$approvedBy) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Inspected By and Approved By fields are mandatory!'
            ]);
        }

        if (!is_array($materials) || empty($materials)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'No materials were submitted.'
            ]);
        }

        // Find PO belonging to the active tenant.
        $po = $this->poModel
            ->where('po_no', $poNo)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$po) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Purchase Order not found for this tenant.'
            ]);
        }

        // Get all projects associated with this PO.
        $projectRows = $db->table('po_rs')
            ->select('rs.project_id')
            ->join('rs', 'rs.id = po_rs.rs_id')
            ->where('po_rs.po_id', $po['id'])
            ->where('po_rs.tenant_id', $tenantId)
            ->where('rs.tenant_id', $tenantId)
            ->get()
            ->getResultArray();

        $projectIds = array_values(array_unique(array_filter(
            array_column($projectRows, 'project_id')
        )));

        if (empty($projectIds)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'No valid projects are associated with this PO.'
            ]);
        }

        // Check duplicate control number within the PO's projects.
        $existing = $this->rirModel
            ->select('rir.id')
            ->join('po_rs', 'po_rs.po_id = rir.po_id')
            ->join('rs', 'rs.id = po_rs.rs_id')
            ->where('rir.control_no', $controlNo)
            ->where('rir.tenant_id', $tenantId)
            ->where('po_rs.tenant_id', $tenantId)
            ->where('rs.tenant_id', $tenantId)
            ->whereIn('rs.project_id', $projectIds)
            ->first();

        if ($existing) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'RIR No. is already in use for one of these projects.'
            ]);
        }

        try {

            $db->transBegin();

            // Insert one RIR header for the selected PO.
            $inserted = $this->rirModel->insert([
                'document_no'      => $this->getValueByName($data, 'document_no'),
                'revision_no'      => $this->getValueByName($data, 'revision_no'),
                'effectivity_date' => $this->getValueByName($data, 'effectivity_date'),
                'page_no'          => $this->getValueByName($data, 'page_no'),
                'date_received'    => $this->getValueByName($data, 'date_received'),
                'po_id'            => $po['id'],
                'control_no'       => $controlNo,
                'dr_no'            => $this->getValueByName($data, 'dr_no'),
                'mrs_no'           => $this->getValueByName($data, 'mrs_no'),
                'mrs_date'         => $this->getValueByName($data, 'mrs_date'),
                'inspected_by'     => $inspectedBy,
                'approved_by'      => $approvedBy,
                'cancelled'        => $this->getValueByName($data, 'cancelled') ? 1 : 0,
                'date_cancelled'   => $this->getValueByName($data, 'date_cancelled'),
                'created_by'       => (int) session()->get('user_id'),
                'tenant_id'        => $tenantId
            ]);

            if (!$inserted) {
                throw new \Exception('Failed to save RIR header.');
            }

            $rirId = $this->rirModel->getInsertID();

            if (!$rirId) {
                throw new \Exception('Could not retrieve the new RIR ID.');
            }

            // Save materials and FIFO allocations.
            $res = $this->storeMaterials(
                $rirId,
                $po['id'],
                $materials
            );

            // storeMaterials currently returns a JSON response.
            $materialResult = $res->getJSON(true);

            if (
                !is_array($materialResult) ||
                ($materialResult['status'] ?? '') !== 'success'
            ) {
                
                $materialResult = json_decode($res->getBody(), true);

                if (!is_array($materialResult) ||
                    ($materialResult['status'] ?? '') !== 'success'
                ) {
                    throw new \Exception(
                        $materialResult['msg'] ?? 'Failed to save RIR materials.'
                    );
                }
            }

            if ($db->transStatus() === false) {
                throw new \Exception('Database transaction failed.');
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success',
                'msg' => 'RIR saved successfully.',
                'rir_id' => $rirId
            ]);

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message('error', 'RIR store: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => $e->getMessage()
            ]);
        }
    }
  

    
    public function storeMaterials($rir_id, $po_id, $rows, $update = false)
    {
        $db = \Config\Database::connect();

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

        if (!is_array($rows)) {
            $rows = [];
        }

        try {

            $db->transBegin();

            // Validate RIR header.
            $rir = $this->rirModel
                ->where('id', $rir_id)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$rir || (int) $rir['po_id'] !== (int) $po_id) {
                throw new \Exception('Invalid RIR or PO reference.');
            }

            // Validate PO.
            $po = $this->poModel
                ->where('id', $po_id)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$po) {
                throw new \Exception('Purchase Order not found.');
            }

            foreach ($rows as $row) {

                $itemId = (int) ($row->item_id ?? 0);
                $qty = (float) ($row->qty ?? 0);
                $price = (float) ($row->price ?? 0);
                $amount = (float) ($row->amount ?? 0);
                $detailId = (int) ($row->id ?? 0);

                if ($itemId <= 0 || $qty <= 0) {
                    throw new \Exception('Invalid material or received quantity.');
                }

                // Validate item ownership.
                $item = $this->itemModel
                    ->where('id', $itemId)
                    ->where('tenant_id', $tenantId)
                    ->first();

                if (!$item) {
                    throw new \Exception('Invalid item or tenant ownership.');
                }

                /*
                * EDIT EXISTING RIR DETAIL
                * Reverse its previous allocations first.
                */
                if ($detailId > 0) {

                    $existingDetail = $this->rirdetailModel
                        ->where('id', $detailId)
                        ->where('rir_id', $rir_id)
                        ->where('tenant_id', $tenantId)
                        ->first();

                    if (!$existingDetail) {
                        throw new \Exception(
                            'RIR detail not found or does not belong to this RIR.'
                        );
                    }

                    $allocations = $this->rirPoDetailModel
                        ->where('rir_detail_id', $detailId)
                        ->where('tenant_id', $tenantId)
                        ->findAll();

                    if ((float) $existingDetail['qty'] > 0 && empty($allocations)) {
                        throw new \Exception(
                            'Previous allocation records are missing for RIR detail #' . $detailId .
                            '. Please reconcile this record before editing.'
                        );
                    }

                    foreach ($allocations as $allocation) {

                        // Restore PO delivered quantity.
                        $poDetail = $this->podetailModel
                            ->where('id', $allocation['po_detail_id'])
                            ->where('tenant_id', $tenantId)
                            ->first();

                        if (!$poDetail) {
                            throw new \Exception('Allocated PO detail not found.');
                        }

                        $newDelivered = (float) $poDetail['qty_delivered']
                            - (float) $allocation['qty'];

                        if ($newDelivered < -0.00001) {
                            throw new \Exception('Invalid PO delivered quantity during reversal.');
                        }

                        if (!$this->podetailModel->update($poDetail['id'], [
                            'qty_delivered' => max(0, $newDelivered)
                        ])) {
                            throw new \Exception('Failed to restore PO delivered quantity.');
                        }

                        // Reverse the corresponding stockcard movement.
                        

                        $stockcardDetailId = (int) ($allocation['stockcard_detail_id'] ?? 0);

                        // Every allocation must have a corresponding stockcard movement.
                        if ($stockcardDetailId <= 0) {
                            throw new \Exception(
                                'Missing stockcard movement reference for allocation ID ' .
                                $allocation['id'] . '. Please reconcile before editing.'
                            );
                        }

                        $movement = $this->stockcarddetailModel
                            ->select('stock_card_detail.*')
                            ->join(
                                'stock_cards',
                                'stock_cards.id = stock_card_detail.stock_card_id'
                            )
                            ->where('stock_card_detail.id', $stockcardDetailId)
                            ->where('stock_card_detail.rir_id', $rir_id)
                            ->where('stock_cards.tenant_id', $tenantId)
                            ->first();

                        // Never silently skip a missing movement.
                        if (!$movement) {
                            throw new \Exception(
                                'Stockcard movement #' . $stockcardDetailId .
                                ' was not found or does not belong to this RIR and tenant. ' .
                                'Please reconcile before editing.'
                            );
                        }

                        // Verify movement tenant ownership when tenant_id is populated.
                        if (
                            !empty($movement['tenant_id']) &&
                            (int) $movement['tenant_id'] !== $tenantId
                        ) {
                            throw new \Exception('Stockcard tenant mismatch.');
                        }

                        // Do not reverse stock already withdrawn.
                        if ((float) $movement['qty_withdrawn'] > 0) {
                            throw new \Exception(
                                'Cannot edit this material. Some received quantity has already been withdrawn.'
                            );
                        }

                        // Delete the movement only after all validations pass.
                        if (!$this->stockcarddetailModel->delete($stockcardDetailId)) {
                            throw new \Exception('Failed to reverse stockcard movement.');
                        }

                    }

                    // Remove previous allocation records.
                    if (!$this->rirPoDetailModel
                        ->where('rir_detail_id', $detailId)
                        ->where('tenant_id', $tenantId)
                        ->delete()) {

                        throw new \Exception('Failed to remove previous allocations.');
                    }

                    // Update existing RIR detail.
                    if (!$this->rirdetailModel->update($detailId, [
                        'item_id' => $itemId,
                        'qty' => $qty,
                        'price' => $price,
                        'amount' => $amount,
                        'stockcard_detail_id' => null
                    ])) {
                        throw new \Exception('Failed to update RIR detail.');
                    }

                    $rirDetailId = $detailId;

                } else {

                    // Insert new RIR detail.
                    $inserted = $this->rirdetailModel->insert([
                        'rir_id' => $rir_id,
                        'item_id' => $itemId,
                        'qty' => $qty,
                        'price' => $price,
                        'amount' => $amount,
                        'stockcard_detail_id' => null,
                        'tenant_id' => $tenantId
                    ]);

                    if (!$inserted) {
                        throw new \Exception('Failed to insert RIR detail.');
                    }

                    $rirDetailId = $this->rirdetailModel->getInsertID();
                }

                /*
                * FIFO ALLOCATION
                */
                $allocations = $this->allocateDelivery(
                    $po_id,
                    $itemId,
                    $qty,
                    $tenantId
                );

                if ($allocations === false || empty($allocations)) {
                    throw new \Exception(
                        'Insufficient remaining PO quantity for item: ' . ($item['description'] ?? ('Item ID ' . $itemId))
                    );
                }

                $stockcardMovementIds = [];

                // foreach ($allocations as $allocation) {

                //     // Find the stockcard for this specific project.
                //     $stockcard = $this->stockcardModel
                //         ->where('project_id', $allocation['project_id'])
                //         ->where('item_id', $itemId)
                //         ->where('tenant_id', $tenantId)
                //         ->first();

                //     if (!$stockcard) {
                //         throw new \Exception(
                //             'Stockcard not found for project ID ' .
                //             $allocation['project_id'] . ', item ' . $itemId
                //         );
                //     }

                foreach ($allocations as $allocation) {

                    // Find the stockcard for this project and item.
                    $stockcard = $this->stockcardModel
                        ->where('project_id', $allocation['project_id'])
                        ->where('item_id', $itemId)
                        ->where('tenant_id', $tenantId)
                        ->first();

                    // Create the stockcard if it does not exist.
                    if (!$stockcard) {

                        $stockcardData = [
                            'project_id' => $allocation['project_id'],
                            'item_id'    => $itemId,
                            'tenant_id'  => $tenantId
                        ];

                        $stockcardId = $this->stockcardModel->insert($stockcardData);

                        if (!$stockcardId) {
                            throw new \Exception(
                                'Failed to create stockcard for project ID ' .
                                $allocation['project_id'] . ', item ' . $itemId
                            );
                        }

                        $stockcard = $this->stockcardModel->find($stockcardId);

                        if (!$stockcard) {
                            throw new \Exception('Unable to retrieve newly created stockcard.');
                        }
                    }

                    // Create project-specific stockcard movement.
                    $movementInserted = $this->stockcarddetailModel->insert([
                        'stock_card_id' => $stockcard['id'],
                        'movement_type' => 'IN',
                        'ref_no' => $rir['dr_no'],
                        'quantity' => $allocation['qty'],
                        'unit_price' => $price,
                        'supplier_id' => $allocation['supplier_id'],
                        'rir_id' => $rir_id,
                        'reference' => 'RIR',
                        'remarks' => '',
                        'date' => $rir['date_received'],
                        'tenant_id' => $tenantId
                    ]);

                    if (!$movementInserted) {
                        throw new \Exception('Failed to create stockcard movement.');
                    }

                    $stockcardDetailId = $this->stockcarddetailModel->getInsertID();

                    $stockcardMovementIds[] = $stockcardDetailId;

                    // Save allocation record.
                    $allocationInserted = $this->rirPoDetailModel->insert([
                        'rir_detail_id' => $rirDetailId,
                        'po_detail_id' => $allocation['po_detail_id'],
                        'stockcard_detail_id' => $stockcardDetailId,
                        'qty' => $allocation['qty'],
                        'tenant_id' => $tenantId
                    ]);

                    if (!$allocationInserted) {
                        throw new \Exception('Failed to save RIR allocation.');
                    }

                    // Increase delivered quantity for this PO detail.
                    $poDetail = $this->podetailModel
                        ->where('id', $allocation['po_detail_id'])
                        ->where('tenant_id', $tenantId)
                        ->first();

                    if (!$poDetail) {
                        throw new \Exception('PO detail disappeared during allocation.');
                    }

                    $newDelivered = (float) $poDetail['qty_delivered']
                        + (float) $allocation['qty'];

                    if ($newDelivered > (float) $poDetail['qty'] + 0.00001) {
                        throw new \Exception('Delivered quantity exceeds ordered quantity.');
                    }

                    if (!$this->podetailModel->update($poDetail['id'], [
                        'qty_delivered' => $newDelivered
                    ])) {
                        throw new \Exception('Failed to update PO delivered quantity.');
                    }
                }

                // Keep the legacy field populated when there is only one movement.
                $legacyStockcardId = count($stockcardMovementIds) === 1
                    ? $stockcardMovementIds[0]
                    : null;

                if (!$this->rirdetailModel->update($rirDetailId, [
                    'stockcard_detail_id' => $legacyStockcardId
                ])) {
                    throw new \Exception('Failed to update RIR stockcard reference.');
                }
            }

            if ($db->transStatus() === false) {
                throw new \Exception('Database transaction failed.');
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success',
                'msg' => 'RIR materials saved successfully.'
            ]);

        } 
        // catch (\Throwable $e) {

        //     $db->transRollback();

        //     log_message('error', 'RIR storeMaterials: ' . $e->getMessage());

        //     return $this->response->setJSON([
        //         'status' => 'error',
        //         'msg' => $e->getMessage()
        //     ]);
        // }
        catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'RIR storeMaterials ERROR: ' . $e->getMessage() .
                ' | FILE: ' . $e->getFile() .
                ' | LINE: ' . $e->getLine()
            );

            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => $e->getMessage()
            ]);
        }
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

    

    // public function updateQtyDelivered($po_id,$item_id,$qty,$orig_qty=0){        
    //     $po_detail = $this->podetailModel
    //         ->where(['po_id'=>$po_id,'item_id'=>$item_id])
    //         ->findAll();
        

    //     if (isset($po_detail[0])){
    //         $qty_delivered = ($po_detail[0]['qty_delivered']-$orig_qty) + $qty;

            

    //         $po_id = $po_detail[0]['id'];
            
    //         $res = $this->podetailModel->update($po_id,[
    //             'qty_delivered'=> $qty_delivered
    //         ]);
    //     }        
    // }

    public function updateQtyDelivered($po_id, $rs_id, $item_id, $qty, $orig_qty = 0)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return false;
        }

        $po_detail = $this->podetailModel
            ->where('po_id', $po_id)
            ->where('rs_id', $rs_id)
            ->where('item_id', $item_id)
            ->where('tenant_id', $tenantId)
            ->where('is_removed', 0)
            ->first();

        if (!$po_detail) {
            return false;
        }

        $newQtyDelivered = ((float) $po_detail['qty_delivered'] - (float) $orig_qty)
            + (float) $qty;

        if ($newQtyDelivered < 0 || $newQtyDelivered > (float) $po_detail['qty']) {
            return false;
        }

        return $this->podetailModel->update($po_detail['id'], [
            'qty_delivered' => $newQtyDelivered
        ]);
    }
    
    private function allocateDelivery($po_id, $item_id, $qty, $tenantId)
    {
        $remainingQty = (float) $qty;
        $allocations = [];

        $poDetails = $this->podetailModel
            ->select([
                'po_detail.id AS po_detail_id',
                'po_detail.qty',
                'po_detail.qty_delivered',
                'po_detail.rs_id',
                'po_detail.item_id',
                'po.supplier_id',
                'rs.rs_no',
                'COALESCE(NULLIF(rs.project_id, 0), jo.project_id) AS project_id'
            ])
            ->join('po', 'po.id = po_detail.po_id')
            ->join('rs', 'rs.id = po_detail.rs_id')
            ->join('jo', 'jo.id = rs.jo_id', 'left')
            ->where('po_detail.po_id', $po_id)
            ->where('po_detail.item_id', $item_id)
            ->where('po_detail.tenant_id', $tenantId)
            ->where('po.tenant_id', $tenantId)
            ->where('rs.tenant_id', $tenantId)
            ->where('is_removed', 0)
            ->orderBy('po_detail.id', 'ASC')
            ->findAll();

        foreach ($poDetails as $detail) {

            if ($remainingQty <= 0) {
                break;
            }

            $availableQty = (float) $detail['qty']
                - (float) $detail['qty_delivered'];

            if ($availableQty <= 0) {
                continue;
            }

            if (empty($detail['project_id'])) {
                return false;
            }

            $allocatedQty = min($remainingQty, $availableQty);

            $allocations[] = [
                'po_detail_id' => (int) $detail['po_detail_id'],
                'project_id'   => (int) $detail['project_id'],
                'supplier_id'  => (int) $detail['supplier_id'],
                'rs_id'        => (int) $detail['rs_id'],
                'qty'          => $allocatedQty
            ];

            $remainingQty -= $allocatedQty;
        }

        if ($remainingQty > 0.00001) {
            return false;
        }

        return $allocations;
    }

    public function edit($id,$page,$search='',$project='')
    {
        $data['title'] = 'Edit RIR Slip';
        $data['rir'] = $this->rirModel->find($id);       

        $data['rir']['po'] = $this->poModel->find($data['rir']['po_id']);
        $data['rir']['po']['rs'] =  $this->rsModel->find( $data['rir']['po']['rs_id']);     
        $data['rir']['po']['rs']['project'] =  $this->projectModel->find( $data['rir']['po']['rs']['project_id']);  
        $data['rir']['po']['supplier'] =  $this->supplierModel->find( $data['rir']['po']['supplier_id']); 
        
        $data['rir']['inspected_by'] =  $this->userModel->find( $data['rir']['inspected_by']);  
        $data['rir']['approved_by'] =  $this->userModel->find( $data['rir']['approved_by']); 

        if ($data['rir']['inspected_by']) $data['rir']['inspected_by']['formatted_name'] = formatEmployeeName($data['rir']['inspected_by']);
        if ($data['rir']['approved_by']) $data['rir']['approved_by']['formatted_name'] = formatEmployeeName($data['rir']['approved_by']);

        // dd($data);

        $data['page_name'] = 'RIR'; 
        $data['page'] = $page;
        $data['search'] = $search;
        $data['project'] = $project;
        
        return view('rir/edit', $data);
    }

    public function view($id,$page,$search='',$project='')
    {
        $data['title'] = 'View RIR Slip';
        $data['rir'] = $this->rirModel->find($id);       

        $data['rir']['po'] = $this->poModel->find($data['rir']['po_id']);
        $data['rir']['po']['rs'] =  $this->rsModel->find( $data['rir']['po']['rs_id']);     
        $data['rir']['po']['rs']['project'] =  $this->projectModel->find( $data['rir']['po']['rs']['project_id']);  
        $data['rir']['po']['supplier'] =  $this->supplierModel->find( $data['rir']['po']['supplier_id']); 
        
        $data['rir']['inspected_by'] =  $this->userModel->find( $data['rir']['inspected_by']);  
        $data['rir']['approved_by'] =  $this->userModel->find( $data['rir']['approved_by']); 

        if ($data['rir']['inspected_by']) $data['rir']['inspected_by']['formatted_name'] = formatEmployeeName($data['rir']['inspected_by']);
        if ($data['rir']['approved_by']) $data['rir']['approved_by']['formatted_name'] = formatEmployeeName($data['rir']['approved_by']);

        // dd($data);

        $data['page_name'] = 'RIR'; 
        $data['page'] = $page;
        $data['search'] = $search;
        $data['project'] = $project;
        
        return view('rir/view', $data);
    }

    public function update($control_no)
    {
        $data=  $this->request->getJSON();       

        // $po_id=$this->getValueByName($data, 'po_no');
        $po_no=$this->getValueByName($data, 'po_no');
        $pos = $this->poModel->where(['po_no'=>$po_no])->findAll();

        // return $this->response->setJSON(['status' => 'debugging', 'pos'=>$pos]);

        foreach ($pos as $key => $po) {
            $po_id =     $po['id'];
            $id = $this->rirModel->where(['po_id'=>$po_id])->findAll()[0]['id'];

            $res = $this->rirModel->update($id, [
                'document_no'               => $this->getValueByName($data, 'document_no'),  
                'revision_no'               => $this->getValueByName($data, 'revision_no'),           
                'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
                'page_no'                   => $this->getValueByName($data, 'page_no'),
                'date_received'             => $this->getValueByName($data, 'date_received'),
                'po_id'                     => $po_id,
                'control_no'                => $this->getValueByName($data, 'control_no'),
                'dr_no'                     => $this->getValueByName($data, 'dr_no'),
                'mrs_no'                    => $this->getValueByName($data, 'mrs_no'),
                'mrs_date'                  => $this->getValueByName($data, 'mrs_date'),                
                'inspected_by'              => (int) $this->getValueByName($data, 'inspected_by'),
                'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
                'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
                'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'), 
                'updated_by'                => (int) session()->get('user_id'),
                'editable' => 0
            
            ]);

            

            if ($res){
                $materials = $this->getValueByName($data, 'materials');
                
                $res=$this->storeMaterials($id, $po_id, $materials, true );
            }
        }

        
        return $this->response->setJSON(['status' => 'success']);
    }

    // public function delete($control_no,$page,$search='',$project='')
    // {
    //     //Deduct to qty_delivered field under rsdetail first before deleting
    //     // $rir = $this->rirModel->find($id);    
    //     $rirs = $this->rirModel->where(['id'=>$control_no])->findAll();

    //     foreach ($rirs as $key => $rir) {
    //         $id = $rir['id'];
        

    //         $rirdetail = $this->rirdetailModel->where(['rir_id'=>$id])->findAll();
    //         foreach ($rirdetail as $key => $item) {
    //             $podetail_id = $this->podetailModel->where(['po_id'=>$rir['po_id'],'item_id'=>$item['item_id']])->findAll();

    //             if (isset($podetail_id[0])){
    //                 $this->podetailModel->update( @$podetail_id[0]['id'],['qty_delivered'=> (@$podetail_id[0]['qty_delivered'] - @$item['qty']) ]);
    //             }
    //         }

    //         //Remove from stockcard_detail table first before deletion        
    //         foreach ($rirdetail as $key => $rd) {
    //             $this->stockcarddetailModel->where(['id'=>$rd['stockcard_detail_id']])->delete();
    //         }

    //         //Delete RIR entries
    //         $this->rirModel->delete($id);
    //         $this->rirdetailModel->where(['rir_id'=>$id])->delete();
    //     }

    //     return redirect()->to(base_url('/rir/?page='.$page.'&search='.$search.'&project='.$project))->with('success', 'RIR deleted successfully');
    // }   
    
    
    public function delete($control_no, $page, $search = '', $project = '')
    {
        $db = \Config\Database::connect();

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $redirectUrl = base_url(
            '/rir/?page=' . $page .
            '&search=' . urlencode($search) .
            '&project=' . urlencode($project)
        );

        if ($tenantId <= 0) {
            return redirect()->to($redirectUrl)
                ->with('error', 'Invalid tenant.');
        }

        try {

            $db->transBegin();

            // Validate RIR ownership.
            $rir = $this->rirModel
                ->where('id', $control_no)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$rir) {
                throw new \Exception('RIR not found or access denied.');
            }

            $rirId = (int) $rir['id'];
            $poId = (int) $rir['po_id'];

            // Validate PO ownership.
            $po = $this->poModel
                ->where('id', $poId)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$po) {
                throw new \Exception('Associated Purchase Order not found.');
            }

            // Fetch RIR details.
            $rirDetails = $this->rirdetailModel
                ->where('rir_id', $rirId)
                ->where('tenant_id', $tenantId)
                ->findAll();

            foreach ($rirDetails as $detail) {

                // Fetch all allocations for this RIR detail.
                $allocations = $this->rirPoDetailModel
                    ->where('rir_detail_id', $detail['id'])
                    ->where('tenant_id', $tenantId)
                    ->findAll();

                if ((float) $detail['qty'] > 0 && empty($allocations)) {
                    throw new \Exception(
                        'Missing allocation records for RIR detail #' .
                        $detail['id'] . '. Please reconcile before deletion.'
                    );
                }

                foreach ($allocations as $allocation) {

                    // Validate the associated PO detail.
                    $poDetail = $this->podetailModel
                        ->where('id', $allocation['po_detail_id'])
                        ->where('po_id', $poId)
                        ->where('tenant_id', $tenantId)
                        ->first();

                    if (!$poDetail) {
                        throw new \Exception(
                            'Allocated PO detail not found for allocation #' .
                            $allocation['id']
                        );
                    }

                    // Find and validate the stockcard movement.
                    $stockcardDetailId = (int) (
                        $allocation['stockcard_detail_id'] ?? 0
                    );

                    if ($stockcardDetailId <= 0) {
                        throw new \Exception(
                            'Missing stockcard movement reference for allocation #' .
                            $allocation['id']
                        );
                    }

                    $movement = $this->stockcarddetailModel
                        ->select('stock_card_detail.*')
                        ->join(
                            'stock_cards',
                            'stock_cards.id = stock_card_detail.stock_card_id'
                        )
                        ->where('stock_card_detail.id', $stockcardDetailId)
                        ->where('stock_card_detail.rir_id', $rirId)
                        ->where('stock_cards.tenant_id', $tenantId)
                        ->first();

                    if (!$movement) {
                        throw new \Exception(
                            'Stockcard movement #' . $stockcardDetailId .
                            ' was not found or does not belong to this RIR and tenant.'
                        );
                    }

                    if (
                        !empty($movement['tenant_id']) &&
                        (int) $movement['tenant_id'] !== $tenantId
                    ) {
                        throw new \Exception('Stockcard tenant mismatch.');
                    }

                    // Prevent deletion if any received quantity was withdrawn.
                    if ((float) $movement['qty_withdrawn'] > 0) {
                        throw new \Exception(
                            'Cannot delete this RIR. Some received materials ' .
                            'have already been withdrawn.'
                        );
                    }

                    // Restore PO delivered quantity.
                    $newDelivered = (float) $poDetail['qty_delivered']
                        - (float) $allocation['qty'];

                    if ($newDelivered < -0.00001) {
                        throw new \Exception(
                            'Invalid PO delivered quantity while deleting RIR.'
                        );
                    }

                    if (!$this->podetailModel->update($poDetail['id'], [
                        'qty_delivered' => max(0, $newDelivered)
                    ])) {
                        throw new \Exception(
                            'Failed to restore PO delivered quantity.'
                        );
                    }

                    // Delete stockcard movement.
                    if (!$this->stockcarddetailModel->delete($stockcardDetailId)) {
                        throw new \Exception(
                            'Failed to delete stockcard movement #' .
                            $stockcardDetailId
                        );
                    }

                    // Delete allocation record.
                    if (!$this->rirPoDetailModel->delete($allocation['id'])) {
                        throw new \Exception(
                            'Failed to delete RIR allocation #' .
                            $allocation['id']
                        );
                    }
                }
            }

            // Delete RIR detail records.
            if (!$this->rirdetailModel
                ->where('rir_id', $rirId)
                ->where('tenant_id', $tenantId)
                ->delete()) {

                throw new \Exception('Failed to delete RIR details.');
            }

            // Finally, delete RIR header.
            if (!$this->rirModel
                ->where('id', $rirId)
                ->where('tenant_id', $tenantId)
                ->delete()) {

                throw new \Exception('Failed to delete RIR header.');
            }

            if ($db->transStatus() === false) {
                throw new \Exception('Database transaction failed.');
            }

            $db->transCommit();

            return redirect()->to($redirectUrl)
                ->with('success', 'RIR deleted successfully.');

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'RIR DELETE ERROR: ' . $e->getMessage() .
                ' | FILE: ' . $e->getFile() .
                ' | LINE: ' . $e->getLine()
            );

            return redirect()->to($redirectUrl)
                ->with('error', $e->getMessage());
        }
    }


    public function fetchItems()
    {
        $model = new ItemModel();
        $data = $model->select('id, name as text')->orderBy('name', 'ASC')->findAll(); // for Select2 format
        return $this->response->setJSON(['results' => $data]);
    }

    // public function delete_selected()
    // {
    //     // $model = new ProjectMaterialModel();
    //     $ids = $this->request->getJSON(true);

    //     if (!empty($ids)) {
    //         $this->rsdetailModel->whereIn('id', $ids)->delete();
    //         return $this->response->setJSON(['status' => 'success']);
    //     }

    //     return $this->response->setJSON(['status' => 'no_selection']);
    // }

    public function delete_selected()
    {
        $ids = $this->request->getJSON(true);

        if (empty($ids) || !is_array($ids)) {
            return $this->response->setJSON([
                'status' => 'no_selection'
            ]);
        }

        $ids = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            fn($id) => $id > 0
        )));

        if (empty($ids)) {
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
                'msg' => 'Invalid tenant.'
            ]);
        }

        $db = \Config\Database::connect();

        try {

            $db->transBegin();

            // Get selected RIR details belonging to the current tenant.
            $details = $db->table('rir_detail rd')
                ->select('rd.*')
                ->join('rir r', 'r.id = rd.rir_id')
                ->whereIn('rd.id', $ids)
                ->where('rd.tenant_id', $tenantId)
                ->where('r.tenant_id', $tenantId)
                ->get()
                ->getResultArray();

            if (count($details) !== count($ids)) {
                throw new \Exception(
                    'Some selected RIR details do not exist or do not belong to this tenant.'
                );
            }

            foreach ($details as $detail) {

                // Retrieve previous PO allocations.
                $allocations = $this->rirPoDetailModel
                    ->where('rir_detail_id', $detail['id'])
                    ->where('tenant_id', $tenantId)
                    ->findAll();

                // Do not delete historical rows without allocation history.
                if ((float) $detail['qty'] > 0 && empty($allocations)) {
                    throw new \Exception(
                        'Allocation history is missing for RIR detail #' . $detail['id'] .
                        '. Deletion cannot safely proceed.'
                    );
                }

                // Restore PO delivered quantities.
                foreach ($allocations as $allocation) {

                    $poDetail = $this->podetailModel
                        ->where('id', $allocation['po_detail_id'])
                        ->where('tenant_id', $tenantId)
                        ->first();

                    if (!$poDetail) {
                        throw new \Exception(
                            'Associated PO detail was not found.'
                        );
                    }

                    $newDelivered = (float) $poDetail['qty_delivered']
                        - (float) $allocation['qty'];

                    if ($newDelivered < -0.00001) {
                        throw new \Exception(
                            'Invalid PO delivered quantity. Cannot reverse allocation.'
                        );
                    }

                    if (!$this->podetailModel->update(
                        $poDetail['id'],
                        ['qty_delivered' => max(0, $newDelivered)]
                    )) {
                        throw new \Exception(
                            'Failed to restore PO delivered quantity.'
                        );
                    }
                }

                // Check stockcard movement.
                $stockcardDetailId = $detail['stockcard_detail_id'];

                if (!empty($stockcardDetailId)) {

                    $stockMovement = $this->stockcarddetailModel
                        ->where('id', $stockcardDetailId)
                        ->where('rir_id', $detail['rir_id'])
                        ->first();

                    if ($stockMovement) {

                        if (
                            !empty($stockMovement['tenant_id']) &&
                            (int) $stockMovement['tenant_id'] !== $tenantId
                        ) {
                            throw new \Exception(
                                'Stockcard movement tenant mismatch.'
                            );
                        }

                        if ((float) $stockMovement['qty_withdrawn'] > 0) {
                            throw new \Exception(
                                'Cannot delete RIR detail #' . $detail['id'] .
                                '. Some received materials have already been withdrawn.'
                            );
                        }

                        if (!$this->stockcarddetailModel->delete($stockcardDetailId)) {
                            throw new \Exception(
                                'Failed to delete stockcard movement.'
                            );
                        }
                    }
                }

                // Delete allocation history.
                if (!$this->rirPoDetailModel
                    ->where('rir_detail_id', $detail['id'])
                    ->where('tenant_id', $tenantId)
                    ->delete()) {

                    throw new \Exception(
                        'Failed to delete RIR allocation records.'
                    );
                }

                // Delete RIR detail.
                if (!$this->rirdetailModel->delete($detail['id'])) {
                    throw new \Exception(
                        'Failed to delete RIR detail.'
                    );
                }
            }

            if ($db->transStatus() === false) {
                throw new \Exception('Database transaction failed.');
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success',
                'msg' => 'Selected RIR details deleted successfully.'
            ]);

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message('error', 'RIR delete_selected: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => $e->getMessage()
            ]);
        }
    }

    
}
