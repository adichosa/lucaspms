<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  

</style>
<?= $this->endSection() ?>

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
                        <input type="text" class="form-control" id="code" name="code" placeholder="Enter project code">
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Project Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter project name">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Optional description" aria-label="Description"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="client" class="form-label">Client</label>
                        <div class="input-group">
                            <select class="" name="client" id="client" style="width:100%"></select>
                            <!-- <button id="new_client" class="btn btn-outline-primary" type="button" target="_blank">
                                <i class="bi bi-plus"></i>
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
                        <input type="text" class="form-control" id="project_location" name="project_location" placeholder="Enter project location">
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                        <option value="Not Started">Not Started</option>
                        <option value="On-going">On-going</option>
                        <option value="Pending">Pending</option>
                        <option value="Finished">Finished</option>

                        </select>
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
                            <input type="number" class="form-control" id="abc" name="abc" placeholder="">
                        </div>

                        <div class="mb-3">
                            <label for="occ" class="form-label">Original Contract Cost</label>
                            <input type="number" class="form-control" id="occ" name="occ" placeholder="">
                        </div>

                        <div class="mb-3">
                            <label for="rcc" class="form-label">Revised Contract Cost</label>
                            <input type="number" class="form-control" id="rcc" name="rcc" placeholder="">
                        </div>

                        <div class="mb-3">
                            <label for="variance" class="form-label">Variance</label>
                            <input type="number" class="form-control" id="variance" name="variance" placeholder="" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="noa" class="form-label">NOA</label>
                            <div class="input-group date" id="noa">
                                <input type="text" id="noa"  name="noa" class="form-control" placeholder="YYYY-MM-DD">   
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
                                <input type="text" id="ntp" name="ntp" class="form-control" placeholder="YYYY-MM-DD">   
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                    <i class="bi bi-calendar"></i>
                                    </span>
                                </div>
                            </div>              
                        </div>

                        <div class="mb-3">
                            <label for="contract_duration" class="form-label">Contract Duration <sub>(no. of days)</sub></label>
                            <input type="number" class="form-control" id="contract_duration" name="contract_duration" >
                        </div>

                        <div class="mb-3">
                            <label for="suspension" class="form-label">Suspension <sub>(no. of days)</sub></label>
                            <input type="number" class="form-control" id="suspension" name="suspension" >
                        </div>

                        <div class="mb-3">
                            <label for="suspension_date" class="form-label">Suspension Date</label>
                            <!-- <input type="text" id="datePicker2" class="form-control" placeholder="YYYY-MM-DD">    -->
                            <div class="input-group date" id="suspension_date">
                                <input type="text" id="suspension_date" name="suspension_date" class="form-control" placeholder="YYYY-MM-DD">   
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
                                <input type="text" id="resumption_date" name="resumption_date" class="form-control" placeholder="YYYY-MM-DD">   
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                    <i class="bi bi-calendar"></i>
                                    </span>
                                </div>
                            </div>              
                        </div>

                        <div class="mb-3">
                            <label for="time_extension" class="form-label">Time Extension <sub>(no. of days)</sub></label>
                            <input type="number" class="form-control" id="time_extension" name="time_extension" >
                        </div>                    

                        <div class="mb-3">
                            <label for="rcd" class="form-label">Revised Contract Duration<sub>(no. of days)</sub></label>
                            <input type="number" class="form-control" id="rcd" name="rcd" readonly >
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
                <p class="small text-muted">Below are the estimated project cost.</p>
                    <?=view('projects/create-materials',[])?>
                
                
            </div>
        </div>
    </div>


    <br />
    <button type="submit" class="btn btn-success btnSave">Save</button>
    <a href="<?= base_url('projects') ?>" class="btn btn-secondary">Cancel</a>

    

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

    $(document).on('submit', '#contractorForm', function(e) {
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




    $(function(){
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


    $(document).ready(function() {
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

        // $('#client').next('.select2').addClass('form-control');

        // Handle custom button click
        // $('#refresh').on('click', function() {
        //     $('#client').select2('data', null); // clear data cache
        //     $('#client').empty().trigger('change'); // reset dropdown

        //     console.log('Refresh button pressed!');
        // });

        $('#new_client').on('click', function() {
            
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
            let occ = parseFloat($('#occ').val()) || 0; // default to 0 if empty
            let rcc = parseFloat($('#rcc').val()) || 0;
            
            let variance = rcc - occ;      
            
            $('#variance').val(variance);
        });

        //compute revised contract duration
        $('#suspension, #time_extension').on('input', function() {
            let contract_duration = parseFloat($('#contract_duration').val()) || 0;
            let suspension = parseFloat($('#suspension').val()) || 0; // default to 0 if empty
            let time_extension = parseFloat($('#time_extension').val()) || 0;
            
            let rcd = suspension + time_extension + contract_duration;      
            
            $('#rcd').val(rcd);
        });

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');


            //save materials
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

            var project = $('#projForm').serializeArray();

            project.push({ name: "materials", value: rows});

            console.log(project);
            $.ajax({
            url: "<?= base_url('projects/store'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(project),
            success: function(res) {


                console.log("res",res);
                if (res.status === 'success') {
                    
                    console.log("success");
                    window.location.href = "<?= base_url('projects/'); ?>";
                   


                } else {
                    alert('Save failed.');
                }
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
                row.find('.unit').text(data.unit.name); 
            });
        });


        // Add new row
        $('#addRowBtn').click(function() {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td><input type="checkbox" class="row-check"></td>
                <td class="d-none">—</td>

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

        $('#addRowBtn').click();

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
                    quantity: row.find('.quantity').text().trim()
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
                    loadData();
                } else {
                    alert('Save failed.');
                }
            }
            });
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
            url: "<?= base_url('projects/delete-selected'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                alert('Selected rows deleted successfully!');
                loadData();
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
            const unit_price = parseFloat($(this).find('.unit_price').text()) || 0;
            const quantity = parseFloat($(this).find('.quantity').text()) || 0;

            amount = unit_price * quantity;
            $(this).find('.amount').text(amount.toFixed(2));
            total += amount;
        });
        $('#totalPrice').text(total.toFixed(2));
    }

    
    function createItemDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm item-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    // Load data
    function loadData() {
        $.getJSON("<?= base_url('projects/fetch'); ?>", function(data) {
        let html = '';
        data.forEach(row => {
            // html += `
            //   <tr data-id="${row.id}">
            //     <td><input type="checkbox" class="row-check"></td>
            //     <td>${row.id}</td>
            //     <td>${createDropdown(row.name)}</td>
            //     <td>${createCategoryDropdown(row.category_id)}</td>
            //     <td contenteditable="true" class="price">${row.price}</td>
            //     <td contenteditable="true" class="quantity">${row.quantity}</td>
            //   </tr>`;

            html += `
            <tr data-id="${row.id}">
                <td><input type="checkbox" class="row-check"></td>
                <td>${row.id}</td>
                
                <td contenteditable="true" class="price">${row.name}</td>
                <td>${createCategoryDropdown(row.category_id)}</td>
                <td contenteditable="true" class="price">${row.price}</td>
                <td contenteditable="true" class="quantity">${row.quantity}</td>
            </tr>`;
        });
        $('#itemTable tbody').html(html);
        initSelect2();
        updateTotal();
        });
    }

    // loadData();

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


