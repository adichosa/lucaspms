
<div class="table-responsive">
    <table class="table table-bordered" id="materialTable">
    <thead class="">
        <tr>
        
        <th>Date</th>  
        <th>Invoice No</th> 
        <th>Particular</th>
        <th>Amount</th>   
        
        </tr>
    </thead>
    <tbody>
    <?php $material_total=0;?>
    <?php if (!empty($misc_cost)){?>
        
        <?php foreach ($misc_cost as $key => $value) {?>
            <?php foreach ($value['detail'] as $key2 => $value2) {?>
                <tr>
                <td><?=$value['date']?></td>
                <td><?=$value['invoice_no']?></td>
                <td><?=$value2['particular']?></td>
            
                <td><?=toMoney($value2['amount'])?></td>
                </tr>

                <?php $material_total+= $value2['amount'];?>
            <?php }?>
        <?php }?>
    <?php }?>
    </tbody>
    <tfoot class="table-secondary">
    <tr>
        <th colspan="3" class="text-end">Total:</th>
        <th id="totalPrice"><?=toMoney($material_total);?></th>
    </tr>
    </tfoot>
    </table>
</div>