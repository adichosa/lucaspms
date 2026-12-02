<!DOCTYPE html>
<html>
<head>
    <title><?=$title?></title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

@page {
    margin: 50px 50px 50px 50px;
}

@page {
    /* size: 8.5in 5.5in;
    margin: 0.5in; */
/* 
    size: 8.5in 5.5in;
    margin: 10mm; */
}

body {
    font-family: Arial, sans-serif;
    
    /* font-size: 12px; */
    font-size: 10px;
    margin: 0;
    
    padding-bottom: 60px; /* reserve space for fixed footer */
}

li{
    font-family: DejaVu Sans;
    font-size:11px;
}

header {
    /* position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 120px; 
    text-align: center;
    
    line-height:1em;
    background-color: #fff;
    padding-bottom: 50px; */
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 70px;
    padding-bottom: 0;
}


footer {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    height: 40px;
    text-align: center;
    /* border-top: 1px solid #000; */
    font-size: 8px;
    background-color: #fff; /* prevent transparency over table */
}

main{
    padding-top: 140px;
    /* padding-top: 80px; */
}

.pagenum:before {
    content: counter(page);
}

/* .rs {
    border: 1px solid #000;
} */

table {
    width: 100%;
    border-collapse: collapse;
}

/* th, td {
    border: 1px solid black;
    padding: 2px;
} */

th,
td {
    border: 1px solid black;
    font-size: 9px;
    padding: 2px;
}

.no-border{
    border: none !important;
}

td.border-bottom{
    border-bottom: 1px solid #000 !important;
}

.horizontal-list {
    list-style: none;
    padding: 0;

}

.horizontal-list li {
    display: inline;
    margin-right: 15px;
}

.checkbox {
    display:inline-block;
    width:12px;
    height:12px;
    border:1px solid #000;
}

</style>
</head>

<body>

<header>
    <!-- <table class="table table-bordered">
        <tr>
            <td  class="w-75 p-1 text-center align-middle" rowspan="3"><img src="<?=$logo?>" alt="<?=$logo?>" class="img-fluid w-100"></td>
            <td  class="w-25 p-2 text-center align-middle">Document No.</td>
            <td  class="w-25 p-2 text-center align-middle"><?=$rs['document_no']?></td>
        </tr>
        <tr>            
            <td class="w-30 p-2 text-center align-middle">Revision No.</td>
            <td class="w-30 p-2 text-center align-middle"><?=sprintf("%02d", $rs['revision_no'])?></td>
        </tr>
        <tr>            
            <td class="w-30 p-2 text-center align-middle">Effectivity Date</td>
            <td class="w-30 p-2 text-center align-middle"><?=date('m/d/Y',strtotime($rs['effectivity_date']))?></td>
        </tr>
        <tr>
            <td colspan="3" class="w-20 p-2 text-center align-middle"><strong><?=$title?></strong></td>
        </tr>
    </table> -->

    <table class="table table-bordered">
    <tr>
        <td rowspan="3" style="width:80%; padding:2px; text-align:center; vertical-align:middle;">
            <img src="<?=$logo?>" alt="<?=$logo?>" style="width:100%;">
        </td>
        <td style="width:20%; padding:2px 4px; text-align:center; vertical-align:middle;">
            Document No.
        </td>
        <td style="width:20%; padding:2px 4px; text-align:center; vertical-align:middle;">
            <?=$rs['document_no']?>
        </td>
    </tr>
    <tr>
        <td style="padding:2px 4px; text-align:center; vertical-align:middle;">
            Revision No.
        </td>
        <td style="padding:2px 4px; text-align:center; vertical-align:middle;">
            <?=sprintf("%02d", $rs['revision_no'])?>
        </td>
    </tr>
    <tr>
        <td style="padding:2px 4px; text-align:center; vertical-align:middle;">
            Effectivity Date
        </td>
        <td style="padding:2px 4px; text-align:center; vertical-align:middle;">
            <?=date('m/d/Y', strtotime($rs['effectivity_date']))?>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="padding:4px; text-align:center;">
            <strong><?=$title?></strong>
        </td>
    </tr>
</table>
    
    
</header>

<!-- <footer>
    Page <span class="pagenum"></span>
</footer> -->

<main>
    <table class="table table-auto no-border">
        <tr>
            <td class="table no-border">&nbsp;</td>
            <td class="table no-border">&nbsp;</td>
            <td class="table no-border text-center" 
            style="color:gray;font-size:16px;font-family: 'Courier New', Courier, monospace;">
                <strong><?=$rs['rs_no']?></strong></td>
        </tr>
    </table>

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
            <td class="table no-border"></td>
            <td class="table no-border"></td>
        </tr>
    </table>

    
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
            echo '<li>&#9745;'.$value['name'].'</li>';
        }else{
            echo '<li>&#9744;'.$value['name'].'</li>';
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
    

    <table class="table table-responsive table-bordered">
        <thead>
            <tr>
                <th class="text-center">DESCRIPTION OF ITEM</th>
                <th class="text-center">QTY</th>
                <th class="text-center">UNIT</th>
                <th class="text-center">PO#</th>
                <th class="text-center">Remarks</td>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($rs['detail'] as $key => $value) { ?>
            
        
        <tr>
            <td class="text-center"><?=$value['item']['description']?></td>
            <td class="text-center"><?=$value['qty']?></td>
            <td class="text-center"><?=$value['item']['unit']['name']?></td>
            <td class="text-center"><?=@$value['po']['po_no']?></td>
            <td class="text-center"><?=$value['remarks']?></td>
        </tr>
        <?php } ?>
        </tbody>
        <tfoot>
            <tr class="py-3">
            <td colspan="5" class="p-3"><strong>Purpose:</strong>&nbsp;<?=$rs['purpose']?></td>    
            </tr>
        </tfoot>
        
    </table>

    <table style="padding:10px 0 10px 0;" class="table table-auto no-border">
        <tr>
            <td class="table no-border" style="width:70px;">Requested By:</td>
            <td class="table no-border border-bottom text-center" style="width:120px;font-size:10px;"><b><?=@$rs['requested_by']['formatted_name']?></b></td>
            <td class="table no-border" style="width:70px;">Prepared By:</td>
            <td class="table no-border border-bottom text-center" style="width:120px;font-size:10px;"><b><?=@$rs['prepared_by']['formatted_name']?></b></td>
            <td class="table no-border" style="width:70px;">Approved By:</td>
            <td class="table no-border border-bottom text-center" style="width:120px;font-size:10px;"><b><?=@$rs['approved_by']['formatted_name']?></b></td>
        </tr> 
        <tr>
            <td class="table no-border" style="width:70px;">&nbsp;</td>
            <td class="table no-border text-center" style="width:120px;font-size:10px;"><?=@$rs['requested_by']['position']?></td>
            <td class="table no-border" style="width:70px;">&nbsp;</td>
            <td class="table no-border text-center" style="width:120px;font-size:10px;"><?=@$rs['prepared_by']['position']?></td>
            <td class="table no-border" style="width:70px;">&nbsp;</td>
            <td class="table no-border text-center" style="width:120px;font-size:10px;"><?=@$rs['approved_by']['position']?></td>
        </tr> 

       
    </table>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

</body>
</html>