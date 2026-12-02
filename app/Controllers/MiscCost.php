<?php
namespace App\Controllers;
use App\Models\projectModel;
use App\Models\MiscCostModel;
use App\Models\MiscCostDetailModel;
use CodeIgniter\Controller;
use Config\Database;

class MiscCost extends Controller
{   
    protected $projectModel;   
    protected $misccostModel;   
    protected $misccostdetailModel;  
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->projectModel = new projectModel();
        $this->misccostModel = new MiscCostModel();
        $this->misccostdetailModel = new MiscCostDetailModel();
    }

    public function index()
    {
        $data['title'] = 'Miscellaneous Cost Entry List';       

        // Load Misc Cost Model
        $model = new MiscCostModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['misc_cost'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['misc_cost'] as $key => $value) {
            
            $data['misc_cost'][$key]['project'] = $this->projectModel->find($value['project_id']);
         
        }
        
        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'Misc Cost';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        
        // Return the view with the data
        return view('misc-cost/index', $data);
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
        $misccost_id = $this->request->getGet('misccost_id');  
        $misccost_detail = $this->misccostdetailModel->where(['misc_cost_id'=>$misccost_id])->findAll();         
        
       
        return $this->response->setJSON($misccost_detail );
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
        $data['title'] = 'Add Miscellaneous Cost Entry';
        $data['page_name'] = 'Misc Cost';
        $data['projects'] = $this->projectModel->findAll();       

        return view('misc-cost/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 

        $project_id = $this->getValueByName($data, 'project');
        // $reference = $this->getValueByName($data, 'reference');
        $date = $this->getValueByName($data, 'date');
        $this->misccostModel->save([
            'date'                      => $date,  
            'project_id'                => $project_id,                                
            'invoice_no'                => $this->getValueByName($data, 'invoice_no'),
            'grand_total'               => $this->getValueByName($data, 'grand_total'), 
            'created_by'                => (int) session()->get('user_id')
            
        ]);

        $misccost_id = $this->misccostModel->getInsertID();     
        $particulars = $this->getValueByName($data, 'particulars');
        $this->storeParticulars($project_id, $misccost_id, $date,$particulars );

        return $this->response->setJSON(['status' => 'success']);
       
    }    

    public function storeParticulars($project_id, $misccost_id, $date, $rows)
    {        
        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)){
            foreach ($rows as $row) {

                $data = [
                    'misc_cost_id'     => $misccost_id,
                    'particular'       => $row->particular,                    
                    'amount'           => $row->amount,                    
                    'remarks'           => $row->remarks
                ];

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
                }

                
            }

            if (!empty($toInsert)) $this->misccostdetailModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->misccostdetailModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function edit($id)
    {
        $data['title']                          = 'Edit Miscellaneous Cost Entry';
        $data['misc_cost']                         = $this->misccostModel->find($id);       

        $data['misc_cost']['project']              =  $this->projectModel->find( @$data['misc_cost']['project_id']);     
       
        $data['page_name']                  = 'Misc Cost';
        
        return view('misc-cost/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
        
        $project_id = $this->getValueByName($data, 'project');
        $reference = $this->getValueByName($data, 'reference');
        $date = $this->getValueByName($data, 'date');

        $res = $this->misccostModel->update($id, [
            'date'                      => $date,  
            'project_id'                => $project_id,                                
            'invoice_no'                => $this->getValueByName($data, 'invoice_no'),
            'grand_total'               => $this->getValueByName($data, 'grand_total'), 
            'modified_by'                => (int) session()->get('user_id'),
            
        ]);
      
        $particulars = $this->getValueByName($data, 'particulars');
        $this->storeParticulars($project_id, $id, $date,$particulars );
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $this->misccostModel->delete($id);        
        $this->misccostdetailModel->where('misc_cost_id',$id)->delete();

        return redirect()->to(base_url('misc-cost/'))->with('success', 'Miscellaneous Cost entry deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/misc-cost?search=' . $this->request->getVar('search')));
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
            $this->misccostdetailModel->whereIn('id', $ids)->delete();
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
