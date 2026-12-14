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
    /* padding-top: 165px; */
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
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/images/favicon.ico') ?>?v=2">
</head>

<body>

<footer>
    Page <span class="pagenum"></span>
</footer>

<main>
    <table style="padding-bottom:10px; margin-top:5px;" class="table table-auto no-border">
        <tr>
            <td class="table text-center" colspan="9" style="background-color:yellow"><strong>ID #: </strong>
                <?=$lp['project']['code'] ." - " . $lp['project']['name']?></td>
        </tr><tr>
            <td class="" colspan="9" style="border-bottom:none;">
                <strong>Payroll: </strong><?=date("m/d/Y", strtotime($lp['payroll_from'])) ?> -  
                <?=date("m/d/Y", strtotime($lp['payroll_to']))?></td>
        </tr><tr>
            <td class="" colspan="9" style="border-top:none;border-bottom:none;"><strong>Pakyawan Leader: </strong><?=$lp['pakyawan_leader']['fullname']?></td>
        </tr><tr>    
            <td class="table " style="border-top:none;" colspan="9"><strong>DAILY ALLOWANCE</strong></td>
        </tr><tr>
            <td style="width:20px;">&nbsp;</td>
            <td class="text-center fw-bold w-50">NAME</td>
            <td class="text-center fw-bold w-auto"># OF DAYS</td>
            <td class="text-center fw-bold w-auto">RATE</td>
            <td class="text-center fw-bold w-auto">OT HRS</td>
            <td class="text-center fw-bold w-auto">OT RATE</td>
            <td class="text-center fw-bold w-auto">CA</td>
            <td class="text-center fw-bold w-auto">LATE</td>
            <td class="text-center fw-bold w-5">TOTAL PAY</td>
        </tr>
        <?php 
        $total=0;
        $gtotal=0;
        $n=1;
        foreach ($lp['daily_allowance'] as $key => $value) {
          
            
            $total = (($value['no_of_days']*$value['rate'])+($value['ot_hours']*$value['ot_rate'])-($value['ca']+$value['late']));
            $gtotal += $total;
            ?>
            <tr><td class="text-center" style="width:20px;"><?=$n++;?></td>
                <td class="w-50"><?=$value['pakyaw']?></td>
                <td class="text-center" style="width:60px;"><?=$value['no_of_days']?></td>
                <td class="text-center" style="width:60px;"><?=$value['rate']?></td>
                <td class=" text-center" style="width:60px;"><?=$value['ot_hours']?></td>
                <td class="text-center" style="width:60px;"><?=$value['ot_rate']?></td>
                <td class="text-center" style="width:60px;"><?=$value['ca']?></td>
                <td class="text-center" style="width:60px;"><?=$value['late']?></td>
                <td class="" style="width:60px;"><?=$total?></td>
            </tr>
        <?php }?>



        <tr>    
            <td class="table text-right" colspan="8" style="border-top:none; background-color:lightgreen;" colspan="9"><strong>GRAND TOTAL:</strong></td>
            <td class="table " style=" background-color:lightgreen;"><?=$gtotal?></td>
        </tr>
    </table>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

</body>
</html>