<!DOCTYPE html>
<html>
<head>
<title><?= esc($title) ?></title>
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

</style>
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/images/favicon.ico') ?>?v=2">
</head>

<body>

<header>
    <table class="table table-bordered">
        <tr>
            <td rowspan="3" style="width:60%;">
                <?php if (!empty($logo)): ?><img src="<?= esc($logo, 'attr') ?>" alt="Letterhead"><?php endif; ?>
            </td>
            <td style="width:20%;">Document No.</td>
            <td style="width:20%;">
                <?= esc($rir['document_no'] ?? '') ?>
            </td>
        </tr>
        <tr>
            <td>Revision No.</td>
            <td><?= sprintf("%02d", (int) ($rir['revision_no'] ?? 0)) ?></td>
        </tr>
        <tr>
            <td>Effectivity Date</td>
            <td><?= esc($rir['effectivity_date_display'] ?? '—') ?></td>
        </tr>
        <tr>
            <td colspan="3">
                <strong><?= esc($title) ?></strong>
            </td>
        </tr>
    </table>
</header>

<main>
    <?php
    $itemsPerPage = 9;
    $itemChunks = array_chunk($rir['detail'], $itemsPerPage);
    // dd($itemChunks);
    $page=1;
    $no=1;
    foreach ($itemChunks as $pageIndex => $items) {?>


        <!-- Floating Ref No -->
        <table class="table table-auto no-border">
            <tr>
                <td class="table no-border">&nbsp;</td>
                <td class="table no-border">&nbsp;</td>
                <td class="table no-border text-center" 
                style="color:gray;font-size:16px;font-family: 'Courier New', Courier, monospace;">
                    <strong><?= esc($rir['control_no'] ?? '') ?></strong></td>
            </tr>
        </table>
        <?php
        if ($page++ > 1){
            echo "<div style='padding-top:0;'></div>";
        }
        ?>  
        
        <table style="padding-bottom:5px;" class="table table-auto no-border">
            <tr>
                <td class=" no-border ">Date Received:</td>
                <td class=" no-border border-bottom "><?= esc($rir['date_received_display'] ?? '—') ?></td>
                <td class=" no-border ps-3" >Supplier:</td>
                <td class=" no-border border-bottom" colspan="3"><?= esc($rir['supplier'] ?? '—') ?></td>
            </tr>    
            <tr>
                <td class="w-25 table no-border">Project/ Warehouse Code:</td>
                <td class="w-25 no-border border-bottom "><?= esc($rir['project'] ?? '—') ?></td>
                <td class=" no-border ps-3">MRS#:</td>
                <td class="w-25 no-border border-bottom"><?= esc($rir['rs'] ?? '—') ?></td>
                <td class=" no-border ">Date:</td>
                <td class=" no-border border-bottom"><?= esc($rir['rs_date_display'] ?? '—') ?></td>
            </tr>
            <tr>
                <td class=" no-border ">SI/DR#:</td>
                <td class=" no-border border-bottom "><?= esc($rir['dr_no'] ?? '—') ?></td>
                <td class=" no-border ps-3">PO#:</td>
                <td class=" no-border border-bottom"><?= esc($rir['po'] ?? '—') ?></td>
                <td class=" no-border ">Date:</td>
                <td class=" no-border border-bottom"><?= esc($rir['po_date_display'] ?? '—') ?></td>
            </tr>
        </table>

        

        <!-- ListItems-->
        <table class="items-table">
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
                
                <?php foreach ($items as $key => $value) { ?>
                    <tr>
                        <td class="text-center"><?=$no++?></td>
                        <td class="text-center"><?= esc($value['item']['description'] ?? '') ?></td>
                        <td class="text-center"><?= esc($value['qty'] ?? '') ?></td>
                        <td class="text-center"><?= number_format((float) ($value['price'] ?? 0), 2) ?></td>
                        <td class="text-center"><?= number_format((float) ($value['amount'] ?? 0), 2) ?></td>
                        <td></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <?php if ($pageIndex < count($itemChunks) - 1)  { ?>
            <div style="page-break-after: always;"></div>
        <?php } ?>


    <?php } ?>


    


    <div class="final-section">

        <div class="signatures-wrapper" >
            <table class="signatures">
                <tr>
                    <td class="table no-border" style="width:70px;">Inspected By:</td>
                    <td class="table" style="width:120px;border-bottom:1px solid #000; text-align:center;"><b><?= esc($rir['inspected_by_names'] ?? '—') ?></b></td>
                    <td class="table no-border" style="width:70px;">Received By:</td>
                    <td class="table" style="width:120px;border-bottom:1px solid #000; text-align:center;"><b><?= esc($rir['approved_by_names'] ?? '—') ?></b></td>
                </tr> 
                
            </table>
        </div>
    </div>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
