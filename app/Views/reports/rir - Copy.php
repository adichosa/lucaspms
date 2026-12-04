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
            <td  class="w-75 p-1 text-center align-middle" rowspan="3"><img src="<?=$logo?>" alt="<?=$logo?>" class="img-fluid w-100"></td>
            <td  class="w-25 p-2 text-center align-middle">Document No.</td>
            <td  class="w-25 p-2 text-center align-middle"><?=$rir['document_no']?></td>
        </tr>
        <tr>            
            <td class="w-30 p-2 text-center align-middle">Revision No.</td>
            <td class="w-30 p-2 text-center align-middle"><?=sprintf("%02d", $rir['revision_no'])?></td>
        </tr>
        <tr>            
            <td class="w-30 p-2 text-center align-middle">Effectivity Date</td>
            <td class="w-30 p-2 text-center align-middle"><?=date('m/d/Y',strtotime($rir['effectivity_date']))?></td>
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
    <table class="table table-auto no-border">
        <tr>
            <td class="table no-border">&nbsp;</td>
            <td class="table no-border">&nbsp;</td>
            <td class="table no-border text-center" style="color:gray;font-size:16px;font-family: 'Courier New', Courier, monospace;"><strong><?=$rir['control_no']?></strong></td>
        </tr>
    </table>

    <table style="padding-bottom:10px;" class="table table-auto no-border">
        <tr>
            <td class=" no-border ">Date Received:</td>
            <td class=" no-border border-bottom "><?=date('m/d/Y',strtotime($rir['date_received']));?></td>
            <td class=" no-border ps-3" >Supplier:</td>
            <td class=" no-border border-bottom" colspan="3"><?=$rir['supplier'];?></td>

        </tr>
        <tr>
            <td class="w-25 table no-border">Project/ Warehouse Code:</td>
            <td class="w-25 no-border border-bottom "><?=$rir['project'];?></td>
            <td class=" no-border ps-3">MRS#:</td>
            <td class="w-25 no-border border-bottom"><?=$rir['rs'];?></td>
            <td class=" no-border ">Date:</td>
            <td class=" no-border border-bottom"><?=date('m/d/Y',strtotime($rir['rs_date']));?></td>
        </tr>
        <tr>
            <td class=" no-border ">SI/DR#:</td>
            <td class=" no-border border-bottom "><?=$rir['dr_no']?></td>
            <td class=" no-border ps-3">PO#:</td>
            <td class=" no-border border-bottom"><?=$rir['po']?></td>
            <td class=" no-border ">Date:</td>
            <td class=" no-border border-bottom"><?=date('m/d/Y',strtotime($rir['po_date']))?></td>
        </tr>
        
    </table>

    
    
    

    <table class="table table-responsive table-bordered">
        <thead>
            <tr>
                <th class="text-center">Item No.</th>
                <th class="text-center">Item Description</th>
                <th class="text-center">Qty</th>                
                <th class="text-center">Unit Price</th>
                <th class="text-center">Amount</td>
                <th class="text-center">Remarks</td>
            </tr>
        </thead>
        <tbody>
        <?php $no=0;?>
        <?php foreach ($rir['detail'] as $key => $value) { $no++;?>
        
        
        <tr>
            <td class="text-center"><?=$no?></td>
            <td class="text-center"><?=$value['item']['description']?></td>
            <td class="text-center"><?=$value['qty']?></td>            
            <td class="text-center"><?=$value['price']?></td>
            <td class="text-center"><?=$value['amount']?></td>
            <td></td>
        </tr>
        <?php }  ?>
        </tbody>
    </table>

    <table style="padding:20px 0 10px 0;" class="table table-auto no-border">
        <tr>
            
            <td class="table no-border" style="width:70px;">Inspected By:</td>
            <td class="table no-border border-bottom" style="width:120px;font-size:10px;"><?=$rir['inspected_by']['formatted_name']?></td>
            <td class="table no-border" style="width:70px;">Received By:</td>
            <td class="table no-border border-bottom" style="width:120px;font-size:10px;"><?=$rir['approved_by']['formatted_name']?></td>
        </tr> 
    </table>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

</body>
</html>