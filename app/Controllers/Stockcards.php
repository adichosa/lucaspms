<?php
namespace App\Controllers;
use App\Models\rirModel;
use App\Models\rirdetailModel;
use App\Models\WrsModel;
use App\Models\SupplierModel;
use App\Models\stockcardModel;
use App\Models\stockcarddetailModel;
use App\Models\projectModel;
use App\Models\clientModel;
use App\Models\contractorModel;
use App\Models\itemModel;
use App\Models\UnitModel;
use App\Models\categoryModel;
use App\Models\UserModel;
use App\Models\gasstationModel;
use App\Models\equipmentModel;
use App\Models\equipmentoperatorModel;
use App\Models\projectmaterialModel;
use CodeIgniter\Controller;
use Config\Database; 

class Stockcards extends Controller
{   
    protected $rirModel;
    protected $rirdetailModel;
    // protected $poModel;
    protected $supplierModel;
    protected $stockcardModel; 
    protected $stockcarddetailModel;
    protected $projectModel;   
    protected $clientModel;
    protected $contractorModel;
    protected $itemModel;
    protected $unitModel;
    protected $categoryModel;
    protected $userModel;
    protected $gasstationModel;
    protected $equipmentModel;
    protected $equipmentoperatorModel;
    protected $projectmaterialModel;
    protected $wrsModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->rirModel = new rirModel();
        $this->rirdetailModel = new rirdetailModel();
        // $this->poModel = new poModel();
        $this->supplierModel = new supplierModel();
        $this->stockcardModel = new stockcardModel();
        $this->stockcarddetailModel = new stockcarddetailModel();
        $this->projectModel = new projectModel();
        $this->clientModel = new clientModel();
        $this->contractorModel = new contractorModel();
        $this->itemModel = new itemModel();
        $this->unitModel = new UnitModel();
        $this->categoryModel = new categoryModel();
        $this->userModel = new UserModel();
        $this->gasstationModel = new gasstationModel();
        $this->equipmentModel = new equipmentModel();
        $this->equipmentoperatorModel = new equipmentoperatorModel();
        $this->projectmaterialModel = new projectmaterialModel();
        $this->wrsModel = new WrsModel();
    }

    public function index()
    {
        $data['title'] = 'Stock Cards';       

        // Load stock-card Model
        $model = new StockcardModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';
        $project = $this->request->getGet('project_id') ?? '';

        // Paginate results, passing search term as filter
        $data['stockcards'] = $model->search($searchTerm,$project)->paginate(10);
        foreach ($data['stockcards'] as $key => $value) {
            $data['stockcards'][$key]['project'] = $this->projectModel->find($value['project_id']);
            $data['stockcards'][$key]['item'] = $this->itemModel->find($value['item_id']);
            // $data['stockcards'][$key]['details'] = $this->stockcarddetailModel
            //     ->where(['stock_card_id'=>$value['id']])
            //     ->findAll();

            $data['stockcards'][$key]['on-hand-qty'] = @$this->stockcarddetailModel->getStockTotals($value['id'])[0]['total_quantity'];

            // if (empty($data['stockcards'][$key]['on-hand-qty'])){
            //     unset($data['stockcards'][$key]);
            // }
        }

        // dd($data);
        
        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'Stock Card';
        $data['search'] = $searchTerm;
        $data['project'] = $project;
        
        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        
        // Return the view with the data
        return view('stock-cards/index', $data);
    }

    public function generate($projects=[],$items=[])
    {


        $data=generate();
        return $this->response->setJSON($data);
        exit;

        if (empty($projects)) $projects = $this->projectModel->findAll();
        if (empty($items)) $items = $this->itemModel->findAll();

        foreach ($projects as $key => $project) {
            log_message('debug', 'Project: '.$project['code']);

            foreach ($items as $key2 => $item) {
                $sc = $this->stockcardModel->where(['project_id'=>$project['id'],'item_id'=>$item['id']])->findAll();

                if (empty($sc)){    //insert
                    log_message('debug', 'Project: '.$project['code'] . "Item: ". $item['description']);

                    $this->stockcardModel->save([
                        "project_id"    => $project['id'],
                        "item_id"       => $item['id'],
                        "document_no"   => "F-007-02",
                        "revision_no"   => "00",
                        "effectivity_date"  => "2024/09/05",
                        "page_no"   => ""

                    ]);
                }else{  //update
                    //do something
                }
            }
            
        }

        $data=$this->stockcardModel->findAll();
        foreach ($data as $key => $value) {
            $data[$key]['project'] = $this->projectModel->find($value['project_id']);
            $data[$key]['item'] = $this->itemModel->find($value['item_id']);
        }
        return $this->response->setJSON($data);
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
        $stockcard_id = $this->request->getGet('stockcard_id');        
        $stockcard = $this->stockcardModel->find($stockcard_id);
        $stockcard_detail = $this->stockcarddetailModel->search('stock_card_id',$stockcard_id);    
        
        foreach ($stockcard_detail as $key => $value) {
            //just tidying-up
            $supplier = (!empty($value['supplier_id'])) ?
                @$this->supplierModel->find($value['supplier_id'])['name'] :
                '';
            $stockcard_detail[$key]['supplier']['name'] = $supplier;

            $issued_to = (!empty($value['issued_to'])) ?
                @$this->userModel->find($value['issued_to'])['fullname'] :
                '';
            $stockcard_detail[$key]['issued_to'] = $issued_to;
            if (in_array($value['reference'],['RIR','BI','ADJ']) && $value['quantity']>0){
                $stockcard_detail[$key]['balance_onhand'] = $value['quantity']-((int) $value['qty_withdrawn']);
            }else{
                $stockcard_detail[$key]['balance_onhand'] = '';
            }

            $rirdetail = $this->rirdetailModel->where(['stockcard_detail_id'=>$value['id']])->findAll();    //get rirdetail by stockcard_detail_id
            $rir = $this->rirModel->find(@$rirdetail[0]['rir_id']);    //get rir by rirdetail.rir_id
            $stockcard_detail[$key]['rir_no'] = (empty(@$rir['control_no'])?'':@$rir['control_no']);
        }
       
        return $this->response->setJSON( $stockcard_detail ); 
    }

    public function sanitize(){
        $sc_details = $this->stockcarddetailModel
            ->where(['reference'=>'WRS'])
            ->findAll();
        
        foreach ($sc_details as $key => $value) {
            
            $wrs_id = $value['ref_no'];
            echo "WRS ID: {$wrs_id}";

            $wrs = $this->wrsModel
                ->where(['id'=>$wrs_id])
                ->findAll();
            
            echo " - ". count($wrs) . "<br />";
        }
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
        $data['title'] = 'Add RS';
        $data['page_name'] = 'RS';
        $data['clients'] = $this->rsModel->findAll();       

        return view('rs/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        $rs_no = $this->getValueByName($data, 'rs_no');
        // $revision_no = $this->getValueByName($data, 'revision_no');

        $exists = $this->rsModel->where(['rs_no'=> $rs_no])->countAllResults() > 0;

        if ($exists) {     
            
            return $this->response->setJSON(['status' => 'error','msg'=>'Document no. and revision no. is already in used! Please select a unique one.']);
        } else {
          
            $this->rsModel->save([
                'document_no'               => $this->getValueByName($data, 'document_no'),  
                'revision_no'               => $this->getValueByName($data, 'revision_no'),  
                'rs_no'                     => $this->getValueByName($data, 'rs_no'),            
                'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
                'date_requested'            => $this->getValueByName($data, 'date_requested'),
                'date_needed'               => $this->getValueByName($data, 'date_needed'),
                'project_id'                => (int) $this->getValueByName($data, 'project'),                
                'category_ids'              => $this->getValueByName($data, 'category_ids'),
                'purpose'                   => $this->getValueByName($data, 'purpose'),
                'requested_by'              => (int) $this->getValueByName($data, 'requested_by'),
                'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
                'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
                'created_by'                => (int) session()->get('user_id'),
                'gas_station_id'            => (int) $this->getValueByName($data, 'gas_station'),
                'equipment_id'              => (int) $this->getValueByName($data, 'truck_no'),
                'equipment_operator_id'     => (int) $this->getValueByName($data, 'equipment_operator'),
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
                    'qty'           => $row->qty,
                    'unit_id'       => $row->unit_id,
                    'category_id'   => $row->category_id,
                    'remarks'       => $row->remarks,
                    'price'         => $row->price,
                    'amount'        => $row->amount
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

    public function edit($id)
    {
        $data['title']                      = 'Edit Stock Card';
        $data['stockcard']                  = $this->stockcardModel->find($id);     
        
        $data['stockcard']['project'] = $this->projectModel->find($data['stockcard']['project_id']);
        $data['stockcard']['item'] = $this->itemModel->find($data['stockcard']['item_id']);
        
        $data['stockcard']['item']['unit'] = $this->unitModel->find( $data['stockcard']['item']['unit_id']);


        // dd($data);
        $data['page_name']                  = 'Stock Card';
        
        return view('stock-cards/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
       
        $res = $this->stockcardModel->update($id, [
            'document_no'               => $this->getValueByName($data, 'document_no'),  
            'revision_no'               => $this->getValueByName($data, 'revision_no'),     
            'page_no'                   => $this->getValueByName($data, 'page_no'),       
            'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
            'reorder_point'             => $this->getValueByName($data, 'reorder_point'),
            // 'item_id'                   => $this->getValueByName($data, 'item'),
            // 'project_id'                => $this->getValueByName($data, 'project'),
            'dr_no'                     => $this->getValueByName($data, 'dr_no'),
            'invoice_no'                => $this->getValueByName($data, 'invoice_no'),
            'po_no'                     => $this->getValueByName($data, 'po_no'),
            'or_no'                     => $this->getValueByName($data, 'or_no'),          
        ]);
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $this->rsModel->delete($id);
        $this->rsdetailModel->where('rs_id',$id)->delete();

        return redirect()->to(base_url('/rs'))->with('success', 'Request slip deleted successfully');
    }   

    public function delete_selected()
    {        
        // $ids = $this->request->getJSON(true);

        // if (!empty($ids)) {
        //     $this->wrsdetailModel->whereIn('id', $ids)->delete();
        //     return $this->response->setJSON(['status' => 'success']);
        // }

        // return $this->response->setJSON(['status' => 'no_selection']);

        $ids = $this->request->getPost('ids');

        if (empty($ids) || !is_array($ids)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'No records selected.'
            ]);
        }

        // Make sure IDs are integers
        $ids = array_map('intval', $ids);

        $model = new \App\Models\StockCardDetailModel();

        $model->whereIn('id', $ids)->delete();

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => count($ids) . ' record(s) deleted successfully.'
        ]);
    }   

    
    public function search()
    {
        return redirect()->to(base_url('/stock-cards?search=' . $this->request->getVar('search') . '&project_id=' . $this->request->getVar('project')));
    }

    public function fetchItems()
    {
        $model = new ItemModel();
        $data = $model->select('id, name as text')->orderBy('name', 'ASC')->findAll(); // for Select2 format
        return $this->response->setJSON(['results' => $data]);
    }

    // public function delete_selected()
    // {        
    //     $ids = $this->request->getJSON(true);

    //     if (!empty($ids)) {
    //         $this->rsdetailModel->whereIn('id', $ids)->delete();
    //         return $this->response->setJSON(['status' => 'success']);
    //     }

    //     return $this->response->setJSON(['status' => 'no_selection']);
    // }

    // public function getRS()
    // {
    //     $search = $this->request->getVar('search');
    //     $rsModel = new rsModel();

    //     if ($search) {
    //         $data = $rsModel           
    //         ->like('rs_no', $search)
    //         ->findAll();
    //     } else {
    //         $data = $rsModel         
    //         ->orderBy('rs_no', 'ASC')
    //         ->findAll();
    //     }

    //     // Return JSON
    //     return $this->response->setJSON($data);
    // }

    
}
