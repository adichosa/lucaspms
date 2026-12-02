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

        // Load ProjePoct Model
        $model = new PoModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';
        $status = $this->request->getGet('status') ?? '';

        $data['status'] = explode(',',$status);

        // Paginate results, passing search term as filter
        $data['po'] = $model->search($searchTerm, $status);

        // dd($data['po']);
        
        foreach ($data['po'] as $key => $value) {
            $status=[];
            $data['po'][$key]['rs'] = $this->rsModel->find($value['rs_id']);

            $data['po'][$key]['project'] = $this->projectModel->find(@$data['po'][$key]['rs']['project_id']);

            $rs=[];
            $projects=[]; 
            $rs_temp = $this->rsModel
                ->select('rs.*')
                ->join('po','po.rs_id=rs.id','LEFT')
                ->where(['po.po_no'=>$value['po_no'], 'rs.project_id'=>$data['po'][$key]['project']['id']])
                ->findAll();



            $result = $this->podetailModel->select('COUNT(DISTINCT po_detail.item_id) AS total_items,
                COUNT(DISTINCT rir_detail.item_id) AS used_items')
                ->join('rir', 'rir.po_id = po_detail.po_id', 'LEFT')
                ->join('rir_detail', 'rir_detail.rir_id = rir.id AND rir_detail.item_id = po_detail.item_id', 'LEFT')
                ->where('rir.po_id', $value['id'])                    
                ->findAll();   

            
            $status = getStatus($result, $value['cancelled']);
            if ($status=="Completed")   $color = 'green';
            if ($status=="Pending")     $color = 'orange';
            if ($status=="Cancelled")   $color = 'red';

            foreach ($rs_temp as $key2 => $value2) {
                array_push($rs,'<a  href="'.base_url('rs/edit/'.$value2['id']).'/1">'.$value2['rs_no']."</a>");
                $project_temp =  $this->projectModel->find($value2['project_id']);
                array_push($projects,'<a href="'.base_url('projects/edit/'.$project_temp['id']).'">'.$project_temp['code']."</a>");
            }

            $data['po'][$key]['rs_nos'] = $rs; 

            $projects = array_unique($projects);
            $data['po'][$key]['projects'] = $projects;
            
            $data['po'][$key]['supplier'] =  $this->supplierModel->find( $data['po'][$key]['supplier_id']);   
            
                            
            $data['po'][$key]['status'] = $status;
            $data['po'][$key]['color'] = $color;
            
        }
        // dd($data); 
 
        // Pass pager
        $data['pager'] = $model->pager;

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        $data['search'] = $searchTerm;
        $data['page_name'] = 'PO';
       
        // Return the view with the data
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

    public function fetch2()
    {
        $rs_id = $this->request->getGet('rs_id');  
        $po_no = $this->request->getGet('po_no');
        
        // $po = $this->poModel->find($po_id);

        $pos = $this->poModel->where(['po_no'=>$po_no,'rs_id'=>$rs_id])->findAll();

        $po_details=[];
        foreach ($pos as $key2 => $value2) {
            $po_detail = $this->podetailModel->where(['po_id'=>$value2['id']])->findAll();

            $po['rs'] = $this->rsModel->find(@$value2['rs_id']);

            foreach ($po_detail as $key => $value) {
                $po_detail[$key]['item']        = $this->itemModel->find($value['item_id']);
                
                $rs_detail = $this->rsdetailModel
                ->where(['rs_id'=>$po['rs']['id'], 'item_id'=>$value['item_id']])
                ->findAll();

                $po_detail[$key]['item']['category']    = $this->categoryModel->find($po_detail[$key]['item']['category_id']);

                if (@$rs_detail[0]['unit_id']){
                    $po_detail[$key]['item']['unit']        = $this->unitModel->find($rs_detail[0]['unit_id']);
                }else{
                    $po_detail[$key]['item']['unit']        = $this->unitModel->find($po_detail[$key]['item']['unit_id']);
                }
                
                $po_detail[$key]['item']['brand']       = $this->brandModel->find($po_detail[$key]['item']['brand_id']);


                array_push($po_details, $po_detail[$key]);
            }
            

            
        }

       
        return $this->response->setJSON( $po_details );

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

    public function fetchProject2()
    {
        $po_no = $this->request->getGet('po_no');   
        $project_id = $this->request->getGet('project_id');
 
        
        $pos = $this->poModel
            ->join('rs', 'rs.id=po.rs_id', 'RIGHT')
            ->where(['po.po_no'=>$po_no, 'rs.project_id'=>$project_id])
            ->findAll(); 

        $projects=[];
        $suppliers=[];
        $rss=[];
        $po_dates=[];
        $rs_dates=[];
        foreach ($pos as $key => $po) {
            $rs=$this->rsModel->find($po['rs_id']);            
            array_push($rss, $rs['rs_no']);

            $project= $this->projectModel->find($rs['project_id']);
            array_push($projects, $project['code']);

            $supplier= $this->supplierModel->find($po['supplier_id']);
            array_push($suppliers, $supplier['name']);

            array_push($po_dates, $po['date']);
            array_push($rs_dates, $rs['date_requested']);
        }
        
        return $this->response->setJSON( ['pos'=>$pos, 
        'projects'=>$projects, 
        'rss'=>implode(", ", array_unique($rss)), 
        'po_dates'=>implode(", ", array_unique($po_dates)),
        'rs_dates'=>implode(", ", array_unique($rs_dates)),
        'suppliers'=>implode(", ", array_unique($suppliers)) ]);
    }
  

    public function create()
    {
        $data['title'] = 'Add PO';
        $data['page_name'] = 'PO'; 

        return view('po/create', $data);
    }
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        $multiple_rs=false;

        //this section will determine if PO is bind to multiple RS
        $rs_ids = [];
        foreach ($data as $key => $value) {
            if ($value->name=="rs_no"){
                array_push($rs_ids,$value->value);

                $multiple_rs=true;
            }
        }
        // return $this->response->setJSON(['status' => 'success', 'res'=>$rs_ids]);
        //end of script
        

        $po_no = $this->getValueByName($data, 'po_no');       
        $exists = $this->poModel->where(['po_no'=> $po_no])->countAllResults() > 0;

        if ($exists && !$multiple_rs) { 
            return $this->response->setJSON(['status' => 'error','msg'=>'PO no. is already in used! Please select a unique one.']);
        } else {

            foreach ($rs_ids as $key => $rs_id) {
                $prepared_by = $this->getValueByName($data, 'prepared_by');
                $approved_by = $this->getValueByName($data, 'approved_by');
                if (!$prepared_by || !$approved_by)
                    return $this->response->setJSON(['status' => 'error','msg'=>'Prepared By and Approved By fields are mandatory!']);
                
                $this->poModel->save([
                    'document_no'               => $this->getValueByName($data, 'document_no'),  
                    'revision_no'               => $this->getValueByName($data, 'revision_no'),           
                    'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
                    'date'                      => $this->getValueByName($data, 'date'),
                    'delivery_date'             => $this->getValueByName($data, 'delivery_date'),
                    'supplier_id'               => $this->getValueByName($data, 'supplier'),
                    'terms'                     => $this->getValueByName($data, 'terms'),
                    'rs_id'                     => $rs_id,
                    'po_no'                     => $this->getValueByName($data, 'po_no'),       
                    'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
                    'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
                    'remarks'                   => $this->getValueByName($data, 'remarks'),  
                    'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
                    'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'),  
                    'created_by'                => (int) session()->get('user_id'),
                    'discount'                  => $this->getValueByName($data, 'discount'),
                    'other_fees'                => $this->getValueByName($data, 'other_fees')
                ]);

                $po_id = $this->poModel->getInsertID();
                $materials =  $this->getValueByName($data, 'materials');
            
                $res=$this->storeMaterials($po_id, $rs_id, $materials ); 
            }
                
            return $this->response->setJSON(['status' => 'success', 'res'=>$res]);
        }
    }


    //PO sometimes could be associated with multiple RS. If such event happen, they use the same PO No but,
    //being saved individually
    public function update($po_no)
    {
        $data=  $this->request->getJSON(); 
        $multiple_rs=false;

        //this section will determine if PO is bind to multiple RS
        $rs_ids = [];
        foreach ($data as $key => $value) {
            if ($value->name=="rs_no"){
                array_push($rs_ids,$value->value);

                $multiple_rs=true;
            }
        }        
        //end of script
        
        //delete excluded rs
        $pos = $this->poModel->where(['po_no'=>$po_no])->findAll();
        foreach ($pos as $key => $po) {


            if (!in_array($po['rs_id'],$rs_ids)){
                //If RS ID was deselected
                $podetail = $this->podetailModel->where(['po_id'=>$po['id']])->findAll();
                foreach ($podetail as $key => $item) {
                    $rsdetail_id = $this->rsdetailModel->where(['rs_id'=>$po['rs_id'],'item_id'=>$item['item_id']])->findAll();
                    

                    if (@$rsdetail_id[0]['id']){
                        $this->rsdetailModel->update( @$rsdetail_id[0]['id'],
                        [
                            'qty_ordered'=> (@$rsdetail_id[0]['qty_ordered'] - @$item['qty']) 
                        ]);
                    }
                }

                $this->poModel->where(['id'=>$po['id']])->delete();
               
            }else{
                //If RS ID contains no lineitem(s)


            }
        }
        //end of script

       
        foreach ($rs_ids as $key => $rs_id) {

            // $rs_id = $this->getValueByName($data, 'rs_no');
            $po_id = @$this->poModel->where(['po_no'=>$po_no, 'rs_id'=>$rs_id])->findAll()[0]['id'];

            if ($po_id){

                $res = $this->poModel->update($po_id, [
                    'document_no'               => $this->getValueByName($data, 'document_no'),  
                    'revision_no'               => $this->getValueByName($data, 'revision_no'),           
                    'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
                    'date'                      => $this->getValueByName($data, 'date'),
                    'delivery_date'             => $this->getValueByName($data, 'delivery_date'),
                    'supplier_id'               => $this->getValueByName($data, 'supplier'),
                    'terms'                     => $this->getValueByName($data, 'terms'),
                    'rs_id'                     => $rs_id,
                    'po_no'                     => $this->getValueByName($data, 'po_no'),  
                    'remarks'                   => $this->getValueByName($data, 'remarks'),  
                    'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
                    'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'),       
                    'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
                    'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
                    'updated_by'                => (int) session()->get('user_id'),
                    'discount'                  => $this->getValueByName($data, 'discount'),
                    'other_fees'                => $this->getValueByName($data, 'other_fees'),
                    'editable' => 0

                ]);
            }else{
                $res = $this->poModel->save([
                    'document_no'               => $this->getValueByName($data, 'document_no'),  
                    'revision_no'               => $this->getValueByName($data, 'revision_no'),           
                    'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
                    'date'                      => $this->getValueByName($data, 'date'),
                    'delivery_date'             => $this->getValueByName($data, 'delivery_date'),
                    'supplier_id'               => $this->getValueByName($data, 'supplier'),
                    'terms'                     => $this->getValueByName($data, 'terms'),
                    'rs_id'                     => $rs_id,
                    'po_no'                     => $this->getValueByName($data, 'po_no'),       
                    'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
                    'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
                    'remarks'                   => $this->getValueByName($data, 'remarks'),  
                    'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
                    'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'),  
                    'created_by'                => (int) session()->get('user_id'),
                    'editable' => 0
                ]);

                $po_id = $this->poModel->getInsertID();
            }

            if ($res){
                $materials = $this->getValueByName($data, 'materials');
                $res_1[]=$this->storeMaterials($po_id, $rs_id, $materials );
            }


            //Remove PO that doesn't have detail
            $ctr_det = $this->podetailModel->where(['po_id'=>$po_id])->countAllResults();
            if ($ctr_det==0){
                $this->poModel->where(['id'=>$po_id])->delete();
            }
        }

        
        
        return $this->response->setJSON(['status' => 'success','res'=>@$res_1]);
    }
    
    public function storeMaterials($po_id, $rs_id, $rows)
    {
        $toInsert = [];
        $toUpdate = [];


        // return $this->response->setJSON(['status' => 'success', 'rows'=>$rows ]);


        if (!empty($rows)){
            foreach ($rows as $row) {

                if (($row->qty !=0 && is_numeric($row->qty)) && (is_numeric($row->price) && $row->price !==0)) {
                    $it_belong = $this->updateQtyOrdered((int) $rs_id,(int) $row->item_id, (float) $row->qty, (float) @$row->orig_qty);

                    if ($it_belong){
                        $data = [
                            'po_id'         => $po_id,
                            'item_id'       => $row->item_id,
                            'qty'           => $row->qty,
                            'amount'        => $row->amount,
                            'price'         => $row->price];

                        if (empty($row->id) || $row->id === '—') {
                            $toInsert[] = $data;
                        } else {
                            $data['id'] = $row->id;
                            $toUpdate[] = $data;
                        }
                    }
                }

                                
            }
            

            if (!empty($toInsert)) $this->podetailModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->podetailModel->updateBatch($toUpdate, 'id');
        }


        return $this->response->setJSON(['status' => 'success', 'toInsert'=>$toInsert,'toUpdate'=>$toUpdate  ]);
        // return $this->response->setJSON(['status' => 'success'   ]);
    }

    public function updateQtyOrdered($rs_id,$item_id,$qty,$orig_qty=0){        
        //get rsdetail id
        $rs_detail = $this->rsdetailModel
            ->where(['rs_id'=>$rs_id,'item_id'=>$item_id])
            ->findAll();

        if (isset($rs_detail[0])){
            $qty_ordered = ($rs_detail[0]['qty_ordered']-$orig_qty) + $qty;

            $this->rsdetailModel->update($rs_detail[0]['id'],[
                'qty_ordered'=> $qty_ordered
            ]);

            return true;
        }else{
            return false;
        }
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

    public function edit($id,$page,$search='')
    {
        $data['title'] = 'Edit Purchase Order Slip';
        $data['po'] = $this->poModel->find($id);       

        $data['po']['rs'] =  $this->rsModel->find( $data['po']['rs_id']);     
        $data['po']['project'] =  @$this->projectModel->find( @$data['po']['rs']['project_id']);  
        $data['po']['supplier'] =  $this->supplierModel->find( $data['po']['supplier_id']); 
        // $data['po']['rs'] =  $this->rsModel->find( $data['po']['rs_id']); 
        $data['po']['prepared_by'] =  $this->userModel->find( $data['po']['prepared_by']);  
        if ($data['po']['prepared_by']) $data['po']['prepared_by']['formatted_name'] =  formatEmployeeName($data['po']['prepared_by']); 
        $data['po']['approved_by'] =  $this->userModel->find( $data['po']['approved_by']); 
        if ($data['po']['approved_by']) $data['po']['approved_by']['formatted_name'] =  formatEmployeeName($data['po']['approved_by']); 

        $rs=[];
        $projects=[];
        $rs_temp = $this->rsModel
            ->select('rs.*')
            ->join('po','po.rs_id=rs.id','LEFT')
            // ->where(['po.po_no'=>$data['po']['po_no']])
            ->where(['po.po_no'=>$data['po']['po_no'], 'rs.project_id'=>$data['po']['project']['id']])
            ->findAll();

        foreach ($rs_temp as $key2 => $value2) {
            array_push($rs,['id'=>$value2['id'],'rs_no'=>$value2['rs_no']]);
            $project_temp =  $this->projectModel->find($value2['project_id']);
            array_push($projects,$project_temp['code']);
        }

        // $po['rs'] = [
        //     ['id' => 1, 'rs_no' => 'RS-001'],
        //     ['id' => 2, 'rs_no' => 'RS-002'],
        //     ['id' => 3, 'rs_no' => 'RS-003']
        // ];

        $data['po']['rs_nos'] = $rs;
        $projects = array_unique($projects);
        $data['po']['projects'] = $projects;
        // dd($data);

        $data['page_name'] = 'PO';
        $data['page'] = $page;
        $data['search'] = $search;
        
        return view('po/edit', $data);
    }

    public function view($id,$page,$search='')
    {
        $data['title'] = 'View Purchase Order Slip';
        $data['po'] = $this->poModel->find($id);       

        $data['po']['rs'] =  $this->rsModel->find( $data['po']['rs_id']);     
        $data['po']['project'] =  @$this->projectModel->find( @$data['po']['rs']['project_id']);  
        $data['po']['supplier'] =  $this->supplierModel->find( $data['po']['supplier_id']); 
        // $data['po']['rs'] =  $this->rsModel->find( $data['po']['rs_id']); 
        // $data['po']['prepared_by'] =  $this->userModel->find( $data['po']['prepared_by']);  
        // $data['po']['prepared_by']['formatted_name'] =  formatEmployeeName($data['po']['prepared_by']); 
        // $data['po']['approved_by'] =  $this->userModel->find( $data['po']['approved_by']); 
        // $data['po']['approved_by']['formatted_name'] =  formatEmployeeName($data['po']['approved_by']); 

        $data['po']['prepared_by'] =  $this->userModel->find( $data['po']['prepared_by']);  
        if ($data['po']['prepared_by']) $data['po']['prepared_by']['formatted_name'] =  formatEmployeeName($data['po']['prepared_by']); 
        $data['po']['approved_by'] =  $this->userModel->find( $data['po']['approved_by']); 
        if ($data['po']['approved_by']) $data['po']['approved_by']['formatted_name'] =  formatEmployeeName($data['po']['approved_by']); 

        $rs=[];
        $projects=[];
        $rs_temp = $this->rsModel
            ->select('rs.*')
            ->join('po','po.rs_id=rs.id','LEFT')
            ->where(['po.po_no'=>$data['po']['po_no']])
            ->findAll();

        foreach ($rs_temp as $key2 => $value2) {
            array_push($rs,['id'=>$value2['id'],'rs_no'=>$value2['rs_no']]);
            $project_temp =  $this->projectModel->find($value2['project_id']);
            array_push($projects,$project_temp['code']);
        }

        // $po['rs'] = [
        //     ['id' => 1, 'rs_no' => 'RS-001'],
        //     ['id' => 2, 'rs_no' => 'RS-002'],
        //     ['id' => 3, 'rs_no' => 'RS-003']
        // ];

        $data['po']['rs_nos'] = $rs;
        $projects = array_unique($projects);
        $data['po']['projects'] = $projects;
        // dd($data);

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

    public function delete($po_no,$page='',$search='')
    {
        //Deduct to qty_ordered field under rsdetail first before deleting     
        $pos = $this->poModel->where(['po_no'=>$po_no])->findAll();

        foreach ($pos as $key => $po) {
         
            $podetail = $this->podetailModel->where(['po_id'=>$po['id']])->findAll();
            foreach ($podetail as $key => $item) {
                $rsdetail_id = $this->rsdetailModel->where(['rs_id'=>$po['rs_id'],'item_id'=>$item['item_id']])->findAll();
                

                if (@$rsdetail_id[0]['id']){
                    $this->rsdetailModel->update( @$rsdetail_id[0]['id'],
                    [
                        'qty_ordered'=> (@$rsdetail_id[0]['qty_ordered'] - @$item['qty']) 
                    ]);
                }
            }

            //Delete PO
            $this->poModel->delete($po['id']);
            //Delete items that belong to PO
            $this->podetailModel->where('po_id',$po['id'])->delete();
        }

        return redirect()->to(base_url('/po/?page='.$page.'&search='.$search))->with('success', 'Purchase order deleted successfully');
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
            $pos=[];
            foreach ($ids as $key => $id) {
                $po_detail = $this->podetailModel->find($id);
                $po = $this->poModel->where(['id'=>$po_detail['po_id']])->findAll();

                $rs_id = $po[0]['rs_id'];

                
                
                $rsdetail_id = $this->rsdetailModel->where(['rs_id'=>$rs_id,'item_id'=>$po_detail['item_id']])->findAll();
                
                

                $this->rsdetailModel->update( @$rsdetail_id[0]['id'],
                [
                    'qty_ordered'=> (@$rsdetail_id[0]['qty_ordered'] - @$po_detail['qty']) 
                ]);
            }

           

            
            
            $this->podetailModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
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
        $search = $this->request->getVar('search');
        // $rsModel = new rsModel();

        if ($search) {
            $data = $this->poModel   
            ->select('po.po_no,projects.code, projects.id as project_id')
            ->join('rs','rs.id=po.rs_id','RIGHT')
            ->join('projects','projects.id=rs.project_id','RIGHT')
            ->groupBy(['po.po_no','rs.project_id'])   
            ->where('projects.code !=', NULL)    
            ->like('po.po_no', $search)
            ->orderBy('po.po_no', 'ASC')
            ->findAll();
        } else {
            // $data = $this->poModel      
            // ->select('po_no')
            // ->groupBy('po_no')
            // ->orderBy('po_no', 'ASC')
            // ->findAll();

            $data = $this->poModel   
            ->select('po.po_no,projects.code')
            ->join('rs','rs.id=po.rs_id','RIGHT')
            ->join('projects','projects.id=rs.project_id','RIGHT')
            ->groupBy(['po.po_no','rs.project_id'])   
            ->where('projects.code !=', NULL)  
            ->where('po.po_no !=', NULL)  
            // ->like('po.po_no', $search)
            ->orderBy('po.po_no', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
}
