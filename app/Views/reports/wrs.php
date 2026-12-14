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

.wrs-number-wrapper {
    position: relative;
    width: 100%;
    text-align: right;
    margin-top: -35px;
    margin-bottom: 15px;
    padding-right: 10px;
}

.wrs-number-wrapper span {
    color: gray;
    font-size: 16px;
    font-family: "Courier New", Courier, monospace;
}

.wrs-number {
    font-family: "Courier New", Courier, monospace;
    font-size: 18px;
    font-weight: bold;
    line-height: 8px;
    display: inline-block;
    vertical-align: middle;
}

/* Each PO page */
.wrs-page {
    width: 100%;
    page-break-inside: avoid;
    break-inside: avoid;
}

/* Force every succeeding PO page to start on a new page */
.wrs-page + .wrs-page {
    page-break-before: always;
    break-before: page;
}

/* PO information */
.wrs-info {
    width: 100%;
    border-collapse: collapse;
    margin-top: 0;
    margin-bottom: 5px;
    table-layout: fixed;
}

.wrs-info td {
    border: none;
    font-size: 8px;
    padding: 5px 3px;
}

.wrs-info .underline {
    border-bottom: 1px solid #000;
}

</style>
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/images/favicon.ico') ?>?v=2">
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
                <?=$wrs['document_no']?>
            </td>
        </tr>
        <tr>
            <td>Revision No.</td>
            <td><?=sprintf("%02d", $wrs['revision_no'])?></td>
        </tr>
        <tr>
            <td>Effectivity Date</td>
            <td><?=date('m/d/Y', strtotime($wrs['effectivity_date']))?></td>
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
    $itemChunks = array_chunk($wrs['detail'], $itemsPerPage);
    // dd($itemChunks);
    $page=1;
    $total=0;
    
    
    foreach ($itemChunks as $pageIndex => $items) {
        
        if ($page++ > 1){
            echo "<div style='padding-top:20px;'></div>";
        }
        
    ?>
        <table class="table table-auto no-border">
            <tr>
                <td class="table no-border">&nbsp;</td>
                <td class="table no-border">&nbsp;</td>
                <td class="table no-border text-center" 
                style="color:gray;font-size:16px;font-family: 'Courier New', Courier, monospace;">
                    <strong><?=$wrs['wrs_no']?></strong></td>
            </tr>
        </table>
        <div class="wrs-page">

            <table class="wrs-info">
                
                <tr>
                    <td class="table no-border">Date Requested:</td>
                    <td class="table no-border" style="border-bottom:1px solid #000;"><?=date('m/d/Y',strtotime($wrs['date_requested']));?></td>
                    <td class="table no-border" style="text-align:right;">Date Needed:</td>
                    <td class="table no-border" style="border-bottom:1px solid #000;"><?=date('m/d/Y',strtotime($wrs['date_needed']));?></td>
                </tr>    
                <tr>
                    <td class="table no-border">Project/Warehouse Code:</td>
                    <td class="table no-border" style="border-bottom:1px solid #000;"><?=$wrs['project']['code'];?></td>
                    <td class="table no-border"></td>
                    <td class="table no-border"></td>
                </tr>
            </table>

            

            <table class="items-table">
                <thead>
                    <tr>
                        <th class="text-center align-middle" rowspan="2">DESCRIPTION OF ITEM</th>
                        <th class="text-center align-middle" colspan="2">QUANTITY</th>                
                        <th class="text-center align-middle" style="width:100px;" rowspan="2">REMARKS</th>
                    </tr>
                    <tr>                
                        <th class="text-center " style="width:100px;">Requested</th>
                        <th class="text-center " style="width:100px;">Issued</th>                
                    </tr>
                </thead>

                <tbody>
                    

                    <?php foreach ($items as $value) { ?>
                        

                        <tr>
                            <td class="text-center"><?=@$value['item']['description']?></td>
                            <td class="text-center"><?=@$value['qty_requested']?></td>
                            <td class="text-center"><?=@$value['qty_released']?></td>
                            <td class="text-center"><?=@$value['remarks']?></td>
                        </tr>
                    <?php } ?>
                </tbody>

               
            </table>
            
        </div>


    <?php } ?>

    <div class="final-section">
        <div class="signatures-wrapper" >
            <table class="signatures">
                <tr>
                    <td class="table no-border" style="width:70px;">Requested By:</td>
                    <td class="table no-border" style="width:120px;border-bottom:1px solid #000;"><?=@$wrs['requested_by']['formatted_name']?></td>
                    <td class="table no-border" style="width:70px;">Prepared By:</td>
                    <td class="table no-border" style="width:120px;border-bottom:1px solid #000;"><?=@$wrs['prepared_by']['formatted_name']?></td>
                    <td class="table no-border" style="width:70px;">Approved By:</td>
                    <td class="table no-border" style="width:120px;border-bottom:1px solid #000;"><?=@$wrs['approved_by']['formatted_name']?></td>
                </tr> 
               
            </table>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>