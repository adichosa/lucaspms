<?php if (@$mode !=="view"){?>
<div class="mb-3 d-flex justify-content-end gap-2">
<button id="addRowBtn" class="btn btn-primary btn-sm <?=GotAccess('RS',0,0,1)?>" style="display:none;">Add Row</button>
<button id="deleteSelectedBtn" class="btn btn-danger btn-sm <?=GotAccess('RS',0,1,0)?>">Delete Selected</button>
</div>
<?php }?>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="itemTable">
    <thead class="">
        <tr>
        <th><input type="checkbox" id="selectAll"></th>
        <th>ID</th>  
        <th style="display:none;">Item ID</th> 
        <th>Item Description</th>
        <th>Category</th>
        <th>Brand</th>
        <th style="display:none;">Original Qty</th>
        <th>Qty</th>
        <th>Unit</th>
        <th>Price</th>
        <th>Amount</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table-secondary">
    <tr>
        <th colspan="8" class="text-end">Discount:</th>
        <th id="discount" contenteditable="true" colspan="1"><?= number_format($po['discount'] ?? 0, 2) ?></th>
    </tr>
    <tr>
        <th colspan="8" class="text-end">Other Fees:</th>
        <th id="otherFees" contenteditable="true" colspan="1"><?= number_format($po['other_fees'] ?? 0, 2) ?></th>
    </tr>
    <tr>
        <th colspan="8" class="text-end">Total:</th>
        <th id="totalPrice" colspan="1">0.00</th>
    </tr>
   
    </tfoot>
    </table>
</div>


