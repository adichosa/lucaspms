<?php
use App\Models\rirdispenseFifoModel;
use App\Models\stockcarddetailModel;
use App\Models\joModel;
use App\Models\rsModel;
use App\Models\poModel; 
use App\Models\rirModel;
use App\Models\wrsModel;

if (!function_exists('getStatus')) {
    function getStatus($data, $cancelled){
        $status = (
            $data[0]['total_items'] > 0 &&
            $data[0]['total_items'] == $data[0]['used_items']
        )
            ? 'Completed'
            : 'Pending';

        if ($cancelled) {
            $status = 'Cancelled';
        }


        return $status;
    }
}

if (!function_exists('GotAccess')) {
    function GotAccess($page,$save=0,$delete=0,$new=0,$id=0  )
    {
        if(session()->get('role_id')==1 || session()->get('role_id')==4){
            //Admin access
        }else{
            
            if (env('EDITABLE_MODE')){
            
                if ($page == 'JO' && $id != 0){
                    $joModel = new joModel();
                    $jo = $joModel->find($id);

                    if (!$jo['editable']) return 'd-none';
                }else if ($page == 'RS' && $id != 0){
                    $rsModel = new rsModel();
                    $rs = $rsModel->find($id);

                    if (!$rs['editable']) return 'd-none';
                }else if ($page == 'PO' && $id != 0){
                    $poModel = new poModel();
                    $po = $poModel->find($id);

                    if (!$po['editable']) return 'd-none';
                }else if ($page == 'RIR' && $id != 0){
                    $rirModel = new rirModel();
                    $rir = $rirModel->find($id);

                    if (!$rir['editable']) return 'd-none';
                }else if ($page == 'WRS' && $id != 0){
                    $wrsModel = new WrsModel(); 
                    $wrs = $wrsModel->find($id);

                    if (!$wrs['editable']) return 'd-none';
                }

            }
        }

        //fetch user access-rights
        $access_rights = unserialize( session()->get('access_rights') );

        foreach ($access_rights as $key => $ar) {
            if ($page == $ar->form){
                
                if ($delete && !in_array($ar->access_right,['read/write'])){ //For delete button
                    return "d-none";
                    
                }
                
                
                // else{
                //     if (in_array(session()->get('role_id'),[1,4])){
                //         return;
                //     }else{
                //         return "d-none";
                //     }
                // }

                if ($save && !in_array(@$ar->access_right,['read/write'])){ //For save button
                    return "d-none";
                    
                }
                if ($new && !in_array(@$ar->access_right,['read/write'])){  //For save button
                    return "d-none";
                    
                }
                if (!in_array(@$ar->access_right,['read','read/write'])){ //For page
                    return "d-none";
                    
                }
                    
                return;// $page."-".$save."-".$delete."-".$new;
                
            }
        }
    }
}

if (!function_exists('disp')) {
    function disp($msg){
        echo "<pre>";
        var_dump($msg);
        echo "</pre>";

        die();
    }
}

if (!function_exists('toMoney')){
    function toMoney($amount){
        $fmt = new NumberFormatter('en_PH', NumberFormatter::CURRENCY);

        return $fmt->formatCurrency($amount, 'PHP');
   
    }
}

if (!function_exists('formatEmployeeName')){
    function formatEmployeeName(array $e): string
    {
        $parts = [];

        // Prefix (Dr., Engr., etc.)
        if (!empty($e['title_prefix'])) {
            $parts[] = trim($e['title_prefix']);
        }

        // // First name
        // $parts[] = trim($e['first_name']);

        // // Middle initial
        // if (!empty($e['middle_name'])) {
        //     $middleInitial = strtoupper(substr(trim($e['middle_name']), 0, 1)) . '.';
        //     $parts[] = $middleInitial;
        // }

        // // Last name
        // $parts[] = trim($e['last_name']);


        $parts[] = trim(@$e['fullname']);

        // Name suffix (Jr., III)
        if (!empty($e['name_suffix'])) {
            $parts[] = trim($e['name_suffix']);
        }

        $name = implode(' ', array_filter($parts));

        // Professional title (CPA, RN, PMP)
        if (!empty($e['title_suffix'])) {
            $name .= ', ' . trim($e['title_suffix']);
        }

        return preg_replace('/\s+/', ' ', $name);
    }
}

if (!function_exists('generate')){
    function generate($projects=[],$items=[])
    {

        $stockcardModel = model('App\Models\stockcardModel');
        $projectModel = model('App\Models\projectModel');
        $itemModel = model('App\Models\itemModel');

        if (empty($projects)) {
            $projectModel = model('App\Models\projectModel');
            $projects = $projectModel->findAll();
            
        }
        if (empty($items)) {
            log_message('debug', 'Item array is empty.');
            $itemModel = model('App\Models\itemModel');
            $items = $itemModel->findAll();
        }

        foreach ($projects as $key => $project) {
            log_message('debug', 'Project: '.$project['code']);

            foreach ($items as $key2 => $item) {
                $sc = $stockcardModel->where(['project_id'=>$project['id'],'item_id'=>$item['id']])->findAll();

                if (empty($sc)){    //insert
                    log_message('debug', 'Project: '.$project['code'] . "Item: ". $item['description']);

                    $stockcardModel->save([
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

        $data=$stockcardModel->findAll();
        foreach ($data as $key => $value) {
            $data[$key]['project'] = $projectModel->find($value['project_id']);
            $data[$key]['item'] = $itemModel->find($value['item_id']);
        }
        return $data;
    }
}

if (!function_exists('getAvailableItemStock_2')) {
    function getAvailableItemStock_2(
        $stockcard,
        $wrs_id,
        $qty_needed,
        $tenantId
    ) {
        $rirdispenseFifoModel = model(rirdispenseFifoModel::class);
        $stockcarddetailModel = model(stockcarddetailModel::class);

        $remainingQty = (float) $qty_needed;
        $allocations = [];

        if ($remainingQty <= 0) {
            return false;
        }

        // Resolve available stock using FIFO.
        foreach ($stockcard as $card) {
            $receipts = $stockcarddetailModel
                ->where('stock_card_id', $card['id'])
                ->where('movement_type', 'IN')
                ->where('tenant_id', $tenantId)
                ->orderBy('date', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll();

            foreach ($receipts as $receipt) {
                if ($remainingQty <= 0.00001) {
                    break 2;
                }

                $released = $rirdispenseFifoModel->getQtyReleased(
                    $receipt['id'],
                    $tenantId
                );

                $alreadyReleased = (float) ($released['total_qty_released'] ?? 0);

                $availableQty = (float) $receipt['quantity'] - $alreadyReleased;

                if ($availableQty <= 0.00001) {
                    continue;
                }

                $allocatedQty = min($remainingQty, $availableQty);

                $allocations[] = [
                    'stockcard_detail_id' => (int) $receipt['id'],
                    'rir_id' => $receipt['rir_id'],
                    'qty_released' => $allocatedQty,
                    'wrs_id' => (int) $wrs_id,
                    'tenant_id' => (int) $tenantId
                ];

                $remainingQty -= $allocatedQty;
            }
        }

        // Do not create partial FIFO allocations.
        if ($remainingQty > 0.00001) {
            return false;
        }

        // Save allocations only after validating the full quantity.
        foreach ($allocations as $allocation) {
            if (!$rirdispenseFifoModel->insert($allocation)) {
                throw new \RuntimeException('Failed to save FIFO allocation.');
            }
        }

        return $allocations;
    }
}

if (!function_exists('getStockMovementUnitCost')) {
    /**
     * Resolve the unit cost of a stock receipt, following transfer receipt
     * allocations back through earlier transfers to the original receipt.
     */
    function getStockMovementUnitCost(array $movement, int $tenantId, array $visited = []): float
    {
        static $resolvedCosts = [];
        $movementId = (int) ($movement['id'] ?? 0);
        $fallbackPrice = (float) ($movement['unit_price'] ?? 0);
        if ($movementId <= 0 || $tenantId <= 0 || isset($visited[$movementId])) {
            return $fallbackPrice;
        }

        $cacheKey = $tenantId . ':' . $movementId;
        if (array_key_exists($cacheKey, $resolvedCosts)) {
            return $resolvedCosts[$cacheKey];
        }

        $visited[$movementId] = true;
        $db = \Config\Database::connect();
        $transferDetail = $db->table('wrs_detail')
            ->where('destination_stockcard_detail_id', $movementId)
            ->where('tenant_id', $tenantId)
            ->get()
            ->getRowArray();

        if (!$transferDetail) {
            return $resolvedCosts[$cacheKey] = $fallbackPrice;
        }

        $allocations = $db->table('rir_dispense_fifo')
            ->where('wrs_id', (int) $transferDetail['wrs_id'])
            ->where('tenant_id', $tenantId)
            ->get()
            ->getResultArray();

        $totalQty = 0.0;
        $totalCost = 0.0;
        foreach ($allocations as $allocation) {
            $sourceMovement = $db->table('stock_card_detail')
                ->where('id', (int) $allocation['stockcard_detail_id'])
                ->where('tenant_id', $tenantId)
                ->get()
                ->getRowArray();
            if (!$sourceMovement) {
                continue;
            }

            $sourceStockcard = $db->table('stock_cards')
                ->where('id', (int) $sourceMovement['stock_card_id'])
                ->where('tenant_id', $tenantId)
                ->get()
                ->getRowArray();
            if (!$sourceStockcard || (int) $sourceStockcard['item_id'] !== (int) $transferDetail['item_id']) {
                continue;
            }

            $qty = (float) $allocation['qty_released'];
            if ($qty <= 0) {
                continue;
            }

            $totalQty += $qty;
            $totalCost += $qty * getStockMovementUnitCost($sourceMovement, $tenantId, $visited);
        }

        return $resolvedCosts[$cacheKey] = ($totalQty > 0 ? $totalCost / $totalQty : $fallbackPrice);
    }
}
