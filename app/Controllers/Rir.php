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

    public function index()
    {
        $data['title'] = 'RIR List';       

        // Load RIR Model
        $model = new RirModel(); 

        // Default search term is empty
        $project_ = $this->request->getGet('project') ?? '';
        $searchTerm = $this->request->getGet('search') ?? '';
        $searchTerm = ($searchTerm  == '00000') ? '' : $searchTerm; 

        $status = $this->request->getGet('status') ?? '';
        
        $data['status'] = explode(',',$status);

        if (!empty($searchTerm) || !empty($project_) || !empty($status)){
            // Paginate results, passing search term as filter
            $data['rir'] = $model->search($project_,$searchTerm, $status);
            
            // dd($data);
            foreach ($data['rir'] as $key => $value) {
                $status=[];
                $projects = [];
                // $project_ids = [];
                $pos = [];
                $rss = [];

                if (!empty($value['rs_project_id'])){
                    $data['rs'][$key]['project'] = $this->projectModel->find($value['rs_project_id']);
                }else{
                    $data['rs'][$key]['project'] = $this->projectModel->find(@$value['jo_project_id']);
                }

                $rirs = $this->rirModel->where(['control_no'=>@$value['control_no'],'po_id'=>@$value['po_id']])->findAll();
              
                foreach ($rirs as $key2 => $value2){
                    //rir_status is View
                    $result = $this->rirdetailModel
                        ->select('
                            rir_status.status
                        ')
                        ->join('rir_status', 'rir_status.rir_id = rir_detail.rir_id', 'LEFT')                    
                        ->where('rir_detail.rir_id', $value2['id'])
                        ->first();          


                    $status = $result['status'];        
                    $color=''; 
                    if ($value2['cancelled']) $status = "Cancelled";           
                    if ($status=="Completed")   $color = 'green';
                    if ($status=="Pending")     $color = 'orange';
                    if ($status=="Cancelled")   $color = 'red';
                    if (empty($status)) {
                        $color = 'green';
                        $status = 'Completed';
                    } 

                    $po = $this->poModel->find($value2['po_id']);
                    array_push($pos, '<a href="'.base_url('po/edit/'.@$po['id']. '/1') .'">' .@$po['po_no'] . '</a>');

                    $rs = $this->rsModel->find(@$po['rs_id']);
                    array_push($rss, '<a href="'.base_url('rs/edit/'.@$rs['id']) .'/1">' .@$rs['rs_no'] . '</a>');

                    $project = $this->projectModel->find(@$rs['project_id']);
                    // array_push($project_ids, @$rs['project_id']);
                    array_push($projects, '<a href="'.base_url('projects/edit/'.@$project['id']) .'">' .@$project['code'] . '</a>');
                }
                
                // dd($pos);
                $data['rir'][$key]['pos'] = implode(", ", array_unique( $pos));
                $data['rir'][$key]['rss'] = implode(", ", $rss);
                $data['rir'][$key]['projects'] = implode(", ", array_unique ($projects));


                
                // if (count($project_ids) == 1){
                //     $data['rir'][$key]['project_ids'] = array_unique($project_ids)[0];
                // }else{
                //     $data['rir'][$key]['project_ids'] =0; //if multiple projects, then we have a problem
                // }

                $result = $this->rirdetailModel
                        ->select('
                            rir_status.status
                        ')
                        ->join('rir_status', 'rir_status.rir_id = rir_detail.rir_id', 'LEFT')                    
                        ->where('rir_detail.rir_id', $value['id'])
                        ->first();          

                    $status = $result['status'];
                    if ($value['cancelled']) $status = "Cancelled";
                    if ($status=="Completed")   $color = 'green';
                    if ($status=="Pending")     $color = 'orange';
                    if ($status=="Cancelled")   $color = 'red';
                    if (empty($status)) {
                        $color = 'green';
                        $status = 'Completed';
                    }
                    
                $data['rir'][$key]['status'] = $status;
                $data['rir'][$key]['color'] = $color;
            }
        }

        

        // Pass pager
        $data['pager'] = $model->pager;
        $data['search'] = $searchTerm;
        $data['page_name'] = 'RIR';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        $data['project'] = $project_;

        // dd($data);
        
        // Return the view with the data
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
  
    // public function fetch_project_id_by_rir_no($rir_no){
    //     $rir = $this->rirModel
    //         ->join('po', 'po.id=rir.po_id', 'LEFT')
    //         ->join('rs', 'rs.id=po.rs_id', 'LEFT')
    //         ->where(['rir.control_no'=>$rir_no])
    //         ->findAll();
        

    // }

    public function create() 
    {
        $data['title'] = 'Add RIR';
        $data['page_name'] = 'RIR';

        return view('rir/create', $data);
    }
    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        
        $control_no = $this->getValueByName($data, 'control_no');
        //NOTE: rir no = control_no

        // $exists = $this->rirModel
        // ->where(['rir.control_no'=> $control_no, ])
        // ->countAllResults() > 0;

        $project = $this->getValueByName($data, 'project_code');
        $project = explode(",", $project);


        $exists = $this->rirModel
        ->join('po', 'po.id=rir.po_id', 'left')
        ->join('rs', 'rs.id=po.rs_id', 'left')
        ->join('projects', 'projects.id=rs.project_id')
        ->where(['rir.control_no'=>$control_no, 'projects.code'=>$project['0']])
        ->countAllResults() > 0;

        /*
        select rir.* from rir 
        left join po on po.id=rir.po_id
        left join rs on rs.id=po.rs_id
        left join projects on projects.id=rs.project_id
        where rir.control_no='0022' and projects.code='Tangub';
        */

        if ($exists) {
     
            // return redirect()->to(base_url('/rs'))->with('error', 'Document code is already in used! Please select a unique one.');
            return $this->response->setJSON(['status' => 'error','msg'=>'RIR No. is already in used! Please select a unique one.']);
        } else {            
            // $po_id=$this->getValueByName($data, 'po_no');
            $po_no=$this->getValueByName($data, 'po_no');
            $pos = $this->poModel->where(['po_no'=>$po_no])->findAll();

            foreach ($pos as $key => $po) {
                

                $inspected_by = $this->getValueByName($data, 'inspected_by');
                $approved_by = $this->getValueByName($data, 'approved_by');
                if (!$inspected_by || !$approved_by)
                    return $this->response->setJSON(['status' => 'error','msg'=>'Inspected By and Approved By fields are mandatory!']);

                // dd($po_no);
                $this->rirModel->save([
                    'document_no'               => $this->getValueByName($data, 'document_no'),  
                    'revision_no'               => $this->getValueByName($data, 'revision_no'),           
                    'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
                    'page_no'                   => $this->getValueByName($data, 'page_no'),
                    'date_received'             => $this->getValueByName($data, 'date_received'),
                    // 'po_id'                     => $po_id,
                    'po_id'                     => $po['id'],
                    'control_no'                => $this->getValueByName($data, 'control_no'),
                    'dr_no'                     => $this->getValueByName($data, 'dr_no'),
                    'mrs_no'                    => $this->getValueByName($data, 'mrs_no'),
                    'mrs_date'                  => $this->getValueByName($data, 'mrs_date'),                
                    'inspected_by'              => (int) $this->getValueByName($data, 'inspected_by'),
                    'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
                    'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
                    'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'), 
                    'created_by'                => (int) session()->get('user_id')
                ]);

                $rir_id = $this->rirModel->getInsertID();
                $materials = $this->getValueByName($data, 'materials');
                
                $res=$this->storeMaterials($rir_id, $po['id'], $materials );
            }

            return $this->response->setJSON(['status' => 'success', 'res'=>$res]);
        }
    }    

    public function storeMaterials($rir_id, $po_id, $rows, $update=false)
    {
        $toInsert = [];
        $toUpdate = [];
        $res=[];

        if (!empty($rows)){
            foreach ($rows as $row) {

                //check if lineitem(s) belong to $po_id
                $pos=$this->poModel->select('po.id, po.rs_id, po_detail.item_id,po.supplier_id')
                    ->distinct()
                    ->join('po_detail','po_detail.po_id=po.id','RIGHT')
                    ->join('rs','rs.id=po.rs_id','RIGHT')
                    ->where(['po_id'=>$po_id,'po_detail.item_id'=>$row->item_id])
                    ->findAll();

                foreach ($pos as $key => $_po) {
                    
                    //Update Stock Card
                    $stockcard_detail_id = null;
                    $rir = $this->rirModel->find($rir_id);

                    // $po = $this->poModel->find($po_id);
                    $rs = $this->rsModel->find($_po['rs_id']); 

                    
                    // $stockcard = $this->stockcardModel->where(['project_id'=>$rs['project_id'],
                    // 'item_id'=>$row->item_id])->findAll();

                    $stockcard = $this->stockcardModel->where(['project_id'=>$rs['project_id'],
                    'item_id'=>$_po['item_id']])->findAll();

                    
                    if (!empty($stockcard)){
                        if (!$update){

                            log_message('debug', '1');
                            $res = $this->stockcarddetailModel->save([
                                'stock_card_id' => $stockcard[0]['id'],
                                'movement_type' => ($row->qty > 0)?"IN":"OUT",
                                'ref_no'        => $rir['dr_no'],
                                'quantity'      => $row->qty,
                                'unit_price'    => $row->price,
                                'supplier_id'   => $_po['supplier_id'],
                                'rir_id'        => $rir_id,
                                'reference'     => 'RIR',
                                'remarks'       => '',
                                'date'          => $rir['date_received']
                            ]);   
                            
                            $stockcard_detail_id = $this->stockcarddetailModel->getInsertID();
                        }else{
                            //get stockcard_detail_id by rirdetail.stockcard_detail_id fields
                            $stockcard_detail_id = $this->rirdetailModel->find($row->id)['stockcard_detail_id'];
                            
                            if (empty($stockcard_detail_id)){
                                log_message('debug', '2');
                                //insert to stockcard detail if id is not found
                                $res = $this->stockcarddetailModel->save([
                                    'stock_card_id' => $stockcard[0]['id'],
                                    'movement_type' => ($row->qty > 0)?"IN":"OUT",
                                    'ref_no'        => $rir['dr_no'],
                                    'quantity'      => $row->qty,
                                    'unit_price'    => $row->price,
                                    'supplier_id'   => $_po['supplier_id'],
                                    'rir_id'        => $rir_id,
                                    'reference'     => 'RIR',
                                    'remarks'       => '',
                                    'date'          => $rir['date_received']
                                ]);   
                                
                                $stockcard_detail_id = $this->stockcarddetailModel->getInsertID();

                            }else{

                                log_message('debug', '3');
                                $res = $this->stockcarddetailModel->update($stockcard_detail_id, [
                                    'stock_card_id' => $stockcard[0]['id'],
                                    'movement_type' => ($row->qty > 0)?"IN":"OUT",
                                    'ref_no'        => $rir['dr_no'],
                                    'quantity'      => $row->qty,
                                    'unit_price'    => $row->price,
                                    'supplier_id'   => $_po['supplier_id'],
                                    'rir_id'        => $rir_id,
                                    'reference'     => 'RIR',
                                    'remarks'       => '',
                                    'date'          => $rir['date_received']
                                ]);  
                            }

                            
                        }
                    }else{
                        log_message('debug', '4');
                    }

                    //Save or update RIR line-items
                    $data = [
                        'rir_id'                => $rir_id,
                        'item_id'               => $row->item_id,
                        'qty'                   => $row->qty,
                        'amount'                => $row->amount,
                        'price'                 => $row->price,
                        'stockcard_detail_id'   => $stockcard_detail_id
                    ];

                    if (empty($row->id) || $row->id === '—') {
                        $toInsert[] = $data;
                    } else {
                        $data['id'] = $row->id;
                        $toUpdate[] = $data;
                    }
                    
                    //Update qty_delivered
                    $res = $this->updateQtyDelivered((int) $po_id,(int) $row->item_id, (float) $row->qty, (float) @$row->orig_qty);
                }
            }

            if (!empty($toInsert)) $this->rirdetailModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->rirdetailModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success', 'data'=>$res]);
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

    

    public function updateQtyDelivered($po_id,$item_id,$qty,$orig_qty=0){        
        $po_detail = $this->podetailModel
            ->where(['po_id'=>$po_id,'item_id'=>$item_id])
            ->findAll();
        

        if (isset($po_detail[0])){
            $qty_delivered = ($po_detail[0]['qty_delivered']-$orig_qty) + $qty;

            

            $po_id = $po_detail[0]['id'];
            
            $res = $this->podetailModel->update($po_id,[
                'qty_delivered'=> $qty_delivered
            ]);
        }        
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

    public function delete($control_no,$page,$search='',$project='')
    {
        //Deduct to qty_delivered field under rsdetail first before deleting
        // $rir = $this->rirModel->find($id);    
        $rirs = $this->rirModel->where(['id'=>$control_no])->findAll();

        foreach ($rirs as $key => $rir) {
            $id = $rir['id'];
        

            $rirdetail = $this->rirdetailModel->where(['rir_id'=>$id])->findAll();
            foreach ($rirdetail as $key => $item) {
                $podetail_id = $this->podetailModel->where(['po_id'=>$rir['po_id'],'item_id'=>$item['item_id']])->findAll();

                if (isset($podetail_id[0])){
                    $this->podetailModel->update( @$podetail_id[0]['id'],['qty_delivered'=> (@$podetail_id[0]['qty_delivered'] - @$item['qty']) ]);
                }
            }

            //Remove from stockcard_detail table first before deletion        
            foreach ($rirdetail as $key => $rd) {
                $this->stockcarddetailModel->where(['id'=>$rd['stockcard_detail_id']])->delete();
            }

            //Delete RIR entries
            $this->rirModel->delete($id);
            $this->rirdetailModel->where(['rir_id'=>$id])->delete();
        }

        return redirect()->to(base_url('/rir/?page='.$page.'&search='.$search.'&project='.$project))->with('success', 'RIR deleted successfully');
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
            $this->rsdetailModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    
}
