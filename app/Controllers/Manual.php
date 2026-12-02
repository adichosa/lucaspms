<?php
namespace App\Controllers;
use App\Models\projectModel;
use App\Models\clientModel;
use App\Models\itemModel;
use App\Models\UserModel;
use App\Models\projectmaterialModel;
use App\Models\stockcardModel;
use App\Models\stockcarddetailModel;
use App\Models\manualModel;
use App\Models\manualdetailModel;
use CodeIgniter\Controller;
use Config\Database;

class Manual extends Controller
{   
    protected $projectModel;   
    protected $clientModel;   
    protected $itemModel;   
    protected $userModel;   
    protected $projectmaterialModel;
    protected $stockcardModel;
    protected $stockcarddetailModel;
    protected $manualModel;  
    protected $manualdetailModel; 
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->projectModel = new projectModel();
        $this->clientModel = new clientModel();        
        $this->itemModel = new itemModel();        
        $this->userModel = new UserModel();       
        $this->projectmaterialModel = new projectmaterialModel();
        $this->stockcardModel = new stockcardModel();
        $this->stockcarddetailModel = new stockcarddetailModel();
        $this->manualModel = new manualModel();
        $this->manualdetailModel = new manualdetailModel();
    }

    public function index()
    {
        $data['title'] = 'Manual Entry List';       

        // Load Manual Model
        $model = new ManualModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['manual'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['manual'] as $key => $value) {
            $data['manual'][$key]['project'] = $this->projectModel->find($value['project_id']);
            
        }
        
        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'Adjustment';

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        
        // Return the view with the data
        return view('manual/index', $data);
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
        $manual_id = $this->request->getGet('manual_id');  
        $manual_detail = $this->manualdetailModel->search('manual_id',$manual_id);  
        
        foreach ($manual_detail as $key => $value) {
            $manual_detail[$key]['item'] = $this->itemModel->find($value['item_id']);
            
        }
       
        return $this->response->setJSON( $manual_detail );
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
        $data['title'] = 'Add Manual Entry';
        $data['page_name'] = 'Adjustment';
        $data['projects'] = $this->projectModel->findAll();       

        return view('manual/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        // $rs_no = $this->getValueByName($data, 'rs_no');

        // $exists = $this->rsModel->where(['rs_no'=> $rs_no])->countAllResults() > 0;

        // if ($exists) {     
            
            // return $this->response->setJSON(['status' => 'error','msg'=>'Document no. and revision no. is already in used! Please select a unique one.']);
        // } else {


            $project_id = $this->getValueByName($data, 'project');
            $reference = $this->getValueByName($data, 'reference');
            $date = $this->getValueByName($data, 'date');
            $this->manualModel->save([
                    
                'date'                      => $date,  
                'project_id'                => $project_id,
                'reference'                 => $reference,
                'dr_no'                     => $this->getValueByName($data, 'dr_no'),                
                'invoice_no'                => $this->getValueByName($data, 'invoice_no'),
                'po_no'                     => $this->getValueByName($data, 'po_no'),
                'or_no'                     => $this->getValueByName($data, 'or_no'),
                
            ]);

            $manual_id = $this->manualModel->getInsertID();     
            $materials = $this->getValueByName($data, 'materials');
            $this->storeMaterials($project_id, $manual_id, $date, $reference, $materials );

            return $this->response->setJSON(['status' => 'success']);
        // }
    }    

    public function storeMaterials($project_id, $manual_id, $date, $reference, $rows, $update=false)
    {        
        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)){
            foreach ($rows as $row) {


                //Make entry to the Stock Card
                $stockcard = $this->stockcardModel->where(['project_id'=>$project_id,'item_id'=>$row->item_id])->findAll();
                if (!empty($stockcard)){    
                    if (!$update){                
                        $res = $this->stockcarddetailModel->save([
                            'stock_card_id' => $stockcard[0]['id'],
                            'movement_type' => ($row->qty > 0)?"IN":"OUT",
                            'ref_no'        => $row->ref_no,
                            'quantity'      => $row->qty,
                            'unit_price'    => $row->unit_price,
                            'supplier_id'   => $row->supplier_id,                        
                            'reference'     => $reference,
                            'remarks'       => $row->remarks,
                            'date'          => $date
                        ]);
                        $stockcard_detail_id = $this->stockcarddetailModel->getInsertID();

                    }else{
                        //get stockcard_detail_id by rirdetail.stockcard_detail_id fields
                        $stockcard_detail_id = $this->manualdetailModel->find($row->id)['stockcard_detail_id'];

                        $res = $this->stockcarddetailModel->update($stockcard_detail_id,[
                            'stock_card_id' => $stockcard[0]['id'],
                            'movement_type' => ($row->qty > 0)?"IN":"OUT",
                            'ref_no'        => $row->ref_no,
                            'quantity'      => $row->qty,
                            'unit_price'    => $row->unit_price,
                            'supplier_id'   => $row->supplier_id,                        
                            'reference'     => $reference,
                            'remarks'       => $row->remarks,
                            'date'          => $date
                        ]);
                    }                 
                }

                $data = [
                    'manual_id'     => $manual_id,
                    'item_id'       => $row->item_id,
                    'supplier_id'   => @$row->supplier_id,
                    'qty'           => $row->qty,                    
                    'remarks'       => $row->remarks,
                    'unit_price'    => $row->unit_price,
                    'ref_no'        => $row->ref_no,
                    'stockcard_detail_id'   => $stockcard_detail_id
                ];

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
                }

                
            }

            if (!empty($toInsert)) $this->manualdetailModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->manualdetailModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function edit($id)
    {
        $data['title']                          = 'Edit Manual Entry';
        $data['manual']                         = $this->manualModel->find($id);       

        $data['manual']['project']              =  $this->projectModel->find( @$data['manual']['project_id']);     
        // $data['manual']['requested_by']         =  $this->userModel->find( @$data['rs']['requested_by']);  
        // $data['manual']['prepared_by']          =  $this->userModel->find( @$data['rs']['prepared_by']);  
        // $data['manual']['approved_by']          =  $this->userModel->find( @$data['rs']['approved_by']); 

        // $data['manual']['gasstation']           =  $this->gasstationModel->find( @$data['rs']['gas_station_id']); 
        // $data['manual']['equipment']            =  $this->equipmentModel->find( @$data['rs']['equipment_id']); 
        // $data['manual']['equipment_operator']   =  $this->equipmentoperatorModel->find( @$data['rs']['equipment_operator_id']); 

        $data['page_name']                  = 'Adjustment';
        
        return view('manual/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
        
        $project_id = $this->getValueByName($data, 'project');
        $reference = $this->getValueByName($data, 'reference');
        $date = $this->getValueByName($data, 'date');

        $res = $this->manualModel->update($id, [
            
            'date'                      => $this->getValueByName($data, 'date'),  
            'project_id'                => $this->getValueByName($data, 'project'),
            'reference'                 => $this->getValueByName($data, 'reference'),
            'dr_no'                     => $this->getValueByName($data, 'dr_no'),
            'invoice_no'                => $this->getValueByName($data, 'invoice_no'),
            'po_no'                     => $this->getValueByName($data, 'po_no'),
            'or_no'                     => $this->getValueByName($data, 'or_no')
        ]);

        if ($res){            
            $materials = $this->getValueByName($data, 'materials');
            // $this->storeMaterials( $id, $this->getValueByName($data, 'materials') );
            $this->storeMaterials($project_id, $id, $date, $reference, $materials, true );
        }
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $this->manualModel->delete($id);

        //Remove from stockcard_detail table first before deletion
        $manualdetail = $this->manualdetailModel->where(['manual_id'=>$id])->findAll();
        foreach ($manualdetail as $key => $md) {
            $this->stockcarddetailModel->where(['id'=>$md['stockcard_detail_id']])->delete();
        }

        $this->manualdetailModel->where('manual_id',$id)->delete();

        return redirect()->to(base_url('/manual'))->with('success', 'Manual entry deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/manual?search=' . $this->request->getVar('search')));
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
            $this->manualdetailModel->whereIn('id', $ids)->delete();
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
