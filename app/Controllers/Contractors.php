<?php

namespace App\Controllers;
use App\Models\projectModel;
use App\Models\projectmaterialModel;
use App\Models\LaborPakyawanModel;
use App\Models\contractorModel;
use App\Models\WrsModel;
use App\Models\WrsdetailModel;
use App\Models\stockcardModel;
use App\Models\stockcarddetailModel;
use App\Models\MiscCostModel;
use App\Models\MiscCostDetailModel;
use CodeIgniter\Controller;
use Config\Database; 

class Contractors extends Controller
{
    use TenantContextTrait;
    protected $contractorModel;
    protected $projectModel;
    protected $laborpakyawanModel;
    protected $projectmaterialModel;
    protected $wrsModel;
    protected $stockcardModel;
    protected $stockcarddetailModel;
    protected $wrsdetailModel;
    protected $misccostModel;
    protected $misccostdetailModel;
    protected $helpers = ['form', 'url','text'];

    public function __construct()
    {
        $this->contractorModel = new contractorModel();
        $this->projectModel = new projectModel();
        $this->wrsModel = new WrsModel();
        $this->wrsdetailModel = new WrsdetailModel();
        $this->projectmaterialModel = new projectmaterialModel();
        $this->laborpakyawanModel = new LaborPakyawanModel();
        $this->stockcardModel = new stockcardModel();
        $this->stockcarddetailModel = new stockcarddetailModel();
        $this->misccostModel = new MiscCostModel();
        $this->misccostdetailModel = new MiscCostDetailModel();
    }

    public function index()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Contractors List';
       

        // Load Contractor Model
        $model = new contractorModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['contractors'] = $model->search($searchTerm, $tenantId)->paginate(10);

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Contractor';
        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;

        // Return the view with the data
        return view('contractors/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Contractor';
        $data['page_name'] = 'Contractor';
        return view('contractors/create', $data);
    }

    public function create_modal()
    {
        $data['title'] = 'Add Contractor';
        $data['page_name'] = 'Contractor';
        return view('contractors/create-modal', $data);
    }

    public function store()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $this->contractorModel->save([
            'name' => $this->request->getPost('name'),          
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'contact_person' => $this->request->getPost('contact_person'),
            'tenant_id' => $tenantId,
        ]);

        return redirect()->to(base_url('/contractors'))->with('success', 'Contractor added successfully');
    }    

    public function store_modal()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid tenant context.']);
        $this->contractorModel->save([
            'name' => $this->request->getPost('name'),          
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'tenant_id' => $tenantId,
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Client saved successfully!'
        ]);

        // return redirect()->to('/clients')->with('success', 'Client added successfully');
    }  

    public function edit($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Edit Contractor';
        $data['contractor'] = $this->contractorModel->where('tenant_id', $tenantId)->find($id);
        if (!$data['contractor']) return redirect()->to(base_url('/contractors'))->with('error', 'Contractor not found.');
        $data['page_name'] = 'Contractor';

        $data['projects'] = $this->projectModel
            ->where(['contractor_id'=>$id, 'tenant_id'=>$tenantId])
            ->findAll();

        foreach ($data['projects'] as $key => $value) 
        {           

            $project_materials = $this->projectmaterialModel->where(['project_id'=>$value['id'], 'tenant_id'=>$tenantId])->findAll();
            
            $est_proj_mat = 0;
            foreach ($project_materials as $key2 => $value2) {
                $est_proj_mat += @$value2['qty']*@$value2['unit_price'];
            }
            $data['projects'][$key]['est_proj_mat']=$est_proj_mat;

            $labor =  $this->laborpakyawanModel->where(['project_id'=>$value['id'], 'tenant_id'=>$tenantId])
                ->orderBy('date','DESC') 
                ->findAll();

               
            $labor_paid=0;    
            foreach ($labor as $key5 => $value5) {
                $labor_paid += $value5['grand_total'];           
            }

            $data['projects'][$key]['labor_paid']=$labor_paid;

            $mat_spent=0;
            $wrs = $this->wrsModel->where(['origin_project_id'=>$value['id'], 'tenant_id'=>$tenantId])->findAll();
            
            foreach ($wrs as $key4 => $value4) {              

                $wrs_detail = $this->wrsdetailModel->where(['wrs_id'=>$value4['id'], 'tenant_id'=>$tenantId])->findAll();
                foreach ($wrs_detail as $key3 => $value3) {
                    // $data['project']['cost']['materials'][$i]['item'] = $this->itemModel->find($value3['item_id']);
                    // $data['project']['cost']['materials'][$i]['qty'] = $value3['qty_released'];

                    $stockcard = $this->stockcardModel->where(['project_id'=>$value['id'], 'item_id'=>$value3['item_id'], 'tenant_id'=>$tenantId])->findAll();
                    
                    //get all received item under this project to find exact price
                    $stockcard_detail = $this->stockcarddetailModel
                        ->where(['stock_card_id'=>@$stockcard[0]['id'],'reference'=>'RIR', 'tenant_id'=>$tenantId])
                        ->findAll();

                        // disp($stockcard_detail);

                    $mat_spent+= (@$value3['qty_released']*@$stockcard_detail[0]['unit_price']);


                   

                
                }

                
            }


            //Fetch miscellaneous cost
            $misc_cost_total=0;
            $misc_cost = $this->misccostModel->where(['project_id'=>$value['id'], 'tenant_id'=>$tenantId])->findAll();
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
        
        
        return view('contractors/edit', $data);
    }

    public function update($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->contractorModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/contractors'))->with('error', 'Contractor not found.');
        $this->contractorModel->where('tenant_id', $tenantId)->update($id, [
            'name' => $this->request->getPost('name'),           
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'contact_person' => $this->request->getPost('contact_person')
        ]);

        return redirect()->to(base_url('/contractors'))->with('success', 'Contractor updated successfully');
    }

    public function delete($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->contractorModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/contractors'))->with('error', 'Contractor not found.');
        $this->contractorModel->where('tenant_id', $tenantId)->delete($id);
        return redirect()->to(base_url('/contractors'))->with('success', 'Contractor deleted successfully');
    }
    
    public function populate()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $db = Database::connect();

        for ($i = 0; $i < 100; $i++) {
            $sql = "INSERT INTO contractors (name, contact_person, email, phone, address, created_at, tenant_id) SELECT
            CONCAT('Contractor ', FLOOR(RAND() * 1000)) AS name, 
            CONCAT('Contact ', FLOOR(RAND() * 100)) AS contact_person,            
            CONCAT('contact', FLOOR(RAND() * 1000), '@example.com') AS email,
            CONCAT('+1 (', FLOOR(RAND() * 10) + 100, ') ', FLOOR(RAND() * 10000000)) AS phone,
            CONCAT('Address ', FLOOR(RAND() * 100), ' Street, City, Country') AS address,
            NOW() AS created_at, {$tenantId} AS tenant_id FROM     (SELECT 1 FROM dual LIMIT 100) AS t;";

            $db->query($sql);

            // Check if the insert was successful
            if ($db->affectedRows() > 0) {
                echo 'Contractor added successfully. <br />';
            } else {
                echo 'Failed to add contractor.<br />';
            }
        }
    }

    public function search()
    {
        return redirect()->to(base_url('/contractors?search=' . $this->request->getVar('search')));
    }

    // public function getContractors()
    // {
    //     $search = $this->request->getVar('search');
    //     $contractorModel = new contractorModel();

    //     if ($search) {
    //         $data = $contractorModel->like('name', $search)->orderBy('name', 'ASC')->findAll();
    //     } else {
    //         $data = $contractorModel->orderBy('name', 'ASC')->findAll();
    //     }

    //     // Return JSON
    //     return $this->response->setJSON($data);
    // }


    public function getContractors()
    {
        $search = $this->request->getVar('search');

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON([
                    'error' => 'Please select a tenant first.'
                ]);
        }

        $contractorModel = new \App\Models\ContractorModel();

        $builder = $contractorModel
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->like('name', $search);
        }

        $data = $builder
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }

}
