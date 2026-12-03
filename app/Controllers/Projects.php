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

        // Load Project Model
        $model = new ProjectModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';       

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = (int) session()->get('tenant_id');

        $model = $this->projectModel;        

        if (!$isSuperAdmin) {
            $model->where('tenant_id', $tenantId);
        }

        $projects = $model->search($searchTerm)->paginate(10);

        $data['projects'] = $projects;
        $data['pager'] = $model->pager;
        

        foreach ($data['projects'] as $key => $value) 
        {           

            $project_materials = $this->projectmaterialModel->where(['project_id'=>$value['id']])->findAll();
            
            $est_proj_mat = 0;
            foreach ($project_materials as $key2 => $value2) {
                $est_proj_mat += @$value2['qty']*@$value2['unit_price'];
            }
            $data['projects'][$key]['est_proj_mat']=$est_proj_mat;

            $labor =  $this->laborpakyawanModel->where(['project_id'=>$value['id']])
                ->orderBy('date','DESC') 
                ->findAll();

               
            $labor_paid=0;    
            foreach ($labor as $key5 => $value5) {
                $labor_paid += $value5['grand_total'];           
            }

            $data['projects'][$key]['labor_paid']=$labor_paid;

            $mat_spent=0;
            $wrs = $this->wrsModel->where(['origin_project_id'=>$value['id']])->findAll();
            
            foreach ($wrs as $key4 => $value4) {              

                $wrs_detail = $this->wrsdetailModel->where(['wrs_id'=>$value4['id']])->findAll();
                foreach ($wrs_detail as $key3 => $value3) {
                    // $data['project']['cost']['materials'][$i]['item'] = $this->itemModel->find($value3['item_id']);
                    // $data['project']['cost']['materials'][$i]['qty'] = $value3['qty_released'];

                    $stockcard = $this->stockcardModel->where(['project_id'=>$value['id'], 'item_id'=>$value3['item_id']])->findAll();
                    
                    //get all received item under this project to find exact price
                    $stockcard_detail = $this->stockcarddetailModel
                        ->where(['stock_card_id'=>@$stockcard[0]['id'],'reference'=>'RIR'])                    
                        ->findAll();

                        // disp($stockcard_detail);

                    $mat_spent+= (@$value3['qty_released']*@$stockcard_detail[0]['unit_price']);

                }
            }


            //Fetch miscellaneous cost
            $misc_cost_total=0;
            $misc_cost = $this->misccostModel->where(['project_id'=>$value['id']])->findAll();         
            foreach ($misc_cost as $key7 => $value7) {
                $misc_cost_total+=$value7['grand_total'];
            }
            $data['projects'][$key]['misc_cost_total']=$misc_cost_total;


            if ($est_proj_mat>0){
                $data['projects'][$key]['est_proj_mat'] = (($mat_spent+$labor_paid+$misc_cost_total)/$est_proj_mat)*100;
            }else{
                $data['projects'][$key]['est_proj_mat'] = 0;
            }




            
        }
        
        
       

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Project';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        // $data['warehouse_id'] = session()->get('warehouse_logged_in');
        // Return the view with the data
        return view('projects/index', $data);
    }

    // public function fetch()
    // {
    //     $project_id = $this->request->getGet('project_id');
    //     $model = new projectmaterialModel();
    //     $materials = $model->search('project_id',$project_id);
        
    //     if (!empty($materials)){
    //         foreach ($materials as $key => $value) {
    //             // if (isset($value['item_id'])){
    //                 $materials[$key]['item'] = $this->itemModel->find($value['item_id']);
    //                 // $materials[$key]['item']['category'] = $this->categoryModel->find($data['category_id']);
    //                 $materials[$key]['item']['unit'] = $this->unitModel->find(@$materials[$key]['item']['unit_id']);
    //             // }
    //         }
    //     }
        

    //     return $this->response->setJSON($materials);

    // }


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

            session()->set('project_id', $project_id );
            $this->storeMaterials( $this->getValueByName($data, 'materials') );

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

    public function storeMaterials($rows)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        // Resolve the tenant currently being managed
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        

        $projectId = (int) session()->get('project_id');

        log_message('error', 'STORE MATERIALS DEBUG: ' . json_encode([
            'tenant_id_resolved' => $tenantId,
            'project_id' => $projectId
        ]));

        log_message('error', 'PROJECT OWNERSHIP DEBUG: ' . json_encode([
            'project_found' => !empty($project),
            'project_tenant_id' => $project['tenant_id'] ?? null
        ]));

        if ($tenantId <= 0 || $projectId <= 0) {
            session()->remove('project_id');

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
            session()->remove('project_id');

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

                log_message('error', 'ITEM VALIDATION DEBUG: ' . json_encode([
                    'item_id' => $itemId,
                    'tenant_id' => $tenantId,
                    'item_found' => !empty($item),
                    'item_tenant_id' => $item['tenant_id'] ?? null
                ]));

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
                    session()->remove('project_id');

                    return $this->response->setStatusCode(403)->setJSON([
                        'status' => 'error',
                        'message' => 'Invalid item or unauthorized item access.'
                    ]);
                }

                $data = [
                    'tenant_id' => $tenantId,
                    'project_id' => $projectId,
                    'item_id' => $itemId,
                    'qty' => $row->quantity ?? 0,
                    'unit_price' => $row->unit_price ?? 0,
                    'amount' => $row->amount ?? 0
                ];

                $materialId = (int) ($row->id ?? 0);

                log_message('error', 'MATERIAL VALIDATION DEBUG: ' . json_encode([
                    'material_id' => $materialId,
                    'project_id' => $projectId,
                    'tenant_id' => $tenantId,
                    'material_found' => !empty($existingMaterial),
                    'material_tenant_id' => $existingMaterial['tenant_id'] ?? null,
                    'material_project_id' => $existingMaterial['project_id'] ?? null
                ]));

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
                        session()->remove('project_id');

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
                $this->projectmaterialModel->insertBatch($toInsert);
            }

            if (!empty($toUpdate)) {
                $this->projectmaterialModel->updateBatch($toUpdate, 'id');
            }
        }

        // Remove temporary project ID
        session()->remove('project_id');

        return $this->response->setJSON([
            'status' => 'success'
        ]);
    }

    public function edit($id) 
    {
        $data['title'] = 'Edit Project';
        // $data['project'] = $this->projectModel->find($id);
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = (int) session()->get('tenant_id');

        if ($isSuperAdmin) {
            $project = $this->projectModel->find($id);
        } else {
            $project = $this->projectModel
                ->where('tenant_id', $tenantId)
                ->find($id);
        }

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Project not found.'
            );
        }

        $data['project'] = $project;



        $data['project']['client'] =  $this->clientModel->find($data['project']['client_id']);
        $data['project']['contractor'] =  $this->contractorModel->find($data['project']['contractor_id']);
        //$data['project']['materials'] =  $this->projectmaterialModel->search2('project_id',$data['project']['id']);
        $data['project']['materials'] =  $this->projectmaterialModel->search2($data['project']['id']);
        

        //Fetch accumulated project labor
        $data['project']['cost']['labor'] =  $this->laborpakyawanModel->where(['project_id'=>$id])
        ->orderBy('date','DESC') 
        ->findAll();
        
        foreach ($data['project']['cost']['labor'] as $key => $value) {
            $data['project']['cost']['labor'][$key]['pakyawan_leader'] = $this->userModel->find($value['pakyawan_leader_id']);           
        }

        //Fetch accumulated project materials
        $wrs = $this->wrsModel->where(['destination_project_id'=>$id])
        ->orderBy('date_requested','DESC') 
        ->findAll();

        // dd($wrs);
        if (!empty($wrs)){
       
            foreach ($wrs as $key => $value) {        
                $wrs_detail = $this->wrsdetailModel->where(['wrs_id'=>$value['id']])->findAll();
                // continue;


                foreach ($wrs_detail as $key2 => $value2) {                

                    $stockcard = $this->stockcardModel->where(['project_id'=>$id, 'item_id'=>$value2['item_id']])->findAll();
                    //take care of the variance in price
                    foreach ($stockcard as $key3 => $value3) {
                        $stockcard_detail = $this->stockcarddetailModel
                            ->where(['stock_card_id'=>$stockcard[$key3]['id'],'movement_type'=>'IN'])                    
                            ->findAll();

                        $pricing=[];
                        foreach ($stockcard_detail as $key4 => $value4) {
                            $breakdown = $this->rirdispenseFifoModel
                                ->where(['stockcard_detail_id'=>$value4['id'], 'wrs_id'=>$value['id']])
                                ->findAll();

                            foreach ($breakdown as $key5 => $value5) {
                                $unit_price = $value4['unit_price'];
                                $qty = $value5['qty_released'];

                                if ($qty && $unit_price){
                                    $pricing[] = [
                                        'qty'           => $qty,
                                        'unit_price'    => $unit_price,
                                        'total'         => $qty*$unit_price
                                    ];
                                }
                            }
                        }
                        
                        $price=$pricing;
                        $amount=0;
                                        
                        // if ($price){
                            $data['project']['cost']['materials']['items'][]= [
                                'date'      => $value['date_requested'],
                                'wrs_no'    => $value['wrs_no'],
                                'item'      => $this->itemModel->find($value2['item_id']),
                                'qty'       => $value2['qty_released'],
                                'price'     => $price,
                                'amount'    => $amount
                            ];
                        // }
                    }
                }

                
            }
        }

        // dd($wrs);

        //Fetch miscellaneous cost
        $data['project']['cost']['misc_cost'] = $this->misccostModel->where(['project_id'=>$id])->findAll();         
        foreach ($data['project']['cost']['misc_cost'] as $key7 => $value7) {
            $misccost_detail = $this->misccostdetailModel->where(['misc_cost_id'=>$value7['id']])->findAll();
            $data['project']['cost']['misc_cost'][$key7]['detail'] = $misccost_detail;
        }

        // dd($data);

        $data['page_name'] = 'Project';
        
        
        return view('projects/edit', $data);
    }

    public function update($id)
    {
        log_message('error', 'PROJECT UPDATE DEBUG: ' . json_encode([
            'project_id' => $id,
            'is_super_admin' => session()->get('is_super_admin'),
            'tenant_id' => session()->get('tenant_id'),
            'active_tenant_id' => session()->get('active_tenant_id'),
            'project_id_session' => session()->get('project_id')
        ]));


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

        // Update project
        $res = $projectModel->update($id, [
            'code'              => $this->getValueByName($data, 'code'),
            'name'              => $this->getValueByName($data, 'name'),
            'description'       => $this->getValueByName($data, 'description'),
            'client_id'         => (int) $this->getValueByName($data, 'client'),
            'contractor_id'     => (int) $this->getValueByName($data, 'contractor'),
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
            'rcd'               => (float) $this->getValueByName($data, 'rcd')
        ]);

        if (!$res) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Unable to update project.'
            ]);
        }

        // Set project context for storeMaterials()
        session()->set('project_id', $id);

        // Save project materials
        return $this->storeMaterials(
            $this->getValueByName($data, 'materials')
        );
    }

    public function delete($id)
    {
        $this->projectModel->delete($id);
        $this->projectmaterialModel->where(['project_id'=>$id])->delete();
        return redirect()->to(base_url('/projects'))->with('success', 'Project deleted successfully');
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

    public function delete_selected()
    {
        // $model = new ProjectMaterialModel();
        $ids = $this->request->getJSON(true);

        if (!empty($ids)) {
            $this->projectmaterialModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    public function getProjects()
    {
        $search = $this->request->getVar('search');
        $projectModel = new projectModel();

        if ($search) {
            $data = $projectModel->like('code', $search)->orderBy('code', 'ASC')->findAll();
        } else {
            $data = $projectModel->orderBy('code', 'ASC')->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }

    public function getProjectDetailByID()
    {
        $id = $this->request->getVar('id');
        $data = $this->projectModel->find($id);
        return $this->response->setJSON($data);
    }
    
}
