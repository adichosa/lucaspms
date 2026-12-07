<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="" method="post" id="rirForm">
        <div class="row g-3 mb-3">           
            <div class="col-12 col-md-12">
                <div class="p-3 border rounded h-100">
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="document_no" class="form-label">Document No</label>
                                <input type="text" class="form-control" id="document_no" name="document_no" 
                                placeholder="Enter document no" 
                                value="<?=@session()->get('settings')['forms']['rir']['doc_no']?>"
                                >
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="revision_no" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                placeholder="Enter revision no" 
                                value="<?=sprintf('%02d',@session()->get('settings')['forms']['rir']['rev_no'])?>" 
                                >
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">

                                <label for="effectivity_date" class="form-label">Effectivity Date</label>                        
                                <div class="input-group date" id="effectivity_date">
                                    <input type="date" id="effectivity_date" name="effectivity_date" 
                                    class="form-control" placeholder="YYYY-MM-DD" 
                                    value="<?=@session()->get('settings')['forms']['rir']['eff_date']?>"
                                    >   
                                    
                                </div> 
                            </div>
                        </div>

                        <div class="col-md-3 d-none">
                            <div class=" p-2">
                                <label for="page_no" class="form-label">Page No</label>
                                <input type="text" class="form-control" id="page_no" name="page_no" 
                                placeholder="Enter page no">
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
                                <label for="date_received" class="form-label">Date Received</label>                        
                                <div class="input-group date" id="date_received">
                                    <input type="date" id="date_received" name="date_received" class="form-control" placeholder="YYYY-MM-DD">   
                                    <!-- <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div> -->
                                </div>           
                            </div>   
                        </div>
                        <div class="col-md-2">
                            <div class=" p-2">                   
                                <label for="control_no" class="form-label">RIR No</label> 
                                    <input type="text" id="control_no" name="control_no" 
                                    class="form-control" placeholder="">   
                            </div>   
                        </div>
                        
                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="project_code" class="form-label">Project Code</label>
                                <input type="text" class="form-control" id="project_code" name="project_code" readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class=" p-2">
                   
                                <label for="supplier" class="form-label">Supplier</label>
                                <input type="text" class="form-control" id="supplier" name="supplier" readonly>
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
                                <label for="po_no" class="form-label">PO No</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="po_no" id="po_no" style="width:100%"></select>                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class=" p-1">                    
                                <label for="po_date" class="form-label">PO Date</label>                        
                                <input type="text" class="form-control" id="po_date" name="po_date" placeholder="" readonly>  
                            </div>
                        </div>                  
                       
                        <div class="col-md-2">
                            <div class=" p-1">
                                <label for="dr_no" class="form-label">SI/ DR No</label>
                                <input type="text" class="form-control" id="dr_no" name="dr_no" placeholder="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class=" p-1">
                                <label for="mrs_no" class="form-label">RS No</label>
                                <input type="text" class="form-control" id="mrs_no" name="mrs_no" placeholder="" readonly>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class=" p-1">                    
                                <label for="mrs_date" class="form-label">RS Date</label>  
                                <input type="text" id="mrs_date" name="mrs_date" class="form-control" readonly>   
                                  
                            </div>
                        </div>  
                    </div>      
                </div>
            </div>
        </div>
        
        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="p-3" > 
                    <div class="row">    
                        <div class="col-md-2">
                            <div class="p-2">
                                <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="yes" id="cancelled" name="cancelled">
                                <label class="form-check-label" for="defaultCheck1">
                                    Mark As Cancelled
                                </label>
                                </div>
                            </div>
                        </div>
                       <div class="col-md-3">
                            <div class=" p-2">
                                <label for="terms" class="form-label">Date Cancelled</label>
                                
                                <div class="input-group date" id="date_cancelled">
                                    <input type="date" id="date_cancelled" name="date_cancelled" class="form-control" placeholder="YYYY-MM-DD">   
                                    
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

                    <?=view('rir/create-materials',[])?>
                
                
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3" >           
        <div class="col-12 col-md-12">
            <div class="p-3   h-100" >
                <!-- <h5 class="mb-3">Project Info</h5>
                <p class="small text-muted">Below are the basic infor regarding the project.</p> -->
                <div class="row">
                   
                    <div class="col-md-6">
                        <div class="container mt-3">
                            <label for="inspected_by" class="form-label">Inspected by</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="inspected_by" id="inspected_by" style="width:100%"></select>
                                    
                                </div>
                        </div>
                    </div>
                
                    <div class="col-md-6">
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
    <button type="submit" class="btn btn-success btnSave">Save</button>
    <a href="<?= base_url('rir') ?>" class="btn btn-secondary">Cancel</a>

<?= $this->endSection() ?>





<?= $this->section('scripts') ?>
<script>

    $(function(){
        // $('#effectivity_date').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#date_received').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#mrs_date').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });
    });


    $(document).ready(function() {
        $('#po_no').select2({
            placeholder: 'Search or select PO No',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("po/get-po2")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {

                    // console.log('get-po2:data',params);
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    console.log('get-po2:',data);
                    return {
                    results: data.map(po => ({
                        id: po.po_no,
                        text: po.po_no+' - '+ po.code,
                        project_id: po.project_id
                    }))
                    };
                },
                cache: true
            }
        });
       
        $('#inspected_by').select2({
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

                // if (row.find('.item-select').val()){
                    rows.push({
                        // id: row.data('id'), 
                        id: '',                   
                        item_id: row.find('.item_id').text(),
                        amount: parseMoney(row.find('.amount').text().trim()),
                        qty: row.find('.quantity').text().trim(),
                        price: parseMoney(row.find('.price').text().trim())
                    });
                // }
            });

            var rir = $('#rirForm').serializeArray();
            
            rir.push({ name: "inspected_by", value: $("#inspected_by").val()});
            rir.push({ name: "approved_by", value: $("#approved_by").val()});                        
            rir.push({ name: "materials", value: rows});

            console.log("RIR",rir);

            $.ajax({
                url: "<?= base_url('rir/store'); ?>",
                method: "POST",
                contentType: "application/json",
                dataType: "json",
                data: JSON.stringify(rir),

                success: function(res) {
                    console.log("RIR response:", res);

                    if (res.status === 'success') {
                        window.location.href = "<?= base_url('rir/'); ?>";
                    } else {
                        alert('Save failed: ' + res.msg);
                    }
                },

                error: function(xhr) {
                    console.error("RIR save error:", xhr.responseText);
                    alert('Server error while saving RIR. Check the console.');
                },

                complete: function() {
                    $('.btnSave').prop('disabled', false);
                }
            });

            // $('.btnSave').prop('disabled', false);
        });

        $('#po_no').on('change', function() {
            // console.log("PO_NO",  $(this).val());
            let data = $('#po_no').select2('data')[0];

            // console.log(data.project_id);

            loadData(data.project_id,  $(this).val() );
            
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
                <td>${createCategoryDropdown()}</td>                
                <td contenteditable="true" class="quantity"></td>
                <td>${createUnitDropdown()}</td>
                <td contenteditable="true" class="price"></td>
                <td contenteditable="false" class="amount"></td>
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
                    // if (id !== '—') selectedIds.push(id);
                    // else $(this).remove();

                    $(this).remove();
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

        $(document).on('input', '.price, .quantity', function() {
            updateTotal();
        });
        
    });

    function updateTotal() {
        let total = 0;
        $('#itemTable tbody tr').each(function() {
            let amount = 0;
            const price = parseFloat($(this).find('.price').text()) || 0;
            const quantity = parseFloat($(this).find('.quantity').text()) || 0;

            amount = price*quantity;
            $(this).find('.amount').text(toMoney(amount));

            total += amount;
        });

        console.log("Total", total);
        $('#totalPrice').text(total.toFixed(2));
    }

    function loadData(project_id, po_no) {
        //Retrieve project, supplier and po info
        $.getJSON("<?= base_url('po/fetch-project2')?>",{project_id:project_id, po_no:po_no}, function(data) {
            console.log ("Project", data);

            $("#project_code").val(data.projects);
            $("#supplier").val(data.suppliers);
            $("#po_date").val(data.po_dates);
            $("#mrs_no").val(data.rss);
            $("#mrs_date").val(data.rs_dates);
        

            // return;
            let html = '';
            //Retrieve po detail 
            data.pos.forEach(function(item, index) {
                console.log(index, item);
            
                
                $.getJSON("<?= base_url('po/fetch2')?>",{po_no:item.po_no,rs_id:item.rs_id}, function(data) {
                    console.log ("PO No:"+item.po_no+" RS ID:"+item.rs_id, data);
                    // return;


                    data.forEach(row => {
                        if (row.qty - row.qty_delivered > 0){
                       
                        
                            html += `
                            <tr data-id="${row.id}" class="new-row">
                                <td><input type="checkbox" class="row-check"></td>
                                <td>—</td>
                                <td style="display:none;" class="item_id">${row.item.id}</td>
                                <td>${row.item.description}</td>                                
                                <td>${row.item?.category?.name ?? ''}</td>               
                                <td contenteditable="true" class="quantity"> ${row.qty - row.qty_delivered}</td>
                                <td>${row.item.unit.name}</td>
                                <td contenteditable="true" class="price">${row.price}</td>
                                <td class="amount">${formatMoney(row.amount)}</td>
                            </tr>`
                        }
                    });

                    $('#itemTable tbody').html(html);
                    // initSelect2();
                    updateTotal();
                    
                });
            });
        });
    }
    
    function createItemDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm item-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    function createUnitDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm unit-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    function createCategoryDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm category-select" data-selected="${selectedId ?? ''}"></select>`;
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

        $('.unit-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');

            $select.select2({
                theme: 'bootstrap5',
                ajax: {
                    url: "<?= base_url('units/fetch'); ?>",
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
                theme: 'bootstrap5',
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


