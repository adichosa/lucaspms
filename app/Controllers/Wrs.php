<?php
namespace App\Controllers;
use App\Models\WrsModel;
use App\Models\WrsdetailModel;
use App\Models\stockcardModel;
use App\Models\stockcarddetailModel;
use App\Models\projectModel;
use App\Models\itemModel;
use App\Models\UnitModel;
use App\Models\rirdispenseFifoModel;
use App\Models\categoryModel;
use App\Models\UserModel;
use App\Models\projectmaterialModel;
use CodeIgniter\Controller;
use Config\Database;

class Wrs extends Controller
{   

    protected $wrsModel;
    protected $wrsdetailModel;
    protected $stockcardModel;
    protected $stockcarddetailModel;
    protected $projectModel;   
    protected $itemModel;
    protected $unitModel;
    protected $rirdispenseFifoModel;
    protected $categoryModel;
    protected $userModel;
    protected $projectmaterialModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->wrsModel = new WrsModel();
        $this->wrsdetailModel = new WrsdetailModel();    
        $this->stockcardModel = new stockcardModel();
        $this->stockcarddetailModel = new stockcarddetailModel();   
        $this->projectModel = new projectModel();
        $this->itemModel = new itemModel();
        $this->unitModel = new UnitModel();
        $this->rirdispenseFifoModel = new rirdispenseFifoModel();
        $this->categoryModel = new categoryModel();
        $this->userModel = new UserModel();
        $this->projectmaterialModel = new projectmaterialModel();
    }

    public function index()
    {
        $data['title'] = 'WRS List';       

        // Load WRS Model
        $model = new WrsModel();

        // Default search term is empty
        $project_ = $this->request->getGet('project') ?? '';
        $searchTerm = $this->request->getGet('search') ?? '';
        $searchTerm = ($searchTerm  == '00000') ? '' : $searchTerm;

        // Paginate results, passing search term as filter
        if (!empty($searchTerm) || !empty($project_)){
            $data['wrs'] = $model->search($project_, $searchTerm)->paginate(10);
            foreach ($data['wrs'] as $key => $value) {
                $data['wrs'][$key]['origin_project'] = $this->projectModel->find($value['origin_project_id']);
                $data['wrs'][$key]['destination_project'] = $this->projectModel->find($value['destination_project_id']);
            }
        }
            
        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'WRS';
        $data['search'] = $searchTerm;
        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        $data['project'] = $project_;
        
        // Return the view with the data
        return view('wrs/index', $data);
    }

    public function search() 
    {
        return redirect()->to(base_url('/wrs?search=' . $this->request->getVar('search') . 
            "&project=" . $this->request->getVar('project')));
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
        $wrs_id = $this->request->getGet('wrs_id');        
        $wrs_detail = $this->wrsdetailModel->search('wrs_id',$wrs_id);    
       

        foreach ($wrs_detail as $key => $value) {
            $wrs_detail[$key]['item'] = $this->itemModel->find($value['item_id']);
            
            // $rs_detail[$key]['rs'] = $this->rsModel->find($value['rs_id']);

            // foreach ($pos as $key2 => $po) {
            //     // $rs_detail[$key]['po'] = 
            //     $res = $this->podetailModel->where(['po_id'=>$po['id'], 'item_id'=>$value['item_id']])->findAll();
            //     if (!empty($res)){
            //         $rs_detail[$key]['po_no'][] = $po['po_no'];
            //     }else{
            //         $rs_detail[$key]['po_no'][] = "—";
            //     }
            // }
        }
       
        return $this->response->setJSON( $wrs_detail );
    }

    public function fetchProject()
    {
        $rs_id = $this->request->getGet('rs_id');        
        $rs = $this->rsModel->find($rs_id);       
        $project = $this->projectModel->find($rs['project_id']);

        return $this->response->setJSON( $project );
    }
  

    public function create()
    {
        $data['title'] = 'Add WRS';
        $data['page_name'] = 'WRS';
        $data['clients'] = $this->wrsModel->findAll();       

        return view('wrs/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        $wrs_no = $this->getValueByName($data, 'wrs_no');
        $project = $this->getValueByName($data, 'origin_project');

        $exists = $this->wrsModel
            ->where(['wrs_no'=> $wrs_no, 'origin_project_id'=>$project])->countAllResults() > 0;

        if ($exists) {     
            
            return $this->response->setJSON(['status' => 'error','msg'=>'WRS no. is already in used! Please select a unique one.']);
        } else {

            $requested_by = $this->getValueByName($data, 'requested_by');
            $prepared_by = $this->getValueByName($data, 'prepared_by');
            $approved_by = $this->getValueByName($data, 'approved_by');
            if (!$requested_by || !$prepared_by || !$approved_by)
                return $this->response->setJSON(['status' => 'error','msg'=>'Requested By, Prepared By and Approved By fields are mandatory!']);
            
            $origin_project_id = (int) $this->getValueByName($data, 'origin_project');
            $date_needed = $this->getValueByName($data, 'date_needed');

            $this->wrsModel->save([
                'document_no'               => $this->getValueByName($data, 'document_no'),  
                'revision_no'               => $this->getValueByName($data, 'revision_no'),  
                'wrs_no'                    => $this->getValueByName($data, 'wrs_no'),            
                'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
                'date_requested'            => $this->getValueByName($data, 'date_requested'),
                'date_needed'               => $date_needed,
                'origin_project_id'         => $origin_project_id,  
                'destination_project_id'    => (int) $this->getValueByName($data, 'destination_project'),
                'purpose'                   => $this->getValueByName($data, 'purpose'),
                'requested_by'              => (int) $this->getValueByName($data, 'requested_by'),
                'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
                'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
                'created_by'                => (int) session()->get('user_id'),
                
            ]);

            $wrs_id = $this->wrsModel->getInsertID();     
            
            $materials = $this->getValueByName($data, 'materials');
            $this->storeMaterials($origin_project_id, $wrs_id, $date_needed, 'WRS', $materials );

            return $this->response->setJSON(['status' => 'success']);
        }
    }    

    public function storeMaterials($project_id, $wrs_id, $date, $reference, $rows, $update=false)
    {        
        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)){
            foreach ($rows as $row) {
                //Make entry to the Stock Card
                $stockcard = $this->stockcardModel->where(['project_id'=>$project_id,'item_id'=>$row->item_id])->findAll();

                // disp($stockcard);
                $wrs = $this->wrsModel->find($wrs_id);
                $wrs_no = $wrs['wrs_no'];

                $qty= -1 * ((float) $row->qty_issued);
                
                $qty_available = getAvailableItemStock_2($stockcard, $wrs_id, $row->qty_requested) ?? 0;
                
                log_message('debug', 'Quantity Available: ' . $qty_available);

                if (!empty($stockcard)){    
                    if (!$update){           
                        $res = $this->stockcarddetailModel->save([
                            'stock_card_id' => $stockcard[0]['id'],
                            'movement_type' => "OUT",
                            'ref_no'        => $wrs_no,
                            'quantity'      => $qty,
                            // 'quantity'      => -1 * $qty_available,
                            'unit_price'    => 0,
                            'supplier_id'   => null,                        
                            'reference'     => $reference,
                            'remarks'       => $row->remarks,
                            'date'          => $date,
                            'issued_to'     => $wrs['approved_by'],
                           
                        ]);

                        log_message('debug', 'save');
                        $stockcard_detail_id = $this->stockcarddetailModel->getInsertID();                       
                    }else{
                        //Get stockcard_detail_id by wrsdetail.stockcard_detail_id fields
                        $stockcard_detail = $this->wrsdetailModel->where(['wrs_id'=>$wrs_id, 'item_id'=>$row->item_id])->findAll();
                        
                        //If new row is added during update, save to stockcard_detail table first and retreive the id
                        if (empty($stockcard_detail)){                           
                            $res = $this->stockcarddetailModel->save([
                                'stock_card_id' => $stockcard[0]['id'],
                                'movement_type' => "OUT",
                                'ref_no'        => $wrs_no,
                                'quantity'      => $qty,
                                // 'quantity'      => -1 * $qty_available,
                                
                                'unit_price'    => 0,
                                'supplier_id'   => null,                        
                                'reference'     => $reference,
                                'remarks'       => $row->remarks, 
                                'date'          => $date,
                                'issued_to'     => $wrs['approved_by'],
                               
                            ]);
                            log_message('debug', 'save 2');
                            
                            $stockcard_detail_id = $this->stockcarddetailModel->getInsertID();  
                        }else{
                            $stockcard_detail_id = $stockcard_detail[0]['stockcard_detail_id'];

                            $res = $this->stockcarddetailModel->update($stockcard_detail_id,[
                                'stock_card_id' => $stockcard[0]['id'],
                                'movement_type' => "OUT",
                                'ref_no'        => $wrs_no,
                                'quantity'      => $qty,
                                // 'quantity'      => -1 * $qty_available,
                                'unit_price'    => 0,
                                'supplier_id'   => null,                        
                                'reference'     => $reference,
                                'remarks'       => $row->remarks,
                                'date'          => $date,
                                'issued_to'     => $wrs['approved_by'],
                               
                            ]);

                            log_message('debug', 'update-'.$qty);
                        }

                        
                    }                 
                }

                //Save to wrsdetail table
                $data = [
                    'wrs_id'                    => $wrs_id,
                    'item_id'                   => $row->item_id,
                    'qty_requested'             => $row->qty_requested,
                    'qty_released'              => $row->qty_issued,
                    // 'qty_released'              => $qty_available,

                    'remarks'                   => $row->remarks,
                    'stockcard_detail_id'       => @$stockcard_detail_id
                   
                ];


                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
                }
            }

            if (!empty($toInsert)) $this->wrsdetailModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->wrsdetailModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    

    public function edit($id,$page,$search='',$project='')
    {
        $data['title']                      = 'Edit WRS Slip';
        $data['wrs']                         = $this->wrsModel->find($id);       

        $data['wrs']['origin_project']      =  $this->projectModel->find( @$data['wrs']['origin_project_id']);   
        $data['wrs']['destination_project'] =  $this->projectModel->find( @$data['wrs']['destination_project_id']); 

        $data['wrs']['requested_by']         =  $this->userModel->find( @$data['wrs']['requested_by']);  
        $data['wrs']['prepared_by']          =  $this->userModel->find( @$data['wrs']['prepared_by']);  
        $data['wrs']['approved_by']          =  $this->userModel->find( @$data['wrs']['approved_by']); 

        if ($data['wrs']['requested_by']) $data['wrs']['requested_by']['formatted_name'] = formatEmployeeName($data['wrs']['requested_by']);
        if ($data['wrs']['prepared_by']) $data['wrs']['prepared_by']['formatted_name'] = formatEmployeeName($data['wrs']['prepared_by']);
        if ($data['wrs']['approved_by']) $data['wrs']['approved_by']['formatted_name'] = formatEmployeeName($data['wrs']['approved_by']);
        
        $data['page'] = $page;
        $data['page_name']                  = 'WRS';
        $data['search'] = $search;
        $data['project'] = $project;
        return view('wrs/edit', $data);
    }

    public function view($id,$page,$search='',$project='')
    {
        $data['title']                      = 'View WRS Slip';
        $data['wrs']                         = $this->wrsModel->find($id);       

        $data['wrs']['origin_project']      =  $this->projectModel->find( @$data['wrs']['origin_project_id']);   
        $data['wrs']['destination_project'] =  $this->projectModel->find( @$data['wrs']['destination_project_id']); 

        $data['wrs']['requested_by']         =  $this->userModel->find( @$data['wrs']['requested_by']);  
        $data['wrs']['prepared_by']          =  $this->userModel->find( @$data['wrs']['prepared_by']);  
        $data['wrs']['approved_by']          =  $this->userModel->find( @$data['wrs']['approved_by']); 

        if ($data['wrs']['requested_by']) $data['wrs']['requested_by']['formatted_name'] = formatEmployeeName($data['wrs']['requested_by']);
        if ($data['wrs']['prepared_by']) $data['wrs']['prepared_by']['formatted_name'] = formatEmployeeName($data['wrs']['prepared_by']);
        if ($data['wrs']['approved_by']) $data['wrs']['approved_by']['formatted_name'] = formatEmployeeName($data['wrs']['approved_by']);
        
        $data['page'] = $page;
        $data['page_name']                  = 'WRS';
        $data['search'] = $search;
        $data['project'] = $project;

        return view('wrs/view', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
        
        $date_needed = $this->getValueByName($data, 'date_needed');
        $origin_project_id = $this->getValueByName($data, 'origin_project');

        $res = $this->wrsModel->update($id, [
            'document_no'               => $this->getValueByName($data, 'document_no'),  
            'revision_no'               => $this->getValueByName($data, 'revision_no'),  
            'wrs_no'                    => $this->getValueByName($data, 'wrs_no'),            
            'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
            'date_requested'            => $this->getValueByName($data, 'date_requested'),
            'date_needed'               => $date_needed,
            'origin_project_id'         => $origin_project_id,  
            'destination_project_id'    => (int) $this->getValueByName($data, 'destination_project'),
            'purpose'                   => $this->getValueByName($data, 'purpose'),
            'requested_by'              => (int) $this->getValueByName($data, 'requested_by'),
            'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
            'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
            'modified_by'                => (int) session()->get('user_id'),
            'editable' => 0
          
        ]);

        if ($res){            
            $materials = $this->getValueByName($data, 'materials');
            $this->storeMaterials($origin_project_id, $id, $date_needed, 'WRS', $materials, true );
        }
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id,$page,$search='',$project='')
    {
        //Deduct to qty_delivered field under rsdetail first before deleting
        $wrs = $this->wrsModel->find($id);        
        $wrsdetail = $this->wrsdetailModel->where(['wrs_id'=>$id])->findAll();
        
        //Remove from stockcard_detail table first before deletion        
        foreach ($wrsdetail as $key => $wd) {
            $this->stockcarddetailModel->where(['id'=>$wd['stockcard_detail_id']])->delete();
        

            // //adjust rir_dispense_fifo table
            // $this->rirdispenseFifoModel->where(['wrs_id'=>$id])->delete();
        }

        $this->wrsModel->delete($id);
        $this->wrsdetailModel->where('wrs_id',$id)->delete();
        
        //adjust rir_dispense_fifo table
        $this->rirdispenseFifoModel->where(['wrs_id'=>$id])->delete();

        return redirect()->to(base_url('/wrs/?page='.$page.'&search='.$search.'&project='.$project))->with('success', 'WRS slip deleted successfully');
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

        if (!empty($ids)) {
            $this->wrsdetailModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }   

    public function getRS()
    {
        $search = $this->request->getVar('search');
        $rsModel = new rsModel();

        if ($search) {
            $data = $rsModel           
            ->like('rs_no', $search)
            ->findAll();
        } else {
            $data = $rsModel         
            ->orderBy('rs_no', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
}
