<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (!empty($closeoutMode)): ?>
    <div class="alert alert-info">
        Project closeout transfer: moving remaining stock from <strong><?= esc($closeoutProject['code']) ?> — <?= esc($closeoutProject['name']) ?></strong>
        to <strong><?= esc($closeoutDestination['code']) ?> — <?= esc($closeoutDestination['name']) ?></strong>.
        Review quantities carefully; this WRS posts stock out and stock in together.
    </div>
<?php endif; ?>
    <form action="" method="post" id="wrsForm">
        <div class="row g-3 mb-3">           
            <div class="col-12 col-md-12">
                <div class="p-3 border rounded h-100">
                    <!-- <h5 class="mb-3">Project Info</h5>
                    <p class="small text-muted">Below are the basic infor regarding the project.</p> -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="code" class="form-label">Document No</label>
                                <input type="text" class="form-control" id="document_no" name="document_no" 
                                value="<?=@session()->get('settings')['forms']['wrs']['doc_no']?>"
                                placeholder="Enter document no">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                value="<?=sprintf('%02d',@session()->get('settings')['forms']['wrs']['rev_no'])?>" 
                                placeholder="Enter revision no">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class=" p-2">

                                <label for="effectivity_date" class="form-label">Effectivity Date</label>                        
                                <div class="input-group date" id="effectivity_date">
                                    <input type="date" id="effectivity_date" name="effectivity_date" class="form-control" 
                                    value="<?=@session()->get('settings')['forms']['wrs']['eff_date']?>"
                                    placeholder="">   
                                    <!-- <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div> -->
                                </div> 
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="" >
                    <div class="row">
                        <div class="col-md-3"> 
                            <div class=" p-2">
                    
                                <label for="wrs_no" class="form-label">WRS No</label>
                                <input type="text" class="form-control" id="wrs_no" name="wrs_no" placeholder="Enter wrs no">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="" >
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="date_requested" class="form-label">Date Requested</label>                        
                                <div class="input-group date" id="date_requested">
                                    <input type="date" id="date_requested" name="date_requested" class="form-control" placeholder="YYYY-MM-DD">   
                                    <!-- <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div> -->
                                </div>           
                            </div>   
                        </div>
                        <div class="col-md-3">
                            <div class="p-2">
                                <label for="origin_project" class="form-label">Origin-Project</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="origin_project" id="origin_project" style="width:100%">
                                        <?php if (!empty($closeoutProject)): ?>
                                            <option value="<?= (int) $closeoutProject['id'] ?>" selected><?= esc($closeoutProject['code'] . ' — ' . $closeoutProject['name']) ?></option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-2">
                                <label for="destination_project" class="form-label">Destination-Project</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="destination_project" id="destination_project" style="width:100%">
                                        <?php if (!empty($closeoutDestination)): ?>
                                            <option value="<?= (int) $closeoutDestination['id'] ?>" selected><?= esc($closeoutDestination['code'] . ' — ' . $closeoutDestination['name']) ?></option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                        </div>                 
                        <div class="col-md-3">
                            <div class=" p-2">                    
                                <label for="date_needed" class="form-label">Date Needed</label>                        
                                <div class="input-group date" id="date_needed">
                                    <input type="date" id="date_needed" name="date_needed" class="form-control" placeholder="YYYY-MM-DD">   
                                    <!-- <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div> -->
                                </div>  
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
                <?=view('wrs/create-materials',[])?>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3" >           
        <div class="col-12 col-md-12">
            <div class="p-3   h-100" >                
                <div class="row">
                    <div class="col-md-4">
                        <div class="container mt-3">                
                            <label for="requested_by" class="form-label">Approved by</label>
                            <div class="input-group mb-3">
                                <select class="form-select" name="requested_by" id="requested_by" style="width:100%"></select>                                    
                            </div>          
                        </div>   
                    </div>
                    <div class="col-md-4">
                        <div class="container mt-3">
                            <label for="prepared_by" class="form-label">Issued by</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="prepared_by" id="prepared_by" style="width:100%"></select>
                                    
                                </div>
                        </div>
                    </div>                
                    <div class="col-md-4">
                        <div class="container mt-3">                    
                            <label for="approved_by" class="form-label">Received by</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="approved_by" id="approved_by" style="width:100%"></select>
                                    
                                </div> 
                        </div>
                    </div>    
                </div>        
                
            </div>
        </div>
    </div>



    <br />
    <button type="submit" class="btn btn-success btnSave <?=GotAccess('WRS',0,0,1)?>">Save</button>
    <a href="<?= base_url('wrs') ?>" class="btn btn-secondary">Cancel</a>

    

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    const closeoutMode = <?= !empty($closeoutMode) ? 'true' : 'false' ?>;
    const closeoutOriginProjectId = <?= (int) ($closeoutProject['id'] ?? 0) ?>;
    const closeoutProjectName = <?= json_encode($closeoutProject['code'] ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    $(function(){
        // $('#effectivity_date').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#effectivity_date').on('show.datetimepicker', function() {
        //     $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        // });


        // $('#date_requested').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });
        // $('#date_requested').on('show.datetimepicker', function() {
        //     $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        // });

        // $('#date_needed').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });
        // $('#date_needed').on('show.datetimepicker', function() {
        //     $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        // });

        
    });

    $(document).ready(function() {
        if (closeoutMode) {
            $('#purpose').val('Project closeout transfer from ' + closeoutProjectName);
        }
        $('#origin_project').select2({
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
                        search: params.term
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

        $('#destination_project').select2({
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
                        search: params.term,
                        closeout: closeoutMode ? 1 : undefined,
                        exclude_id: closeoutMode ? closeoutOriginProjectId : undefined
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

        $('#requested_by').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("users/get-users")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(user => ({
                        id: user.id,
                        text: user.formatted_name
                    }))
                    };
                },
                cache: true
            }
        });

        $('#prepared_by').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("users/get-users")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(user => ({
                        id: user.id,
                        text: user.formatted_name
                    }))
                    };
                },
                cache: true
            }
        });

        $('#approved_by').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("users/get-users")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(user => ({
                        id: user.id,
                        text: user.formatted_name
                    }))
                    };
                },
                cache: true
            }
        });         
       
        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');



            $('.btnSave').prop('disabled', true);
            //save materials
            let rows = [];
            $('#itemTable tbody tr').each(function() {
                const row = $(this);

                if (row.find('.item-select').val()){
                    rows.push({
                        id: row.data('id'),                    
                        item_id: row.find('.item-select').val(),
                        qty_requested: row.find('.rquantity').text().trim(),
                        qty_issued: row.find('.iquantity').text().trim(),                        
                        remarks: row.find('.remarks').text()                        
                    }); 
                } 
            });

            var wrs = $('#wrsForm').serializeArray();
            wrs.push({ name: "requested_by", value: $("#requested_by").val()});
            wrs.push({ name: "prepared_by", value: $("#prepared_by").val()});
            wrs.push({ name: "approved_by", value: $("#approved_by").val()});
            wrs.push({ name: "purpose", value: $("#purpose").val()});            
            wrs.push({ name: "materials", value: rows});
            if (closeoutMode) {
                wrs.push({ name: "closeout_transfer", value: 1 });
                wrs.push({ name: "closeout_origin_project_id", value: closeoutOriginProjectId });
            }

            console.log("WRS",wrs);
            // return;

            $.ajax({
                url: "<?= base_url('wrs/store'); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(wrs),

                success: function(res) {
                    console.log("res", res);

                    if (res.status === 'success') {

                        if (res.warnings && res.warnings.length > 0) {
                            alert(
                                'RE-ORDER POINT WARNING:\n\n' +
                                res.warnings.join('\n')
                            );
                        }

                        window.location.href = res.closeout_url || "<?= base_url('wrs/'); ?>";

                    } else {
                        alert('Save failed. ' + res.msg);
                    }
                },

                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert('An error occurred while saving the WRS.');
                },

                complete: function() {
                    $('.btnSave').prop('disabled', false);
                }
            });

            
            // $('.btnSave').prop('disabled', false);
        });

        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('rquantity')) {
                let value = e.target.textContent;
                let clean = value.replace(/[^0-9.]/g, '');

                if (value !== clean) {
                    let selection = window.getSelection();
                    let range = selection.getRangeAt(0);
                    let pos = range.startOffset;

                    e.target.textContent = clean;

                    let newRange = document.createRange();
                    newRange.setStart(e.target.childNodes[0] || e.target, Math.min(pos, clean.length));
                    newRange.collapse(true);

                    selection.removeAllRanges();
                    selection.addRange(newRange);
                }
            }
        });

        document.addEventListener('blur', function (e) {
            if (e.target.classList.contains('rquantity')) {
                let value = e.target.textContent.trim();

                // find the same row
                let row = e.target.closest('tr');
                let target = row.querySelector('.iquantity');

                if (target) {
                    target.textContent = value;
                }
            }


        }, true); 

        $(document).on('change', '.item-select', function() {

            let row = $(this).closest('tr'); // 👈 current row
            let itemId = $(this).val();

            console.log('Item', itemId);

            // Retrieve category and unit
            $.getJSON("<?= base_url('items/get-item-info2')?>", { item_id: itemId }, function(data) {

                console.log("Item", data.unit);
                row.find('.unit').text(data.unit.name); 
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
                
                <td contenteditable="true" class="rquantity"></td>
                <td class="unit"></td>
                <td contenteditable="true" class="iquantity"></td>                
                <td contenteditable="true" class="remarks"></td>
            </tr>`;
 
            $('#itemTable tbody').append(newRow);
            initSelect2();
        });
        
        $('#addRowBtn').trigger('click'); //Initialize with one row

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
            url: "<?= base_url('wrs/delete-selected'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    // loadData();
                    // updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });

        // $(document).on('input', '.price, .quantity', function() {
        //     updateTotal();
        // });
    });
    
    function createItemDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm item-select" data-selected="${selectedId ?? ''}"></select>`;
    }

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
       
    }



</script>
<?= $this->endSection() ?>


