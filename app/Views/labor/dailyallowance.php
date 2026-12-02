<div class="mb-3 d-flex justify-content-end gap-2">
<button id="addRowBtn2" class="btn btn-primary btn-sm <?=GotAccess('Labor',0,0,1)?>">Add Row</button>
<!-- <button id="saveAllBtn" class="btn btn-success btn-sm">Save All</button> -->
<button id="deleteSelectedBtn2" class="btn btn-danger btn-sm <?=GotAccess('Labor',0,1,0)?>">Delete Selected</button>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="dailyallowanceTable">
    <thead class="">
        <tr>
        <th><input type="checkbox" id="selectAll2"></th>
        <th>ID</th>   
        <th style="width:20%">Name</th>
        <th># of days</th>        
        <th>Rate</th>
        <th>OT hrs</th>
        <th>OT rate</th>
        <th>CA</th>
        <th>Late</th>
        <th>Total Pay</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table">
    <tr>
        <th colspan="9" class="text-right">Total</th>
        <th id="totalAcc2">0.00</th>
    </tr>
   
    </tfoot>
    </table>
</div>


