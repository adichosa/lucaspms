<?= $this->extend('main') ?>
<?= $this->section('content') ?>
    <form action="" method="post" id="projForm">
        <div class="row g-3 mb-3">
            <!-- Left column -->
            <div class="col-12 col-md-6">
                <div class="p-3 border rounded h-100">
                    <h5 class="mb-3">Project Info</h5>
                    <p class="small text-muted">Below are the basic infor regarding the project.</p>

                    
                    <div class="mb-3">
                        <label for="code" class="form-label">Project Code</label>
                        <input type="text" class="form-control" id="code" name="code" placeholder="Enter project code" value="<?=$project['code']?>">
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Project Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter project name"  value="<?=$project['name']?>" >
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Optional description" aria-label="Description"><?=$project['description']?></textarea>
                    </div>


                    <div class="mb-3">
                        <label for="client" class="form-label">Client</label>
                        <div class="input-group">
                            <select class="" name="client" id="client" style="width:100%" ></select>
                            <!-- <button id="new_client" class="btn btn-outline-primary" type="button" target="_blank">
                                <i class="bi bi-plus"></i>
                            </button> -->
                            <!-- <button id="refresh" class="btn btn-outline-primary" type="button">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button> -->
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="contractor" class="form-label">Contractor</label>
                        <div class="input-group">
                            <select class="" name="contractor" id="contractor" style="width:100%"></select>
                            <!-- <button id="new_contractor" class="btn btn-outline-primary" type="button" target="_blank">
                                <i class="bi bi-plus"></i>
                            </button> -->
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="project_location" class="form-label">Project Location</label>
                        <input type="text" class="form-control" id="project_location" name="project_location" placeholder="Enter project location"  value="<?=$project['project_location']?>">
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                        <option value="Not Started">Not Started</option>
                        <option value="On-going">On-going</option>
                        <option value="Pending">Pending</option>
                        <option value="Finished">Finished</option>

                        </select>
                        <div class="form-text">Before finishing, reconcile remaining project stock.</div>
                        <a href="<?= base_url('projects/closeout/' . $project['id']) ?>" class="btn btn-sm btn-outline-primary mt-2">Review closeout and transfer materials</a>
                    </div>
                    
                </div>
            </div>

            <!-- Right column -->
            <div class="col-12 col-md-6">
                <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="mb-3">Dates &amp; Costs</h5>
                        <p class="small text-muted">This section show project dates and costs.</p>
                    
                        <div class="mb-3">
                            <label for="abc" class="form-label">Approved Budget Cost</label>
                            <input type="text" class="form-control" id="abc" name="abc" placeholder="" 
                            value="<?=number_format($project['abc'],2)?>">
                        </div>

                        <div class="mb-3">
                            <label for="occ" class="form-label">Original Contract Cost</label>
                            <input type="text" class="form-control" id="occ" name="occ" placeholder="" 
                            value="<?=number_format($project['occ'],2)?>">
                        </div>

                        <div class="mb-3">
                            <label for="rcc" class="form-label">Revised Contract Cost</label>
                            <input type="text" class="form-control" id="rcc" name="rcc" placeholder=""  
                            value="<?=number_format($project['rcc'],2)?>">
                        </div>

                        <div class="mb-3">
                            <label for="variance" class="form-label">Variance</label>
                            <input type="text" class="form-control" id="variance" name="variance" placeholder=""  
                            value="<?=number_format($project['variance'],2)?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="noa" class="form-label">NOA</label>
                            <div class="input-group date" id="noa">
                                <input type="text" id="noa"  name="noa" class="form-control"  
                                value="<?=$project['noa']?>" 
                                placeholder="YYYY-MM-DD">   
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                    <i class="bi bi-calendar"></i>
                                    </span>
                                </div>
                            </div>            
                        </div>

                        <div class="mb-3">
                            <label for="ntp" class="form-label">NTP</label>
                            <!-- <input type="text" id="datePicker2" class="form-control" placeholder="YYYY-MM-DD">    -->
                            <div class="input-group date" id="ntp">
                                <input type="text" id="ntp" name="ntp" class="form-control"  value="<?=$project['ntp']?>" placeholder="YYYY-MM-DD">   
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                    <i class="bi bi-calendar"></i>
                                    </span>
                                </div>
                            </div>              
                        </div>

                        <div class="mb-3">
                            <label for="contract_duration" class="form-label">Contract Duration <sub>(no. of days)</sub></label>
                            <input type="number" class="form-control" id="contract_duration" name="contract_duration"  
                            value="<?=$project['contract_duration']?>" >
                        </div>

                        <div class="mb-3">
                            <label for="suspension" class="form-label">Suspension <sub>(no. of days)</sub></label>
                            <input type="number" class="form-control" id="suspension" name="suspension"  value="<?=$project['suspension']?>" >
                        </div>

                        <div class="mb-3">
                            <label for="suspension_date" class="form-label">Suspension Date</label>
                            <!-- <input type="text" id="datePicker2" class="form-control" placeholder="YYYY-MM-DD">    -->
                            <div class="input-group date" id="suspension_date">
                                <input type="text" id="suspension_date" name="suspension_date" class="form-control"  value="<?=$project['suspension_date']?>" placeholder="YYYY-MM-DD">   
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                    <i class="bi bi-calendar"></i>
                                    </span>
                                </div>
                            </div>              
                        </div>

                        <div class="mb-3">
                            <label for="resumption_date" class="form-label">Resumption Date</label>
                            <!-- <input type="text" id="datePicker2" class="form-control" placeholder="YYYY-MM-DD">    -->
                            <div class="input-group date" id="resumption_date">
                                <input type="text" id="resumption_date" name="resumption_date" class="form-control"  value="<?=$project['resumption_date']?>" placeholder="YYYY-MM-DD">   
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                    <i class="bi bi-calendar"></i>
                                    </span>
                                </div>
                            </div>              
                        </div>

                        <div class="mb-3">
                            <label for="time_extension" class="form-label">Time Extension <sub>(no. of days)</sub></label>
                            <input type="number" class="form-control" id="time_extension" name="time_extension"  value="<?=$project['time_extension']?>">
                        </div>                    

                        <div class="mb-3">
                            <label for="rcd" class="form-label">Revised Contract Duration<sub>(no. of days)</sub></label>
                            <input type="number" class="form-control" id="rcd" name="rcd"  value="<?=$project['rcd']?>" readonly >
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-3">
        <!-- Left column -->
        <div class="col-12 col-md-12">
            <div class="p-3 border rounded h-100">
                <h5 class="mb-3">Estimated Project Cost</h5>
                <p class="small text-muted">Below are the estimated project materials.</p>

                    <?=view('projects/create-materials',[])?>
                               
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <!-- Left column -->
        <div class="col-12 col-md-12">
            <div class="p-3 border rounded h-100">
                <h5 class="mb-3">Running Project Material Cost and Labor</h5>
                <p class="small text-muted">Below are the accumulated project material cost and labor up-to-date.</p>

                    <div class="accordion" id="accordFlows">

                      <div class="accordion-item">
                        <h2 class="accordion-header">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                          data-bs-target="#materials" aria-expanded="true" aria-controls="materials">
                            Materials
                          </button>
                        </h2>
                        <div id="materials" class="accordion-collapse collapse show" data-bs-parent="#accordFlows" style="">
                          <div class="accordion-body">  
                            
                            <div class="row g-3 mb-3" >           
                                <div class="col-12 col-md-12">
                                    <div class="" >
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="p-2">
                                                
                                                    <div class="input-group mb-3">
                                                        <select class="form-select" name="mat_item" id="mat_item" style="width:100%"></select>
                                                        
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="p-2 ">
                                                    <button type="buton" class="btn btn-primary btnSearchMat ">Search</button>
                                               
                                                    <button type="buton" class="btn btn-deffault btnReset ">Reset</button>
                                                </div>
                                            </div>
                                        </div>   
                                    </div>
                                </div>
                            </div>


                            <?= view("projects/materials",['materials'=>@$project['cost']['materials']])?>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                          data-bs-target="#labor" aria-expanded="true" aria-controls="labor">
                            Labor
                          </button>
                        </h2>
                        <div id="labor" class="accordion-collapse collapse show" data-bs-parent="#accordFlows">
                          <div class="accordion-body">
                            <?=view("projects/labor",['cost'=>$project['cost']['labor']])?>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                          data-bs-target="#labor" aria-expanded="true" aria-controls="labor">
                            Miscellaneous Cost
                          </button>
                        </h2>
                        <div id="labor" class="accordion-collapse collapse show" data-bs-parent="#accordFlows">
                          <div class="accordion-body">
                            <?=view("projects/misc-cost",['misc_cost'=>$project['cost']['misc_cost']])?>
                          </div>
                        </div>
                      </div>




                    </div>
                
                
            </div>
        </div>
    </div>


    <br />
    <button type="submit" form="projForm" class="btn btn-success btnSave <?=GotAccess('RS',1,0,0)?>">Save</button>
    <a href="<?= base_url('projects') ?>" class="btn btn-secondary">Cancel</a>

    <?=view("projects/modals",[])?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>

    
    $(document).on('submit', '#clientForm', function(e) {
        e.preventDefault(); // stop normal form submit

        var $form = $(this);
        var $btn = $('#submit');
        
        // Disable button to prevent double submission
        $btn.prop('disabled', true).text('Submitting...');
    
        $.ajax({
            url: '<?=base_url("/clients/store-modal")?>',       // your CI4 controller route
            type: 'POST',
            data: $form.serialize(), // send form data
            dataType: 'json',
            success: function (response) {
            if (response.status === 'success') {
                $('#myModal').modal('hide');
            } else {
                console.log("Something went wrong saving the client!");
            }
            },
            error: function () {
            
            $('#responseMsg').html('<div class="alert alert-danger">An error occurred.</div>');
            },
            complete: function () {
            
            // Re-enable button after request completes (optional)
            $btn.prop('disabled', false).text('Submit');
            }
        });
    });

    $(document).on('submit', '#contractorForm', function(e) 
    {
        e.preventDefault(); // stop normal form submit

        var $form = $(this);
        var $btn = $('#submit');
        
        // Disable button to prevent double submission
        $btn.prop('disabled', true).text('Submitting...');
        
        $.ajax({
            url: '<?=base_url("/contractors/store-modal")?>',       // your CI4 controller route
            type: 'POST',
            data: $form.serialize(), // send form data
            dataType: 'json',
            success: function (response) {
            if (response.status === 'success') {
                $('#myModal').modal('hide');
            } else {
                console.log("Something went wrong saving the contractor!");
            }
            },
            error: function () {
            
            $('#responseMsg').html('<div class="alert alert-danger">An error occurred.</div>');
            },
            complete: function () {
            
            // Re-enable button after request completes (optional)
            $btn.prop('disabled', false).text('Submit');
            }
        });
    });

    $(function()
    {
        $('#noa').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        $('#noa').on('show.datetimepicker', function() {
            $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        });


        $('#ntp').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });

        $('#ntp').on('show.datetimepicker', function() {
            $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        });

        $('#suspension_date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        $('#suspension_date').on('show.datetimepicker', function() {
            $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        });

        $('#resumption_date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });

        $('#resumption_date').on('show.datetimepicker', function() {
            $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        });
    });


    $(document).ready(function() 
    {

        $('.btnSearchMat').on('click', function() 
        {
            console.log('Search Material button clicked!');
            
            let selectedMaterial = $('#mat_item').val();

            $('#materialTable tbody tr').each(function() {

                let material = $(this).find('td:eq(2)').text().trim();

                console.log(material,selectedMaterial);
                if (
                    selectedMaterial === '' ||
                    material === selectedMaterial
                ) {
                    $(this).show();
                } else {
                    $(this).hide();
                }

            });
        });



       
        $('.btnReset').on('click', function() {
            console.log("Reset button pressed!");
            $('#mat_item').val(null).trigger('change');

            $('#materialTable tbody tr').show();
            $('#mat_item').val('').trigger('change');
        });


        $('#mat_item').select2({
            placeholder: 'Search or select an Item',
            allowClear: true,
            width: '100%', // makes it fit input group width
            containerCssClass: 'select2-custom',
            dropdownCssClass: 'select2-custom',
            // minimumInputLength: 1,

            ajax: {
                url: '<?=base_url("items/fetch2")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                
                processResults: function (data) {
                    return {
                        results: data.results.map(item => ({
                            id: item.id,
                            text: item.text
                        }))
                    }
                },
                cache: true
            }
        });

        $('#client').select2({
            placeholder: 'Search or select client',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
            
            ajax: {
                url: '<?=base_url("clients/get-clients")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(item => ({
                        id: item.id,
                        text: item.name
                    }))
                    };
                },
                cache: true
            }
        });     

        // Create and set the default option
        var defaultClient= new Option('<?=@$project['client']['name']?>', '<?=@$project['client']['id']?>', true, true);
        $('#client').append(defaultClient).trigger('change');

        $('#contractor').select2({
            placeholder: 'Search or select contractor',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("contractors/get-contractors")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(item => ({
                        id: item.id,
                        text: item.name
                    }))
                    };
                },
                cache: true
            }
        });
        // Create and set the default option
        var defaultContractor = new Option('<?=@$project['contractor']['name']?>', '<?=@$project['contractor']['id']?>', true, true);
        $('#contractor').append(defaultContractor).trigger('change');
        
        $('#status').val('<?=$project['status']?>').trigger('change');
        

        $('#new_client').on('click', function() 
        {
            
            $('#clientmodalContent').html('<p>Loading...</p>'); // temporary loader
            console.log('here');

            // Load view via AJAX
            $.ajax({
                url: '<?=base_url("/clients/create-modal")?>',  // Your controller method
                type: 'GET',
                success: function (response) {
                    $('#clientmodalContent').html(response); // insert view content
                    $('#clientModal').modal('show');     // show modal
                },
                error: function () {
                    $('#clientmodalContent').html('<p class="text-danger">Error loading content.</p>');
                }
            });
        });

        $('#new_contractor').on('click', function() {
            
            $('#contractormodalContent').html('<p>Loading...</p>'); // temporary loader
            console.log('here');

            // Load view via AJAX
            $.ajax({
                url: '<?=base_url("/contractors/create-modal")?>',  // Your controller method
                type: 'GET',
                success: function (response) {
                    $('#contractormodalContent').html(response); // insert view content
                    $('#contractorModal').modal('show');     // show modal
                },
                error: function () {
                    $('#contractormodalContent').html('<p class="text-danger">Error loading content.</p>');
                }
            });
        });

        //compute variance
        $('#occ, #rcc').on('input', function() {
            let occ = parseMoney($('#occ').val()) || 0; // default to 0 if empty
            let rcc = parseMoney($('#rcc').val()) || 0;
            
            let variance = rcc - occ;      
            
            $('#variance').val(parseMoney(variance));
            
        });

        //compute revised contract duration
        $('#suspension, #time_extension').on('input', function() {
            let contract_duration = parseFloat($('#contract_duration').val()) || 0;
            let suspension = parseFloat($('#suspension').val()) || 0; // default to 0 if empty
            let time_extension = parseFloat($('#time_extension').val()) || 0;
            
            let rcd = suspension + time_extension + contract_duration;      
            
            $('#rcd').val(rcd);
        });

        $('#projForm').on('submit', function(e)
        {
            e.preventDefault();
            console.log('Save button pressed!');


            //save materials
            let rows = [];
            $('#itemTable tbody tr').each(function() {
                const row = $(this);


                if (row.data('id') ){
                    rows.push({
                        id: row.data('id'),
                        // name: row.find('.name-select').val(),
                        item_id: row.find('.item-select').val(),
                        amount: row.find('.amount').text().trim(),
                        unit_price: row.find('.unit_price').text().trim(),
                        quantity: row.find('.quantity').text().trim()
                    });
                }
            });

            var project = $('#projForm').serializeArray();
            

            project.push({ name: "materials", value: rows});

            console.log('project',project);
            // return;

            const $saveButton = $('.btnSave');
            $saveButton.prop('disabled', true).text('Saving...');

            $.ajax({
            url: "<?= base_url('projects/update/'.$project['id']); ?>",
            method: "POST",
            contentType: "application/json",
            dataType: "json",
            data: JSON.stringify(project),
            success: function(res) {


                console.log("res",res);
                if (res.status === 'success') {
                    
                    console.log("success");
                    window.location.href = "<?= base_url('projects/'); ?>";
                    // alert('All changes saved successfully!');
                    // loadMaterials();


                } else {
                    if (res.closeout_url && confirm((res.message || 'Remaining materials must be handled before closeout.') + '\n\nOpen project closeout now?')) {
                        window.location.href = res.closeout_url;
                    } else {
                        alert(res.message || 'Save failed.');
                    }
                }
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Unable to save this project.';
                if (xhr.responseJSON?.closeout_url && confirm(message + '\n\nOpen project closeout now?')) {
                    window.location.href = xhr.responseJSON.closeout_url;
                } else {
                    alert(message);
                }
            },
            complete: function() {
                $saveButton.prop('disabled', false).text('Save');
            }
            });

            //save project details
            // $('#projForm').submit();
        });
        /* For the Project Materials */
        
        // Select/Deselect all
        $('#selectAll').on('change', function() {
            $('.row-check').prop('checked', this.checked);
        });

        $(document).on('change', '.item-select', function () {
            let id = $(this).val();                     
            let row = $(this).closest('tr');          

            $.getJSON("<?= base_url('items/get-item-info2')?>",{item_id:id}, function(data) {
                console.log ("Item", data);
            
                row.find('.item_name').text(data.description); 
                if (data.unit){
                    row.find('.unit').text(data.unit.name); 
                }
            });
        });


        // Add new row
        $('#addRowBtn').click(function() {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td><input type="checkbox" class="row-check"></td>
                <td  class="d-none">—</td>
                
                <td>${createItemDropdown()}</td>
                <td class="item_name"></td>
                <td class="unit"></td>
                <td contenteditable="true" class="quantity"></td>
                <td contenteditable="true" class="unit_price"></td>
                <td class="amount"></td>
                
            </tr>`;
            $('#itemTable tbody').append(newRow);
            initSelect2();
            updateTotal();
        });

        // Save all rows
        $('#saveMatDetails').click(function() {
            let rows = [];
            $('#itemTable tbody tr').each(function() {
                const row = $(this);
                rows.push({
                    id: row.data('id'),
                    // name: row.find('.name-select').val(),
                    item_id: row.find('.item-select').val(),
                    amount: row.find('.amount').text().trim(),
                    quantity: row.find('.quantity').text().trim(),
                    unit_price: row.find('.unit_price').text().trim()
                });
            });

            $.ajax({
            url: "<?= base_url('projects/saveAll'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(rows),
            success: function(res) {
                if (res.status === 'success') {
                    alert('All changes saved successfully!');
                    loadMaterials();
                } else {
                    alert('Save failed.');
                }
            }
            });
        });

        // Delete selected rows
        $('#deleteSelectedBtn').click(function() {
            let selectedIds = [];

            console.log('Deleting material...');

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
            url: "<?= base_url('projects/delete-selected'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    loadMaterials(<?=$project['id']?>);
                    updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });

        $(document).on('input', '.unit_price, .quantity', function() {
            updateTotal();
        });
    
    });

    function updateTotal() {
        let total = 0;
        let amount = 0;
        $('#itemTable tbody tr').each(function() {
            const unit_price = parseMoney($(this).find('.unit_price').text()) || 0;
            const quantity = parseMoney($(this).find('.quantity').text()) || 0;

            amount = unit_price * quantity;
            total += amount;

            // $(this).find('.unit_price').text(unit_price);
            $(this).find('.amount').text(formatMoney(amount));
        });
        $('#totalPrice').text(formatMoney(total));
    }
    
    function createItemDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm item-select" data-selected="${selectedId ?? ''}"></select>`;
    }
    

    function loadMaterials(id) {        
        let html = `<div id="loader" style="margin-top:10px;" class="text-center">
            <div class="spinner-border text-dark" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <span>Loading data...</span>
          </div>`;

        $('#itemTable tbody').html("<tr><td colspan='8'>"+html+"</td></tr>");

        $.getJSON("<?= base_url('projects/fetch'); ?>",{project_id:id}, function(data) {
           
            console.log("Materials",data);
            let html = '';
            data.forEach(row => {
                // var unit = row.item.unit?row.item.unit.name:'';
                var item = row.item || {};
                var unit = item.unit ? item.unit.name : '';
                var itemName = item.name || 'Item unavailable';
                var components = item.components && item.components.trim() !== ''
                    ? item.components
                    : 'Not available';

                html += `
                <tr                 
                    data-id="${row.id}">
                    <td  class="no-toggle"><input type="checkbox" class="row-check"></td>
                    <td class="d-none">${row.id}</td>
                    <td class="w-25">${createCategoryDropdown(row.item_id)}</td>
                    <td class="item_name" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#detail-${row.id}" 
                        style="cursor:pointer">${itemName}</td>
                    <td class="unit">${unit}</td>
                    <td contenteditable="true" class="quantity">${row.qty}</td>
                    <td contenteditable="true" class="unit_price">${row.unit_price}</td>
                    <td class="amount"></td>
                </tr>
                <tr class="bg-secondary-subtle">
                    <td colspan="8" class="p-0">
                        <div class="collapse" id="detail-${row.id}">
                            <div class="p-3 component-${row.id} d-flex justify-content-center align-items-center text-center">
                                ${components}
                            </div>
                        </div>
                    </td>
                </tr>
                
                `;
            });

        $('#itemTable tbody').html(html);
        initSelect2();
        updateTotal();
        });
    }

    loadMaterials(<?=$project['id']?>);

    // Initialize Select2 for all category dropdowns
    function initSelect2() {
        $('.item-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');

            $select.select2({
                // theme: 'bootstrap5',
                
                ajax: {
                    url: "<?= base_url('items/fetch3'); ?>",
                    dataType: 'json',
                    delay: 250,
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
                $.getJSON("<?= base_url('items/fetch2'); ?>", function(data) {
                const found = data.results.find(c => c.id == selected);
                if (found) {
                    const option = new Option(found.text, found.id, true, true);
                    $select.append(option).trigger('change');
                }
                });
            }
        });
    }

    function createCategoryDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm item-select" data-selected="${selectedId ?? ''}"></select>`;
    }

</script>
<?= $this->endSection() ?>

