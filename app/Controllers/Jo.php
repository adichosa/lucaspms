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

    public function index()
    {
        $data['title'] = 'JO List';       

        // Load Jo Model
        $model = new JoModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';
        $status = $this->request->getGet('status') ?? '';
        $data['status'] = explode(',',$status);

        // Paginate results, passing search term as filter
        $data['jo'] = $model->search($searchTerm, $status);
        foreach ($data['jo'] as $key => $value) {
            $data['jo'][$key]['project'] = $this->projectModel->find($value['project_id']);
            $data['jo'][$key]['equipment'] = $this->equipmentModel->find($value['equipment_id']);


            $data['jo'][$key]['color'] = ($value['status']=='cancelled') ? 'red' : '';
        }

        // dd($data);
        
        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'JO';
        $data['search'] = $searchTerm;
        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        

        // dd($data);

        // Return the view with the data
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
        $jo_id = $this->request->getGet('jo_id');  
        $jo_detail = $this->jodetailModel->search('jo_id',$jo_id);  
        
        foreach ($jo_detail as $key => $value) {
            $jo_detail[$key]['item'] = $this->itemModel->find($value['item_id']);
            $jo_detail[$key]['item']['category'] = $this->categoryModel->find($jo_detail[$key]['item']['category_id']);
            $jo_detail[$key]['item']['unit'] = $this->unitModel->find($jo_detail[$key]['item']['unit_id']);
        }
       
        return $this->response->setJSON( $jo_detail );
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
        $data['title'] = 'Add JO';
        $data['page_name'] = 'JO';
        $data['projects'] = $this->projectModel->findAll();       

        // $data['iso'] = $zzz

        return view('jo/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        $jo_no = $this->getValueByName($data, 'jo_no');

        $exists = $this->joModel->where(['jo_no'=> $jo_no])->countAllResults() > 0;

        if ($exists) {     
            
            return $this->response->setJSON(['status' => 'error','msg'=>'JO No. is already in used! Please select a unique one.']);
        } else {
            $inspected_by = $this->getValueByName($data, 'inspected_by');
            $conducted_by = $this->getValueByName($data, 'conducted_by');
            $inspected_by2 = $this->getValueByName($data, 'inspected_by2');
            $conducted_by2 = $this->getValueByName($data, 'conducted_by2');

            if (!$inspected_by || !$conducted_by || !$inspected_by2 || !$conducted_by2)
                return $this->response->setJSON(['status' => 'error','msg'=>'Inspected By and Conducted By fields are mandatory!']);

            $project_id = $this->getValueByName($data, 'project');            
            $date = $this->getValueByName($data, 'date');
            $trial_run = serialize([
                'conducted_by'      => $this->getValueByName($data, 'conducted_by2'),
                'conducted_date'    => $this->getValueByName($data, 'conducted_by2_date'),
                'results'           => $this->getValueByName($data, 'results'),
                'inspected_by'      => $this->getValueByName($data, 'inspected_by2'),
                'inspected_date'    => $this->getValueByName($data, 'inspected_by2_date'),
            ]);

            $this->joModel->save([
                'document_no'               => $this->getValueByName($data, 'document_no'),
                'revision_no'               => $this->getValueByName($data, 'revision_no'),
                'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),
                'date'                      => $date,
                'project_id'                => $project_id,
                'driver_id'                 => $this->getValueByName($data, 'driver'),
                'jo_no'                     => $this->getValueByName($data, 'jo_no'),                
                'equipment_id'              => $this->getValueByName($data, 'plate_no'),
                'project_engineer_id'       => $this->getValueByName($data, 'project_engineer'),
                'problems_encountered'      => $this->getValueByName($data, 'problem'),
                'inspected_by'              => $this->getValueByName($data, 'inspected_by'),
                'est_days_for_repair'       => $this->getValueByName($data, 'est_days_for_repair'),
                'est_days_for_repair_unit'  => $this->getValueByName($data, 'est_days_for_repair_unit'),
                'details_of_work_done'      => $this->getValueByName($data, 'details_of_work_done'),
                'conducted_by'              => $this->getValueByName($data, 'conducted_by'),
                'date_started'              => $this->getValueByName($data, 'date_started'),
                'date_completed'            => $this->getValueByName($data, 'date_completed'),
                'time_started'              => $this->getValueByName($data, 'time_started'),
                'time_completed'            => $this->getValueByName($data, 'time_completed'),
                'trial_run'                 => $trial_run,
                'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
                'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'),  
                'created_by'                => (int) session()->get('user_id')
                
            ]);

            $jo_id = $this->joModel->getInsertID();     
            $materials = $this->getValueByName($data, 'materials');
            $this->storeMaterials($project_id, $jo_id, $date, '', $materials );

            return $this->response->setJSON(['status' => 'success']);
        }
    }    

    public function storeMaterials($project_id, $jo_id, $date, $reference, $rows, $update=false)
    {        
        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)){
            foreach ($rows as $row) {
                $data = [
                    'jo_id'         => $jo_id,
                    'item_id'       => $row->item_id,                    
                    'qty'           => $row->qty,  
                ];

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
                }

                
            }

            if (!empty($toInsert)) $this->jodetailModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->jodetailModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function edit($id,$page,$search='')
    {
        $data['title']                      = 'Edit JO Slip';
        $data['jo']                         = $this->joModel->find($id);       

        $data['jo']['project']              =  $this->projectModel->find( @$data['jo']['project_id']);     
        
        $data['jo']['inspected_by']         =  $this->userModel->find( @$data['jo']['inspected_by']);  
        $data['jo']['conducted_by']         =  $this->userModel->find( @$data['jo']['conducted_by']); 
        $data['jo']['inspected_by']['formatted_name']         =  formatEmployeeName($data['jo']['inspected_by'] );  
        $data['jo']['conducted_by']['formatted_name']         =  formatEmployeeName($data['jo']['conducted_by']);  
        $data['jo']['driver']               =  $this->equipmentoperatorModel->find( @$data['jo']['driver_id']); 
        $data['jo']['project_engineer']     =  $this->userModel->find( @$data['jo']['project_engineer_id']);

        // $data['manual']['gasstation']           =  $this->gasstationModel->find( @$data['rs']['gas_station_id']); 
        $data['jo']['equipment']            =  $this->equipmentModel->find( @$data['jo']['equipment_id']); 
        $data['jo']['equipment_operator']   =  $this->equipmentoperatorModel->find( @$data['jo']['equipment_operator_id']); 

        $trial_run                          = unserialize(@$data['jo']['trial_run']);
        $data['jo']['trial_run']            = $trial_run;
        $data['jo']['trial_run']['inspected_by']            = $this->userModel->find( @$data['jo']['trial_run']['inspected_by']); 
        $data['jo']['trial_run']['conducted_by']            = $this->userModel->find( @$data['jo']['trial_run']['conducted_by']); 
        $data['jo']['trial_run']['inspected_by']['formatted_name']            = formatEmployeeName($data['jo']['trial_run']['inspected_by']); 
        $data['jo']['trial_run']['conducted_by']['formatted_name']            = formatEmployeeName($data['jo']['trial_run']['conducted_by']); 

        // dd($data);
        $data['page_name']                  = 'JO';
       
        $data['page'] = $page;
        $data['search'] = $search;

        // dd($data);
        
        return view('jo/edit', $data);
    }

    public function view($id,$page,$search='')
    {
        $data['title']                          = 'View JO Slip';
        $data['jo']                         = $this->joModel->find($id);       

        $data['jo']['project']              =  $this->projectModel->find( @$data['jo']['project_id']);     
        $data['jo']['inspected_by']         =  $this->userModel->find( @$data['jo']['inspected_by']);  
        $data['jo']['conducted_by']         =  $this->userModel->find( @$data['jo']['conducted_by']);  
        $data['jo']['inspected_by']['formatted_name']         =  formatEmployeeName($data['jo']['inspected_by'] );  
        $data['jo']['conducted_by']['formatted_name']         =  formatEmployeeName($data['jo']['conducted_by']);  

        $data['jo']['driver']               =  $this->equipmentoperatorModel->find( @$data['jo']['driver_id']); 
        $data['jo']['project_engineer']     =  $this->userModel->find( @$data['jo']['project_engineer_id']);

        // $data['manual']['gasstation']           =  $this->gasstationModel->find( @$data['rs']['gas_station_id']); 
        $data['jo']['equipment']            =  $this->equipmentModel->find( @$data['jo']['equipment_id']); 
        $data['jo']['equipment_operator']   =  $this->equipmentoperatorModel->find( @$data['jo']['equipment_operator_id']); 

        $trial_run                          = unserialize(@$data['jo']['trial_run']);
        $data['jo']['trial_run']            = $trial_run;
        $data['jo']['trial_run']['inspected_by']            = $this->userModel->find( @$data['jo']['trial_run']['inspected_by']); 
        $data['jo']['trial_run']['conducted_by']            = $this->userModel->find( @$data['jo']['trial_run']['conducted_by']); 
        $data['jo']['trial_run']['inspected_by']['formatted_name']         =  formatEmployeeName($data['jo']['trial_run']['inspected_by'] );  
        $data['jo']['trial_run']['conducted_by']['formatted_name']         =  formatEmployeeName($data['jo']['trial_run']['conducted_by']);  

        // disp($data);
        $data['page_name']                  = 'JO';
       
        $data['page'] = $page;
        $data['search'] = $search;
        
        return view('jo/view', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
        
        $project_id = $this->getValueByName($data, 'project');
        // $reference = $this->getValueByName($data, 'reference');
        $date = $this->getValueByName($data, 'date');
        $trial_run = serialize([
            'conducted_by'      => $this->getValueByName($data, 'conducted_by2'),
            'conducted_date'    => $this->getValueByName($data, 'conducted_by2_date'),
            'results'           => $this->getValueByName($data, 'results'),
            'inspected_by'      => $this->getValueByName($data, 'inspected_by2'),
            'inspected_date'    => $this->getValueByName($data, 'inspected_by2_date'),
        ]);

        $res = $this->joModel->update($id, [
            
            'document_no'               => $this->getValueByName($data, 'document_no'),
                'revision_no'               => $this->getValueByName($data, 'revision_no'),
                'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),
                'date'                      => $date,
                'project_id'                => $project_id,
                'driver_id'                 => $this->getValueByName($data, 'driver'),
                'jo_no'                     => $this->getValueByName($data, 'jo_no'),                
                'equipment_id'              => $this->getValueByName($data, 'plate_no'),
                'project_engineer_id'       => $this->getValueByName($data, 'project_engineer'),
                'problems_encountered'      => $this->getValueByName($data, 'problem'),
                'inspected_by'              => $this->getValueByName($data, 'inspected_by'),
                'est_days_for_repair'       => $this->getValueByName($data, 'est_days_for_repair'),
                'est_days_for_repair_unit'  => $this->getValueByName($data, 'est_days_for_repair_unit'),
                'details_of_work_done'      => $this->getValueByName($data, 'details_of_work_done'),
                'conducted_by'              => $this->getValueByName($data, 'conducted_by'),
                'date_started'              => $this->getValueByName($data, 'date_started'),
                'date_completed'            => $this->getValueByName($data, 'date_completed'),
                'time_started'              => $this->getValueByName($data, 'time_started'),
                'time_completed'            => $this->getValueByName($data, 'time_completed'),
                'trial_run'                 => $trial_run,
                'cancelled'                 => $this->getValueByName($data, 'cancelled')?true:false,  
                'date_cancelled'            => $this->getValueByName($data, 'date_cancelled'), 
                'modified_by'                => (int) session()->get('user_id'),
                'editable' => 0
        ]);

        if ($res){            
            $materials = $this->getValueByName($data, 'materials');            
            $this->storeMaterials($project_id, $id, $date, '', $materials, true );
        }
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id,$page='',$search='')
    {
        $this->joModel->delete($id);       

        $this->jodetailModel->where('jo_id',$id)->delete();

        return redirect()->to(base_url('/jo/?page='.$page. '&search='.$search))->with('success', 'JO deleted successfully');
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
            $this->jodetailModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    public function getJO()
    {
        $search = $this->request->getVar('search');
        $joModel = new joModel();

        if ($search) {
            $data = $joModel           
            ->like('jo_no', $search)
            ->findAll();
        } else {
            $data = $joModel         
            ->orderBy('jo_no', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
}
