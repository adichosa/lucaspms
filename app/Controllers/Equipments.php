<?php

namespace App\Controllers;

use App\Models\equipmentModel;
use App\Models\joModel;
use CodeIgniter\Controller;
use Config\Database;
use DateTime;

class Equipments extends Controller
{
    use TenantContextTrait;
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
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Equipment List';
       

        // Load Equipment Model
        $model = new equipmentModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['equipments'] = $model->search($searchTerm, $tenantId)->paginate(10);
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
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $equipment = $this->equipmentModel->where('tenant_id', $tenantId)->find($id);
        if (!$equipment) return redirect()->to(base_url('/equipments'))->with('error', 'Equipment not found.');
        $data['title'] = 'Equipment History';
        
        // Load Equipment Model
        $model = new joModel();

        
        $start = trim((string) $this->request->getGet('start'));
        $end = trim((string) $this->request->getGet('end'));
        $search = trim((string) $this->request->getGet('search'));
        $status = (string) $this->request->getGet('status');

        // Ignore malformed dates from manually edited query strings.
        $isValidDate = static function (string $value): bool {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) return false;
            [$year, $month, $day] = array_map('intval', explode('-', $value));
            return checkdate($month, $day, $year);
        };
        if (!$isValidDate($start)) $start = '';
        if (!$isValidDate($end)) $end = '';
        if (!in_array($status, ['all', 'active', 'cancelled'], true)) $status = 'all';

        // Paginate results, passing search term as filter
        $data['equipment']['jo'] = $model->history($id, $start ?: null, $end ?: null, $tenantId, $search, $status)->paginate(10);
        $data['equipment']['info'] = $equipment;

        $data['pager'] = $model->pager;
        $data['id'] = $id;
        $data['filters'] = compact('start', 'end', 'search', 'status');

        $data['page_name'] = 'Equipment'; 

        
        
        return view('equipments/history', $data);
    }

    public function fuel($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();

        $equipment = $this->equipmentModel
            ->where('tenant_id', $tenantId)
            ->find((int) $id);

        if (!$equipment) {
            return redirect()->to(base_url('/equipments'))->with('error', 'Equipment not found.');
        }

        $db = Database::connect();
        $transactions = $db->table('po_detail pd')
            ->select([
                'pd.id AS po_detail_id',
                'pd.qty AS ordered_qty',
                'pd.qty_delivered',
                'pd.price',
                'pd.amount',
                'po.id AS po_id',
                'po.po_no',
                'po.date AS po_date',
                'po.cancelled AS po_cancelled',
                'suppliers.name AS supplier_name',
                'rs.id AS rs_id',
                'rs.rs_no',
                'rs.date_requested',
                'categories.name AS category_name',
                'items.name AS item_name',
                'items.description AS item_description',
                'rir.id AS rir_id',
                'rir.date_received',
                'rir.dr_no',
                'rir.cancelled AS rir_cancelled',
                'rpd.qty AS received_qty',
                'rpd.stockcard_detail_id',
            ])
            ->join('po', 'po.id = pd.po_id AND po.tenant_id = pd.tenant_id')
            ->join('po_rs', 'po_rs.po_id = po.id AND po_rs.tenant_id = pd.tenant_id')
            ->join('rs', 'rs.id = pd.rs_id AND rs.id = po_rs.rs_id AND rs.tenant_id = pd.tenant_id')
            ->join('items', 'items.id = pd.item_id AND items.tenant_id = pd.tenant_id')
            ->join('categories', 'categories.id = items.category_id AND categories.tenant_id = pd.tenant_id')
            ->join('suppliers', 'suppliers.id = po.supplier_id AND suppliers.tenant_id = pd.tenant_id', 'left')
            ->join('rir_po_detail rpd', 'rpd.po_detail_id = pd.id AND rpd.tenant_id = pd.tenant_id', 'left')
            ->join('rir_detail rd', 'rd.id = rpd.rir_detail_id AND rd.tenant_id = pd.tenant_id', 'left')
            ->join('rir', 'rir.id = rd.rir_id AND rir.tenant_id = pd.tenant_id', 'left')
            ->where('pd.tenant_id', $tenantId)
            ->where('rs.tenant_id', $tenantId)
            ->where('po.tenant_id', $tenantId)
            ->where('rs.equipment_id', (int) $id)
            ->where('pd.is_removed', 0)
            ->where("LOWER(TRIM(categories.name)) = 'fuel'", null, false)
            ->orderBy('po.date', 'DESC')
            ->orderBy('po.po_no', 'DESC')
            ->orderBy('rir.date_received', 'DESC')
            ->get()
            ->getResultArray();

        $fuelTotals = [
            'received_qty' => 0.0,
            'awaiting_qty' => 0.0,
            'amount' => 0.0,
        ];
        $countedPoDetails = [];

        foreach ($transactions as $transaction) {
            if (empty($transaction['po_cancelled'])) {
                if (!empty($transaction['rir_id']) && empty($transaction['rir_cancelled'])) {
                    $fuelTotals['received_qty'] += (float) ($transaction['received_qty'] ?? 0);
                    $fuelTotals['amount'] += (float) ($transaction['price'] ?? 0)
                        * (float) ($transaction['received_qty'] ?? 0);
                }

                $poDetailId = (int) $transaction['po_detail_id'];
                if (!isset($countedPoDetails[$poDetailId])) {
                    $countedPoDetails[$poDetailId] = true;
                    $orderedQty = (float) ($transaction['ordered_qty'] ?? 0);
                    $deliveredQty = (float) ($transaction['qty_delivered'] ?? 0);
                    $fuelTotals['awaiting_qty'] += max(0, $orderedQty - $deliveredQty);
                }
            }
        }

        return view('equipments/fuel', [
            'title' => 'Fuel Transactions',
            'page_name' => 'Equipment',
            'equipment' => $equipment,
            'transactions' => $transactions,
            'fuelTotals' => $fuelTotals,
        ]);
    }

    public function create()
    {
        $data['title'] = 'Add Equipment';
        $data['page_name'] = 'Equipment';
        return view('equipments/create', $data);
    }

    public function store()
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $this->equipmentModel->save([
            'code' => $this->request->getPost('code'),          
            'name' => $this->request->getPost('name'),
            'plate_no' => $this->request->getPost('plate_no'),
            'status' => $this->request->getPost('status'),
            'renewable' => $this->request->getPost('renewable')?true:false, 
            'renewal_schedule' => $this->request->getPost('renewal_schedule'),
            'actual_renewal_date' => $this->request->getPost('actual_renewal_date'),
            'created_by'                => (int) session()->get('user_id'),
            'tenant_id' => $tenantId,
        ]);

        return redirect()->to(base_url('/equipments'))->with('success', 'Equipment added successfully');
    }    

    public function edit($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        $data['title'] = 'Edit equipment';
        $data['equipment'] = $this->equipmentModel->where('tenant_id', $tenantId)->find($id);
        if (!$data['equipment']) return redirect()->to(base_url('/equipments'))->with('error', 'Equipment not found.');
        $data['page_name'] = 'Equipment';
        
        return view('equipments/edit', $data);
    }

    public function update($id)
    {
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->equipmentModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/equipments'))->with('error', 'Equipment not found.');
        $this->equipmentModel->where('tenant_id', $tenantId)->update($id, [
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
        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) return $this->invalidTenantResponse();
        if (!$this->equipmentModel->where('tenant_id', $tenantId)->find($id)) return redirect()->to(base_url('/equipments'))->with('error', 'Equipment not found.');
        $this->equipmentModel->where('tenant_id', $tenantId)->delete($id);
        return redirect()->to(base_url('/equipments'))->with('success', 'Equipment deleted successfully');
    }  
    
    public function search()
    {
        return redirect()->to(base_url('/equipments?search=' . $this->request->getVar('search')));
    }

    
    public function getEquipments()
    {
        $search = $this->request->getVar('search');
        $tenantId = $this->currentTenantId();

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $equipmentModel = new equipmentModel();

        $data = $equipmentModel->search($search ?? '', $tenantId)
            ->orderBy('code', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }

}
