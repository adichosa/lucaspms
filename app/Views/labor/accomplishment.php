<div class="mb-3 d-flex justify-content-end gap-2">
<button id="addRowBtn" class="btn btn-primary btn-sm <?=GotAccess('Labor',0,0,1)?>">Add Row</button>
<!-- <button id="saveAllBtn" class="btn btn-success btn-sm">Save All</button> -->
<button id="deleteSelectedBtn" class="btn btn-danger btn-sm <?=GotAccess('Labor',0,1,0)?>">Delete Selected</button>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="accomplishmentTable">
    <thead class="">
        <tr>
        <th><input type="checkbox" id="selectAll"></th>
        <th>ID</th>   
        <th>Activity/ Description</th>
        <th>Quantity</th>        
        <th>Unit</th>
        <th>Rate</th>
        <th>Total</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table">
    <tr>
        <th colspan="6" class="text-right">Total Accomplishment</th>
        <td id="totalAcc">0.00</td>
    </tr>
    <tr>
        <th colspan="7" class="text-center">DEDUCTIONS</th>        
    </tr>
    <tr>
        <td colspan="6" class="text-right">Retention (5%)</td>
        <td id="retention">0.00</td>
    </tr>
    <tr>
        <td colspan="6" class="text-right">Cash Advance</td>
        <td contenteditable="true" class="ca"><?=@$labor_pakyawan['ca']?@$labor_pakyawan['ca']:0.00 ?></td>
    </tr>
    <tr>
        <th colspan="6" class="text-right">Total Deductions</th>
        <th id="total_ded">0.00</th>
    </tr>
    <tr>
        <th colspan="6" class="text-right">TOTAL LABOR</th>
        <th id="total_labor">0.00</th>
    </tr>
    </tfoot>
    </table>
</div>


