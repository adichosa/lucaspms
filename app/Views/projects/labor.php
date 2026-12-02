<div class="table-responsive">
    <table class="table table-bordered text-center" id="laborTable">
    <thead class="">
        <tr>
            <th rowspan="2" class="align-middle">Date</th>
            <th colspan="2">Period</th>
            <th rowspan="2" class="align-middle">Amount</th>
            <th rowspan="2" class="align-middle">Pakyawan Leader</th>
       
        </tr>
        <tr>
            <th>From</th><th>To</th>
        </tr>
    </thead>
    <tbody>
    <?php $labor_total=0;?>
    <?php foreach ($cost as $key => $l) {?>
        <?php $labor_total+=$l['grand_total'];?>
        <tr>
        <td><?=$l['date']?></td>
        <td><?=$l['payroll_from']?></td>
        <td><?=$l['payroll_to']?></td>
        <td class="text-left"><?=toMoney($l['grand_total'])?></td>
        <td><?=$l['pakyawan_leader']['fullname']?></td>
        </tr>
    <?php }?>

    </tbody>
    <tfoot class="table-secondary">
    <tr>
        <th colspan="3" class="text-right">Total:</th>
        <th id="totalPrice" colspan="3" class="text-left"><?=toMoney($labor_total)?></th>        
    </tr>
    </tfoot>
    </table>
</div>