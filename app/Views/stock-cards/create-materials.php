
<?php if (@$mode !=="view"){?>
<div class="mb-3 d-flex justify-content-end gap-2">

<button id="deleteSelected" type="button" class="btn btn-danger btn-sm <?=GotAccess('Stock Card',0,1,0)?>">Delete Selected</button>
</div>
<?php }?>


<div class="table-responsive">
    <table class="table table-bordered text-center w-10" id="itemTable">
    <thead class="border border-1">
        <tr>
        <th rowspan="2" class="align-middle <?=GotAccess('Stock Card',0,1,0)?>">
            <input type="checkbox" id="checkAll">
        </th>
        <th rowspan="2" class="align-middle">DATE</th>
        <th colspan="4" style="text-align:center">RECEIVING</th>  
        
        <th colspan="2">ISSUANCE</th>
        <th colspan="2" style="text-align:center">QTY</th>
        <th rowspan="2" style="vertical-align:middle">Balance On-Hand</th>
        <th rowspan="2" style="vertical-align:middle">Remarks</th>
        </tr>
        <tr>
        <!-- <th>Reference</th> -->
        <th>Ref No</th>   
        <th>RIR No</th>
        <th>Supplier</th>
        <th>Unit Price</th>
        <th>WRS No</th>
        <th>Issued To</th>
        <th>In</th>
        <th>Out</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table">
    
    </tfoot>
    </table>
</div>


