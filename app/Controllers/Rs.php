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

    public function index()
    {
        $data['title'] = 'Requisition Slip List';       

        // Load Project Model
        $model = new RsModel();
        
        $project = $this->request->getGet('project') ?? '';
        $searchTerm = $this->request->getGet('search') ?? '';
        $searchTerm = ($searchTerm  == '00000') ? '' : $searchTerm;
        $status = $this->request->getGet('status') ?? '';
        
        $data['status'] = explode(',',$status);
        
        // Paginate results, passing search term as filter
        if (!empty($searchTerm) || !empty($project) || !empty($status)){

            // $data['rs'] = $model->search($project, $searchTerm)->paginate(10);
            $data['rs'] = $model->search($project, $searchTerm, $status);

            // dd($data);
            
            if ($data['rs']){
                foreach ($data['rs'] as $key => $value) {
                    $status=[];
                    $data['rs'][$key]['jo'] = $this->joModel->find($value['jo_id']);            

                    if (empty($data['rs'][$key]['jo'])){
                        $data['rs'][$key]['project'] = $this->projectModel->find($value['project_id']);
                    }else{
                        $data['rs'][$key]['project'] = $this->projectModel->find(@$data['rs'][$key]['jo']['project_id']);
                    }

                    $result = $this->rsdetailModel->select('COUNT(DISTINCT rs_detail.item_id) AS total_items,
                            COUNT(DISTINCT po_detail.item_id) AS used_items')
                            ->join('po', 'po.rs_id = rs_detail.rs_id', 'LEFT')
                            ->join('po_detail', 'po_detail.po_id = po.id AND po_detail.item_id = rs_detail.item_id', 'LEFT')
                            ->where('po.rs_id', $value['id'])                        
                            ->findAll();
                            

                    
                
                    $status = strtolower(@$data['rs'][$key]['status']);
                    if ($status=="completed") $data['rs'][$key]['color'] = 'green';
                    if ($status=="pending") $data['rs'][$key]['color'] = 'orange';
                    if ($status=="cancelled") $data['rs'][$key]['color'] = 'red';
                }
            }
        }

        
        
        // Pass pager
        $data['pager'] = $model->pager;

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        $data['search'] = $searchTerm;
        $data['project'] = $project;
        
        
        $data['page_name'] = 'RS';

        // dd($data);   
        
        // Return the view with the data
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

    public function fetch()
    {
        $rs_id = $this->request->getGet('rs_id');        
        $rs_detail = $this->rsdetailModel->search('rs_id',$rs_id);    
        $pos = $this->poModel->where(['rs_id'=>$rs_id])->findAll();   

        

        foreach ($rs_detail as $key => $value) {
            $rs_detail[$key]['item'] = $this->itemModel->find($value['item_id']);

            $rs_detail[$key]['item']['category'] = $this->categoryModel->find($rs_detail[$key]['item']['category_id']);
            
            if ($rs_detail[$key]['unit_id']){
                $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['unit_id']);
            }else{
                $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['item']['unit_id']);
            }
            


            $rs_detail[$key]['item']['brand'] = $this->brandModel->find($rs_detail[$key]['item']['brand_id']);
           
            $rs_detail[$key]['rs'] = $this->rsModel->find($value['rs_id']);
            
            foreach ($pos as $key2 => $po) {
                
                $res = $this->podetailModel->where(['po_id'=>$po['id'], 'item_id'=>$value['item_id']])->findAll();
                if (!empty($res)){
                    $rs_detail[$key]['po_no'][] = $po['po_no'];
                }
            }
        }

       
       
        return $this->response->setJSON( $rs_detail );
    }

    public function fetchProject()
    {
        $rs_id = $this->request->getGet('rs_id');        
        $rs = $this->rsModel->find($rs_id);    
         

        if (!empty($rs['project_id']) && $rs['project_id']!=0){
            $project = $this->projectModel->find(@$rs['project_id']);
        }else{
            $jo = $this->joModel->find($rs['jo_id']);
            $project = $this->projectModel->find(@$jo['project_id']);
        }

        
        if (empty($project)){
            $jo = $this->joModel->find($rs['jo_id']);
            $project = $this->projectModel->find($jo['project_id']);
        }

        return $this->response->setJSON( $project );
    }  

    public function create()
    {
        $data['title'] = 'Add RS';
        $data['page_name'] = 'RS';
        $data['clients'] = $this->rsModel->findAll();       

        return view('rs/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        $rs_no = $this->getValueByName($data, 'rs_no');
        $project_id = (int) $this->getValueByName($data, 'project');

        $exists = $this->rsModel->where(['project_id'=>$project_id, 'rs_no'=> $rs_no])->countAllResults() > 0;

        if ($exists) {     
            
            return $this->response->setJSON(['status' => 'error','msg'=>'RS No. is already in-used under this project.']);
        } else {
            $requested_by = $this->getValueByName($data, 'requested_by');
            $prepared_by = $this->getValueByName($data, 'prepared_by');
            $approved_by = $this->getValueByName($data, 'approved_by');
            if (!$requested_by || !$prepared_by || !$approved_by)
                return $this->response->setJSON(['status' => 'error','msg'=>'Requested By, Prepared By and Approved By fields are mandatory!']);
          
            $this->rsModel->save([
                'document_no'               => $this->getValueByName($data, 'document_no'),  
                'revision_no'               => $this->getValueByName($data, 'revision_no'),  
                'rs_no'                     => $this->getValueByName($data, 'rs_no'),            
                'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
                'date_requested'            => $this->getValueByName($data, 'date_requested'),
                'date_needed'               => $this->getValueByName($data, 'date_needed'),
                'project_id'                => $project_id,  

                'jo_id'                     => (int) $this->getValueByName($data, 'jo_no'),               
                'category_ids'              => $this->getValueByName($data, 'category_ids'),
                'purpose'                   => $this->getValueByName($data, 'purpose'),
                'requested_by'              => (int) $this->getValueByName($data, 'requested_by'),
                'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
                'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
                'created_by'                => (int) session()->get('user_id'),                
                'equipment_id'              => (int) $this->getValueByName($data, 'truck_no'),
                'equipment_operator_id'     => (int) $this->getValueByName($data, 'equipment_operator'),
                'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
                'date_cancelled'            => $this->getValueByName($data, 'date_cancelled')
            ]);

            $rs_id = $this->rsModel->getInsertID();            
            $this->storeMaterials($rs_id, $this->getValueByName($data, 'materials') );

            return $this->response->setJSON(['status' => 'success']);
        }
    }    

    public function storeMaterials($rs_id, $rows)
    {   
        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)){
            foreach ($rows as $row) {
                $data = [
                    'rs_id'         => $rs_id,
                    'item_id'       => $row->item_id,
                    'unit_id'       => @$row->unit_id,
                    'qty'           => $row->qty,                    
                    'remarks'       => $row->remarks,
                  
                ];

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
                }
            }

            if (!empty($toInsert)) $this->rsdetailModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->rsdetailModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function edit($id,$page,$search='',$project='')
    {
        $data['title']                      = 'Edit Requisition Slip';
        $data['rs']                         = $this->rsModel->find($id);       


        $data['rs']['jo']                   = $this->joModel->find($data['rs']['jo_id']);
        if (!empty($data['rs']['project_id']) && $data['rs']['project_id']!=0){
            
            $data['rs']['project']          = $this->projectModel->find( @$data['rs']['project_id']);    
        }else{
            
            $data['rs']['project']          = $this->projectModel->find( @$data['rs']['jo']['project_id']);    
        }

        
        
        $data['rs']['requested_by']         =  $this->userModel->find( @$data['rs']['requested_by']);  
        if ($data['rs']['requested_by']) $data['rs']['requested_by']['formatted_name']         =  formatEmployeeName($data['rs']['requested_by']);
        $data['rs']['prepared_by']          =  $this->userModel->find( @$data['rs']['prepared_by']);  
        if ($data['rs']['prepared_by']) $data['rs']['prepared_by']['formatted_name']          = formatEmployeeName($data['rs']['prepared_by']);
        $data['rs']['approved_by']          =  $this->userModel->find( @$data['rs']['approved_by']); 
        if ($data['rs']['approved_by']) $data['rs']['approved_by']['formatted_name']          = formatEmployeeName($data['rs']['approved_by']);

        // $data['rs']['gasstation']           =  $this->gasstationModel->find( @$data['rs']['gas_station_id']); 
        $data['rs']['equipment']            =  $this->equipmentModel->find( @$data['rs']['equipment_id']); 
        $data['rs']['equipment_operator']   =  $this->equipmentoperatorModel->find( @$data['rs']['equipment_operator_id']); 

        

        $data['page_name']                  = 'RS';
        $data['page'] = $page;
        $data['search'] = $search;
        $data['project'] = $project;

        // dd($data);
        
        return view('rs/edit', $data);
    }

    public function view($id,$page,$search='',$project='')
    {
        $data['title']                      = 'View Requisition Slip';
        $data['rs']                         = $this->rsModel->find($id);       

        // if ($data['rs']['project_id']){
            $data['rs']['project']          =  $this->projectModel->find( @$data['rs']['project_id']);    
        // }else{
            $data['rs']['jo']               = $this->joModel->find($data['rs']['jo_id']);
            // $data['rs']['project']          = $this->projectModel->find( @$data['rs']['jo']['project_id']);    
        // }
        
        // $data['rs']['requested_by']         =  $this->userModel->find( @$data['rs']['requested_by']);  
        // $data['rs']['prepared_by']          =  $this->userModel->find( @$data['rs']['prepared_by']);  
        // $data['rs']['approved_by']          =  $this->userModel->find( @$data['rs']['approved_by']); 
        $data['rs']['requested_by']         =  $this->userModel->find( @$data['rs']['requested_by']);  
        if ($data['rs']['requested_by']) $data['rs']['requested_by']['formatted_name']         =  formatEmployeeName($data['rs']['requested_by']);
        $data['rs']['prepared_by']          =  $this->userModel->find( @$data['rs']['prepared_by']);  
        if ($data['rs']['prepared_by']) $data['rs']['prepared_by']['formatted_name']          = formatEmployeeName($data['rs']['prepared_by']);
        $data['rs']['approved_by']          =  $this->userModel->find( @$data['rs']['approved_by']); 
        if ($data['rs']['approved_by']) $data['rs']['approved_by']['formatted_name']          = formatEmployeeName($data['rs']['approved_by']);

        // $data['rs']['gasstation']           =  $this->gasstationModel->find( @$data['rs']['gas_station_id']); 
        $data['rs']['equipment']            =  $this->equipmentModel->find( @$data['rs']['equipment_id']); 
        $data['rs']['equipment_operator']   =  $this->equipmentoperatorModel->find( @$data['rs']['equipment_operator_id']); 

        

        $data['page_name']                  = 'RS';
        $data['page'] = $page;
        $data['search'] = $search;
        $data['project'] = $project;
        
        return view('rs/view', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
        $res = $this->rsModel->update($id, [
            'document_no'               => $this->getValueByName($data, 'document_no'),  
            'revision_no'               => $this->getValueByName($data, 'revision_no'),     
            'rs_no'                     => $this->getValueByName($data, 'rs_no'),       
            'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
            'date_requested'            => $this->getValueByName($data, 'date_requested'),
            'date_needed'               => $this->getValueByName($data, 'date_needed'),
            'project_id'                => $this->getValueByName($data, 'project'),
            'purpose'                   => $this->getValueByName($data, 'purpose'),
            'requested_by'              => $this->getValueByName($data, 'requested_by'),
            'prepared_by'               => $this->getValueByName($data, 'prepared_by'),
            'approved_by'               => $this->getValueByName($data, 'approved_by'),
            'gas_station_id'            => $this->getValueByName($data, 'gas_station'),
            'equipment_id'              => $this->getValueByName($data, 'truck_no'),
            'equipment_operator_id'     => $this->getValueByName($data, 'equipment_operator'),
            'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
            'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'), 
            'editable'                  => 0,
            'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
            'date_cancelled'            => $this->getValueByName($data, 'date_cancelled')
          
        ]);

        if ($res){            
            $this->storeMaterials( $id, $this->getValueByName($data, 'materials') );
        }
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id,$page='',$search='',$project='')
    {
        $this->rsModel->delete($id);
        $this->rsdetailModel->where('rs_id',$id)->delete();

        return redirect()->to(base_url('/rs/?page='.$page.'&search='.$search.'&project='.$project))->with('success', 'Request slip deleted successfully');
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
            $this->rsdetailModel->whereIn('id', $ids)->delete();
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
            ->select('rs.*,projects.code')    
            ->join('projects','projects.id=rs.project_id', 'LEFT')       
            ->like('rs.rs_no', $search)
            ->orderBy('rs.rs_no', 'ASC')
            ->findAll();
        } else {
            $data = $rsModel      
            ->select('rs.*,projects.code')    
            ->join('projects','projects.id=rs.project_id', 'LEFT')      
            ->orderBy('rs.rs_no', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
}
