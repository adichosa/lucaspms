<?php
namespace App\Controllers;
use App\Models\projectModel;
use App\Models\MiscCostModel;
use App\Models\MiscCostDetailModel;
use App\Models\itemModel;
use App\Models\rsModel;
use CodeIgniter\Controller;
use Config\Database;

class MiscCost extends Controller
{   
    use TenantContextTrait;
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
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Miscellaneous Cost Entry List';       

        // Load Misc Cost Model
        $model = new MiscCostModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['misc_cost'] = $model->search($searchTerm, $tenantId)->paginate(10);
        foreach ($data['misc_cost'] as $key => $value) {
            
            $data['misc_cost'][$key]['project'] = $this->projectModel
                ->where('tenant_id', $tenantId)
                ->find($value['project_id']);
         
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
        if (is_object($array) && property_exists($array, $name)) return $array->{$name};
        if (is_array($array) && array_key_exists($name, $array)) return $array[$name];
        foreach ($array as $item) {
            if (is_object($item) && ($item->name ?? null) === $name) {
                return $item->value;
            }
            if (is_array($item) && ($item['name'] ?? null) === $name) return $item['value'] ?? null;
        }
        return null; // return null if not found
    }

    public function fetch()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON([]);
        $misccost_id = $this->request->getGet('misccost_id');  
        if (!$this->misccostModel->where('tenant_id', $tenantId)->find($misccost_id)) {
            return $this->response->setStatusCode(404)->setJSON([]);
        }
        $misccost_detail = $this->misccostdetailModel
            ->where(['misc_cost_id' => $misccost_id, 'tenant_id' => $tenantId])
            ->findAll();
        
       
        return $this->response->setJSON($misccost_detail );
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
        $data['title'] = 'Add Miscellaneous Cost Entry';
        $data['page_name'] = 'Misc Cost';
        $data['projects'] = $this->projectModel->where('tenant_id', $tenantId)->findAll();

        return view('misc-cost/create', $data);
    }    
    
    public function store()
    {  
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid tenant context.']);
        $data = $this->request->getJSON();
        if (!is_array($data) && !is_object($data)) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid miscellaneous cost data.']);

        $projectId = (int) $this->getValueByName($data, 'project');
        if (!$this->projectModel->where('tenant_id', $tenantId)->find($projectId)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid project.']);
        }

        $date = $this->getValueByName($data, 'date');
        $db = Database::connect();
        $db->transBegin();
        $saved = $this->misccostModel->save([
            'date' => $date,
            'project_id' => $projectId,
            'invoice_no' => $this->getValueByName($data, 'invoice_no'),
            'grand_total' => $this->getValueByName($data, 'grand_total'),
            'created_by' => (int) session()->get('user_id'),
            'tenant_id' => $tenantId,
        ]);

        $id = (int) $this->misccostModel->getInsertID();
        $error = (!$saved || $id <= 0)
            ? 'Unable to save miscellaneous cost entry.'
            : $this->storeParticulars($projectId, $id, $date, $this->getValueByName($data, 'particulars'));

        if ($error !== null || !$db->transStatus()) {
            $db->transRollback();
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => $error ?? 'Unable to save miscellaneous cost entry.']);
        }

        $db->transCommit();
        return $this->response->setJSON(['status' => 'success']);
       
    }    

    public function storeParticulars($project_id, $misccost_id, $date, $rows, bool $updating = false)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return 'Invalid tenant context.';
        if (!$this->misccostModel->where('tenant_id', $tenantId)->find($misccost_id)) return 'Miscellaneous cost entry not found.';
        if (!$this->projectModel->where('tenant_id', $tenantId)->find($project_id)) return 'Invalid project.';

        foreach ($rows ?? [] as $row) {
            $particular = trim((string) ($row->particular ?? ''));
            if ($particular === '') continue;

            $line = [
                'misc_cost_id' => $misccost_id,
                'particular' => $particular,
                'amount' => $row->amount ?? 0,
                'remarks' => $row->remarks ?? null,
                'tenant_id' => $tenantId,
            ];
            $lineId = (int) ($row->id ?? 0);

            if ($updating && $lineId > 0) {
                $existing = $this->misccostdetailModel
                    ->where(['misc_cost_id' => $misccost_id, 'tenant_id' => $tenantId])
                    ->find($lineId);
                if (!$existing) return 'Miscellaneous cost detail not found.';
                $saved = $this->misccostdetailModel
                    ->where(['misc_cost_id' => $misccost_id, 'tenant_id' => $tenantId])
                    ->update($lineId, $line);
            } else {
                $saved = $this->misccostdetailModel->insert($line);
            }

            if (!$saved) return 'Unable to save miscellaneous cost detail.';
        }

        return null;
    }

    public function edit($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title']                          = 'Edit Miscellaneous Cost Entry';
        $data['misc_cost'] = $this->misccostModel->where('tenant_id', $tenantId)->find($id);
        if (!$data['misc_cost']) return redirect()->to(base_url('/misc-cost'))->with('error', 'Miscellaneous cost entry not found.');

        $data['misc_cost']['project'] = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->find($data['misc_cost']['project_id']);
       
        $data['page_name']                  = 'Misc Cost';
        
        return view('misc-cost/edit', $data);
    }

    public function update($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid tenant context.']);
        if (!$this->misccostModel->where('tenant_id', $tenantId)->find($id)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Miscellaneous cost entry not found.']);
        }
        $data = $this->request->getJSON();
        if (!is_array($data) && !is_object($data)) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid miscellaneous cost data.']);

        $projectId = (int) $this->getValueByName($data, 'project');
        if (!$this->projectModel->where('tenant_id', $tenantId)->find($projectId)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid project.']);
        }
        $date = $this->getValueByName($data, 'date');

        $db = Database::connect();
        $db->transBegin();
        $saved = $this->misccostModel->where('tenant_id', $tenantId)->update($id, [
            'date' => $date,
            'project_id' => $projectId,
            'invoice_no' => $this->getValueByName($data, 'invoice_no'),
            'grand_total' => $this->getValueByName($data, 'grand_total'),
            'modified_by' => (int) session()->get('user_id'),
        ]);
        $error = $saved
            ? $this->storeParticulars($projectId, $id, $date, $this->getValueByName($data, 'particulars'), true)
            : 'Unable to update miscellaneous cost entry.';

        if ($error !== null || !$db->transStatus()) {
            $db->transRollback();
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => $error ?? 'Unable to update miscellaneous cost entry.']);
        }

        $db->transCommit();
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->misccostModel->where('tenant_id', $tenantId)->find($id)) {
            return redirect()->to(base_url('/misc-cost'))->with('error', 'Miscellaneous cost entry not found.');
        }

        $db = Database::connect();
        $db->transBegin();
        $this->misccostdetailModel->where(['misc_cost_id' => $id, 'tenant_id' => $tenantId])->delete();
        $this->misccostModel->where('tenant_id', $tenantId)->delete($id);
        if (!$db->transStatus()) {
            $db->transRollback();
            return redirect()->to(base_url('/misc-cost'))->with('error', 'Unable to delete miscellaneous cost entry.');
        }
        $db->transCommit();

        return redirect()->to(base_url('misc-cost/'))->with('success', 'Miscellaneous Cost entry deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/misc-cost?search=' . $this->request->getVar('search')));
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
            $this->misccostdetailModel->where('tenant_id', $tenantId)->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    public function getMiscCost()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setJSON([]);
        $search = $this->request->getVar('search');
        $data = $this->misccostModel
            ->search($search ?? '', $tenantId)
            ->orderBy('misc_cost.date', 'DESC')
            ->findAll();

        return $this->response->setJSON($data);
    }

}
