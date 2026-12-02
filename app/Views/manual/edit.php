<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="" method="post" id="manualForm">
        
        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="p-3   h-100" >
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="date" class="form-label">Date</label>                        
                                <div class="input-group date" id="date">
                                    <input type="text" id="date" name="date" class="form-control" value="<?=@$manual['date']?>" placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>           
                            </div>   
                        </div>
                        <div class="col-md-4">
                            <div class="p-2">
                                <label for="project" class="form-label">Project</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="project" id="project" style="width:100%"></select>                                    
                                </div>
                            </div>
                        </div>
                 
                        <div class="col-md-4">
                            <div class=" p-2">                    
                                <label for="reference" class="form-label">Reference</label>    
                                <select name="reference" id="reference" class="form-select">
                                    <option value="BI" <?=(@$manual['reference']=='BI')?'selected':''?>>Beginning Inventory</option>
                                    <option value="ADJ" <?=(@$manual['reference']=='ADJ')?'selected':''?>>Adjustment</option>
                                    <option value="SO" <?=(@$manual['reference']=='SO')?'selected':''?>>Special Order</option>
                                </select>                               
                            </div>
                        </div>    
                    </div>   
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="p-3   h-100" >
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="dr_no" class="form-label">DR No</label>
                                <input type="text" name="dr_no" id="dr_no" class="form-control" value="<?=@$manual['dr_no']?>" />
                            </div>   
                        </div>
                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="invoice_no" class="form-label">Invoice No</label>
                                <input type="text" name="invoice_no" id="invoice_no" class="form-control" value="<?=@$manual['invoice_no']?>" />
                            </div>   
                        </div>
                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="po_no" class="form-label">PO No</label>
                                <input type="text" name="po_no" id="po_no" class="form-control" value="<?=@$manual['po_no']?>" />
                            </div>   
                        </div>
                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="or_no" class="form-label">OR No</label>
                                <input type="text" name="or_no" id="or_no" class="form-control" value="<?=@$manual['or_no']?>" />
                            </div>   
                        </div>
                          
                    </div>   
                </div>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-3">
        <!-- Left column -->
        <div class="col-12 col-md-12">
            <div class="p-3   h-100">
                <!-- <h5 class="mb-3">Estimated Project Materials</h5>
                <p class="small text-muted">Below are the estimated project materials.</p> -->

                    <?=view('manual/create-materials',[])?>
                
                
            </div>
        </div>
    </div>
    <br />
    <button type="submit" class="btn btn-success btnSave <?=GotAccess('Adjustment',0,0,1)?>">Save</button>
    <a href="<?= base_url('manual') ?>" class="btn btn-secondary">Cancel</a>
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
    $(function(){
        $('#date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });

        $('#date').on('show.datetimepicker', function() {
            $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        });
    });


    $(document).ready(function() {
        $('#project').select2({
            placeholder: 'Search or select project',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("projects/get-projects")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(project => ({
                        id: project.id,
                        text: project.code
                    }))
                    };
                },
                cache: true
            }
        });

        // Create and set the default option
        var defaultClient= new Option('<?=@$manual['project']['code']?>', '<?=@$manual['project']['id']?>', true, true);
        $('#project').append(defaultClient).trigger('change');       

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            //save materials
            let rows = [];
            $('#itemTable tbody tr').each(function() {
                const row = $(this);
                if (row.find('.item-select').val()){
                    rows.push({
                        id: row.data('id'),                    
                        item_id: row.find('.item-select').val(),                        
                        qty: row.find('.quantity').text().trim(),                        
                        supplier_id: row.find('.supplier-select').val(),
                        remarks: row.find('.remarks').text(),
                        unit_price: row.find('.unit_price').text().trim(),
                        ref_no: row.find('.ref_no').text().trim()
                    });
                }
            });

            var manual = $('#manualForm').serializeArray();                     
            manual.push({ name: "materials", value: rows});

            console.log(manual);
            $.ajax({
                url: "<?= base_url('manual/update/'.$manual['id']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(manual),
                success: function(res) {


                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        window.location.href = "<?= base_url('manual/'); ?>";
                    


                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });
        });       

        // Select/Deselect all
        $('#selectAll').on('change', function() {
            $('.row-check').prop('checked', this.checked);
        });

        // Add new row
        $('#addRowBtn').click(function() {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td><input type="checkbox" class="row-check"></td>
                <td>—</td>
                <td>${createItemDropdown()}</td>
                <td contenteditable="true" class="quantity"></td>
                <td contenteditable="true" class="unit_price"></td>              
                <td contenteditable="false" class="ref_no"></td>
                <td contenteditable="true" class="remarks"></td>
            </tr>`;

            $('#itemTable tbody').append(newRow);
            initSelect2();
        });

        // Delete selected rows
        $('#deleteSelectedBtn').click(function() {
            let selectedIds = [];

            $('#itemTable tbody tr').each(function() {
            if ($(this).find('.row-check').is(':checked')) {
                let id = $(this).data('id');
                if (id !== '—') selectedIds.push(id);
                else $(this).remove();
            }
            });

            if (selectedIds.length === 0) {
                alert('Please select rows to delete.');
                return;
            }

            if (!confirm('Delete selected rows?')) return;

            $.ajax({
            url: "<?= base_url('manual/delete-selected'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    loadData("<?=$manual['id']?>");
                    // updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });
    });
    
    function createItemDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm item-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    function createSupplierDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm supplier-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    // Load data
    function loadData(id) {
        $.getJSON("<?= base_url('manual/fetch')?>",{manual_id:id}, function(data) {

            console.log ("Data", data);

            let html = '';
            
            data.forEach(row => {
                html += `
                <tr data-id="${row.id}" class="new-row">
                    <td><input type="checkbox" class="row-check"></td>
                    <td>${row.id}</td>
                    <td>${createItemDropdown(row.item_id)}</td>
                    <td contenteditable="true" class="quantity">${row.qty}</td>
                    <td contenteditable="true" class="unit_price">${row.unit_price}</td>
                    <td>${createSupplierDropdown(row.supplier_id)}</td>
                    <td contenteditable="true" class="ref_no">${row.ref_no}</td>
                    <td contenteditable="true" class="remarks">${row.remarks}</td>                    
                </tr>`
            });

            $('#itemTable tbody').html(html);
            initSelect2();
            
        });
    }

    loadData("<?=$manual['id']?>");

    // Initialize Select2 for all category dropdowns
    function initSelect2() {
        $('.item-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');
            

            $select.select2({
                // theme: 'bootstrap5',
                ajax: {
                    url: "<?= base_url('items/fetch'); ?>",
                    dataType: 'json',                        
                    processResults: data => data,

                    data: function (params) {
                        return {
                        search: params.term // search term from user input
                        };
                    },
                },
                dropdownParent: $("#itemTable")
            });                

            if (selected) {
                $.getJSON("<?= base_url('items/fetch'); ?>", function(data) {
                const found = data.results.find(c => c.id == selected);
                if (found) {
                    const option = new Option(found.text, found.id, true, true);
                    $select.append(option).trigger('change');
                }
                });
            }
        });

        $('.supplier-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');

            $select.select2({
                // theme: 'bootstrap5',
                ajax: {
                    url: "<?= base_url('suppliers/fetch'); ?>",
                    dataType: 'json',
                    // delay: 250,
                    processResults: data => data,
                    data: function (params) {
                        return {
                        search: params.term // search term from user input
                        };
                    },
                        
                   
                }
            });

            if (selected) {
                $.getJSON("<?= base_url('suppliers/fetch'); ?>", function(data) {
                const found = data.results.find(c => c.id == selected);
                if (found) {
                    const option = new Option(found.text, found.id, true, true);
                    $select.append(option).trigger('change');
                }
                });
            }
        });
    }


</script>
<?= $this->endSection() ?>


