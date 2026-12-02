
<div class="table-responsive">
    <table class="table table-bordered" id="materialTable">
    <thead class="">
        <tr>        
        <th>Date</th>  
        <th>WRS No</th> 
        <th class="d-none">ID</th>
        <th>Material</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Amount</th>           
        </tr>
    </thead>
    <tbody>
    <?php $material_total=0;?>
    <?php if (!empty($materials)){?>
        
        <?php foreach ($materials['items'] as $key => $value) {?>

            
                <tr>
                <td><?=$value['date']?></td>
                <td><?=$value['wrs_no']?></td>
                <td class="d-none"><?=@$value['item']['id']?></td>
                <td><?=@$value['item']['description']?></td>
                <td><?=$value['qty']?></td>
                <?php if (!is_array($value['price'])){?>
                    <td><?=toMoney((float) $value['price'])?></td>
                <?php }else{?>
                    <td>
                        <?php
                        $value['amount']=0;
                        foreach ($value['price'] as $key3 => $value3) {
                            $qty = $value3['qty'];
                            $unit_price = $value3['unit_price'];
                            $total = $value3['total'];

                            $value['amount'] += $total;

                            echo $qty . "X" . toMoney($unit_price) . "=" . toMoney($total);
                            echo "<br />";

                        }

                        
                        ?>
                
                    </td>
                
            <?php }?>
            <td><?=toMoney($value['amount'])?></td>
            </tr>

            <?php $material_total+= $value['amount'];?>
        <?php }?>
    <?php }?>
    </tbody>
    <tfoot class="table-secondary">
    <tr>
        <th colspan="5" class="text-end">Total:</th>
        <th id="totalPrice"><?=toMoney($material_total);?></th>
    </tr>
    </tfoot>
    </table>
</div>