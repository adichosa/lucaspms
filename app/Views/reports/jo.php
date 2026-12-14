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
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/images/favicon.ico') ?>?v=2">
</head>

<body>

<header>
    <table class="table table-bordered">
        <tr>
            <td  class="w-75 p-1 text-center align-middle" rowspan="3"><img src="<?=$logo?>" alt="<?=$logo?>" class="img-fluid w-100"></td>
            <td  class="w-25 p-2 text-center align-middle">Document No.</td>
            <td  class="w-25 p-2 text-center align-middle"><?=$jo['document_no']?></td>
        </tr>
        <tr>            
            <td class="w-30 p-2 text-center align-middle">Revision No.</td>
            <td class="w-30 p-2 text-center align-middle"><?=sprintf("%02d", $jo['revision_no'])?></td>
        </tr>
        <tr>            
            <td class="w-30 p-2 text-center align-middle">Effectivity Date</td>
            <td class="w-30 p-2 text-center align-middle"><?=date('m/d/Y',strtotime($jo['effectivity_date']))?></td>
        </tr>
        <tr >
            <td colspan="3" class="table no-border w-20 p-4 fs-5 text-center align-middle"><strong><?=$title?></strong></td>
        </tr>
    </table>
    
    
</header>

<footer>
    Page <span class="pagenum"></span>
</footer>

<main>
    <table style="padding-bottom:10px; margin-top:5px;" class="table table-auto no-border">
        <tr>
            <td class="table">Job Order No.:</td>
            <td class="table" style="color:gray;font-size:16px;font-family: 'Courier New', Courier, monospace;">
                <strong><?=$jo['jo_no'];?></strong></td>
            <td class="table">Date:</td>
            <td class="table "><?=date('m/d/Y',strtotime($jo['date']));?></td>
        </tr>    
        <tr>
            <td class="table">Site:</td>
            <td class="table"><?=$jo['project']['code'];?></td>
            <td class="tabl">Equipment/ Plate.:</td>
            <td class="table"><?=$jo['equipment']['name']."/ ". $jo['equipment']['plate_no']?></td>
        </tr>
        <tr>
            <td class="table">Driver's Name:</td>
            <td class="table"><?=@$jo['driver']['name'];?></td>
            <td class="tabl">Project Engineer:</td>
            <td class="table"><?=@$jo['project_engineer']['fullname']?></td>
        </tr>
        <tr>
            <td class="table border-bottom-0" colspan="4">Problems Encountered:</td>
        </tr>
        <tr>
            <td class="table border-top-0" colspan="4" style="height: 60px;"><?=$jo['problems_encountered']?></td>
        </tr>
        <tr>
            <td class="table" colspan="2" style="">
                Inspected by:&nbsp;<?=$jo['inspected_by']['formatted_name']?>
            </td>
            <td class="table border-bottom-3" colspan="2" style="">
                Estimated Time of Repair:&nbsp;<?=$jo['est_days_for_repair']?>
            </td>
        </tr>
        <tr>
            <td class="" colspan="4" style="height: 100px;border-top: 3px solid #000;">Details of Work Done:<br /><?=$jo['details_of_work_done']?></td>
        </tr>
        <tr>
            <td class="" colspan="2" style="border-top: 3px solid #000; border-bottom:none;">
                Conducted by:</td>
            
            <td class="" style="border-top: 3px solid #000;">
                Date Started:<br /><?=date("m/d/Y", strtotime($jo['date_started']))?></td>
            
            <td class="" style="border-top: 3px solid #000;">
                Date Completed:<br /><?=date("m/d/Y", strtotime($jo['date_completed']))?></td>
        </tr>
        <tr>
            <td class="" colspan="2" style="border-top:none;">
                <?=$jo['conducted_by']['formatted_name']?></td>
            
            <td class="" style="">
                Time Started:<br /><?=$jo['time_started']?></td>
            
            <td class="" style="">
                Time Completed:<br /><?=$jo['time_completed']?></td>
        </tr>
        <tr>
            <td class="" colspan="4" style="border-top: 3px solid #000; background-color:lightgray;">
                Materials/ Spare Part Requirements:</td>
        </tr>
        <tr>
            <td colspan="2" class="table text-center">Materials</td>
            <td class="table text-center">Qty</td>
            <td class="table text-center">MRS No./ PO. No.</td>
        </tr>

        <?php 
        $i=0;
        foreach ($jo['detail'] as $key => $value) {
            $i++;    
        ?>
        <tr>
            <td colspan="2" class="table text-center"><?=@$value['item']['description']?></td>
            <td class="table text-center"><?=$value['qty']?></td>
            <td class="table text-center"></td>
        </tr>

        <?php }
        for($i; $i<6; $i++){?>
        <tr>
        <td colspan="2" class="table text-center">&nbsp;</td>
        <td class="table text-center">&nbsp;</td>
        <td class="table text-center">&nbsp;</td>
        </tr>
        <?php }?>

        <tr>
            <td class="" colspan="4" style="border-top: 3px solid #000; background-color:lightgray;">
                Trial Run/ Turn-over:</td>
        </tr>
        <tr>
            <td colspan="2" class="table ">Conducted by:&nbsp;<?=$jo['trial_run']['conducted_by']['formatted_name']?></td>
            <td colspan="2" class="table">Date:&nbsp;<?=date("m/d/Y",strtotime($jo['trial_run']['conducted_date']))?></td>
            
        </tr>
        <tr>
            <td class="" colspan="4" style="height:50px;">
                Results:<br /><?=$jo['trial_run']['results']?></td>
        </tr>
        <tr>
            <td class="" colspan="2" style="height:30px;">
                Inspected by:<br /><?=$jo['trial_run']['inspected_by']['formatted_name']?></td>
            <td class="" colspan="2" style="height:30px;">
                Date:<br /><?=date("m/d/Y",strtotime($jo['trial_run']['inspected_date']))?></td>
        </tr>
    </table>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

</body>
</html>