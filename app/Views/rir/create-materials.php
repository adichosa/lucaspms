
<?php if (@$mode !=="view"){?>
<div class="mb-3 d-flex justify-content-end gap-2">
<button id="addRowBtn" class="btn btn-primary btn-sm <?=GotAccess('RIR',0,0,1)?>" style="display:none;">Add Row</button>
<!-- <button id="saveAllBtn" class="btn btn-success btn-sm">Save All</button> -->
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
        <th>Qty</th>
        <th class="w-3">Unit</th>
        <th>Price</th>
        <th>Amount</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table-secondary">
    <!-- <tr>
        <th colspan="7" class="text-end">Total:</th>
        <th id="totalPrice" colspan="1">0.00</th>
    </tr> -->
   
    </tfoot>
    </table>
</div>


