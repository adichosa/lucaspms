

<div class="mb-3 d-flex justify-content-end gap-2">
<button id="addRowBtn" class="btn btn-primary btn-sm <?=GotAccess('RS',0,0,1)?>">Add Row</button>
<!-- <button id="saveAllBtn" class="btn btn-success btn-sm">Save All</button> -->
<button id="deleteSelectedBtn" class="btn btn-danger btn-sm <?=GotAccess('RS',0,1,0)?>">Delete Selected</button>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="itemTable">
    <thead class="">
        <tr>
        <th><input type="checkbox" id="selectAll"></th>
        <th>ID</th>   
        <th>Description of Item</th>        
        <th>Qty</th>        
        <th>Price</th> 
        <th>Supplier</th> 
        <th>Ref. No.</th>       
        <th>Remarks</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table">
    
    </tfoot>
    </table>
</div>


