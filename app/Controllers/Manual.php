<?php
namespace App\Controllers;
use App\Models\projectModel;
use App\Models\clientModel;
use App\Models\itemModel;
use App\Models\SupplierModel;
use App\Models\UserModel;
use App\Models\projectmaterialModel;
use App\Models\stockcardModel;
use App\Models\stockcarddetailModel;
use App\Models\manualModel;
use App\Models\manualdetailModel;
use App\Models\rsModel;
use CodeIgniter\Controller;
use Config\Database;

class Manual extends Controller
{   
    use TenantContextTrait;
    protected $projectModel;   
    protected $clientModel;   
    protected $itemModel;   
    protected $supplierModel;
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
        $this->supplierModel = new SupplierModel();
        $this->userModel = new UserModel();       
        $this->projectmaterialModel = new projectmaterialModel();
        $this->stockcardModel = new stockcardModel();
        $this->stockcarddetailModel = new stockcarddetailModel();
        $this->manualModel = new manualModel();
        $this->manualdetailModel = new manualdetailModel();
    }

    public function index()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Manual Entry List';       

        // Load Manual Model
        $model = new ManualModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['manual'] = $model->search($searchTerm, $tenantId)->paginate(10);
        foreach ($data['manual'] as $key => $value) {
            $data['manual'][$key]['project'] = $this->projectModel
                ->where('tenant_id', $tenantId)
                ->find($value['project_id']);
            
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
        if (is_object($array) && property_exists($array, $name)) {
            return $array->{$name};
        }
        if (is_array($array) && array_key_exists($name, $array)) {
            return $array[$name];
        }

        foreach ($array as $item) {
            if (is_object($item) && ($item->name ?? null) === $name) {
                return $item->value;
            }
            if (is_array($item) && ($item['name'] ?? null) === $name) {
                return $item['value'] ?? null;
            }
        }
        return null; // return null if not found
    }

    public function fetch()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON([]);
        $manual_id = $this->request->getGet('manual_id');  
        if (!$this->manualModel->where('tenant_id', $tenantId)->find($manual_id)) {
            return $this->response->setStatusCode(404)->setJSON([]);
        }
        $manual_detail = $this->manualdetailModel->search('manual_id', $manual_id, $tenantId);
        
        foreach ($manual_detail as $key => $value) {
            $manual_detail[$key]['item'] = $this->itemModel
                ->where('tenant_id', $tenantId)
                ->find($value['item_id']);
            
        }
       
        return $this->response->setJSON( $manual_detail );
    }

    public function fetchProject()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(null);
        $rs_id = $this->request->getGet('rs_id');        
        $rs = (new rsModel())->where('tenant_id', $tenantId)->find($rs_id);
        if (!$rs) return $this->response->setStatusCode(404)->setJSON(null);
        $project = $this->projectModel->where('tenant_id', $tenantId)->find($rs['project_id']);

        return $this->response->setJSON( $project );
    }
  

    public function create()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Add Manual Entry';
        $data['page_name'] = 'Adjustment';
        $data['projects'] = $this->projectModel->where('tenant_id', $tenantId)->findAll();

        return view('manual/create', $data);
    }    
    
    public function store()
    {  
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid tenant context.']);

        $data = $this->request->getJSON();
        if (!is_array($data) && !is_object($data)) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid adjustment data.']);

        $projectId = (int) $this->getValueByName($data, 'project');
        $project = $this->projectModel->where('tenant_id', $tenantId)->find($projectId);
        if (!$project) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid project.']);

        $date = $this->getValueByName($data, 'date');
        $reference = $this->getValueByName($data, 'reference');
        $db = Database::connect();
        $db->transBegin();

        $saved = $this->manualModel->save([
            'date' => $date,
            'project_id' => $projectId,
            'reference' => $reference,
            'dr_no' => $this->getValueByName($data, 'dr_no'),
            'invoice_no' => $this->getValueByName($data, 'invoice_no'),
            'po_no' => $this->getValueByName($data, 'po_no'),
            'or_no' => $this->getValueByName($data, 'or_no'),
            'tenant_id' => $tenantId,
            'created_by' => (int) session()->get('user_id'),
        ]);

        $manualId = $this->manualModel->getInsertID();
        $materialError = $saved
            ? $this->storeMaterials($projectId, $manualId, $date, $reference, $this->getValueByName($data, 'materials'))
            : 'Unable to save adjustment.';

        if ($materialError !== null || !$db->transStatus()) {
            $db->transRollback();
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'msg' => $materialError ?? 'Unable to save adjustment.'
            ]);
        }

        $db->transCommit();
        return $this->response->setJSON(['status' => 'success']);
    }    

    public function storeMaterials($project_id, $manual_id, $date, $reference, $rows, $update=false)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return 'Invalid tenant context.';
        if (!$this->manualModel->where('tenant_id', $tenantId)->find($manual_id)) return 'Adjustment not found.';
        if (!$this->projectModel->where('tenant_id', $tenantId)->find($project_id)) return 'Invalid project.';

        foreach ($rows ?? [] as $row) {
            $itemId = (int) ($row->item_id ?? 0);
            if ($itemId <= 0 || !$this->itemModel->where('tenant_id', $tenantId)->find($itemId)) {
                return 'Invalid item.';
            }
            $supplierId = (int) ($row->supplier_id ?? 0);
            if ($supplierId > 0 && !$this->supplierModel->where('tenant_id', $tenantId)->find($supplierId)) {
                return 'Invalid supplier.';
            }

            $stockcard = $this->stockcardModel
                ->where(['project_id' => $project_id, 'item_id' => $itemId, 'tenant_id' => $tenantId])
                ->first();
            if (!$stockcard) {
                $stockcardSaved = $this->stockcardModel->save([
                    'project_id' => $project_id,
                    'item_id' => $itemId,
                    'document_no' => 'F-007-02',
                    'revision_no' => '00',
                    'effectivity_date' => '2024/09/05',
                    'page_no' => '',
                    'tenant_id' => $tenantId,
                ]);
                $stockcardId = (int) $this->stockcardModel->getInsertID();
                if (!$stockcardSaved || $stockcardId <= 0) {
                    return 'Unable to initialize the stock card for this project and item.';
                }
                $stockcard = ['id' => $stockcardId];
            }

            $lineId = $row->id ?? null;
            $isExistingLine = $update && !empty($lineId) && $lineId !== '—';
            $existingLine = null;
            if ($isExistingLine) {
                $existingLine = $this->manualdetailModel
                    ->where(['manual_id' => $manual_id, 'tenant_id' => $tenantId])
                    ->find((int) $lineId);
                if (!$existingLine) return 'Adjustment detail not found.';
            }

            $movement = [
                'stock_card_id' => $stockcard['id'],
                'movement_type' => ((float) ($row->qty ?? 0) > 0) ? 'IN' : 'OUT',
                'ref_no' => $row->ref_no ?? null,
                'quantity' => $row->qty ?? 0,
                'unit_price' => $row->unit_price ?? 0,
                'supplier_id' => $row->supplier_id ?? null,
                'reference' => $reference,
                'remarks' => $row->remarks ?? null,
                'date' => $date,
                'tenant_id' => $tenantId,
            ];

            if ($isExistingLine) {
                $stockcardDetailId = (int) $existingLine['stockcard_detail_id'];
                $stockcardDetail = $this->stockcarddetailModel
                    ->where('tenant_id', $tenantId)
                    ->find($stockcardDetailId);
                if (!$stockcardDetail) return 'Adjustment stock movement not found.';
                $movementSaved = $this->stockcarddetailModel
                    ->where('tenant_id', $tenantId)
                    ->update($stockcardDetailId, $movement);
            } else {
                $movementSaved = $this->stockcarddetailModel->save($movement);
                $stockcardDetailId = $this->stockcarddetailModel->getInsertID();
            }

            if (!$movementSaved || $stockcardDetailId <= 0) return 'Unable to save stock movement.';

            $detail = [
                'manual_id' => $manual_id,
                'item_id' => $itemId,
                'supplier_id' => $row->supplier_id ?? null,
                'qty' => $row->qty ?? 0,
                'remarks' => $row->remarks ?? null,
                'unit_price' => $row->unit_price ?? 0,
                'ref_no' => $row->ref_no ?? null,
                'stockcard_detail_id' => $stockcardDetailId,
                'tenant_id' => $tenantId,
            ];

            if ($isExistingLine) {
                $detailSaved = $this->manualdetailModel
                    ->where(['manual_id' => $manual_id, 'tenant_id' => $tenantId])
                    ->update((int) $lineId, $detail);
            } else {
                $detailSaved = $this->manualdetailModel->insert($detail);
            }

            if (!$detailSaved) return 'Unable to save adjustment detail.';
        }

        return null;
    }

    public function edit($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title']                          = 'Edit Manual Entry';
        $data['manual'] = $this->manualModel->where('tenant_id', $tenantId)->find($id);
        if (!$data['manual']) return redirect()->to(base_url('/manual'))->with('error', 'Adjustment not found.');

        $data['manual']['project'] = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->find($data['manual']['project_id']);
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
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid tenant context.']);
        $data = $this->request->getJSON();
        if (!is_array($data) && !is_object($data)) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid adjustment data.']);
        if (!$this->manualModel->where('tenant_id', $tenantId)->find($id)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Adjustment not found.']);
        }
        
        $project_id = (int) $this->getValueByName($data, 'project');
        if (!$this->projectModel->where('tenant_id', $tenantId)->find($project_id)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid project.']);
        }
        $reference = $this->getValueByName($data, 'reference');
        $date = $this->getValueByName($data, 'date');

        $db = Database::connect();
        $db->transBegin();
        $res = $this->manualModel->where('tenant_id', $tenantId)->update($id, [
            'date' => $date,
            'project_id' => $project_id,
            'reference' => $reference,
            'dr_no' => $this->getValueByName($data, 'dr_no'),
            'invoice_no' => $this->getValueByName($data, 'invoice_no'),
            'po_no' => $this->getValueByName($data, 'po_no'),
            'or_no' => $this->getValueByName($data, 'or_no')
        ]);

        $materialError = $res
            ? $this->storeMaterials($project_id, $id, $date, $reference, $this->getValueByName($data, 'materials'), true)
            : 'Unable to update adjustment.';

        if ($materialError !== null || !$db->transStatus()) {
            $db->transRollback();
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'msg' => $materialError ?? 'Unable to update adjustment.'
            ]);
        }

        $db->transCommit();
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->manualModel->where('tenant_id', $tenantId)->find($id)) {
            return redirect()->to(base_url('/manual'))->with('error', 'Adjustment not found.');
        }

        $db = Database::connect();
        $db->transBegin();

        //Remove from stockcard_detail table first before deletion
        $manualdetail = $this->manualdetailModel
            ->where(['manual_id' => $id, 'tenant_id' => $tenantId])
            ->findAll();
        foreach ($manualdetail as $md) {
            $this->stockcarddetailModel
                ->where(['id' => $md['stockcard_detail_id'], 'tenant_id' => $tenantId])
                ->delete();
        }

        $this->manualdetailModel->where(['manual_id' => $id, 'tenant_id' => $tenantId])->delete();
        $this->manualModel->where('tenant_id', $tenantId)->delete($id);
        if (!$db->transStatus()) {
            $db->transRollback();
            return redirect()->to(base_url('/manual'))->with('error', 'Unable to delete adjustment.');
        }
        $db->transCommit();

        return redirect()->to(base_url('/manual'))->with('success', 'Manual entry deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/manual?search=' . $this->request->getVar('search')));
    }

    public function fetchItems()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['results' => []]);
        $model = new ItemModel();
        $data = $model->select('id, name as text')->where('tenant_id', $tenantId)->orderBy('name', 'ASC')->findAll();
        return $this->response->setJSON(['results' => $data]);
    }

    public function delete_selected()
    {        
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid tenant context.']);
        $ids = $this->request->getJSON(true);

        if (!empty($ids)) {
            $ids = array_values(array_filter(array_map('intval', $ids), static fn ($id) => $id > 0));
            if (!$ids) return $this->response->setJSON(['status' => 'no_selection']);
            $details = $this->manualdetailModel
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $ids)
                ->findAll();
            $db = Database::connect();
            $db->transBegin();
            foreach ($details as $detail) {
                $this->stockcarddetailModel
                    ->where(['id' => $detail['stockcard_detail_id'], 'tenant_id' => $tenantId])
                    ->delete();
            }
            if ($ids) {
                $this->manualdetailModel->where('tenant_id', $tenantId)->whereIn('id', $ids)->delete();
            }
            if (!$db->transStatus()) {
                $db->transRollback();
                return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'msg' => 'Unable to delete adjustment details.']);
            }
            $db->transCommit();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    public function getRS()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setJSON([]);
        $search = $this->request->getVar('search');
        $rsModel = new rsModel();

        if ($search) {
            $data = $rsModel->where('tenant_id', $tenantId)
            ->like('rs_no', $search)
            ->findAll();
        } else {
            $data = $rsModel->where('tenant_id', $tenantId)
            ->orderBy('rs_no', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
}
