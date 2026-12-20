<!DOCTYPE html>
<html>
<head>
    <title><?=$title?></title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@page {
    /* size: 8.5in 5.5in;
    margin: 110px 25px 25px 25px; */

    size: 8.5in 5.5in;
    margin: 115px 25px 25px 25px;
}

body {
    font-family: Arial, sans-serif;
    font-size: 9px;
    margin: 0;
    padding: 0;
}

header {
    position: fixed;
    top: -100px;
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
    padding: 0;
    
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
    margin-top: 30px;
}

.signatures {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.signatures tr {
    page-break-inside: avoid;
}

.signatures td {
    border: none;
    text-align: center;
    vertical-align: bottom;
    font-size: 8px;
    padding: 5px 3px;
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

.items-table-wrapper {
    position: relative;
    width: 100%;
}

.floating-text {
    position: absolute;
    top: 8%;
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
                <?=$rs['document_no']?>
            </td>
        </tr>
        <tr>
            <td>Revision No.</td>
            <td><?=sprintf("%02d", $rs['revision_no'])?></td>
        </tr>
        <tr>
            <td>Effectivity Date</td>
            <td><?=date('m/d/Y', strtotime($rs['effectivity_date']))?></td>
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
    $itemChunks = array_chunk($rs['detail'], $itemsPerPage);
    // dd($itemChunks);
    $page=1;
    
    foreach ($itemChunks as $pageIndex => $items) {?>

        <?php
        $projectCode = strtoupper(trim($rs['project']['code'] ?? ''));
        $projectName = strtoupper(trim($rs['project']['name'] ?? ''));
        $isMotorpool = $projectCode === 'MOTOR POOL' || $projectName === 'MOTOR POOL';
        ?>


        <!-- Floating Ref No -->
        <table class="table table-auto no-border">
            <tr>
                <td class="table no-border">&nbsp;</td>
                <td class="table no-border">&nbsp;</td>
                <td class="table no-border text-center d-none" 
                style="color:gray;font-size:16px;font-family: 'Courier New', Courier, monospace;">
                    <strong><?=$rs['rs_no']?></strong></td>
            </tr>
        </table>
        <?php
        if ($page++ > 1){
            echo "<div style='padding-top:0;'></div>";
        }
        ?>  
        
        <table style="padding-bottom:5px;" class="table table-auto no-border">
            <tr>
                <td class="table no-border">Date Requested:</td>
                <td class="table no-border border-bottom"><?=date('m/d/Y',strtotime($rs['date_requested']));?></td>
                <td class="table no-border" style="text-align:right;">Date Needed:</td>
                <td class="table no-border border-bottom"><?=date('m/d/Y',strtotime($rs['date_needed']));?></td>
            </tr>    
            <tr>
                <td class="table no-border">Project/Warehouse Code:</td>
                <td class="table no-border border-bottom"><?=$rs['project']['code'];?></td>
                <td class="table no-border" style="text-align:right;">RS No.:</td>
                <td class="table no-border border-bottom"><?=$rs['rs_no']?><</td>

                
            </tr>
        </table>

        <!--Category-->
        <ul class="horizontal-list">
            <?php
            
            $firstThree = array_slice($rs['category_list'], 0, 3);
            asort($firstThree);
            $marker=false;
            
            $remaining = array_slice($rs['category_list'], 3);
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

        <!-- ListItems-->
        <div class="items-table-wrapper">

            <div class="floating-text text-center d-none">

               
                <p><?=$rs['e']['name']?>  -  <?=$rs['e']['plate_no']?><br /> 
                


                    
            </div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width:44%;">DESCRIPTION OF ITEM</th>
                        <th style="width:10%;">QTY</th>
                        <th style="width:12%;">UNIT</th>
                        <th style="width:14%;">PO#</th>
                        <th style="width:20%;">REMARKS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($items as $key => $value) { ?>
                        <tr>
                            <td><?=$value['item']['description']?></td>
                            <td class="text-center"><?=$value['qty']?></td>
                            <td class="text-center"><?=$value['item']['unit']['name']?></td>
                            <td class="text-center"><?=@$value['po']['po_no']?></td>
                            <td><?=$value['remarks']?></td>
                        </tr>
                    <?php } ?>

                    <?php if ($isMotorpool) { ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">
                            Equipment:&nbsp;<?=$rs['e']['name']?> - <?=$rs['e']['plate_no']?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <?php if ($pageIndex < count($itemChunks) - 1)  { ?>
            <div style="page-break-after: always;"></div>
        <?php } ?>


    <?php } ?>


    


    <div class="final-section">

        <div class="purpose">
            <strong>Purpose:</strong>
            <?=$rs['purpose']?>
        </div>

        <?php
            $adj_signature="";
            if (count($rs['detail']) <= $itemsPerPage){
                $adj_signature = "margin-top: 10px;";
            }
        ?>

        <div class="signatures-wrapper" style="<?=$adj_signature?>">
            <table class="signatures">
                <tr>
                    <td class="table no-border" style="width:70px;">Requested By:</td>
                    <td class="table" style="width:120px;border-bottom:1px solid #000; text-align:center;"><b><?=@$rs['requested_by']['formatted_name']?></b></td>
                    <td class="table no-border" style="width:70px;">Prepared By:</td>
                    <td class="table" style="width:120px;border-bottom:1px solid #000; text-align:center;"><b><?=@$rs['prepared_by']['formatted_name']?></b></td>
                    <td class="table no-border" style="width:70px;">Approved By:</td>
                    <td class="table" style="width:120px;border-bottom:1px solid #000; text-align:center;"><b><?=@$rs['approved_by']['formatted_name']?></b></td>
                </tr> 
                <tr>
                    <td class="table no-border" style="width:70px;">&nbsp;</td>
                    <td class="table no-border text-center" style="width:120px;"><?=@$rs['requested_by']['position']?></td>
                    <td class="table no-border" style="width:70px;">&nbsp;</td>
                    <td class="table no-border text-center" style="width:120px;"><?=@$rs['prepared_by']['position']?></td>
                    <td class="table no-border" style="width:70px;">&nbsp;</td>
                    <td class="table no-border text-center" style="width:120px;"><?=@$rs['approved_by']['position']?></td>
                </tr> 
            </table>
        </div>
    </div>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
