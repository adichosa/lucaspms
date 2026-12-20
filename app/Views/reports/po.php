<!DOCTYPE html>
<html>
<head>
    <title><?=$title?></title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

@page {
    size: 8.5in 5.5in;
    margin: 135px 25px 25px 25px;
}

body {
    font-family: Arial, sans-serif;
    font-size: 9px;
    margin: 0;
    padding: 0;
}

header {
    position: fixed;
    top: -115px;
    left: 0;
    right: 0;
    height: 85px;
    width: 100%;
}

header table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    border: 1px solid #000;
}

header table th,
header table td {
    border: 1px solid #000;
    padding: 3px;
}

header table td {
    vertical-align: middle;
    text-align: center;
}

header img {
    width: 100%;
}

main {
    margin: 0;
    padding: 20px 0 0 0;
    
}

thead {
    display: table-header-group;
}

tr {
    page-break-inside: avoid;
}

th, td {
    font-size: 8px;
    padding: 3px;
}

.horizontal-list {
    list-style: none;
    padding: 0;
    margin: 5px 0;
}

.horizontal-list li {
    display: inline;
    margin-right: 15px;
    font-family: sans-serif;
    font-size: 8px;
}

.checkbox-icon {
    font-family: "DejaVu Sans", sans-serif;
    font-size: 11px;
}


.signatures-wrapper {
    page-break-inside: avoid;
    break-inside: avoid;
    width: 100%;
    margin-top: 25px;
}

.signatures {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.signatures td {
    border: none;
    text-align: center;
    vertical-align: bottom;
    font-size: 8px;
    padding: 5px 3px;
}

.signature-line {
    border-bottom: 1px solid #000 !important;
}

.items-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.items-table thead {
    display: table-header-group;
}

.items-table tr {
    page-break-inside: avoid;
}

.items-table th,
.items-table td {
    border: 1px solid #000;
    font-size: 8px;
    padding: 3px;
}

.po-number-wrapper {
    position: relative;
    width: 100%;
    text-align: right;
    margin-top: -35px;
    margin-bottom: 15px;
    padding-right: 10px;
}

.po-number-wrapper span {
    color: gray;
    font-size: 16px;
    font-family: "Courier New", Courier, monospace;
}

.po-number {
    font-family: "Courier New", Courier, monospace;
    font-size: 18px;
    font-weight: bold;
    line-height: 8px;
    display: inline-block;
    vertical-align: middle;
}

/* Each PO page */
.po-page {
    width: 100%;
    page-break-inside: avoid;
    break-inside: avoid;
}

/* Force every succeeding PO page to start on a new page */
.po-page + .po-page {
    page-break-before: always;
    break-before: page;
}

/* PO information */
.po-info {
    width: 100%;
    border-collapse: collapse;
    margin-top: 0;
    margin-bottom: 5px;
    table-layout: fixed;
}

.po-info td {
    border: none;
    font-size: 8px;
    padding: 5px 3px;
}

.po-info .underline {
    border-bottom: 1px solid #000;
}

.items-table-wrapper {
    position: relative;
    width: 100%;
}

.floating-text {
    position: absolute;
    top: 10%;
    left: 33%;
    /* transform: translate(-50%, -50%) rotate(-30deg); */
    font-size: 8px;
    font-weight: bold;
    color: blue;
    z-index: 100;
    white-space: nowrap;
}

</style>
</head>

<body>

<header>
    <table class="table table-bordered">
        <tr>
            <td rowspan="3" style="width:60%;">
                <img src="<?=$logo?>" alt="Letterhead">
            </td>
            <td style="width:20%;">Document No.</td>
            <td style="width:20%;">
                <?=$po['document_no']?>
            </td>
        </tr>
        <tr>
            <td>Revision No.</td>
            <td><?=sprintf("%02d", $po['revision_no'])?></td>
        </tr>
        <tr>
            <td>Effectivity Date</td>
            <td><?=date('m/d/Y', strtotime($po['effectivity_date']))?></td>
        </tr>
        <tr>
            <td colspan="3">
                <strong><?=$title?></strong>
            </td>
        </tr>
    </table>
</header>

<main>
    <?php
    $itemsPerPage = 9;
    $itemChunks = array_chunk($po['detail'], $itemsPerPage);
    // dd($itemChunks);
    $page=1;
    $total=0;
    

        $projectCode = strtoupper(trim($po['project']['code'] ?? ''));
        $projectName = strtoupper(trim($po['project']['name'] ?? ''));
        $isMotorpool = $projectCode === 'MOTOR POOL' || $projectName === 'MOTOR POOL';
        

    foreach ($itemChunks as $pageIndex => $items) {
        
        if ($page++ > 1){
            echo "<div style='padding-top:20px;'></div>";
        }
        
    ?>
        <div class="po-page">

            <table class="po-info">
                <tr>
                    <td width="20%">Date:</td>
                    <td width="30%" class="underline">
                        <?=date('m/d/Y', strtotime($po['date']))?>
                    </td>
                    <td width="20%"></td>
                    <td width="30%"></td>
                    
                </tr>

                <tr>
                    <td>Project/Warehouse Code:</td>
                    <td class="underline"><?=$po['project']?></td>
                    <td>PO No.:</td>                    
                    <td class="underline">
                        <span class="po-number"><?=esc($po['po_no'])?></span>
                    </td>
                    
                </tr>

                <tr>
                    <td>Supplier:</td>
                    <td class="underline"><?=$po['supplier']['name']?></td>
                    <td>RS No:</td>
                    <td class="underline"><?=$po['rs']?></td>
                </tr>

                <tr>
                    <td>Terms:</td>
                    <td class="underline"><?=$po['supplier']['terms']?></td>
                    <td>Delivery Date:</td>
                    <td class="underline"><?=$po['delivery_date']?></td>
                </tr>
            </table>

            <!--Category-->
            <ul class="horizontal-list">
                <?php
                
                $firstThree = array_slice($po['category_list'], 0, 3);
                asort($firstThree);
                $marker=false;
                
                $remaining = array_slice($po['category_list'], 3);
                $others=[];
                foreach ($remaining as $key => $value) {
                    if ($value['display']){
                        array_push($others,$value['name']);
                        $marker=true;
                    }
                }

                array_push($firstThree, ['display'=>$marker,'name'=>'Others']);

                foreach ($firstThree as $key => $value) {
                    if ($value['display']){
                        echo "<li><span class='checkbox-icon'>&#9745;</span>".$value['name'].'</li>';
                    }else{
                        echo "<li><span class='checkbox-icon'>&#9744;</span>".$value['name'].'</li>';
                    }
                }
                ?>
                
                <?php if(!empty($others)){?>
                    <li style="text-decoration: underline;margin-left:-10px;"><?=implode(",", $others)?></li>
                <?php }else{?>
                    <li style="text-decoration: underline;margin-left:-10px;">
                        <?php
                        for($i=1;$i<=30;$i++) {echo "&nbsp;";}
                        ?>
                    </li>
                <?php }?>
            </ul>

            <div class="items-table-wrapper">

                <div class="floating-text text-center d-none">

                    <?php foreach($po['rss_o'] as $k=>$v){?>
                        <p><?=$v['e']['name']?>  -  <?=$v['e']['plate_no']?><br /> 
                    <?php } ?>


                                       
                    <?=$po['remarks'];?></p>
                </div>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Item Description</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Unit Price</th>
                            <th>Amount</th>                        
                        </tr>
                    </thead>

                    <tbody>
                        

                        <?php foreach ($items as $value) { ?>
                            <?php $amount = $value['price'] * $value['qty']; ?>
                            <?php $total += $amount; ?>

                            <tr>
                                <td class="text-center">
                                    <?=$value['item']['description']?>
                                </td>

                                <td class="text-center"><?=$value['qty']?></td>

                                <td class="text-center">
                                    <?=$value['item']['unit']['name']?>
                                </td>

                                <td class="text-center">
                                    <?=number_format($value['price'], 2)?>
                                </td>

                                <td class="text-center">
                                    <?=number_format($amount, 2)?>
                                </td>
                            
                            </tr>
                        <?php } ?>


                        
                    </tbody>

                    <?php if ($pageIndex == count($itemChunks) - 1) { ?>
                        <tfoot>
                            <tr>
                                <td><strong>Total:</strong></td>
                                <td></td>
                                <td></td>
                                <td></td>                            
                                <td class="text-center">
                                    <strong>
                                        <?=number_format($total, 2)?>
                                    </strong>
                                </td>
                            </tr>
                            <?php if ($isMotorpool) { ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">
                                    Equipment:&nbsp;<?=$rs['e']['name']?> - <?=$rs['e']['plate_no']?>
                                    <?php foreach($po['rss_o'] as $k=>$v){?>
                                    <?=$v['e']['name']?>  -  <?=$v['e']['plate_no']?><br /> 
                                    <?php } ?>


                                                    
                                    <?=$po['remarks'];?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tfoot>
                    <?php } ?>
                </table>
            </div>
        </div>


    <?php } ?>

    <div class="final-section">

        <div class="signatures-wrapper" >
            <table class="signatures">
                <tr>
                    <td class="table no-border" style="width:70px;">Prepared By:</td>
                    <td class="table" style="width:120px;border-bottom:1px solid #000; text-align:center;"><b><?=@$po['prepared_by']['formatted_name']?></b></td>
                    <td class="table no-border" style="width:70px;">Approved By:</td>
                    <td class="table" style="width:120px;border-bottom:1px solid #000; text-align:center;"><b><?=@$po['approved_by']['formatted_name']?></b></td>
                </tr> 
               
            </table>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>