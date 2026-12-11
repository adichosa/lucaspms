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
    use TenantContextTrait;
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
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Labor Entry List';       

        // Load Manual Model
        $model = new LaborPakyawanModel();

        // Default search term is empty
        $project_ = $this->request->getGet('project') ?? '';
        // $searchTerm = $this->request->getGet('search') ?? '';

        $data['labor_pakyawan'] = $model->search($project_, $tenantId)->paginate(10);
        foreach ($data['labor_pakyawan'] as $key => $value) {
            $data['labor_pakyawan'][$key]['project'] = $this->projectModel
                ->where('tenant_id', $tenantId)
                ->find($value['project_id']);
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

    public function create()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Add Labor Entry';
        $data['page_name'] = 'Labor';
        $data['projects'] = $this->projectModel->where('tenant_id', $tenantId)->findAll();

        return view('labor/create', $data);
    }    
    
    public function store()
    {  
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid tenant context.']);
        $data = $this->request->getJSON();
        if (!is_array($data) && !is_object($data)) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid labor data.']);

        $projectId = (int) $this->getValueByName($data, 'project');
        if (!$this->projectModel->where('tenant_id', $tenantId)->find($projectId)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid project.']);
        }
        $leaderId = (int) $this->getValueByName($data, 'pakyawan_leader');
        if ($leaderId > 0 && !$this->userModel->where('tenant_id', $tenantId)->find($leaderId)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid labor leader.']);
        }

        $db = Database::connect();
        $db->transBegin();
        $saved = $this->laborpakyawanModel->save([
            'date' => $this->getValueByName($data, 'date'),
            'project_id' => $projectId,
            'pakyawan_leader_id' => $leaderId ?: null,
            'payroll_from' => $this->getValueByName($data, 'from'),
            'payroll_to' => $this->getValueByName($data, 'to'),
            'retention' => $this->getValueByName($data, 'retention'),
            'ca' => $this->getValueByName($data, 'ca'),
            'grand_total' => $this->getValueByName($data, 'grand_total'),
            'created_by' => (int) session()->get('user_id'),
            'tenant_id' => $tenantId,
        ]);

        $id = (int) $this->laborpakyawanModel->getInsertID();
        $error = (!$saved || $id <= 0) ? 'Unable to save labor entry.' : null;
        if ($error === null) $error = $this->storeAccomplishments($id, $this->getValueByName($data, 'accomplishments'));
        if ($error === null) $error = $this->storeDailyAllowance($id, $this->getValueByName($data, 'daily_allowance'));
        if ($error !== null || !$db->transStatus()) {
            $db->transRollback();
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => $error ?? 'Unable to save labor entry.']);
        }
        $db->transCommit();
        return $this->response->setJSON(['status' => 'success']);
        
    }    

    public function storeAccomplishments($id, $rows, bool $updating = false)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return 'Invalid tenant context.';
        if (!$this->laborpakyawanModel->where('tenant_id', $tenantId)->find($id)) return 'Labor entry not found.';

        foreach ($rows ?? [] as $row) {
            $activity = trim((string) ($row->activity ?? ''));
            $qty = trim((string) ($row->qty ?? ''));
            $rate = trim((string) ($row->rate ?? ''));
            if ($activity === '' && $qty === '' && $rate === '') continue;

            $unitId = (int) ($row->unit_id ?? 0);
            if ($unitId <= 0 || !$this->unitModel->where('tenant_id', $tenantId)->find($unitId)) {
                return 'Invalid accomplishment unit.';
            }

            $line = [
                'labor_pakyawan_id' => $id,
                'activity' => $activity,
                'qty' => $qty,
                'rate' => $rate,
                'unit_id' => $unitId,
                'tenant_id' => $tenantId,
            ];
            $lineId = (int) ($row->id ?? 0);

            if ($updating && $lineId > 0) {
                $existing = $this->laborpakyawanaccomplishmentModel
                    ->where(['labor_pakyawan_id' => $id, 'tenant_id' => $tenantId])
                    ->find($lineId);
                if (!$existing) return 'Labor accomplishment not found.';
                $saved = $this->laborpakyawanaccomplishmentModel
                    ->where(['labor_pakyawan_id' => $id, 'tenant_id' => $tenantId])
                    ->update($lineId, $line);
            } else {
                $saved = $this->laborpakyawanaccomplishmentModel->insert($line);
            }
            if (!$saved) return 'Unable to save labor accomplishment.';
        }

        return null;
    }

    public function storeDailyAllowance($id, $rows, bool $updating = false)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return 'Invalid tenant context.';
        if (!$this->laborpakyawanModel->where('tenant_id', $tenantId)->find($id)) return 'Labor entry not found.';

        foreach ($rows ?? [] as $row) {
            $values = [
                trim((string) ($row->worker ?? '')),
                trim((string) ($row->no_of_days ?? '')),
                trim((string) ($row->rate2 ?? '')),
                trim((string) ($row->ot_hours ?? '')),
                trim((string) ($row->ot_rate ?? '')),
                trim((string) ($row->ca2 ?? '')),
                trim((string) ($row->late ?? '')),
            ];
            if (count(array_filter($values, static fn ($value) => $value !== '')) === 0) continue;

            $line = [
                'labor_pakyawan_id' => $id,
                'pakyaw' => $row->worker ?? '',
                'no_of_days' => $row->no_of_days ?? 0,
                'rate' => $row->rate2 ?? 0,
                'ot_hours' => $row->ot_hours ?? 0,
                'ot_rate' => $row->ot_rate ?? 0,
                'ca' => $row->ca2 ?? 0,
                'late' => $row->late ?? 0,
                'tenant_id' => $tenantId,
            ];
            $lineId = (int) ($row->id ?? 0);

            if ($updating && $lineId > 0) {
                $existing = $this->laborpakyawandailyallowanceModel
                    ->where(['labor_pakyawan_id' => $id, 'tenant_id' => $tenantId])
                    ->find($lineId);
                if (!$existing) return 'Daily allowance row not found.';
                $saved = $this->laborpakyawandailyallowanceModel
                    ->where(['labor_pakyawan_id' => $id, 'tenant_id' => $tenantId])
                    ->update($lineId, $line);
            } else {
                $saved = $this->laborpakyawandailyallowanceModel->insert($line);
            }
            if (!$saved) return 'Unable to save daily allowance.';
        }

        return null;
    }

    public function fetchAccomplishment()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON([]);
        $id = (int) $this->request->getGet('id');
        if (!$this->laborpakyawanModel->where('tenant_id', $tenantId)->find($id)) {
            return $this->response->setStatusCode(404)->setJSON([]);
        }
        $labor_pakyawan_accomplishment = $this->laborpakyawanaccomplishmentModel
            ->where(['labor_pakyawan_id' => $id, 'tenant_id' => $tenantId])
            ->findAll();    
      
        foreach ($labor_pakyawan_accomplishment as $key => $value) {
            
            $labor_pakyawan_accomplishment[$key]['unit'] = $this->unitModel
                ->where('tenant_id', $tenantId)
                ->find($value['unit_id']);
        }   
       
        return $this->response->setJSON( $labor_pakyawan_accomplishment );
    }

     public function fetchDailyAllowance()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON([]);
        $id = (int) $this->request->getGet('id');
        if (!$this->laborpakyawanModel->where('tenant_id', $tenantId)->find($id)) {
            return $this->response->setStatusCode(404)->setJSON([]);
        }
        $labor_pakyawan_dailyallowance = $this->laborpakyawandailyallowanceModel
            ->where(['labor_pakyawan_id' => $id, 'tenant_id' => $tenantId])
            ->findAll();    
       
        return $this->response->setJSON( $labor_pakyawan_dailyallowance );
    }

    
    public function edit($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title']                                   = 'Edit Labor Entry';
        $data['labor_pakyawan'] = $this->laborpakyawanModel
            ->where('tenant_id', $tenantId)
            ->find($id);
        if (!$data['labor_pakyawan']) return redirect()->to(base_url('/labor'))->with('error', 'Labor entry not found.');

        $data['labor_pakyawan']['project'] = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->find($data['labor_pakyawan']['project_id']);
        $data['labor_pakyawan']['pakyawan_leader'] = $this->userModel
            ->where('tenant_id', $tenantId)
            ->find($data['labor_pakyawan']['pakyawan_leader_id']);
        // $data['labor_pakyawan']['foreman']               =  $this->userModel->find( @$data['labor_pakyawan']['foreman_id']);  
        // $data['labor_pakyawan']['approved_by']           =  $this->userModel->find( @$data['labor_pakyawan']['approved_by']); 
        $data['page_name']                               = 'Labor';
        
        return view('labor/edit', $data);
    }

    public function update($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid tenant context.']);
        if (!$this->laborpakyawanModel->where('tenant_id', $tenantId)->find($id)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Labor entry not found.']);
        }
        $data = $this->request->getJSON();
        if (!is_array($data) && !is_object($data)) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid labor data.']);

        $projectId = (int) $this->getValueByName($data, 'project');
        if (!$this->projectModel->where('tenant_id', $tenantId)->find($projectId)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid project.']);
        }
        $leaderId = (int) $this->getValueByName($data, 'pakyawan_leader');
        if ($leaderId > 0 && !$this->userModel->where('tenant_id', $tenantId)->find($leaderId)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid labor leader.']);
        }

        $db = Database::connect();
        $db->transBegin();
        $saved = $this->laborpakyawanModel->where('tenant_id', $tenantId)->update($id, [
            'date' => $this->getValueByName($data, 'date'),
            'project_id' => $projectId,
            'pakyawan_leader_id' => $leaderId ?: null,
            'payroll_from' => $this->getValueByName($data, 'from'),
            'payroll_to' => $this->getValueByName($data, 'to'),
            'retention' => $this->getValueByName($data, 'retention'),
            'ca' => $this->getValueByName($data, 'ca'),
            'grand_total' => $this->getValueByName($data, 'grand_total'),
            'modified_by' => (int) session()->get('user_id'),
        ]);

        $error = $saved ? null : 'Unable to update labor entry.';
        if ($error === null) $error = $this->storeAccomplishments($id, $this->getValueByName($data, 'accomplishments'), true);
        if ($error === null) $error = $this->storeDailyAllowance($id, $this->getValueByName($data, 'daily_allowance'), true);
        if ($error !== null || !$db->transStatus()) {
            $db->transRollback();
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => $error ?? 'Unable to update labor entry.']);
        }

        $db->transCommit();
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->laborpakyawanModel->where('tenant_id', $tenantId)->find($id)) {
            return redirect()->to(base_url('/labor'))->with('error', 'Labor entry not found.');
        }

        $db = Database::connect();
        $db->transBegin();
        $this->laborpakyawanaccomplishmentModel
            ->where(['labor_pakyawan_id' => $id, 'tenant_id' => $tenantId])->delete();
        $this->laborpakyawandailyallowanceModel
            ->where(['labor_pakyawan_id' => $id, 'tenant_id' => $tenantId])->delete();
        $this->laborpakyawanModel->where('tenant_id', $tenantId)->delete($id);
        if (!$db->transStatus()) {
            $db->transRollback();
            return redirect()->to(base_url('/labor'))->with('error', 'Unable to delete labor entry.');
        }
        $db->transCommit();
        
        return redirect()->to(base_url('/labor'))->with('success', 'Labor entry deleted successfully');
    }   
    
    

    public function delete_selected()
    {        
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid tenant context.']);
        $ids = $this->request->getJSON(true);

        if (!empty($ids)) {
            $ids = array_values(array_filter(array_map('intval', $ids), static fn ($id) => $id > 0));
            if (!$ids) return $this->response->setJSON(['status' => 'no_selection']);
            $this->laborpakyawanaccomplishmentModel->where('tenant_id', $tenantId)->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    public function delete_selected2()
    {        
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid tenant context.']);
        $ids = $this->request->getJSON(true);

        if (!empty($ids)) {
            $ids = array_values(array_filter(array_map('intval', $ids), static fn ($id) => $id > 0));
            if (!$ids) return $this->response->setJSON(['status' => 'no_selection']);
            $this->laborpakyawandailyallowanceModel->where('tenant_id', $tenantId)->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

   
}
