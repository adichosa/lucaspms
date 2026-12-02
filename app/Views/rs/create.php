<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="" method="post" id="rsForm">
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
                                value="<?=@session()->get('settings')['forms']['rs']['doc_no']?>"
                                placeholder="Enter document no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                value="<?=sprintf('%02d',@session()->get('settings')['forms']['rs']['rev_no'])?>"
                                placeholder="Enter revision no">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class=" p-2">                               

                                <label for="effectivity_date" class="form-label">Effectivity Date</label>                                
                                <div class="input-group date" id="effectivity_date">
                                    <input type="date" id="effectivity_date" name="effectivity_date" 
                                    value="<?=@session()->get('settings')['forms']['rs']['eff_date']?>"
                                    class="form-control" placeholder="">   
                                    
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
                        <div class="col-md-4">
                            <div class="p-2">
                                <label for="jo_no" class="form-label">JO No.</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="jo_no" id="jo_no" style="width:100%"></select>
                                    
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
                                <!-- <label for="date_requested" class="form-label">Date Requested</label>                        
                                <div class="input-group date" id="date_requested">
                                    <input type="text" id="date_requested" name="date_requested" 
                                    class="form-control" placeholder="">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>            -->


                                <label for="date_requested" class="form-label">Date Requested</label>                                
                                <div class="input-group date" id="">
                                    <input type="date" id="date_requested" name="date_requested" 
                                    class="form-control" placeholder="">   
                                    
                                </div> 
                            </div>   
                        </div>                       
                        <div class="col-md-3">
                            <div class="p-2">
                                <label for="project" class="form-label">Project</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="project" id="project" style="width:100%"></select>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3"> 
                            <div class=" p-2">
                   
                                <label for="name" class="form-label">RS No</label>
                                <input type="text" class="form-control" id="rs_no" name="rs_no" placeholder="Enter rs no">
                            </div>
                        </div>
                 
                        <div class="col-md-3">
                            <div class=" p-2">                    
                                <!-- <label for="date_needed" class="form-label">Date Needed</label>                        
                                <div class="input-group date" id="date_needed">
                                    <input type="text" id="date_needed" name="date_needed" class="form-control" placeholder="">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>   -->

                                <label for="date_requested" class="form-label">Date Needed</label>                                
                                <div class="input-group date" id="">
                                    <input type="date" id="date_needed" name="date_needed" 
                                    class="form-control" placeholder="">   
                                    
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
                      
                        <div class="col-md-4">
                            <div class="p-2">
                                <label for="truck_no" class="form-label">EC/ Truck No.</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="truck_no" id="truck_no" style="width:100%"></select>                                    
                                </div>
                            </div>
                        </div>
                 
                        <div class="col-md-4">
                            <div class=" p-2">                    
                                <label for="equipment_operator" class="form-label">Equipment Operator</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="equipment_operator" id="equipment_operator" style="width:100%"></select>                                    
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
                        <div class="col-md-2">
                            <div class="p-2">
                                <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="yes" 
                                id="cancelled" name="cancelled" <?=@$rs['cancelled']?'checked':''?>>
                                <label class="form-check-label" for="defaultCheck1">
                                    Mark As Cancelled
                                </label>
                                </div>
                            </div>
                            
                        </div>
                       <div class="col-md-3">
                                <div class=" p-2">                                   
                                
                                    <label for="date_cancelled" class="form-label">Date Cancelled</label>                                
                                    <div class="input-group date" id="date_cancelled">
                                        <input type="date" id="date_cancelled" name="date_cancelled"
                                        class="form-control"
                                        value="<?= (!empty($rs['date_cancelled']) && $rs['date_cancelled'] != '0000-00-00')
                                            ? date('Y-m-d', strtotime($rs['date_cancelled']))
                                            : '' ?>">  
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
                <!-- <h5 class="mb-3">Estimated Project Materials</h5>
                <p class="small text-muted">Below are the estimated project materials.</p> -->

                    <?=view('rs/create-materials',[])?>
                
                
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3" >           
        <div class="col-12 col-md-12">
            <div class="p-3   h-100" >
                <!-- <h5 class="mb-3">Project Info</h5>
                <p class="small text-muted">Below are the basic infor regarding the project.</p> -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="container mt-3">                
                            <label for="requested_by" class="form-label">Requested by</label>
                            <div class="input-group mb-3">
                                <select class="form-select" name="requested_by" id="requested_by" style="width:100%"></select>                                    
                            </div>          
                        </div>   
                    </div>
                    <div class="col-md-4">
                        <div class="container mt-3">
                            <label for="prepared_by" class="form-label">Prepared by</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="prepared_by" id="prepared_by" style="width:100%"></select>
                                    <!-- <button id="new_project" class="btn btn-outline-primary" type="button" target="_blank">
                                        <i class="bi bi-plus"></i>
                                    </button> -->
                                </div>
                        </div>
                    </div>
                
                    <div class="col-md-4">
                        <div class="container mt-3">                    
                            <label for="approved_by" class="form-label">Approved by</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="approved_by" id="approved_by" style="width:100%"></select>
                                    <!-- <button id="new_project" class="btn btn-outline-primary" type="button" target="_blank">
                                        <i class="bi bi-plus"></i>
                                    </button> -->
                                </div> 
                        </div>
                    </div>    
                </div>        
                
            </div>
        </div>
    </div>



    <br />
    <button type="submit" class="btn btn-success btnSave <?=GotAccess('RS',0,0,1)?>"><i class="bi bi-save"></i> Save</button>
    <a href="<?= base_url('rs') ?>" class="btn btn-secondary">Cancel</a>

    

<?= $this->endSection() ?>





<?= $this->section('scripts') ?>
<script>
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

        $('#jo_no').select2({
            placeholder: 'Search or select JO',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("jo/get-jo")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(jo => ({
                        id: jo.id,
                        text: jo.jo_no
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

        $('#truck_no').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("equipments/get-equipments")?>', // your backend endpoint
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
                        text: user.code
                    }))
                    };
                },
                cache: true
            }
        });

        $('#equipment_operator').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("equipment-operators/get-equipmentoperators")?>', // your backend endpoint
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
                        text: user.name
                    }))
                    };
                },
                cache: true
            }
        });
       
        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            //save materials
            let rows = [];
            $('#itemTable tbody tr').each(function() {
                const row = $(this);
               

                // console.log("Unit ID",row.find('.unit_id').attr('unit-id'));
                // return;


                let unit_id = row.find('.unit-select').val();

                if (!unit_id) {
                    unit_id = row.find('.unit_id').attr('unit-id');
                    console.log('Unit', 'label');
                } else {
                    console.log('Unit', 'select');
                }

                if (row.find('.item-select').val()){
                    rows.push({
                        id: row.data('id'),                    
                        item_id: row.find('.item-select').val(),
                        unit_id: unit_id,
                        qty: row.find('.quantity').text().trim(),
                        remarks: row.find('.remarks').text(),
                    });
                }else{
                    rows.push({
                        id: row.data('id'),                    
                        item_id: row.find('.item_id').text().trim(),
                        unit_id: unit_id,
                        qty: row.find('.quantity').text().trim(),
                        remarks: row.find('.remarks').text(),
                    });
                }
            });

            var rs = $('#rsForm').serializeArray();
            rs.push({ name: "requested_by", value: $("#requested_by").val()});
            rs.push({ name: "prepared_by", value: $("#prepared_by").val()});
            rs.push({ name: "approved_by", value: $("#approved_by").val()});
            rs.push({ name: "purpose", value: $("#purpose").val()});            
            rs.push({ name: "materials", value: rows});

            console.log("RS",rs);

            // return;
            $.ajax({
                url: "<?= base_url('rs/store'); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(rs),
                success: function(res) {


                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");

                        // return;

                        window.location.href = "<?= base_url('rs/'); ?>";
                    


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
                <td class="category align-middle"></td> 
                <td>${createUnitDropdown()}</td>
                <td contenteditable="true" class="quantity align-middle"></td>               
                <td class="po_no align-middle"></td>
                <td contenteditable="true" class="remarks align-middle"></td>
            </tr>`;

            $('#itemTable tbody').append(newRow);
            initSelect2();
        });

        //populate table with default five rows       
        $('#addRowBtn').click(); //Initialize with one row
        
       
        
        $('#jo_no').on('change', function() {
            console.log("JO_ID",  $('#jo_no').val());

            $('#itemTable tbody').html('');

            if ($('#jo_no').val() === null || $('#jo_no').val() === '') {
                $('#project').prop('disabled', false);
                $('#truck_no').prop('disabled', false);
                $('#equipment_operator').prop('disabled', false);
                

                loadData();
            }else{
                $('#project').prop('disabled', true);
                $('#truck_no').prop('disabled', true);
                $('#equipment_operator').prop('disabled', true);
                console.log("With JO");

                loadData(  $('#jo_no').val() );
            }
        });

        $(document).on('change', '.item-select', function () {
            let id = $(this).val();  
            let row = $(this).closest('tr');  

            $.getJSON("<?= base_url('items/get-item-info2')?>",{item_id:id}, function(data) {
                console.log ("Item", data);

                let unit_id = 0;

                if (data.unit){
                    console.log('Option 1');
                    unit_id = data.unit.id;
                }else{
                    console.log('Option 2');
                    unit_id = data.unit_id;
                }
                console.log('unit_id: ', unit_id);  
                console.log('datatype: ', typeof unit_id); 
                
                row.find('.category').text(data.category.name); 


                

                //set the default unit coming from the item
                let unitSelect = row.find('.unit-select');

                if (data.unit) {
                    let option = new Option(
                        data.unit.name,   // text
                        data.unit.id,     // value
                        true,
                        true
                    );

                    unitSelect.empty();      // optional
                    unitSelect.append(option).trigger('change');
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
            url: "<?= base_url('rs/delete-selected'); ?>",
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

    function updateTotal() {
        let amount = 0;
        $('#itemTable tbody tr').each(function() {
            const price = parseFloat($(this).find('.price').text()) || 0;
            const quantity = parseFloat($(this).find('.quantity').text()) || 0;
            amount = price * quantity;

            $(this).find('.amount').text(amount.toFixed(2));
        });

        
    }

    function loadData(id=null) {
        console.log("JO",id);

        if (id !== null){
            //Retrieve project code
            $.getJSON("<?= base_url('jo/fetch-project')?>",{jo_id:id}, function(data) {
                console.log ("Project", data);
            
                var defaultClient= new Option(data.code, data.id, true, true);
                $('#project').append(defaultClient).trigger('change');

                defaultClient= new Option(data.equipment.code, data.equipment.id, true, true);
                $('#truck_no').append(defaultClient).trigger('change');

                defaultClient= new Option(data.driver.name, data.driver.id, true, true);
                $('#equipment_operator').append(defaultClient).trigger('change');
            });

            //Retrieve RS detail 
            $.getJSON("<?= base_url('jo/fetch')?>",{jo_id:id}, function(data) {
                console.log ("Data", data);

                let html = '';
                
                data.forEach(row => {
                    // if (row.qty - row.qty_ordered > 0){

                    //zzz
                    //<td>${createItemDropdown()}</td>
                    // <td class="category"></td> 
                    // <td>${createUnitDropdown()}</td>
                        html += `
                        <tr data-id="" class="new-row">
                            <td><input type="checkbox" class="row-check"></td>
                            <td>—</td>
                            <td style="display:none;" class="item_id">${row.item.id}</td>
                            <td>${row.item.description}</td>
                            <td>${row.item && row.item.category ? row.item.category.name : ''}</td>       
                            <td style='width:150px;' class="unit_id" unit-id="${row.item.unit.id}">${row.item.unit.name}</td>                                   
                            <td contenteditable="true" class="quantity"> ${row.qty}</td>
                            <td class="po_no"></td>
                            <td contenteditable="true" class="remarks">${row.remarks?row.remarks:''}</td>
                        </tr>`

                  
                    // }
                });

                $('#itemTable tbody').html(html);
                
                // updateTotal();
                
            });
        }else{
            $('#addRowBtn').trigger("click");
        }
    }
    
    function createItemDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm item-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    function createUnitDropdown(selectedId = null) {
        return `<select style="width:100%" class="form-select form-select-sm unit-select" data-selected="${selectedId ?? ''}"></select>`;
    } 

    // Initialize Select2 for all category dropdowns
    function initSelect2() {
        $('.item-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');
            

            $select.select2({
                // theme: 'bootstrap5',
                ajax: {
                    url: "<?= base_url('items/fetch2'); ?>",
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
                $.getJSON("<?= base_url('items/fetch2'); ?>", function(data) {
                const found = data.results.find(c => c.id == selected);
                if (found) {
                    const option = new Option(found.text, found.id, true, true);
                    $select.append(option).trigger('change');
                }
                });
            }
        });

        $('.unit-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');

            $select.select2({
                // theme: 'bootstrap5',
                ajax: {
                    url: "<?= base_url('units/fetch'); ?>",
                    dataType: 'json',
                    // delay: 250,
                    // processResults: data => data,

                    processResults: function (data) {
                        console.log(data);
                        console.log(typeof data);
                        console.log(Array.isArray(data));

                        return data;
                    },

                    data: function (params) {
                        return {
                        search: params.term // search term from user input
                        };
                    },
                        
                   
                }
            });

            if (selected) {
                $.getJSON("<?= base_url('units/fetch'); ?>", function(data) {
                const found = data.results.find(c => c.id == selected);
                if (found) {
                    const option = new Option(found.text, found.id, true, true);
                    $select.append(option).trigger('change');
                }
                });
            }
        });

        $('.category-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');

            $select.select2({
                // theme: 'bootstrap5',
                ajax: {
                    url: "<?= base_url('categories/fetch'); ?>",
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
                $.getJSON("<?= base_url('categories/fetch'); ?>", function(data) {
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


