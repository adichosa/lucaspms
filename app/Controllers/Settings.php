<?php
namespace App\Controllers;
use App\Models\SettingsModel;
use CodeIgniter\Controller;
use Config\Database;

class Settings extends Controller
{          
    protected $settingsModel;  
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
        
    }

    public function index()
    {
        $data['title'] = 'Settings';       

        // Load Misc Cost Model
        $model = new Settings();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $settings = $this->settingsModel->findAll();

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


        $form = $this->request->getPost('form');
        $rev_no = $this->request->getPost('rev_no');
        $doc_no = $this->request->getPost('doc_no');
        $eff_date = $this->request->getPost('eff_date');
        
        log_message('debug', json_encode($form));
        log_message('debug', json_encode($rev_no));
        log_message('debug', json_encode($doc_no));
        log_message('debug', json_encode($eff_date));

       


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

        $model = new SettingsModel();

        foreach ($form as $i => $f) {

            $data = [
                'form_name'      => $f,
                'rev_no'    => $rev_no[$i],
                'doc_no'    => $doc_no[$i],
                'eff_date'  => $eff_date[$i],
            ];

            $existing = $model->where('form_name', $f)->first();

            if ($existing) {

                // Update
                $model->update($existing['id'], $data);

            } else {

                // Insert
                $model->insert($data);

            }
        }

        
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
