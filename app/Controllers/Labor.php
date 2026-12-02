<?php
namespace App\Controllers;
use App\Models\projectModel;
use App\Models\clientModel;
use App\Models\itemModel;
use App\Models\UnitModel;
use App\Models\UserModel;
use App\Models\LaborPakyawanModel;
use App\Models\LaborPakyawanAccomplishmentModel;
use App\Models\LaborPakyawanDailyAllowanceModel;

use CodeIgniter\Controller;
use Config\Database;

class Labor extends Controller
{   
    protected $projectModel;   
    protected $clientModel;   
    protected $itemModel;   
    protected $unitModel;  
    protected $userModel;   
    protected $laborpakyawanModel;   
    protected $laborpakyawanaccomplishmentModel; 
    protected $laborpakyawandailyallowanceModel; 
    
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->projectModel = new projectModel();
        $this->clientModel = new clientModel();        
        $this->itemModel = new itemModel();    
        $this->unitModel = new UnitModel();     
        $this->userModel = new UserModel();       
        $this->laborpakyawanModel = new LaborPakyawanModel();
        $this->laborpakyawanaccomplishmentModel = new LaborPakyawanAccomplishmentModel();
        $this->laborpakyawandailyallowanceModel = new LaborPakyawanDailyAllowanceModel();
    }

    public function index()
    {
        $data['title'] = 'Labor Entry List';       

        // Load Manual Model
        $model = new LaborPakyawanModel();

        // Default search term is empty
        $project_ = $this->request->getGet('project') ?? '';
        // $searchTerm = $this->request->getGet('search') ?? '';

        if (!empty($project_)){
            // Paginate results, passing search term as filter
            $data['labor_pakyawan'] = $model->search($project_)->paginate(10);
            foreach ($data['labor_pakyawan'] as $key => $value) {
                $data['labor_pakyawan'][$key]['project'] = $this->projectModel->find($value['project_id']);
                
            }
        }
        
        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'Labor';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        // $data['search'] = $searchTerm;
        $data['project'] = $project_;
        
        // Return the view with the data
        return view('labor/index', $data);
    }

    public function search()
    {       
        return redirect()->to(base_url('/labor?search=' . $this->request->getVar('search') . 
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

    public function create()
    {
        $data['title'] = 'Add Labor Entry';
        $data['page_name'] = 'Labor';
        $data['projects'] = $this->projectModel->findAll();       

        return view('labor/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        $project_id = $this->getValueByName($data, 'project');
        
        $date = $this->getValueByName($data, 'date');
        $this->laborpakyawanModel->save([
                
            'date'                  => $date,  
            'project_id'            => $project_id,
            'pakyawan_leader_id'    => $this->getValueByName($data, 'pakyawan_leader'),                       
            'payroll_from'          => $this->getValueByName($data, 'from'),
            'payroll_to'            => $this->getValueByName($data, 'to'),
            'retention'             => $this->getValueByName($data, 'retention'),
            'ca'                    => $this->getValueByName($data, 'ca'),
            'grand_total'           => $this->getValueByName($data, 'grand_total'),
            'created_by'            => (int) session()->get('user_id')
            
        ]);           

        $laborpakyawan_id = $this->laborpakyawanModel->getInsertID();            
        $this->storeAccomplishments($laborpakyawan_id, $this->getValueByName($data, 'accomplishments') );
        $this->storeDailyAllowance($laborpakyawan_id, $this->getValueByName($data, 'daily_allowance') );

        return $this->response->setJSON(['status' => 'success']);
        
    }    

    public function storeAccomplishments($id, $rows)
    {          
        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)){
            foreach ($rows as $row) {
                $data = [
                    'labor_pakyawan_id'         => $id,
                    'activity'                  => $row->activity,
                    'qty'                       => $row->qty,    
                    'rate'                      => $row->rate,                
                    'unit_id'                   => $row->unit_id,
                  
                ];

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
                }
            }

            if (!empty($toInsert)) $this->laborpakyawanaccomplishmentModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->laborpakyawanaccomplishmentModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function storeDailyAllowance($id, $rows)
    {          
        $toInsert = [];
        $toUpdate = [];
        // disp($rows);

        if (!empty($rows)){
            foreach ($rows as $row) {
                $data = [
                    'labor_pakyawan_id'         => $id,
                    'pakyaw'                    => $row->worker,
                    'no_of_days'                => $row->no_of_days,    
                    'rate'                      => $row->rate2,                
                    'ot_hours'                  => $row->ot_hours,
                    'ot_rate'                   => $row->ot_rate,
                    'ca'                        => $row->ca2,
                    'late'                      => $row->late,                  
                ];

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
                }
            }

            if (!empty($toInsert)) $this->laborpakyawandailyallowanceModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->laborpakyawandailyallowanceModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function fetchAccomplishment()
    {
        $id = $this->request->getGet('id');        
        $labor_pakyawan_accomplishment = $this->laborpakyawanaccomplishmentModel
            ->where(['labor_pakyawan_id'=>$id])
            ->findAll();    
      
        foreach ($labor_pakyawan_accomplishment as $key => $value) {
            
            $labor_pakyawan_accomplishment[$key]['unit'] = $this->unitModel->find($value['unit_id']);
        }   
       
        return $this->response->setJSON( $labor_pakyawan_accomplishment );
    }

     public function fetchDailyAllowance()
    {
        $id = $this->request->getGet('id');        
        $labor_pakyawan_dailyallowance = $this->laborpakyawandailyallowanceModel
            ->where(['labor_pakyawan_id'=>$id])
            ->findAll();    
       
        return $this->response->setJSON( $labor_pakyawan_dailyallowance );
    }

    
    public function edit($id)
    {
        $data['title']                                   = 'Edit Labor Entry';
        $data['labor_pakyawan']                          = $this->laborpakyawanModel->find($id);       

        $data['labor_pakyawan']['project']               =  $this->projectModel->find( @$data['labor_pakyawan']['project_id']);     
        $data['labor_pakyawan']['pakyawan_leader']       =  $this->userModel->find( @$data['labor_pakyawan']['pakyawan_leader_id']);  
        // $data['labor_pakyawan']['foreman']               =  $this->userModel->find( @$data['labor_pakyawan']['foreman_id']);  
        // $data['labor_pakyawan']['approved_by']           =  $this->userModel->find( @$data['labor_pakyawan']['approved_by']); 
        $data['page_name']                               = 'Labor';
        
        return view('labor/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON();         
        $project_id = $this->getValueByName($data, 'project');        
        $date = $this->getValueByName($data, 'date');

        $res = $this->laborpakyawanModel->update($id, [
            
            'date'                  => $date,  
            'project_id'            => $project_id,
            'pakyawan_leader_id'    => $this->getValueByName($data, 'pakyawan_leader'),                       
            'payroll_from'          => $this->getValueByName($data, 'from'),
            'payroll_to'            => $this->getValueByName($data, 'to'),
            'retention'             => $this->getValueByName($data, 'retention'),
            'ca'                    => $this->getValueByName($data, 'ca'),
            'grand_total'           => $this->getValueByName($data, 'grand_total'),

            'modified_by'            => (int) session()->get('user_id')
        ]);

        $this->storeAccomplishments($id, $this->getValueByName($data, 'accomplishments') );
        $this->storeDailyAllowance($id, $this->getValueByName($data, 'daily_allowance') );
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $this->laborpakyawanModel->delete($id);
        $this->laborpakyawanaccomplishmentModel->where(['labor_pakyawan_id'=>$id])->delete();
        $this->laborpakyawandailyallowanceModel->where(['labor_pakyawan_id'=>$id])->delete();
        
        return redirect()->to(base_url('/labor'))->with('success', 'Labor entry deleted successfully');
    }   
    
    

    public function delete_selected()
    {        
        $ids = $this->request->getJSON(true);

        if (!empty($ids)) {
            $this->laborpakyawanaccomplishmentModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    public function delete_selected2()
    {        
        $ids = $this->request->getJSON(true);

        if (!empty($ids)) {
            $this->laborpakyawandailyallowanceModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

   
}
