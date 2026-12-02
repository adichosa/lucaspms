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

if (!function_exists('getAvailableItemStock_2')){
    function getAvailableItemStock_2($stockcard, $wrs_id, $qty_needed){
        $rirdispenseFifoModel = model(rirdispenseFifoModel::class);
        $stockcarddetailModel = model(stockcarddetailModel::class);
        

        foreach ($stockcard as $key => $value) {
            // $value=$stockcard[0];

            $qty_released=0;
            $stockcard_detail = $stockcarddetailModel
                ->where(['stock_card_id'=>$value['id'], 'movement_type'=>'IN'])
                ->findAll();
            
                $qty_available=0;
                $total_qty_released=0;
            foreach ($stockcard_detail as $key2 => $value2) {
                $qty_released_prev = $rirdispenseFifoModel
                    ->getQtyReleased($value2['id']);
                // var_dump($qty_released);

                

                if (!empty($qty_released_prev)){
                    $qty_available = $value2['quantity'] - $qty_released_prev[0]['total_qty_released'];
                }else{
                    $qty_available = $value2['quantity'];
                }

                if ($qty_available > 0){
                    if ($qty_needed <= $qty_available){
                        $qty_released = (int) $qty_needed;
                        $qty_available -= (int) $qty_released;
                    }else{
                        $qty_released = (int) $qty_available;
                        $qty_available = 0;
                    }

                    $rirdispenseFifoModel->insert([
                        'stockcard_detail_id'   => $value2['id'],
                        'wrs_id'                => $wrs_id,
                        'rir_id'                => $value2['rir_id'],
                        'qty_released'          => $qty_released

                    ]);

                    $qty_needed -= (int) $qty_released;
                    $total_qty_released += $qty_released;
                }
                
                if ($qty_needed == 0){
                     return $total_qty_released;
                }


                // echo "<br /><br />";
            }

           

            
           
        }

        // echo "</pre>";
        // die();
    }
}