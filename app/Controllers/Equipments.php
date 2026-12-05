<?php

namespace App\Controllers;

use App\Models\equipmentModel;
use App\Models\joModel;
use CodeIgniter\Controller;
use Config\Database;
use DateTime;

class Equipments extends Controller
{
    protected $equipmentModel;
    protected $joModel;
    protected $helpers = ['form', 'url', 'date'];

    public function __construct()
    {
        $this->equipmentModel = new equipmentModel();
        $this->joModel = new joModel();
    }

    
    public function index()
    {
        $data['title'] = 'Equipments List';
       

        // Load Equipment Model
        $model = new equipmentModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['equipments'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['equipments'] as $key => $value) {
        
            if ($value['renewable'] && !empty($value['renewal_schedule'])){
                $renewalMonth = $value['renewal_schedule'];                // Example
                $renewalDone  = 0;                   // If your field is boolean (0 = not done)
                $renewalDoneDate = $value['actual_renewal_date'];             // If your field stores a date instead

                $notif=false;
               
                // Today
                $today = new DateTime();
                $currentYear  = (int)$today->format('Y');
                $currentMonth = (int)$today->format('m');             

                
                if ($renewalDoneDate) {
                    $done = new DateTime($renewalDoneDate);
                    if ($done->format("Y") == $today->format("Y")) {
                        $data['equipments'][$key]['renewal_status'] =0;
                        
                    
                    }
                }else{
                    // echo "Renewal is overdue.";
                    // echo "<br />";
                    $notif=true;
                    $data['equipments'][$key]['renewal_status'] =1;
                }

                // 2. Compute next renewal date
                //------------------------------------------------------------
                if ((int)$renewalMonth < $currentMonth) {
                    // Already passed → next year
                    $renewYear = $currentYear + 1;
                } else {
                    $renewYear = $currentYear;
                }

                $renewalDate = new DateTime("$renewYear-$renewalMonth-01");

                // 3. Calculate difference in days
                //------------------------------------------------------------
                $diff = $today->diff($renewalDate);
                $days = $diff->days * ($diff->invert ? -1 : 1);

                // 4. Trigger notification if within 60 days
                //------------------------------------------------------------
                if ($days <= 60 && $days >= 0) {

                    
                    $notif=true;

                    $data['equipments'][$key]['renewal_status'] = 1;
                
                } 
                
                
                if (!$notif){
                    
                    $data['equipments'][$key]['renewal_status'] = 0;
                }
            }else{
                $data['equipments'][$key]['renewal_status'] = 0;
            }

        }
        
        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Equipment';
        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;

        // Return the view with the data
        return view('equipments/index', $data);
    }

    public function history($id)
    { 
        $data['title'] = 'Equipment History';
        
        // Load Equipment Model
        $model = new joModel();

        
        $start = $this->request->getPost('start');
        $end = $this->request->getPost('end');
        // disp($data['equipment']['jo']);

        // Paginate results, passing search term as filter
        $data['equipment']['jo'] = $model->history($id,$start,$end)->paginate(10);
        $data['equipment']['info'] = $this->equipmentModel->find($id);

        $data['pager'] = $model->pager;
        $data['id'] = $id;

        $data['page_name'] = 'Equipment'; 

        
        
        return view('equipments/history', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Equipment';
        $data['page_name'] = 'Equipment';
        return view('equipments/create', $data);
    }

    public function store()
    {
        $this->equipmentModel->save([
            'code' => $this->request->getPost('code'),          
            'name' => $this->request->getPost('name'),
            'plate_no' => $this->request->getPost('plate_no'),
            'status' => $this->request->getPost('status'),
            'renewable' => $this->request->getPost('renewable')?true:false, 
            'renewal_schedule' => $this->request->getPost('renewal_schedule'),
            'actual_renewal_date' => $this->request->getPost('actual_renewal_date'),
            'created_by'                => (int) session()->get('user_id'),   
        ]);

        return redirect()->to(base_url('/equipments'))->with('success', 'Equipment added successfully');
    }    

    public function edit($id)
    {
        $data['title'] = 'Edit equipment';
        $data['equipment'] = $this->equipmentModel->find($id);
        $data['page_name'] = 'Equipment';
        
        return view('equipments/edit', $data);
    }

    public function update($id)
    {
        $this->equipmentModel->update($id, [
            'code' => $this->request->getPost('code'),          
            'name' => $this->request->getPost('name'),
            'plate_no' => $this->request->getPost('plate_no'),
            'status' => $this->request->getPost('status'),
            'renewable' => $this->request->getPost('renewable')?true:false, 
            'renewal_schedule' => $this->request->getPost('renewal_schedule'),
            'actual_renewal_date' => $this->request->getPost('actual_renewal_date'),
            'created_by'                => (int) session()->get('user_id'),  
        ]);

        return redirect()->to(base_url('/equipments'))->with('success', 'Equipment updated successfully');
    }

    public function delete($id)
    {
        $this->equipmentModel->delete($id);
        return redirect()->to(base_url('/equipments'))->with('success', 'Equipment deleted successfully');
    }  
    
    public function search()
    {
        return redirect()->to(base_url('/equipments?search=' . $this->request->getVar('search')));
    }

    
    public function getEquipments()
    {
        $search = $this->request->getVar('search');

        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $equipmentModel = new equipmentModel();

        $builder = $equipmentModel
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->like('code', $search);
        }

        $data = $builder
            ->orderBy('code', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }

}
