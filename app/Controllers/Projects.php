<?php
namespace App\Controllers;
use App\Models\projectModel;
use App\Models\clientModel;
use App\Models\contractorModel;
use App\Models\itemModel;
use App\Models\LaborPakyawanModel;
use App\Models\UserModel;
use App\Models\UnitModel;
use App\Models\projectmaterialModel;
use App\Models\WrsModel;
use App\Models\WrsdetailModel;
use App\Models\stockcarddetailModel;
use App\Models\stockcardModel;
use App\Models\rirdetailModel;
use App\Models\MiscCostModel;
use App\Models\MiscCostDetailModel;
use App\Models\rirdispenseFifoModel;
use CodeIgniter\Controller;
use Config\Database;

class Projects extends Controller
{
    protected $projectModel;   
    protected $clientModel;
    protected $contractorModel;
    protected $itemModel;
    protected $userModel;
    protected $unitModel;
    protected $laborpakyawanModel;
    protected $wrsModel;
    protected $wrsdetailModel;
    protected $projectmaterialModel;
    protected $stockcarddetailModel;
    protected $stockcardModel;
    protected $rirdetailModel;
    protected $misccostModel;   
    protected $rirdispenseFifoModel;  
    protected $misccostdetailModel;  
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->projectModel = new projectModel();
        $this->clientModel = new clientModel();
        $this->contractorModel = new contractorModel();
        $this->itemModel = new itemModel();
        $this->userModel = new userModel();
        $this->wrsModel = new WrsModel();
        $this->unitModel = new UnitModel();
        $this->wrsdetailModel = new WrsdetailModel();
        $this->laborpakyawanModel = new LaborPakyawanModel();
        $this->projectmaterialModel = new projectmaterialModel();
        $this->stockcarddetailModel = new stockcarddetailModel();
        $this->stockcardModel = new stockcardModel();
        $this->rirdetailModel = new rirdetailModel();       
        $this->projectModel = new projectModel();
        $this->rirdispenseFifoModel = new rirdispenseFifoModel();
        $this->misccostModel = new MiscCostModel(); 
        $this->misccostdetailModel = new MiscCostDetailModel(); 
    }    
    
    public function index()
    {
        $data['title'] = 'Projects List';

        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        // Require an active tenant workspace
        if ($tenantId <= 0) {
            return redirect()->to(base_url('superadmin/tenants'))
                ->with('error', 'Please select a tenant first.');
        }

        // Search term
        $searchTerm = $this->request->getGet('search') ?? '';

        // Fetch projects belonging ONLY to the active tenant
        $model = new ProjectModel();

        $projects = $model
            ->where('tenant_id', $tenantId)
            ->search($searchTerm)
            ->paginate(10);

        $data['projects'] = $projects;
        $data['pager'] = $model->pager;

        foreach ($data['projects'] as $key => $value) {

            $projectId = (int) $value['id'];

            // ----------------------------------
            // PROJECT MATERIALS
            // ----------------------------------
            $projectMaterials = $this->projectmaterialModel
                ->where('tenant_id', $tenantId)
                ->where('project_id', $projectId)
                ->findAll();

            $estProjMat = 0;

            foreach ($projectMaterials as $material) {
                $estProjMat +=
                    ($material['qty'] ?? 0) *
                    ($material['unit_price'] ?? 0);
            }

            // ----------------------------------
            // LABOR
            // ----------------------------------
            $labor = $this->laborpakyawanModel
                ->where('tenant_id', $tenantId)
                ->where('project_id', $projectId)
                ->orderBy('date', 'DESC')
                ->findAll();

            $laborPaid = 0;

            foreach ($labor as $laborRow) {
                $laborPaid += $laborRow['grand_total'] ?? 0;
            }

            // ----------------------------------
            // WRS / MATERIALS SPENT - FIFO COST
            // ----------------------------------
            $matSpent = 0;

            $wrs = $this->wrsModel
                ->where('tenant_id', $tenantId)
                ->where('origin_project_id', $projectId)
                ->where('destination_project_id', $projectId)
                ->findAll();

            foreach ($wrs as $wrsRow) {

                // Fetch FIFO allocations for this WRS
                $fifoAllocations = $this->rirdispenseFifoModel
                    ->where('tenant_id', $tenantId)
                    ->where('wrs_id', $wrsRow['id'])
                    ->findAll();

                foreach ($fifoAllocations as $fifoRow) {

                    // Fetch original receipt movement
                    $stockcardDetail = $this->stockcarddetailModel
                        ->where('tenant_id', $tenantId)
                        ->find($fifoRow['stockcard_detail_id']);

                    if (!$stockcardDetail) {
                        continue;
                    }

                    $qty = (float) $fifoRow['qty_released'];
                    $unitPrice = getStockMovementUnitCost($stockcardDetail, $tenantId);

                    // Accumulate actual FIFO consumption cost
                    $matSpent += $qty * $unitPrice;
                }
            }

            // ----------------------------------
            // MISCELLANEOUS COST
            // ----------------------------------
            $miscCostTotal = 0;

            $miscCost = $this->misccostModel
                ->where('tenant_id', $tenantId)
                ->where('project_id', $projectId)
                ->findAll();

            foreach ($miscCost as $miscRow) {
                $miscCostTotal += $miscRow['grand_total'] ?? 0;
            }

            // ----------------------------------
            // PROJECT COST PERCENTAGE
            // ----------------------------------
            $data['projects'][$key]['labor_paid'] = $laborPaid;
            $data['projects'][$key]['misc_cost_total'] = $miscCostTotal;

            if ($estProjMat > 0) {
                // $data['projects'][$key]['est_proj_mat'] =
                //     (($matSpent + $laborPaid + $miscCostTotal) / $estProjMat) * 100;
                
                
                // ----------------------------------
                // PROJECT MATERIAL COST PERCENTAGE
                // ----------------------------------
                $data['projects'][$key]['labor_paid'] = $laborPaid;
                $data['projects'][$key]['misc_cost_total'] = $miscCostTotal;

                if ($estProjMat > 0) {
                    $data['projects'][$key]['est_proj_mat'] =
                        ($matSpent / $estProjMat) * 100;
                } else {
                    $data['projects'][$key]['est_proj_mat'] = 0;
                }
            } else {
                $data['projects'][$key]['est_proj_mat'] = 0;
            }
        }

        $data['pager'] = $model->pager;

        $data['page_name'] = 'Project';

        $data['page'] = $this->request->getGet('page') ?? 1;

        return view('projects/index', $data);
    }


    public function fetch()
    {
        $projectId = (int) $this->request->getGet('project_id');

        if (!$projectId) {
            return $this->response->setStatusCode(400)
                                ->setJSON(['error' => 'Invalid project ID']);
        }

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = (int) session()->get('tenant_id');

        // Verify project ownership first
        $projectQuery = $this->projectModel->where('id', $projectId);

        if (!$isSuperAdmin) {
            $projectQuery->where('tenant_id', $tenantId);
        }

        $project = $projectQuery->first();

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Project not found.'
            );
        }

        // Retrieve materials belonging to this project
        $model = new ProjectMaterialModel();

        $materialQuery = $model->where('project_id', $projectId);

        if (!$isSuperAdmin) {
            $materialQuery->where('tenant_id', $tenantId);
        }

        $materials = $materialQuery->where('item_id IS NOT NULL')->findAll();

        if (!empty($materials)) {
            foreach ($materials as $key => $value) {

                $materials[$key]['item'] = $this->itemModel
                    ->where('tenant_id', $tenantId)
                    ->find($value['item_id']);

                if (!empty($materials[$key]['item'])) {
                    $materials[$key]['item']['unit'] = $this->unitModel
                        ->find($materials[$key]['item']['unit_id']);
                }
            }
        }

        return $this->response->setJSON($materials);
    }


    public function create()
    {
        $data['title'] = 'Add Project';
        $data['page_name'] = 'Project';

        $data['clients'] = $this->clientModel->findAll();
        // $data['categories'] = $this->categoryModel->findAll();
        // $data['units'] = $this->unitModel->findAll();
        // $data['brands'] = $this->brandModel->findAll();
        // $data['models'] = $this->modelModel->findAll();

        return view('projects/create', $data);
    }

    public function inventory($warehouse_id,$product_id)
    {
        $data['title'] = 'Item Beginning Inventory';
        $data['page_name'] = 'Beginning Inventory';
        $data['inventory'] = $this->inventoryModel->search_2("warehouse_id",$warehouse_id,"product_id",$product_id);
        $data['inventory']['product'] = $this->itemModel->find($product_id);
        $data['inventory']['warehouse'] = $this->warehouseModel->find($warehouse_id);
        $data['products'] = $this->itemModel->findAll();
        $data['warehouse_id'] = session()->get('warehouse_logged_in');

        // echo '<pre><label style="font-size:10px;">';
        // print_r($data['inventory']);
        // echo '</label></pre>';
        // die();

        // $data['units'] = $this->unitModel->findAll();
        // $data['brands'] = $this->brandModel->findAll();
        // $data['models'] = $this->modelModel->findAll();

        return view('inventories/create', $data);
    }

    public function inventory_store()
    {
        // echo '<pre><label style="font-size:10px;">';
        // var_dump($this->request->getPost()); die();
        // echo '</label></pre>';

        $this->inventoryModel->save([
            'warehouse_id' => $this->request->getPost('warehouse_id'),          
            'product_id' => $this->request->getPost('product_id'),
            'movement_type' => $this->request->getPost('movement_type'),
            'reference' => $this->request->getPost('reference'),
            'quantity' => (int) $this->request->getPost('quantity'),
            'critical_level' => (int) $this->request->getPost('critical_level'),
            

        ]);

        return redirect()->to(base_url('/products'))->with('success', 'Product beginning inventory added successfully');
    }  

    public function store()
    {  
        $data=  $this->request->getJSON();    
         

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setStatusCode(403)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Please select a tenant first.'
                ]);
        }
        
        $code = $this->getValueByName($data, 'code');

        // $exists = $this->projectModel->where('code', $code)->countAllResults() > 0;
        $exists = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->where('code', $code)
            ->countAllResults() > 0;

        if ($exists) {
     
            return redirect()->to(base_url('/projects'))->with('error', 'Project code is already in used! Please select a unique one.');
        } else {
          
            $this->projectModel->save([
                'code'              => $this->getValueByName($data, 'code'),  
                'name'              => $this->getValueByName($data, 'name'),           
                'description'       => $this->getValueByName($data, 'description'),  
                'client_id'         => (int) $this->getValueByName($data, 'client_id'),
                'contractor_id'     => (int) $this->getValueByName($data, 'contractor_id'),
                'status'            => $this->getValueByName($data, 'status'),                
                'project_location'  => $this->getValueByName($data, 'project_location'),
                'abc'               => (float) $this->getValueByName($data, 'abc'),
                'occ'               => (float) $this->getValueByName($data, 'occ'),
                'rcc'               => (float) $this->getValueByName($data, 'rcc'),
                'variance'          => (float) $this->getValueByName($data, 'variance'),
                'noa'               => $this->getValueByName($data, 'noa'),
                'ntp'               => $this->getValueByName($data, 'ntp'),
                'contract_duration' => (float) $this->getValueByName($data, 'contract_duration'),
                'suspension'        => (float) $this->getValueByName($data, 'suspension'),
                'suspension_date'   => $this->getValueByName($data, 'suspension_date'),
                'resumption_date'   => $this->getValueByName($data, 'resumption_date'),
                'time_extension'    => (float) $this->getValueByName($data, 'time_extension'),
                'rcd'               => (float) $this->getValueByName($data, 'rcd'),
                'tenant_id' => $tenantId,
            ]);

            $project_id = $this->projectModel->getInsertID();

            $this->storeMaterials($this->getValueByName($data, 'materials'), $project_id);

            return $this->response->setJSON(['status' => 'success']);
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

    private function parseProjectNumber($value): ?float
    {
        if ($value === null || trim((string) $value) === '') {
            return 0.0;
        }

        $normalized = str_replace([',', '₱', 'PHP', 'php', ' '], '', trim((string) $value));
        return is_numeric($normalized) ? (float) $normalized : null;
    }

    // public function storeMaterials($rows)
    // {
    //     $model = new ProjectModel();        

    //     $toInsert = [];
    //     $toUpdate = [];

    //     if (!empty($rows)){
    //         foreach ($rows as $row) {
    //             if (@$row->item_id){
    //                 $data = [
    //                     'project_id' => session()->get('project_id'),
    //                     'item_id' => @$row->item_id,
    //                     'qty' => @$row->quantity,
    //                     'unit_price' => @$row->unit_price,
    //                     'amount' => @$row->amount];

    //                 if (empty($row->id) || $row->id === '—') {
    //                     $toInsert[] = $data;
    //                 } else {
    //                     $data['id'] = $row->id;
    //                     $toUpdate[] = $data;
    //                 }
    //             }
    //         }

    //         if (!empty($toInsert)) $this->projectmaterialModel->insertBatch($toInsert);
    //         if (!empty($toUpdate)) $this->projectmaterialModel->updateBatch($toUpdate, 'id');


    //         //remove project_id var from session after saving
    //         if (session()->has('project_id')) {
    //             session()->remove('project_id');
    //         }
    //     }

    //     return $this->response->setJSON(['status' => 'success']);
    // }

    public function storeMaterials($rows, int $projectId)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        // Resolve the tenant currently being managed
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        

        if ($tenantId <= 0 || $projectId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Invalid tenant or project context.'
            ]);
        }

        // // Verify that the project belongs to the current tenant
        // $projectModel = new ProjectModel();

        // $project = $projectModel
        //     ->where('id', $projectId)
        //     ->where('tenant_id', $tenantId)
        //     ->first();
        $db = \Config\Database::connect();

        $project = $db->table('projects')
            ->where('id', $projectId)
            ->where('tenant_id', $tenantId)
            ->get()
            ->getRowArray();

        if (!$project) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Project not found.'
            ]);
        }

        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)) {
            foreach ($rows as $row) {

                $itemId = (int) ($row->item_id ?? 0);

                if ($itemId <= 0) {
                    continue;
                }

                // Verify that the item belongs to this tenant
                $itemModel = new \App\Models\ItemModel();

                $item = $itemModel
                    ->where('id', $itemId)
                    ->where('tenant_id', $tenantId)
                    ->first();

                if (!$item) {
                    return $this->response->setStatusCode(403)->setJSON([
                        'status' => 'error',
                        'message' => 'Invalid item or unauthorized item access.'
                    ]);
                }

                $quantity = $this->parseProjectNumber($row->quantity ?? null);
                $unitPrice = $this->parseProjectNumber($row->unit_price ?? null);
                $amount = $this->parseProjectNumber($row->amount ?? null);
                if ($quantity === null || $unitPrice === null || $amount === null) {
                    return $this->response->setStatusCode(400)->setJSON([
                        'status' => 'error',
                        'message' => 'Material quantity and prices must be valid numbers.'
                    ]);
                }

                $data = [
                    'tenant_id' => $tenantId,
                    'project_id' => $projectId,
                    'item_id' => $itemId,
                    'qty' => $quantity,
                    'unit_price' => $unitPrice,
                    'amount' => $amount
                ];

                $materialId = (int) ($row->id ?? 0);

                if ($materialId <= 0 || ($row->id ?? null) === '—') {

                    $toInsert[] = $data;

                } else {

                    // Verify that the existing material belongs to this project
                    $materialModel = new \App\Models\ProjectMaterialModel();

                    $existingMaterial = $materialModel
                        ->where('id', $materialId)
                        ->where('project_id', $projectId)
                        ->where('tenant_id', $tenantId)
                        ->first();

                    if (!$existingMaterial) {
                        return $this->response->setStatusCode(403)->setJSON([
                            'status' => 'error',
                            'message' => 'Unauthorized project material update.'
                        ]);
                    }

                    $data['id'] = $materialId;
                    $toUpdate[] = $data;
                }
            }

            if (!empty($toInsert)) {
                if ($this->projectmaterialModel->insertBatch($toInsert) === false) {
                    return $this->response->setStatusCode(500)->setJSON([
                        'status' => 'error',
                        'message' => 'Unable to add project materials.'
                    ]);
                }
            }

            if (!empty($toUpdate)) {
                if ($this->projectmaterialModel->updateBatch($toUpdate, 'id') === false) {
                    return $this->response->setStatusCode(500)->setJSON([
                        'status' => 'error',
                        'message' => 'Unable to update project materials.'
                    ]);
                }
            }
        }

        return $this->response->setJSON([
            'status' => 'success'
        ]);
    }    

    public function edit($id)
    {
        $data['title'] = 'Edit Project';

        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('superadmin/tenants'))
                ->with('error', 'Please select a tenant first.');
        }

        // ----------------------------------
        // FETCH PROJECT - TENANT VALIDATION
        // ----------------------------------
        $project = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Project not found.'
            );
        }

        $data['project'] = $project;

        // Initialize cost arrays
        $data['project']['cost'] = [
            'labor' => [],
            'materials' => [
                'items' => []
            ],
            'misc_cost' => []
        ];

        // ----------------------------------
        // CLIENT AND CONTRACTOR
        // ----------------------------------
        $data['project']['client'] = $this->clientModel
            ->where('tenant_id', $tenantId)
            ->find($project['client_id']);

        $data['project']['contractor'] = $this->contractorModel
            ->where('tenant_id', $tenantId)
            ->find($project['contractor_id']);

        // ----------------------------------
        // PROJECT MATERIALS
        // ----------------------------------
        // $data['project']['materials'] = $this->projectmaterialModel
        //     ->where('tenant_id', $tenantId)
        //     ->search2($project['id']);

        $data['project']['materials'] = $this->projectmaterialModel
            ->search2($project['id'], $tenantId)
            ->findAll();

        // ----------------------------------
        // ACCUMULATED PROJECT LABOR
        // ----------------------------------
        $labor = $this->laborpakyawanModel
            ->where('tenant_id', $tenantId)
            ->where('project_id', $id)
            ->orderBy('date', 'DESC')
            ->findAll();

        foreach ($labor as $key => $value) {

            // Fetch pakyawan leader belonging to the same tenant
            $labor[$key]['pakyawan_leader'] = $this->userModel
                ->where('tenant_id', $tenantId)
                ->find($value['pakyawan_leader_id']);
        }

        $data['project']['cost']['labor'] = $labor;

        // ----------------------------------
        // ACCUMULATED PROJECT MATERIALS - WRS
        // ----------------------------------
        $wrs = $this->wrsModel
            ->where('tenant_id', $tenantId)
            ->where('origin_project_id', $id)
            ->where('destination_project_id', $id)
            ->orderBy('date_requested', 'DESC')
            ->findAll();

        

        foreach ($wrs as $wrsRow) {

            // Fetch WRS details belonging to this tenant
            $wrsDetails = $this->wrsdetailModel
                ->where('tenant_id', $tenantId)
                ->where('wrs_id', $wrsRow['id'])
                ->findAll();

            // Fetch all FIFO allocations for this WRS
            $breakdown = $this->rirdispenseFifoModel
                ->where('tenant_id', $tenantId)
                ->where('wrs_id', $wrsRow['id'])
                ->findAll();

            // Group FIFO pricing by item
            $pricingByItem = [];

            foreach ($breakdown as $fifoRow) {

                // Fetch original receipt movement
                $stockcardDetail = $this->stockcarddetailModel
                    ->where('tenant_id', $tenantId)
                    ->find($fifoRow['stockcard_detail_id']);

                if (!$stockcardDetail) {
                    continue;
                }

                // Identify the item belonging to this receipt
                $stockcard = $this->stockcardModel
                    ->where('tenant_id', $tenantId)
                    ->find($stockcardDetail['stock_card_id']);

                if (!$stockcard) {
                    continue;
                }

                $itemId = (int) $stockcard['item_id'];

                $unitPrice = getStockMovementUnitCost($stockcardDetail, $tenantId);
                $qty = (float) $fifoRow['qty_released'];

                $pricingByItem[$itemId][] = [
                    'qty'        => $qty,
                    'unit_price' => $unitPrice,
                    'total'      => $qty * $unitPrice
                ];
            }

            foreach ($wrsDetails as $wrsDetail) {

                $itemId = (int) $wrsDetail['item_id'];

                // Fetch item belonging to the same tenant
                $item = $this->itemModel
                    ->where('tenant_id', $tenantId)
                    ->find($itemId);

                $pricing = $pricingByItem[$itemId] ?? [];
                $amount = array_sum(array_column($pricing, 'total'));

                $data['project']['cost']['materials']['items'][] = [
                    'date'   => $wrsRow['date_requested'],
                    'wrs_no' => $wrsRow['wrs_no'],
                    'item'   => $item,
                    'qty'    => $wrsDetail['qty_released'],
                    'price'  => $pricing,
                    'amount' => $amount
                ];
            }
        }


        // ----------------------------------
        // MISCELLANEOUS COST
        // ----------------------------------
        $miscCosts = $this->misccostModel
            ->where('tenant_id', $tenantId)
            ->where('project_id', $id)
            ->findAll();

        foreach ($miscCosts as $key => $miscCost) {

            $miscCostDetails = $this->misccostdetailModel
                ->where('tenant_id', $tenantId)
                ->where('misc_cost_id', $miscCost['id'])
                ->findAll();

            $miscCosts[$key]['detail'] = $miscCostDetails;
        }

        $data['project']['cost']['misc_cost'] = $miscCosts;

        // ----------------------------------
        // VIEW DATA
        // ----------------------------------
        $data['page_name'] = 'Project';

        return view('projects/edit', $data);
    }


    public function update($id)
    {
        $id = (int) $id;

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        // Resolve active tenant
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0 || $id <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Invalid tenant or project context.'
            ]);
        }

        // Verify project ownership
        $projectModel = new ProjectModel();

        $project = $projectModel
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$project) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Project not found.'
            ]);
        }

        $data = $this->request->getJSON();

        if (!$data) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Invalid request data.'
            ]);
        }

        $requestedStatus = (string) $this->getValueByName($data, 'status');
        if ($requestedStatus === 'Finished' && ($project['status'] ?? '') !== 'Finished') {
            $remainingMaterials = $this->getRemainingProjectMaterials($tenantId, $id);
            if ($remainingMaterials) {
                return $this->response->setStatusCode(409)->setJSON([
                    'status' => 'error',
                    'message' => 'This project still has unused materials. Transfer or reconcile them in project closeout before marking it Finished.',
                    'closeout_url' => base_url('projects/closeout/' . $id),
                ]);
            }
        }

        $numericFields = [];
        foreach (['abc', 'occ', 'rcc', 'variance', 'contract_duration', 'suspension', 'time_extension', 'rcd'] as $field) {
            $numericFields[$field] = $this->parseProjectNumber($this->getValueByName($data, $field));
            if ($numericFields[$field] === null) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => ucfirst(str_replace('_', ' ', $field)) . ' must be a valid number.'
                ]);
            }
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        // Update project
        $res = $projectModel->update($id, [
            'code'              => $this->getValueByName($data, 'code'),
            'name'              => $this->getValueByName($data, 'name'),
            'description'       => $this->getValueByName($data, 'description'),
            'client_id'         => (int) $this->getValueByName($data, 'client'),
            'contractor_id'     => (int) $this->getValueByName($data, 'contractor'),
            'status'            => $this->getValueByName($data, 'status'),
            'project_location'  => $this->getValueByName($data, 'project_location'),
            'abc'               => $numericFields['abc'],
            'occ'               => $numericFields['occ'],
            'rcc'               => $numericFields['rcc'],
            'variance'          => $numericFields['variance'],
            'noa'               => $this->getValueByName($data, 'noa'),
            'ntp'               => $this->getValueByName($data, 'ntp'),
            'contract_duration' => $numericFields['contract_duration'],
            'suspension'        => $numericFields['suspension'],
            'suspension_date'   => $this->getValueByName($data, 'suspension_date'),
            'resumption_date'   => $this->getValueByName($data, 'resumption_date'),
            'time_extension'    => $numericFields['time_extension'],
            'rcd'               => $numericFields['rcd']
        ]);

        if (!$res) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Unable to update project.'
            ]);
        }

        $materialsResponse = $this->storeMaterials(
            $this->getValueByName($data, 'materials'),
            $id
        );
        $materialsResult = json_decode($materialsResponse->getBody(), true);

        if (($materialsResult['status'] ?? '') !== 'success' || !$db->transStatus()) {
            $db->transRollback();
            if (($materialsResult['status'] ?? '') === 'success') {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Unable to save project materials.'
                ]);
            }
            return $materialsResponse;
        }

        $db->transCommit();
        return $materialsResponse;
    }

     


    public function delete($id)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        $id = (int) $id;

        if ($tenantId <= 0) {
            return redirect()->to(base_url('superadmin/tenants'))
                ->with('error', 'Please select a tenant first.');
        }

        if ($id <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();

        // Verify project ownership
        $project = $db->table('projects')
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->get()
            ->getRowArray();

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Project not found.'
            );
        }

        $db->transBegin();

        try {

            /*
            |--------------------------------------------------------------------------
            | 1. Collect related record IDs
            |--------------------------------------------------------------------------
            */

            // RS records
            $rsRows = $db->table('rs')
                ->select('id')
                ->where('project_id', $id)
                ->where('tenant_id', $tenantId)
                ->get()
                ->getResultArray();

            $rsIds = array_map('intval', array_column($rsRows, 'id'));

            // PO records linked through RS
            $poRows = [];

            if (!empty($rsIds)) {
                $poRows = $db->table('po')
                    ->select('id')
                    ->where('tenant_id', $tenantId)
                    ->whereIn('rs_id', $rsIds)
                    ->get()
                    ->getResultArray();
            }

            $poIds = array_map('intval', array_column($poRows, 'id'));

            // RIR records linked through PO
            $rirRows = [];

            if (!empty($poIds)) {
                $rirRows = $db->table('rir')
                    ->select('id')
                    ->where('tenant_id', $tenantId)
                    ->whereIn('po_id', $poIds)
                    ->get()
                    ->getResultArray();
            }

            $rirIds = array_map('intval', array_column($rirRows, 'id'));

            // WRS records involving this project
            $wrsRows = $db->table('wrs')
                ->select('id, origin_project_id, destination_project_id')
                ->where('tenant_id', $tenantId)
                ->groupStart()
                    ->where('origin_project_id', $id)
                    ->orWhere('destination_project_id', $id)
                ->groupEnd()
                ->get()
                ->getResultArray();

            $wrsIds = array_map('intval', array_column($wrsRows, 'id'));

            // Stock cards
            $stockCardRows = $db->table('stock_cards')
                ->select('id')
                ->where('project_id', $id)
                ->where('tenant_id', $tenantId)
                ->get()
                ->getResultArray();

            $stockCardIds = array_map(
                'intval',
                array_column($stockCardRows, 'id')
            );

            // Stock card details
            $stockDetailRows = [];

            if (!empty($stockCardIds)) {
                $stockDetailRows = $db->table('stock_card_detail')
                    ->select('id')
                    ->where('tenant_id', $tenantId)
                    ->whereIn('stock_card_id', $stockCardIds)
                    ->get()
                    ->getResultArray();
            }

            $stockDetailIds = array_map(
                'intval',
                array_column($stockDetailRows, 'id')
            );

            /*
            |--------------------------------------------------------------------------
            | 2. Safety checks
            |--------------------------------------------------------------------------
            */

            // Never delete a project involved in a cross-project WRS.
            foreach ($wrsRows as $wrs) {
                if (
                    (int) $wrs['origin_project_id'] !==
                    (int) $wrs['destination_project_id']
                ) {
                    throw new \RuntimeException(
                        'Project has a cross-project WRS transaction. Resolve it before deleting this project.'
                    );
                }
            }

            // Check WRS details for references to another project's stock details.
            if (!empty($wrsIds)) {

                $wrsDetailRows = $db->table('wrs_detail')
                    ->select('id, stockcard_detail_id')
                    ->where('tenant_id', $tenantId)
                    ->whereIn('wrs_id', $wrsIds)
                    ->get()
                    ->getResultArray();

                foreach ($wrsDetailRows as $detail) {
                    $detailId = (int) $detail['stockcard_detail_id'];

                    if (
                        $detailId > 0 &&
                        !in_array($detailId, $stockDetailIds, true)
                    ) {
                        throw new \RuntimeException(
                            'A WRS detail references a stock card detail outside this project. Deletion blocked.'
                        );
                    }
                }
            }

            // Check RIR details for references to another project's stock details.
            if (!empty($rirIds)) {

                $rirDetailRows = $db->table('rir_detail')
                    ->select('id, stockcard_detail_id')
                    ->where('tenant_id', $tenantId)
                    ->whereIn('rir_id', $rirIds)
                    ->get()
                    ->getResultArray();

                foreach ($rirDetailRows as $detail) {
                    $detailId = (int) $detail['stockcard_detail_id'];

                    if (
                        $detailId > 0 &&
                        !in_array($detailId, $stockDetailIds, true)
                    ) {
                        throw new \RuntimeException(
                            'An RIR detail references a stock card detail outside this project. Deletion blocked.'
                        );
                    }
                }
            }

            // Check FIFO records connected to the project's inventory.
            $fifoRows = [];

            if (
                !empty($wrsIds) ||
                !empty($rirIds) ||
                !empty($stockDetailIds)
            ) {
                $fifoBuilder = $db->table('rir_dispense_fifo')
                    ->where('tenant_id', $tenantId)
                    ->groupStart();

                $hasCondition = false;

                if (!empty($wrsIds)) {
                    $fifoBuilder->whereIn('wrs_id', $wrsIds);
                    $hasCondition = true;
                }

                if (!empty($rirIds)) {
                    if ($hasCondition) {
                        $fifoBuilder->orWhereIn('rir_id', $rirIds);
                    } else {
                        $fifoBuilder->whereIn('rir_id', $rirIds);
                    }

                    $hasCondition = true;
                }

                if (!empty($stockDetailIds)) {
                    if ($hasCondition) {
                        $fifoBuilder->orWhereIn(
                            'stockcard_detail_id',
                            $stockDetailIds
                        );
                    } else {
                        $fifoBuilder->whereIn(
                            'stockcard_detail_id',
                            $stockDetailIds
                        );
                    }
                }

                $fifoRows = $fifoBuilder
                    ->groupEnd()
                    ->get()
                    ->getResultArray();
            }

            foreach ($fifoRows as $fifo) {

                $fifoWrsId = (int) $fifo['wrs_id'];
                $fifoRirId = (int) $fifo['rir_id'];
                $fifoStockDetailId = (int) $fifo['stockcard_detail_id'];

                if (
                    $fifoWrsId > 0 &&
                    !in_array($fifoWrsId, $wrsIds, true)
                ) {
                    throw new \RuntimeException(
                        'A FIFO record references a WRS outside this project. Deletion blocked.'
                    );
                }

                if (
                    $fifoRirId > 0 &&
                    !in_array($fifoRirId, $rirIds, true)
                ) {
                    throw new \RuntimeException(
                        'A FIFO record references an RIR outside this project. Deletion blocked.'
                    );
                }

                if (
                    $fifoStockDetailId > 0 &&
                    !in_array($fifoStockDetailId, $stockDetailIds, true)
                ) {
                    throw new \RuntimeException(
                        'A FIFO record references another project inventory detail. Deletion blocked.'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Helper for deleting child records by IDs
            |--------------------------------------------------------------------------
            */

            $deleteByIds = function ($table, $column, $ids) use ($db, $tenantId) {

                if (empty($ids)) {
                    return;
                }

                $db->table($table)
                    ->where('tenant_id', $tenantId)
                    ->whereIn($column, $ids)
                    ->delete();
            };

            /*
            |--------------------------------------------------------------------------
            | 4. Delete project-related costs and master transactions
            |--------------------------------------------------------------------------
            */

            // Project materials
            $db->table('project_materials')
                ->where('project_id', $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            // Manual and manual details
            $manualRows = $db->table('manual')
                ->select('id')
                ->where('project_id', $id)
                ->where('tenant_id', $tenantId)
                ->get()
                ->getResultArray();

            $manualIds = array_map('intval', array_column($manualRows, 'id'));

            $deleteByIds('manual_detail', 'manual_id', $manualIds);

            $db->table('manual')
                ->where('project_id', $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            // Labor pakyawan and its child records
            $pakyawanRows = $db->table('labor_pakyawan')
                ->select('id')
                ->where('project_id', (string) $id)
                ->where('tenant_id', $tenantId)
                ->get()
                ->getResultArray();

            $pakyawanIds = array_map(
                'intval',
                array_column($pakyawanRows, 'id')
            );

            $deleteByIds(
                'labor_pakyawan_accomplishment',
                'labor_pakyawan_id',
                $pakyawanIds
            );

            $deleteByIds(
                'labor_pakyawan_daily_allowance',
                'labor_pakyawan_id',
                $pakyawanIds
            );

            $db->table('labor_pakyawan')
                ->where('project_id', (string) $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            // Regular labor
            $db->table('labor')
                ->where('project_id', $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            // Miscellaneous costs and details
            $miscRows = $db->table('misc_cost')
                ->select('id')
                ->where('project_id', $id)
                ->where('tenant_id', $tenantId)
                ->get()
                ->getResultArray();

            $miscIds = array_map('intval', array_column($miscRows, 'id'));

            $deleteByIds('misc_cost_detail', 'misc_cost_id', $miscIds);

            $db->table('misc_cost')
                ->where('project_id', $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            /*
            |--------------------------------------------------------------------------
            | 5. Delete inventory transaction dependencies
            |--------------------------------------------------------------------------
            */

            // FIFO records first
            if (!empty($fifoRows)) {
                $fifoIds = array_map(
                    'intval',
                    array_column($fifoRows, 'id')
                );

                $deleteByIds('rir_dispense_fifo', 'id', $fifoIds);
            }

            // WRS details and WRS parents
            $deleteByIds('wrs_detail', 'wrs_id', $wrsIds);
            $deleteByIds('wrs', 'id', $wrsIds);

            // RIR details and RIR parents
            $deleteByIds('rir_detail', 'rir_id', $rirIds);
            $deleteByIds('rir', 'id', $rirIds);

            /*
            |--------------------------------------------------------------------------
            | 6. Delete PO and RS transactions
            |--------------------------------------------------------------------------
            */

            $deleteByIds('po_detail', 'po_id', $poIds);
            $deleteByIds('po', 'id', $poIds);

            $deleteByIds('rs_detail', 'rs_id', $rsIds);
            $deleteByIds('rs', 'id', $rsIds);

            /*
            |--------------------------------------------------------------------------
            | 7. Delete JO records belonging to the project
            |--------------------------------------------------------------------------
            */

            $joRows = $db->table('jo')
                ->select('id')
                ->where('project_id', $id)
                ->where('tenant_id', $tenantId)
                ->get()
                ->getResultArray();

            $joIds = array_map('intval', array_column($joRows, 'id'));

            $deleteByIds('jo_detail', 'jo_id', $joIds);
            $deleteByIds('jo', 'id', $joIds);

            /*
            |--------------------------------------------------------------------------
            | 8. Delete stock card details and stock cards
            |--------------------------------------------------------------------------
            */

            $deleteByIds('stock_card_detail', 'id', $stockDetailIds);
            $deleteByIds('stock_cards', 'id', $stockCardIds);

            /*
            |--------------------------------------------------------------------------
            | 9. Finally delete the project
            |--------------------------------------------------------------------------
            */

            $db->table('projects')
                ->where('id', $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Database transaction failed.'
                );
            }

            $db->transCommit();

            return redirect()->to(base_url('projects'))
                ->with('success', 'Project and its related records deleted successfully.');

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'Project cascade deletion failed. Project ID: ' .
                $id . '. Error: ' . $e->getMessage()
            );

            return redirect()->to(base_url('projects'))
                ->with(
                    'error',
                    'Project deletion failed: ' . $e->getMessage()
                );
        }
    }

    public function closeout($id)
    {
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');
        $id = (int) $id;
        if ($tenantId <= 0 || $id <= 0) {
            return redirect()->to(base_url('superadmin/tenants'))->with('error', 'Please select a tenant first.');
        }

        $project = $this->projectModel->where('tenant_id', $tenantId)->find($id);
        if (!$project) return $this->response->setStatusCode(404)->setBody('Project not found.');

        $ongoingProjects = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->where('status', 'On-going')
            ->where('id !=', $id)
            ->orderBy('code', 'ASC')
            ->findAll();

        return view('projects/closeout', [
            'title' => 'Project Closeout',
            'page_name' => 'Project Closeout',
            'project' => $project,
            'materials' => $this->getRemainingProjectMaterials($tenantId, $id),
            'ongoingProjects' => $ongoingProjects,
        ]);
    }

    public function finish($id)
    {
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');
        $id = (int) $id;
        if ($tenantId <= 0 || $id <= 0) {
            return redirect()->to(base_url('superadmin/tenants'))->with('error', 'Please select a tenant first.');
        }

        $project = $this->projectModel->where('tenant_id', $tenantId)->find($id);
        if (!$project) return $this->response->setStatusCode(404)->setBody('Project not found.');
        if ($this->getRemainingProjectMaterials($tenantId, $id)) {
            return redirect()->to(base_url('projects/closeout/' . $id))
                ->with('error', 'There are still materials on hand. Transfer or reconcile them before finishing this project.');
        }

        $this->projectModel->where('tenant_id', $tenantId)->update($id, ['status' => 'Finished']);
        return redirect()->to(base_url('projects'))->with('success', 'Project marked as Finished.');
    }

    private function getRemainingProjectMaterials(int $tenantId, int $projectId): array
    {
        $rows = Database::connect()->table('stock_cards')
            ->select('stock_cards.item_id, items.name AS item_name, items.description, COALESCE(SUM(stock_card_detail.quantity), 0) AS remaining_qty')
            ->join('items', 'items.id = stock_cards.item_id AND items.tenant_id = stock_cards.tenant_id', 'left')
            ->join('stock_card_detail', 'stock_card_detail.stock_card_id = stock_cards.id AND stock_card_detail.tenant_id = stock_cards.tenant_id', 'left')
            ->where('stock_cards.tenant_id', $tenantId)
            ->where('stock_cards.project_id', $projectId)
            ->groupBy(['stock_cards.item_id', 'items.name', 'items.description'])
            ->orderBy('items.name', 'ASC')
            ->get()->getResultArray();

        return array_values(array_filter($rows, static fn (array $row): bool => (float) $row['remaining_qty'] > 0.00001));
    }

    
    public function search()
    {
        return redirect()->to(base_url('/projects?search=' . $this->request->getVar('search')));
    }

    public function search2()
    {
        return redirect()->to(base_url('/projects?search=' . $this->request->getVar('search')));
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
    //         $this->projectmaterialModel->whereIn('id', $ids)->delete();
    //         return $this->response->setJSON(['status' => 'success']);
    //     }

    //     return $this->response->setJSON(['status' => 'no_selection']);
    // }


    public function delete_selected()
    {
        $ids = $this->request->getJSON(true);

        // Resolve active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Please select a tenant first.'
                ]);
        }

        if (empty($ids) || !is_array($ids)) {
            return $this->response->setJSON([
                'status' => 'no_selection'
            ]);
        }

        // Sanitize submitted IDs
        $ids = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            function ($id) {
                return $id > 0;
            }
        )));

        if (empty($ids)) {
            return $this->response->setJSON([
                'status' => 'no_selection'
            ]);
        }

        // Delete only records belonging to this tenant
        $db = \Config\Database::connect();

        $db->table('project_materials')
            ->where('tenant_id', $tenantId)
            ->whereIn('id', $ids)
            ->delete();

        return $this->response->setJSON([
            'status' => 'success',
            'deleted' => $db->affectedRows()
        ]);
    }

    public function getProjects()
    {
        $search = $this->request->getVar('search');

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        // No active tenant context: return no projects
        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $projectModel = new projectModel();

        $builder = $projectModel
            ->where('tenant_id', $tenantId);

        if ((string) $this->request->getVar('closeout') === '1') {
            $builder->where('status', 'On-going');
            $excludeProjectId = (int) $this->request->getVar('exclude_id');
            if ($excludeProjectId > 0) $builder->where('id !=', $excludeProjectId);
        }

        if (!empty($search)) {
            $builder->like('code', $search);
        }

        $data = $builder
            ->orderBy('code', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }

    public function getProjectDetailByID()
    {
        $id = $this->request->getVar('id');
        $data = $this->projectModel->find($id);
        return $this->response->setJSON($data);
    }
    
}
