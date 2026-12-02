<!DOCTYPE html>
<html>
<head>
    <title><?=$title?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

@page {
    margin: 50px 50px 50px 50px;
}

body {
    font-family: Arial, sans-serif;
    
    font-size: 12px;
    margin: 0;
    
    padding-bottom: 60px; /* reserve space for fixed footer */
}

li{
    font-family: DejaVu Sans;
    font-size:11px;
}

header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 120px; /* match padding-top */
    text-align: center;
    /* border-bottom: 1px solid #000; */
    line-height:1em;
    background-color: #fff; /* prevent transparency over table */
    padding-bottom: 50px;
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
    padding-top: 165px;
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

th, td {
    border: 1px solid black;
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
    <table class="table table-bordered">
        <tr>
            <td  class="w-75 p-1 text-center align-middle" rowspan="3">
                <img src="<?=$logo?>" alt="<?=$logo?>" class="img-fluid w-100">
            </td>
            <td  class="w-25 p-2 text-center align-middle">Document No.</td>
            <td  class="w-25 p-2 text-center align-middle"><?=$po['document_no']?></td>
        </tr>
        <tr>            
            <td class="w-30 p-2 text-center align-middle">Revision No.</td>
            <td class="w-30 p-2 text-center align-middle"><?=sprintf("%02d", $po['revision_no'])?></td>
        </tr>
        <tr>            
            <td class="w-30 p-2 text-center align-middle">Effectivity Date</td>
            <td class="w-30 p-2 text-center align-middle"><?=date('m/d/Y',strtotime($po['effectivity_date']))?></td>
        </tr>
        <tr>
            <td colspan="3" class="w-20 p-2 text-center align-middle"><strong><?=$title?></strong></td>
        </tr>
    </table>
    
    
</header>

<footer>
    Page <span class="pagenum"></span>
</footer>

<main>
    

    <table style="padding-bottom:10px;" class="table table-auto no-border">
        <tr>
            <td class="table no-border">Date:</td>
            <td class="table no-border border-bottom"><?=date('m/d/Y',strtotime($po['date']));?></td>
            <td class="table no-border" colspan="text-align:right;2"></td>
            <!-- <td class="table no-border border-bottom"></td> -->
        </tr>    
        <tr>
            <td class="table no-border">Project/ Warehouse Code:</td>
            <td class="table no-border border-bottom"><?=$po['project'];?></td>
            <td class="table no-border ps-5">PO No.:</td>
            <td class="table no-border border-bottom" style="color:gray;font-size:16px;font-family: 'Courier New', Courier, monospace;">
                <strong><?=$po['po_no'];?></strong></td>
        </tr>
        <tr>
            <td class="table no-border">Supplier:</td>
            <td class="table no-border border-bottom"><?=$po['supplier']['name'];?></td>
            <td class="table no-border ps-5">RS No:</td>
            <td class="table no-border border-bottom"><?=$po['rs'];?></td>
        </tr>
        <tr>
            <td class="table no-border">Terms:</td>
            <td class="table no-border border-bottom"><?=$po['supplier']['terms'];?></td>
            <td class="table no-border ps-5">Delivery Date:</td>
            <td class="table no-border border-bottom"><?=$po['delivery_date'];?></td>
        </tr>
    </table>

    
    <ul class="horizontal-list">
    <?php
    
    $firstThree = array_slice($po['category_list'], 0, 3);
    asort($firstThree);
    $marker=false;
    

    $others=[];
    $remaining = array_slice($po['category_list'], 3);
    foreach ($remaining as $key => $value) {
        if ($value['display']==true){
            array_push($others,$value['name']);
            $marker=true;
        }
    }


    array_push($firstThree, ['display'=>$marker,'name'=>'Others']);
    foreach ($firstThree as $key => $value) {
        if ($value['display']==true){
            echo '<li>&#9745;'.$value['name'].'</li>';
        }else{
            echo '<li>&#9744;'.$value['name'].'</li>';
        }
    }

    

    // echo "<pre>";
    // var_dump($remaining);
    // echo "</pre>";

    

    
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
                <th class="text-center">Item Description</th>
                <th class="text-center">Quantity</th>
                <th class="text-center">Unit</th>
                <th class="text-center">Unit Price</th>
                <th class="text-center">Amount</td>
            </tr>
        </thead>
        <tbody>
        <?php $total=0;?>
        <?php foreach ($po['detail'] as $key => $value) { ?>
            
        <?php $total+=$value['amount'];?>
        <tr>
            <td class="text-center"><?=$value['item']['description']?></td>
            <td class="text-center"><?=$value['qty']?></td>
            <td class="text-center"><?=$value['item']['unit']['name']?></td>
            <td class="text-center"><?=$value['price']?></td>
            <td class="text-center"><?=$value['amount']?></td>
        </tr>
        <?php } ?>

        <tfoot>
            <tr class="py-3">
            <td class="p-3"><strong>Total:</strong></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="text-center"><?=$total?></td>    
            </tr>
        </tfoot>
        </tbody>
    </table>

    <table style="padding:20px 0 10px 0;" class="table table-auto no-border">
        <tr>
            
            <td class="table no-border" style="width:70px;">Prepared By:</td>
            <td class="table no-border border-bottom" style="width:120px;font-size:10px;">
                <?= !empty($po['prepared_by']['fullname']) ? $po['prepared_by']['formatted_name'] : '' ?>
            </td>
            <td class="table no-border" style="width:70px;">Approved By:</td>
            <td class="table no-border border-bottom" style="width:120px;font-size:10px;">
                <?= !empty($po['approved_by']['fullname']) ? $po['approved_by']['formatted_name'] : '' ?>
            </td>
        </tr> 
    </table>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

</body>
</html>