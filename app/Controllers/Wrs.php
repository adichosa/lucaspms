<?php
namespace App\Controllers;
use App\Models\WrsModel;
use App\Models\WrsdetailModel;
use App\Models\stockcardModel;
use App\Models\stockcarddetailModel;
use App\Models\projectModel;
use App\Models\itemModel;
use App\Models\UnitModel;
use App\Models\rirdispenseFifoModel;
use App\Models\categoryModel;
use App\Models\UserModel;
use App\Models\projectmaterialModel;
use CodeIgniter\Controller;
use Config\Database;

class Wrs extends Controller
{   

    protected $wrsModel;
    protected $wrsdetailModel;
    protected $stockcardModel;
    protected $stockcarddetailModel;
    protected $projectModel;   
    protected $itemModel;
    protected $unitModel;
    protected $rirdispenseFifoModel;
    protected $categoryModel;
    protected $userModel;
    protected $projectmaterialModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->wrsModel = new WrsModel();
        $this->wrsdetailModel = new WrsdetailModel();    
        $this->stockcardModel = new stockcardModel();
        $this->stockcarddetailModel = new stockcarddetailModel();   
        $this->projectModel = new projectModel();
        $this->itemModel = new itemModel();
        $this->unitModel = new UnitModel();
        $this->rirdispenseFifoModel = new rirdispenseFifoModel();
        $this->categoryModel = new categoryModel();
        $this->userModel = new UserModel();
        $this->projectmaterialModel = new projectmaterialModel();
    }

  


    public function index()
    {
        $data['title'] = 'WRS List';

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->back()->with('error', 'Invalid tenant context.');
        }

        $model = new WrsModel();

        $project_ = $this->request->getGet('project') ?? '';
        $searchTerm = $this->request->getGet('search') ?? '';
        $searchTerm = ($searchTerm === '00000') ? '' : $searchTerm;

        $data['wrs'] = $model
            ->search($project_, $searchTerm, $tenantId)
            ->paginate(10);

        foreach ($data['wrs'] as $key => $value) {
            $data['wrs'][$key]['origin_project'] = $this->projectModel
                ->where('id', $value['origin_project_id'])
                ->where('tenant_id', $tenantId)
                ->first();

            $data['wrs'][$key]['destination_project'] = $this->projectModel
                ->where('id', $value['destination_project_id'])
                ->where('tenant_id', $tenantId)
                ->first();
        }

        $data['pager'] = $model->pager;
        $data['page_name'] = 'WRS';
        $data['search'] = $searchTerm;
        $data['page'] = $this->request->getGet('page') ?? 1;
        $data['project'] = $project_;

        return view('wrs/index', $data);
    }


    public function search() 
    {
        return redirect()->to(base_url('/wrs?search=' . $this->request->getVar('search') . 
            "&project=" . $this->request->getVar('project')));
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
        $wrsId = (int) $this->request->getGet('wrs_id');

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($wrsId <= 0 || $tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        // Validate WRS ownership.
        $wrs = $this->wrsModel
            ->where('id', $wrsId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$wrs) {
            return $this->response->setJSON([]);
        }

        $wrsDetail = $this->wrsdetailModel
            ->where('wrs_id', $wrsId)
            ->where('tenant_id', $tenantId)
            ->findAll();

        foreach ($wrsDetail as $key => $value) {
            $wrsDetail[$key]['item'] = $this->itemModel
                ->where('id', $value['item_id'])
                ->where('tenant_id', $tenantId)
                ->first();
        }

        return $this->response->setJSON($wrsDetail);
    }


    
    public function fetchProject()
    {
        $rsId = (int) $this->request->getGet('rs_id');

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($rsId <= 0 || $tenantId <= 0) {
            return $this->response->setJSON(null);
        }

        $rsModel = new RsModel();

        $rs = $rsModel
            ->where('id', $rsId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$rs) {
            return $this->response->setJSON(null);
        }

        $project = $this->projectModel
            ->where('id', $rs['project_id'])
            ->where('tenant_id', $tenantId)
            ->first();

        return $this->response->setJSON($project);
    }
   
    public function create()
    {
        $data['title'] = 'Add WRS';
        $data['page_name'] = 'WRS';

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/wrs'))
                ->with('error', 'Invalid tenant context.');
        }

        $data['clients'] = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->orderBy('code', 'ASC')
            ->findAll();

        $data['users'] = $this->userModel
            ->where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->orderBy('fullname', 'ASC')
            ->findAll();

        $data['closeoutMode'] = (string) $this->request->getGet('closeout') === '1';
        $data['closeoutProject'] = null;
        $data['closeoutDestination'] = null;
        if ($data['closeoutMode']) {
            $originId = (int) $this->request->getGet('origin_project_id');
            $destinationId = (int) $this->request->getGet('destination_project_id');
            $data['closeoutProject'] = $this->projectModel
                ->where('tenant_id', $tenantId)->find($originId);
            $data['closeoutDestination'] = $this->projectModel
                ->where('tenant_id', $tenantId)
                ->where('status', 'On-going')
                ->find($destinationId);
            if (!$data['closeoutProject'] || !$data['closeoutDestination'] || $originId === $destinationId) {
                return redirect()->to(base_url('projects/closeout/' . $originId))
                    ->with('error', 'Choose a valid On-going destination project for this transfer.');
            }
        }

        return view('wrs/create', $data);
    }
    
    public function store()
    {
        $db = \Config\Database::connect();

        $data = $this->request->getJSON();

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid request data.'
            ]);
        }

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid tenant context.'
            ]);
        }
       

        $wrsNo = $this->getValueByName($data, 'wrs_no');
        $originProjectId = (int) $this->getValueByName($data, 'origin_project');
        $destinationProjectId = (int) $this->getValueByName($data, 'destination_project');
        $closeoutTransfer = (int) $this->getValueByName($data, 'closeout_transfer') === 1;

        if ($closeoutTransfer) {
            $closeoutOriginId = (int) $this->getValueByName($data, 'closeout_origin_project_id');
            $originProject = $this->projectModel->where('tenant_id', $tenantId)->find($originProjectId);
            $destinationProject = $this->projectModel->where('tenant_id', $tenantId)
                ->where('status', 'On-going')->find($destinationProjectId);
            if ($closeoutOriginId <= 0 || $originProjectId !== $closeoutOriginId
                || !$originProject || !$destinationProject || $originProjectId === $destinationProjectId) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'msg' => 'Project closeout transfers require the selected source and a different On-going destination.'
                ]);
            }
        }

        $exists = $this->wrsModel
            ->where('wrs_no', $wrsNo)
            ->where('origin_project_id', $originProjectId)
            ->where('tenant_id', $tenantId)
            ->countAllResults() > 0;

        if ($exists) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'WRS no. is already in use! Please select a unique one.'
            ]);
        }

        $requestedBy = (int) $this->getValueByName($data, 'requested_by');
        $preparedBy = (int) $this->getValueByName($data, 'prepared_by');
        $approvedBy = (int) $this->getValueByName($data, 'approved_by');

        if (!$requestedBy || !$preparedBy || !$approvedBy) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Requested By, Prepared By and Approved By fields are mandatory!'
            ]);
        }

        $dateNeeded = $this->getValueByName($data, 'date_needed');

        $db->transBegin();

        try {
            $materials = $this->getValueByName($data, 'materials');
            if ($closeoutTransfer) {
                if (!is_array($materials) || !$materials) {
                    throw new \RuntimeException('Add at least one material and issue quantity for this closeout transfer.');
                }

                $plannedByItem = [];
                foreach ($materials as $row) {
                    $itemId = (int) ($row->item_id ?? 0);
                    $quantity = (float) ($row->qty_issued ?? 0);
                    if ($itemId <= 0 || $quantity <= 0) {
                        throw new \RuntimeException('Each closeout transfer line needs an item and a positive issued quantity.');
                    }
                    $plannedByItem[$itemId] = ($plannedByItem[$itemId] ?? 0) + $quantity;
                }

                foreach ($plannedByItem as $itemId => $quantity) {
                    $balance = $db->table('stock_cards')
                        ->select('COALESCE(SUM(stock_card_detail.quantity), 0) AS balance', false)
                        ->join('stock_card_detail', 'stock_card_detail.stock_card_id = stock_cards.id AND stock_card_detail.tenant_id = stock_cards.tenant_id', 'left')
                        ->where('stock_cards.tenant_id', $tenantId)
                        ->where('stock_cards.project_id', $originProjectId)
                        ->where('stock_cards.item_id', $itemId)
                        ->get()->getRowArray();
                    if (!$balance || $quantity > (float) $balance['balance'] + 0.00001) {
                        throw new \RuntimeException('Transfer quantity exceeds the project balance for item #' . $itemId . '.');
                    }
                }
            }

            $wrsData = [
                'document_no' => $this->getValueByName($data, 'document_no'),
                'revision_no' => $this->getValueByName($data, 'revision_no'),
                'wrs_no' => $wrsNo,
                'effectivity_date' => $this->getValueByName($data, 'effectivity_date'),
                'date_requested' => $this->getValueByName($data, 'date_requested'),
                'date_needed' => $dateNeeded,
                'origin_project_id' => $originProjectId,
                'destination_project_id' => (int) $this->getValueByName($data, 'destination_project'),
                'purpose' => $closeoutTransfer
                    ? 'Project closeout transfer from ' . $originProject['code']
                    : $this->getValueByName($data, 'purpose'),
                'requested_by' => $requestedBy,
                'prepared_by' => $preparedBy,
                'approved_by' => $approvedBy,
                'created_by' => (int) session()->get('user_id'),
                'tenant_id' => $tenantId
            ];

            if (!$this->wrsModel->insert($wrsData)) {
                throw new \RuntimeException('Failed to save WRS header.');
            }

            $wrsId = $this->wrsModel->getInsertID();

            $warnings = [];

            

            $result = $this->storeMaterials(
                $originProjectId,
                $wrsId,
                $dateNeeded,
                'WRS',
                $materials,
                false,
                $warnings
            );

            if ($result !== true) {
                throw new \RuntimeException('Failed to save WRS materials.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }

            $db->transCommit();

            

            return $this->response->setJSON([
                'status' => 'success',
                'msg' => 'WRS saved successfully.',
                'warnings' => $warnings,
                'closeout_url' => $closeoutTransfer ? base_url('projects/closeout/' . $originProjectId) : null,
            ]);

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'WRS store failed: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => $e->getMessage()
            ]);
        }
    }


    public function storeMaterials(
    $project_id,
    $wrs_id,
    $date,
    $reference,
    $rows,
    $update = false,
    ?array &$warnings = null)
    {
        $db = \Config\Database::connect();

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw new \RuntimeException('Invalid tenant context.');
        }

        if ($warnings === null) {
            $warnings = [];
        }

        $db->transBegin();

        try {
            // Validate WRS header.
            $wrs = $this->wrsModel
                ->where('id', $wrs_id)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$wrs) {
                throw new \RuntimeException('WRS record not found.');
            }

            $originProjectId = (int) $wrs['origin_project_id'];
            $destinationProjectId = (int) $wrs['destination_project_id'];

            // if (!$originProject || !$destinationProject) {
            //     throw new \Exception('Invalid origin or destination project.');
            // }

            // Validate both projects.
            foreach ([$originProjectId, $destinationProjectId] as $projectId) {
                $project = $this->projectModel
                    ->where('id', $projectId)
                    ->where('tenant_id', $tenantId)
                    ->first();

                if (!$project) {
                    throw new \RuntimeException('Project does not belong to the active tenant.');
                }
            }

            // For updates, remove the previous transfer before rebuilding it.
            if ($update) {
                $oldDetails = $this->wrsdetailModel
                    ->where('wrs_id', $wrs_id)
                    ->where('tenant_id', $tenantId)
                    ->findAll();

                foreach ($oldDetails as $oldDetail) {
                    $destinationMovementId = (int) ($oldDetail['destination_stockcard_detail_id'] ?? 0);

                    if ($destinationMovementId > 0) {
                        $destinationMovement = $this->stockcarddetailModel
                            ->where('id', $destinationMovementId)
                            ->where('tenant_id', $tenantId)
                            ->first();

                        if ($destinationMovement) {
                            // Do not reverse destination stock already consumed.
                            if ((float) $destinationMovement['qty_withdrawn'] > 0) {
                                throw new \RuntimeException(
                                    'Cannot edit this WRS. Destination stock has already been withdrawn.'
                                );
                            }

                            $laterAllocations = $this->rirdispenseFifoModel
                                ->where('stockcard_detail_id', $destinationMovementId)
                                ->where('tenant_id', $tenantId)
                                ->where('wrs_id !=', $wrs_id)
                                ->where('qty_released >', 0)
                                ->countAllResults();

                            if ($laterAllocations > 0) {
                                throw new \RuntimeException(
                                    'Cannot edit this WRS. Destination stock has already been transferred.'
                                );
                            }

                            $manualUsage = $db->table('manual_detail')
                                ->where('stockcard_detail_id', $destinationMovementId)
                                ->countAllResults();

                            if ($manualUsage > 0) {
                                throw new \RuntimeException(
                                    'Cannot edit this WRS. Destination stock has already been used in a manual transaction.'
                                );
                            }
                        }
                    }
                }

                // Remove FIFO allocations created by this WRS.
                $this->rirdispenseFifoModel
                    ->where('wrs_id', $wrs_id)
                    ->where('tenant_id', $tenantId)
                    ->delete();

                // Remove old stockcard movements.
                foreach ($oldDetails as $oldDetail) {
                    foreach ([
                        $oldDetail['stockcard_detail_id'],
                        $oldDetail['destination_stockcard_detail_id']
                    ] as $movementId) {
                        if (!empty($movementId)) {
                            $this->stockcarddetailModel
                                ->where('id', $movementId)
                                ->where('tenant_id', $tenantId)
                                ->delete();
                        }
                    }
                }

                // Remove old WRS details.
                $this->wrsdetailModel
                    ->where('wrs_id', $wrs_id)
                    ->where('tenant_id', $tenantId)
                    ->delete();
            }

            if (!empty($rows)) {
                foreach ($rows as $row) {
                    $itemId = (int) ($row->item_id ?? 0);
                    $qtyRequested = (float) ($row->qty_requested ?? 0);
                    $qtyIssued = (float) ($row->qty_issued ?? 0);

                    if ($itemId <= 0 || $qtyIssued <= 0 || $qtyRequested < 0) {
                        throw new \RuntimeException('Invalid WRS item or quantity.');
                    }

                    // Validate item and retrieve its standard price.
                    $item = $this->itemModel
                        ->where('id', $itemId)
                        ->where('tenant_id', $tenantId)
                        ->first();

                    if (!$item) {
                        throw new \RuntimeException('Item does not belong to the active tenant.');
                    }

                    // Find origin stockcard.
                    $originStockcard = $this->stockcardModel
                        ->where('project_id', $originProjectId)
                        ->where('item_id', $itemId)
                        ->where('tenant_id', $tenantId)
                        ->first();

                    if (!$originStockcard) {
                        throw new \RuntimeException(
                            'Origin stockcard not found for item: ' . $item['name']
                        );
                    }

                    // Allocate actual issued quantity using FIFO.
                    $fifoResult = getAvailableItemStock_2(
                        [$originStockcard],
                        $wrs_id,
                        $qtyIssued,
                        $tenantId
                    );

                    log_message('debug', 'WRS FIFO CHECK: ' . json_encode([
                        'wrs_id' => $wrs_id,
                        'tenant_id' => $tenantId,
                        'origin_project_id' => $originProjectId,
                        'item_id' => $itemId,
                        'qty_issued' => $qtyIssued,
                        'stockcard' => $originStockcard
                    ]));

                    if ($fifoResult === false) {
                        throw new \RuntimeException(
                            'Insufficient available stock for item: ' . $item['name']
                        );
                    }

                    // Preserve the FIFO source cost on the destination receipt.
                    $transferQty = 0.0;
                    $transferCost = 0.0;
                    foreach ($fifoResult as $allocation) {
                        $sourceReceipt = $this->stockcarddetailModel
                            ->where('id', (int) $allocation['stockcard_detail_id'])
                            ->where('tenant_id', $tenantId)
                            ->first();
                        if (!$sourceReceipt) {
                            continue;
                        }

                        $allocatedQty = (float) $allocation['qty_released'];
                        $transferQty += $allocatedQty;
                        $transferCost += $allocatedQty * getStockMovementUnitCost($sourceReceipt, $tenantId);
                    }

                    if (abs($transferQty - $qtyIssued) > 0.00001) {
                        throw new \RuntimeException('Could not determine the full FIFO transfer cost for item: ' . $item['name']);
                    }

                    $transferUnitPrice = $transferCost / $transferQty;

                    // Create origin OUT movement.
                    $originMovementData = [
                        'stock_card_id' => $originStockcard['id'],
                        'movement_type' => 'OUT',
                        'ref_no' => $wrs['wrs_no'],
                        'quantity' => -$qtyIssued,
                        'unit_price' => 0,
                        'supplier_id' => null,
                        'reference' => 'WRS',
                        'remarks' => $row->remarks ?? null,
                        'date' => $date,
                        'issued_to' => $wrs['approved_by'],
                        'tenant_id' => $tenantId
                    ];

                    if (!$this->stockcarddetailModel->insert($originMovementData)) {
                        throw new \RuntimeException('Failed to save origin OUT movement.');
                    }

                    $originMovementId = $this->stockcarddetailModel->getInsertID();

                    // Check projected balance against the reorder point.
                    $stockTotals = $this->stockcarddetailModel
                        ->getStockTotals($originStockcard['id'], $tenantId);

                    $currentBalance = (float) (
                        $stockTotals[0]['total_quantity'] ?? 0
                    );

                    $reorderPoint = (float) (
                        $originStockcard['reorder_point'] ?? 0
                    );

                    $projectedBalance = $currentBalance - $qtyIssued;

                    if ($reorderPoint > 0 && $projectedBalance < $reorderPoint) {
                       

                        $warningMessage = sprintf(
                            '%s: projected balance %.2f is below reorder point %.2f.',
                            $item['name'],
                            $projectedBalance,
                            $reorderPoint
                        );

                        $warnings[] = $warningMessage;

                        log_message('warning', 'STOCK REORDER POINT WARNING: ' . $warningMessage);
                    }
                    
                    $destinationMovementId = null;

                    // Only create destination IN movement when projects differ.
                    if ($originProjectId !== $destinationProjectId) {

                        // Find or create destination stockcard.
                        $destinationStockcard = $this->stockcardModel
                            ->where('project_id', $destinationProjectId)
                            ->where('item_id', $itemId)
                            ->where('tenant_id', $tenantId)
                            ->first();

                        if (!$destinationStockcard) {
                            if (!$this->stockcardModel->insert([
                                'project_id' => $destinationProjectId,
                                'item_id' => $itemId,
                                'tenant_id' => $tenantId
                            ])) {
                                throw new \RuntimeException(
                                    'Failed to create destination stockcard.'
                                );
                            }

                            $destinationStockcardId = $this->stockcardModel->getInsertID();
                        } else {
                            $destinationStockcardId = $destinationStockcard['id'];
                        }

                        // Create destination IN movement.
                        $destinationMovementData = [
                            'stock_card_id' => $destinationStockcardId,
                            'movement_type' => 'IN',
                            'ref_no' => $wrs['wrs_no'],
                            'quantity' => $qtyIssued,
                            'unit_price' => $transferUnitPrice,
                            'supplier_id' => null,
                            'reference' => 'WRS',
                            'remarks' => $row->remarks ?? null,
                            'date' => $date,
                            'issued_to' => $wrs['approved_by'],
                            'tenant_id' => $tenantId
                        ];

                        if (!$this->stockcarddetailModel->insert($destinationMovementData)) {
                            throw new \RuntimeException(
                                'Failed to save destination IN movement.'
                            );
                        }

                        $destinationMovementId = $this->stockcarddetailModel->getInsertID();
                    }


                    // Save WRS detail and both movement references.
                    if (!$this->wrsdetailModel->insert([
                        'wrs_id' => $wrs_id,
                        'item_id' => $itemId,
                        'qty_requested' => $qtyRequested,
                        'qty_released' => $qtyIssued,
                        'remarks' => $row->remarks ?? null,
                        'stockcard_detail_id' => $originMovementId,
                        'destination_stockcard_detail_id' => $destinationMovementId,
                        'tenant_id' => $tenantId
                    ])) {
                        throw new \RuntimeException('Failed to save WRS detail.');
                    }
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }

            $db->transCommit();

            return true;

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'WRS storeMaterials failed: ' . $e->getMessage());

            throw $e;
        }
    }

    public function edit($id, $page, $search = '', $project = '')
    {
        $data['title'] = 'Edit WRS Slip';

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/wrs'))
                ->with('error', 'Invalid tenant context.');
        }

        $wrs = $this->wrsModel
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$wrs) {
            return redirect()->to(base_url('/wrs'))
                ->with('error', 'WRS record not found.');
        }

        $wrs['origin_project'] = $this->projectModel
            ->where('id', $wrs['origin_project_id'])
            ->where('tenant_id', $tenantId)
            ->first();

        $wrs['destination_project'] = $this->projectModel
            ->where('id', $wrs['destination_project_id'])
            ->where('tenant_id', $tenantId)
            ->first();

        foreach (['requested_by', 'prepared_by', 'approved_by'] as $field) {
            $wrs[$field] = $this->userModel
                ->where('id', $wrs[$field])
                ->where('tenant_id', $tenantId)
                ->first();

            if ($wrs[$field]) {
                $wrs[$field]['formatted_name'] = formatEmployeeName($wrs[$field]);
            }
        }

        $data['wrs'] = $wrs;
        $data['page'] = $page;
        $data['page_name'] = 'WRS';
        $data['search'] = $search;
        $data['project'] = $project;

        return view('wrs/edit', $data);
    }
    
    public function view($id, $page, $search = '', $project = '')
    {
        $data['title'] = 'View WRS Slip';

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->to(base_url('/wrs'))
                ->with('error', 'Invalid tenant context.');
        }

        $wrs = $this->wrsModel
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$wrs) {
            return redirect()->to(base_url('/wrs'))
                ->with('error', 'WRS record not found.');
        }

        $wrs['origin_project'] = $this->projectModel
            ->where('id', $wrs['origin_project_id'])
            ->where('tenant_id', $tenantId)
            ->first();

        $wrs['destination_project'] = $this->projectModel
            ->where('id', $wrs['destination_project_id'])
            ->where('tenant_id', $tenantId)
            ->first();

        foreach (['requested_by', 'prepared_by', 'approved_by'] as $field) {
            $wrs[$field] = $this->userModel
                ->where('id', $wrs[$field])
                ->where('tenant_id', $tenantId)
                ->first();

            if ($wrs[$field]) {
                $wrs[$field]['formatted_name'] = formatEmployeeName($wrs[$field]);
            }
        }

        $data['wrs'] = $wrs;
        $data['page'] = $page;
        $data['page_name'] = 'WRS';
        $data['search'] = $search;
        $data['project'] = $project;

        return view('wrs/view', $data);
    }


    public function update($id)
    {
        $db = \Config\Database::connect();
        $data = $this->request->getJSON();

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid request data.'
            ]);
        }

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Invalid tenant context.'
            ]);
        }

        $wrs = $this->wrsModel
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$wrs) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'WRS record not found.'
            ]);
        }

        if (str_starts_with((string) ($wrs['purpose'] ?? ''), 'Project closeout transfer from ')) {
            return $this->response->setStatusCode(409)->setJSON([
                'status' => 'error',
                'msg' => 'A project closeout transfer is locked to preserve the finished project stock history.'
            ]);
        }

        $wrsNo = $this->getValueByName($data, 'wrs_no');
        $originProjectId = (int) $this->getValueByName($data, 'origin_project');
        $destinationProjectId = (int) $this->getValueByName($data, 'destination_project');

        $exists = $this->wrsModel
            ->where('wrs_no', $wrsNo)
            ->where('origin_project_id', $originProjectId)
            ->where('tenant_id', $tenantId)
            ->where('id !=', $id)
            ->countAllResults() > 0;

        if ($exists) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'WRS no. is already in use! Please select a unique one.'
            ]);
        }

        $requestedBy = (int) $this->getValueByName($data, 'requested_by');
        $preparedBy = (int) $this->getValueByName($data, 'prepared_by');
        $approvedBy = (int) $this->getValueByName($data, 'approved_by');

        if (!$requestedBy || !$preparedBy || !$approvedBy) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Requested By, Prepared By and Approved By fields are mandatory!'
            ]);
        }

        $dateNeeded = $this->getValueByName($data, 'date_needed');

        $db->transBegin();

        try {
            $updateData = [
                'document_no' => $this->getValueByName($data, 'document_no'),
                'revision_no' => $this->getValueByName($data, 'revision_no'),
                'wrs_no' => $wrsNo,
                'effectivity_date' => $this->getValueByName($data, 'effectivity_date'),
                'date_requested' => $this->getValueByName($data, 'date_requested'),
                'date_needed' => $dateNeeded,
                'origin_project_id' => $originProjectId,
                'destination_project_id' => $destinationProjectId,
                'purpose' => $this->getValueByName($data, 'purpose'),
                'requested_by' => $requestedBy,
                'prepared_by' => $preparedBy,
                'approved_by' => $approvedBy,
                'modified_by' => (int) session()->get('user_id'),
                'editable' => 0
            ];

            $updated = $this->wrsModel
                ->where('id', $id)
                ->where('tenant_id', $tenantId)
                ->set($updateData)
                ->update();

            if (!$updated) {
                throw new \RuntimeException('Failed to update WRS header.');
            }

            $materials = $this->getValueByName($data, 'materials');

            $warnings = [];

            $result = $this->storeMaterials(
                $originProjectId,
                $wrsId,
                $dateNeeded,
                'WRS',
                $materials,
                false,
                $warnings
            );

            if ($result !== true) {
                throw new \RuntimeException('Failed to update WRS materials.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success',
                'msg' => 'WRS updated successfully.'
            ]);

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'WRS update failed: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'msg' => $e->getMessage()
            ]);
        }
    }

    public function delete($id, $page, $search = '', $project = '')
    {
        $db = \Config\Database::connect();

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return redirect()->back()->with('error', 'Invalid tenant context.');
        }

        $db->transBegin();

        try {
            // Validate WRS ownership.
            $wrs = $this->wrsModel
                ->where('id', $id)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$wrs) {
                throw new \RuntimeException('WRS record not found.');
            }

            if (str_starts_with((string) ($wrs['purpose'] ?? ''), 'Project closeout transfer from ')) {
                throw new \RuntimeException('Project closeout transfer records cannot be deleted.');
            }

            $details = $this->wrsdetailModel
                ->where('wrs_id', $id)
                ->where('tenant_id', $tenantId)
                ->findAll();

            // Check destination movements before deletion.
            foreach ($details as $detail) {
                $destinationMovementId = (int) (
                    $detail['destination_stockcard_detail_id'] ?? 0
                );

                if ($destinationMovementId <= 0) {
                    continue;
                }

                $destinationMovement = $this->stockcarddetailModel
                    ->where('id', $destinationMovementId)
                    ->where('tenant_id', $tenantId)
                    ->first();

                if (!$destinationMovement) {
                    continue;
                }

                // Block deletion if destination stock was consumed.
                if ((float) $destinationMovement['qty_withdrawn'] > 0) {
                    throw new \RuntimeException(
                        'Cannot delete this WRS. Destination stock has already been withdrawn.'
                    );
                }

                // Block deletion if another WRS used this receipt.
                $downstreamAllocations = $this->rirdispenseFifoModel
                    ->where('stockcard_detail_id', $destinationMovementId)
                    ->where('tenant_id', $tenantId)
                    ->where('wrs_id !=', $id)
                    ->where('qty_released >', 0)
                    ->countAllResults();

                if ($downstreamAllocations > 0) {
                    throw new \RuntimeException(
                        'Cannot delete this WRS. Destination stock has already been transferred.'
                    );
                }

                // Block deletion if used by a manual transaction.
                $manualUsage = $db->table('manual_detail')
                    ->where('stockcard_detail_id', $destinationMovementId)
                    ->countAllResults();

                if ($manualUsage > 0) {
                    throw new \RuntimeException(
                        'Cannot delete this WRS. Destination stock is referenced by a manual transaction.'
                    );
                }
            }

            // Remove FIFO allocations created by this WRS.
            $fifoDeleted = $this->rirdispenseFifoModel
                ->where('wrs_id', $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            if ($fifoDeleted === false) {
                throw new \RuntimeException('Failed to remove FIFO allocations.');
            }

            // Remove both origin OUT and destination IN movements.
            foreach ($details as $detail) {
                $movementIds = [
                    $detail['stockcard_detail_id'] ?? null,
                    $detail['destination_stockcard_detail_id'] ?? null
                ];

                foreach ($movementIds as $movementId) {
                    if (empty($movementId)) {
                        continue;
                    }

                    $deleted = $this->stockcarddetailModel
                        ->where('id', $movementId)
                        ->where('tenant_id', $tenantId)
                        ->delete();

                    if ($deleted === false) {
                        throw new \RuntimeException(
                            'Failed to remove a stockcard movement.'
                        );
                    }
                }
            }

            // Remove WRS details.
            $detailsDeleted = $db->table('wrs_detail')
                ->where('wrs_id', $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            if ($detailsDeleted === false) {
                throw new \RuntimeException('Failed to remove WRS details.');
            }

            // Remove WRS header.
            $headerDeleted = $db->table('wrs')
                ->where('id', $id)
                ->where('tenant_id', $tenantId)
                ->delete();

            if ($headerDeleted === false) {
                throw new \RuntimeException('Failed to remove WRS header.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }

            $db->transCommit();

            return redirect()->to(
                base_url('/wrs/?page=' . $page . '&search=' . $search . '&project=' . $project)
            )->with('success', 'WRS slip deleted successfully.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'WRS delete failed: ' . $e->getMessage());

            return redirect()->to(
                base_url('/wrs/?page=' . $page . '&search=' . $search . '&project=' . $project)
            )->with('error', $e->getMessage());
        }
    }

    public function fetchItems()
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON(['results' => []]);
        }

        $data = $this->itemModel
            ->select('id, name as text')
            ->where('tenant_id', $tenantId)
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON(['results' => $data]);
    }


    
    public function delete_selected()
    {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Bulk deletion is temporarily disabled. Please delete the WRS slip individually.'
        ]);
    }
    

    
    public function getRS()
    {
        $search = $this->request->getVar('search');

        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setJSON([]);
        }

        $rsModel = new RsModel();

        $builder = $rsModel
            ->where('tenant_id', $tenantId);

        if (!empty($search)) {
            $builder->like('rs_no', $search);
        }

        $data = $builder
            ->orderBy('rs_no', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }



}
