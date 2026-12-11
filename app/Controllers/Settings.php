<?php
namespace App\Controllers;
use App\Models\SettingsModel;
use CodeIgniter\Controller;
use Config\Database;

class Settings extends Controller
{
    use TenantContextTrait;
    protected $settingsModel;  
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
        
    }

    public function index()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Settings';       

        // Load Misc Cost Model
        $model = new Settings();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $settings = $this->settingsModel->getTenantSettings($tenantId);

        $forms=[];
        foreach ($settings as $key => $value) {
            switch($value['form_name']){
                case 'JO':
                    $forms['jo']= $value;
                    break;
                case 'RS':
                    $forms['rs']= $value;
                    break;
                case 'PO':
                    $forms['po']= $value;
                    break;
                case 'RIR':
                    $forms['rir']= $value;
                    break;
                case 'WRS':
                    $forms['wrs']= $value;
                    break;
                case 'Stock Cards':
                    $forms['stock-cards']= $value;
                    break;
            }
        }
        $data['settings'] = $settings;
        $data['forms'] = $forms;
        
        $data['page_name'] = 'Settings';

        // dd($data);
        
        // Return the view with the data
        return view('settings/index', $data);
    }

    

    public function fetch()
    {
        $misccost_id = $this->request->getGet('misccost_id');  
        $misccost_detail = $this->misccostdetailModel->where(['misc_cost_id'=>$misccost_id])->findAll();         
        
       
        return $this->response->setJSON($misccost_detail );
    }    
    
    public function saveForms()
    {  
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Invalid tenant context.'
            ]);
        }

        $form = $this->request->getPost('form');
        $rev_no = $this->request->getPost('rev_no');
        $doc_no = $this->request->getPost('doc_no');
        $eff_date = $this->request->getPost('eff_date');
        
        if (!is_array($form) || !is_array($rev_no) || !is_array($doc_no) || !is_array($eff_date)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Invalid forms settings data.'
            ]);
        }


        $validation = \Config\Services::validation();

        $rules = [
            
            'rev_no.*' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Revision number is required.'
                ]
            ],
            'doc_no.*' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Document number is required.'
                ]
            ],
            'eff_date.*' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Effectivity date is required.'
                ]
            ]
        ];

        if (! $this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $allowedForms = ['JO', 'RS', 'PO', 'RIR', 'WRS', 'Stock Cards'];
        $db = Database::connect();
        $db->transBegin();
        foreach ($form as $i => $f) {
            if (!in_array($f, $allowedForms, true)
                || !array_key_exists($i, $rev_no)
                || !array_key_exists($i, $doc_no)
                || !array_key_exists($i, $eff_date)) {
                $db->transRollback();
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => false,
                    'message' => 'Invalid forms settings data.'
                ]);
            }

            $data = [
                'form_name'      => $f,
                'rev_no'    => $rev_no[$i],
                'doc_no'    => $doc_no[$i],
                'eff_date'  => $eff_date[$i],
                'tenant_id' => $tenantId,
            ];

            $existing = $this->settingsModel
                ->where('tenant_id', $tenantId)
                ->where('form_name', $f)
                ->first();

            if ($existing) {

                // Update
                $this->settingsModel->update($existing['id'], $data);

            } else {

                // Insert
                $this->settingsModel->insert($data);

            }
        }

        if (!$db->transStatus()) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Unable to update forms settings.'
            ]);
        }
        $db->transCommit();

        
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Forms document information updated successfully.'
        ]);

        
       
    }    

    

    
 
    
    public function search()
    {
        return redirect()->to(base_url('/settings'));
    }

  

    
}
