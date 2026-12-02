
<div class="mb-3 d-flex justify-content-between align-items-center">
    <!-- LEFT SIDE -->
    <div class="d-flex gap-2 form-group">
        <input type="number" id="col_count" class="form-control form-control-sm" 
        placeholder="No. of columns" style="width:150px;" value="<?=@$boq['component_cols']?? 5;?>">
        <button id="generate" class="btn btn-secondary btn-sm">Generate</button>
    </div>

    <!-- RIGHT SIDE -->
    <div class="d-flex gap-2 ">
        <button id="addRowBtn" class="btn btn-primary btn-sm actions d-none <?=GotAccess('BOQ',0,0,1)?>">Add Row</button>
        <button id="deleteSelectedBtn" class="btn btn-danger btn-sm actions d-none <?=GotAccess('BOQ',0,1,0)?>">Delete Selected</button>
    </div>

</div>

 <div class="table-responsive item-component">

    <table class="table table-bordered align-middle w-10 d-none" id="itemTable">
    <thead class="">
        <tr  id="table-head">
        
        </tr>
    </thead>
    <tbody id="table-body">        
    </tbody>
    <tfoot class="table">
    <tr id="table-footer">
        <th >        
        </th>        
    </tr>
    </tfoot>
    </table>
</div>


