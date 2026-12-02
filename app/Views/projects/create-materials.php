

<div class="mb-3 d-flex justify-content-end gap-2">
<button id="addRowBtn" class="btn btn-primary btn-sm <?=GotAccess('Project',0,0,1)?>">Add Row</button>
<!-- <button id="saveAllBtn" class="btn btn-success btn-sm">Save All</button> -->
<button id="deleteSelectedBtn" class="btn btn-danger btn-sm <?=GotAccess('Project',0,1,0)?>">Delete Selected</button>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="itemTable">
    <thead class="">
        <tr>
        <th><input type="checkbox" id="selectAll"></th>
        <th class="d-none">ID</th>   
        <th class="w-25">Item Code</th>
        <th>Item Name</th>
        <th>Unit</th>
        <th>Qty</th>
        <th>Unit Price</th>
        <th>Amount</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table-secondary">
    <tr>
        <th colspan="6" class="text-end">Total:</th>
        <th id="totalPrice" colspan="1">0.00</th>
        

    </tr>
    </tfoot>
    </table>
</div>


