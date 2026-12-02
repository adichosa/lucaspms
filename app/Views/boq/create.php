<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<form action="" method="post" id="boqForm">
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <input type="text" name="description" class="form-control">
    </div>  

    <div class="form-group">
        <label>SKU</label>
        <input type="text" name="sku" class="form-control">
    </div>  

    <div class="form-group"> 
        <div class="row">
            <div class="col col-6">
                <label>Category</label>
                
                <select class="form-select" name="category">
                    <option value=""></option>
                    <?php foreach ($categories as $key => $c) {?>
                        <option value="<?=$c['id']?>"><?=$c['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
            <div class="col col-6">
                <label>Unit</label>
                
                <select class="form-control form-select" name="unit">
                    <option value=""></option>
                    <?php foreach ($units as $key => $u) {?>
                        <option value="<?=$u['id']?>"><?=$u['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
        </div>
    </div> 

    <div class="form-group">
        <div class="row">
            <div class="col col-6">
                <label>Brand</label>
                
                <select class="form-control form-select" name="brand">
                    <option value=""></option>
                    <?php foreach ($brands as $key => $b) {?>
                        <option value="<?=$b['id']?>"><?=$b['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
            <div class="col col-6">
                <label>Model</label>
                
                <select class="form-control form-select" name="model">
                    <option value=""></option>
                    <?php foreach ($models as $key => $m) {?>
                        <option value="<?=$m['id']?>"><?=$m['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
        </div>
    </div> 

    <!-- <div class="row g-3 mb-3">
       
        <div class="col-12 col-md-12">
            <div class="p-3 border rounded h-100">
                <h5 class="mb-3">Beginning Inventory</h5>
                <p class="small text-muted">Below are the information relating to the initial stock count.</p>

                    
                
                
            </div>
        </div>
    </div> -->
    
    <!-- <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('boq') ?>" class="btn btn-secondary">Cancel</a> -->
    
</form>


<div class="row g-3 mb-3">
    <!-- Left column -->
    <div class="col-12 col-md-12">
        <div class="p-3   h-100">
            <!-- <h5 class="mb-3">Estimated Project Materials</h5>
            <p class="small text-muted">Below are the estimated project materials.</p> -->

                <?=view('boq/create-materials',[])?>
            
            
        </div>
    </div>
</div>


<br />
<button type="submit" class="btn btn-success btnSave <?=GotAccess('BOQ',0,0,1)?>"><i class="bi bi-save"></i> Save</button>
<a href="<?= base_url('boq') ?>" class="btn btn-secondary">Cancel</a>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {

    $('#generate').on('click', function () {
        let count = parseInt($('#col_count').val());
        let headRow = $('#table-head');
        let bodyRow = $('#table-row');
        let footerRow = $('#table-footer');

        headRow.html(`<th><input type="checkbox" id="selectAll"></th>
        <th>ID</th> `);
        bodyRow.html('');
        footerRow.html(`<th></th><th></th>`);

        for (let i = 0; i < count; i++) {
            headRow.append(`
                <th contenteditable="true" class="editable-header head-${i}">
                    Column ${i + 1}
                </th>
            `);

            footerRow.append(`<th class="align-middle text-center footer-${i}"><input type="checkbox"></th>`);

        }

        $('#itemTable').removeClass('d-none');
        $('.actions').removeClass('d-none');

        
    });

    // Add new row
    $('#addRowBtn').click(function() {
        let count = parseInt($('#col_count').val());
        let tableBody = $('#table-body');
        
        let html = `<tr data-id="—" class="new-row">`;
        html += `<td><input type="checkbox" class="row-check "></td>
                <td>—</td>`;
        for (let i = 0; i < count; i++) {
            
            html += `<td contenteditable="true" class="row-${i}"></td>`;
        }
        html += `</tr>`;
        tableBody.append(html);

       
    });

    $('.btnSave').on('click', function() {
        console.log('Save button pressed!');             

        var boq = $('#boqForm').serializeArray();
        boq.push({ name: "components", value: $(".item-component").html()});
        boq.push({ name: "component_cols", value: $("#col_count").val()});

        console.log("BOQ",boq);
        // return ;

        $.ajax({
            url: "<?= base_url('boq/store'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(boq),
            success: function(res) {
                console.log("res",res);
                if (res.status === 'success') {
                    
                    console.log("success");
                    window.location.href = "<?= base_url('boq/'); ?>";
                } else {
                    alert('Save failed. '+ res.msg);
                }
            }
        });
    });

    
    $(document).on('change', '#selectAll', function() {
        $('.row-check').prop('checked', this.checked);
    });

    $('#deleteSelectedBtn').click(function() {
        let selectedIds = [];

        $('#itemTable tbody tr').each(function() {
            if ($(this).find('.row-check').is(':checked')) {
                let id = $(this).data('id');

                //if (id !== '—'){ 
                    selectedIds.push(id);
                //}else {
                    $(this).remove();
                //}
            }
        });

        if (selectedIds.length === 0) {
            alert('Please select rows to delete.');
            return;
        }

        if (!confirm('Delete selected rows?')){
            return;
        }else{
            alert('Selected rows deleted successfully!');
        } 
    });
});

function getHeaders() {
    let headers = [];

    $('.editable-header').each(function () {
        headers.push($(this).text().trim());
    });

    return headers;
}

</script>
<?= $this->endSection() ?>