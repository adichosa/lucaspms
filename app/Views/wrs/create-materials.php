
<?php if (@$mode !=="view"){?>
<div class="mb-3 d-flex justify-content-end gap-2">
<button id="addRowBtn" class="btn btn-primary btn-sm <?=GotAccess('WRS',0,0,1)?>">Add Row</button>
<!-- <button id="saveAllBtn" class="btn btn-success btn-sm">Save All</button> -->
<button id="deleteSelectedBtn" class="btn btn-danger btn-sm <?=GotAccess('WRS',0,1,0)?>">Delete Selected</button>
</div>
<?php }?>

<div class="table-responsive">
    <table class="table table-bordered align-middle w-10" id="itemTable">
    <thead class="text-center align-middle">
        <tr>
        <th rowspan="2" class="align-middle"><input type="checkbox" id="selectAll"></th>
        <th rowspan="2" class="align-middle">ID</th>   
        <th rowspan="2" class="align-middle">Description of Item</th>        
        <th colspan="3">QUANTITY</th>
        <th rowspan="2" class="align-middle">Remarks</th>
        </tr>
        <tr>
        <th colspan="2">Requested</th>
        <!-- <th></th> -->
        <th>Issued</th> 
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table">
    <tr>
        <th colspan="10" class="">
            <div class=" p-2">
                   
                <label for="name" class="form-label">Purpose</label>
                <textarea class="form-control" id="purpose" name="purpose" ><?=@$wrs['purpose']?></textarea>
            </div>
        
        </th>
        <!-- <th id="totalPrice" colspan="2">0.00</th> -->
    </tr>
    </tfoot>
    </table>
</div>


