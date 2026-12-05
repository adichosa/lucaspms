<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
.select2-results__option div{
    display:flex;
}

.select2-results__option span:first-child{
    width:150px;
    font-weight:bold;
}

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="" method="post" id="poForm">
        <div class="row g-3 mb-3">           
            <div class="col-12 col-md-12">
                <div class="p-3 border rounded h-100">
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="code" class="form-label">Document No</label>
                                <input type="text" class="form-control" id="document_no" name="document_no" 
                                value="<?=@session()->get('settings')['forms']['po']['doc_no']?>"
                                placeholder="Enter document no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                value="<?=sprintf('%02d',@session()->get('settings')['forms']['po']['rev_no'])?>" 
                                placeholder="Enter revision no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">

                                <label for="effectivity_date" class="form-label">Effectivity Date</label>                        
                                <div class="input-group date" id="effectivity_date">
                                    <input type="date" id="effectivity_date" name="effectivity_date" 
                                    class="form-control" 
                                    value="<?=@session()->get('settings')['forms']['po']['eff_date']?>"
                                    placeholder="YYYY-MM-DD">   
                                    
                                </div> 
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
                                <label for="date" class="form-label">Date</label>                        
                                <div class="input-group date" id="date">
                                    <input type="date" id="date" name="date" class="form-control" placeholder="YYYY-MM-DD">   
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
                                <label for="rs_no" class="form-label">RS No</label>
                                <div class="input-group mb-3">
                                    <!-- <select class="form-select" name="rs_no" id="rs_no" style="width:100%"></select> -->
                                    <select class="form-select" name="rs_no" id="rs_no" 
                                    style="width:100%" multiple="multiple"></select> 
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="project_code" class="form-label">Project Code</label>
                                <input type="text" class="form-control" id="project_code" name="project_code" readonly>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class=" p-2">                   
                                <label for="po_no" class="form-label">PO No</label>
                                <input type="text" class="form-control" id="po_no" name="po_no" placeholder="">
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
                        <div class="col-md-4">
                            <div class=" p-2">                    
                                <label for="delivery_date" class="form-label">Delivery Date</label>                        
                                <div class="input-group date" id="delivery_date">
                                    <input type="date" id="delivery_date" name="delivery_date" class="form-control" placeholder="YYYY-MM-DD">   
                                    <!-- <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div> -->
                                </div>  
                            </div>
                        </div>                  
                        <div class="col-md-4">
                            <div class="p-2">
                                <label for="supplier" class="form-label">Supplier</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="supplier" id="supplier" style="width:100%"></select>                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="terms" class="form-label">Terms</label>
                                <input type="text" class="form-control" id="terms" name="terms" placeholder="" readonly>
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

                        <div class="col-md-12">
                            <div class=" p-2">                    
                                <label for="terms" class="form-label">Remarks</label>
                                <textarea class="form-control" id="remarks" name="remarks"></textarea>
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
                                    <!-- <input type="text" class="form-control" id="date_cancelled" name="date_cancelled" placeholder="YYYY-MM-DD"> -->
                                    <div class="input-group date" id="date_cancelled">
                                        <input type="date" id="date_cancelled" name="date_cancelled" class="form-control" placeholder="YYYY-MM-DD">   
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
                <!-- <h5 class="mb-3">Estimated Project Materials</h5>
                <p class="small text-muted">Below are the estimated project materials.</p> -->

                    <?=view('po/create-materials',[])?>
                
                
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
                            <label for="prepared_by" class="form-label">Prepared by</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="prepared_by" id="prepared_by" style="width:100%"></select>
                                    <!-- <button id="new_project" class="btn btn-outline-primary" type="button" target="_blank">
                                        <i class="bi bi-plus"></i>
                                    </button> -->
                                </div>
                        </div>
                    </div>
                
                    <div class="col-md-6">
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
    <button type="submit" class="btn btn-success btnSave">Save</button>
    <a href="<?= base_url('po') ?>" class="btn btn-secondary">Cancel</a>

    

<?= $this->endSection() ?>





<?= $this->section('scripts') ?>
<script>

    $(function(){
        // $('#effectivity_date').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#date').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#delivery_date').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#date_cancelled').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });
    });


    $(document).ready(function() {

        $('#supplier').select2({
            placeholder: 'Search or select supplier',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        

            ajax: {
                url: '<?=base_url("suppliers/get-suppliers")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(supplier => ({
                        id: supplier.id,
                        text: supplier.name
                    }))
                    };
                },
                cache: true
            }
        });

        $('#rs_no').select2({
            placeholder: 'Search or select RS No',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("rs/get-rs")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(rs => ({
                        id: rs.id,
                        text: rs.rs_no + ' - ' + rs.code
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

            // //save materials
            // let rows = [];
            // $('#itemTable tbody tr').each(function() {
            //     const row = $(this);

            //     // if (row.find('.item-select').val()){
            //         rows.push({
            //             // id: row.data('id'), 
            //             id: '',                   
            //             item_id: row.find('.item_id').text(),
            //             amount: row.find('.amount').text().trim(),
            //             qty: row.find('.quantity').text().trim(),
            //             price: row.find('.price').text().trim()
            //         });
            //     // }
            // });

            let rows = [];

            $('#itemTable tbody tr').each(function() {
                const row = $(this);

                rows.push({
                    id: '',
                    rs_id: row.attr('data-rs-id'),
                    item_id: row.find('.item_id').text().trim(),
                    amount: row.find('.amount').text().trim(),
                    qty: row.find('.quantity').text().trim(),
                    price: row.find('.price').text().trim()
                });
            });

            var po = $('#poForm').serializeArray();
            
            po.push({ name: "prepared_by", value: $("#prepared_by").val()});
            po.push({ name: "approved_by", value: $("#approved_by").val()});                        
            po.push({ name: "materials", value: rows});
            po.push({ name: "discount", value: $("#discount").text().trim()});
            po.push({ name: "other_fees", value: $("#otherFees").text().trim()});

            console.log("PO",po);
            // return ;


            $.ajax({
                url: "<?= base_url('po/store'); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(po),
                success: function(res) {
                    console.log("res",res);
                    if (res.status === 'success') { 
                        
                        console.log("PO saved successfully!");
                        window.location.href = "<?= base_url('po/'); ?>";
                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });

            $('.btnSave').prop('disabled', false);
        });

        $('#rs_no').on('change', function() {
            console.log("RS_ID",  $('#rs_no').val());
            loadData(  $('#rs_no').val() );

            
        });

        $('#supplier').on('change', function() {
            console.log("Supplier",  $('#supplier').val());
            
            
            $.getJSON("<?= base_url('suppliers/fetch-supplier-info')?>",{id:$(this).val()}, function(data) {
                console.log ("Supplier", data);
                $("#terms").val(data.terms);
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
                <td>${createCategoryDropdown()}</td>                
                <td contenteditable="true" class="quantity"></td>
                <td>${createUnitDropdown()}</td>
                <td contenteditable="true" class="price"></td>
                <td contenteditable="false" class="amount"></td>
            </tr>`;

            $('#itemTable tbody').append(newRow);
            initSelect2();
        });

        //populate table with default five rows
        // for(i=1;i<=5;i++){
        //     $('#addRowBtn').click(); //Initialize with one row
        // }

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


        $(document).on('input', '.price, .quantity, #otherFees, #discount', function() {
            updateTotal();
        });
        
    });
 
   

    function updateTotal() {
        let total = 0;
        let discount = parseFloat($('#discount').text()) || 0;
        let otherFees = parseFloat($('#otherFees').text()) || 0;

        $('#itemTable tbody tr').each(function() {
            let amount = 0;
            const price = parseFloat($(this).find('.price').text()) || 0;
            const quantity = parseFloat($(this).find('.quantity').text()) || 0;

            amount = parseMoney(price)*parseMoney(quantity);
            $(this).find('.amount').text(formatMoney(amount));

            total += amount;
        });

        total = total - parseMoney(discount) + parseMoney(otherFees);

        console.log("Total", total);
        $('#totalPrice').text(formatMoney(total));
    }

    function loadData(ids) {
        let html = '';
        $('#itemTable tbody').html(html);

        let p=[];    
        console.log('loadData', ids);
        ids.forEach(function(id, index) {
            console.log(index, id);
        

            //Retrieve project code
           
            $.getJSON("<?= base_url('rs/fetch-project')?>",{rs_id:id}, function(data) {
                console.log ("Project", data);
                p.push(data.code);

                $("#project_code").val(p.join(', '));
            });

            

            //Retrieve RS detail 
            $.getJSON("<?= base_url('rs/fetch')?>",{rs_id:id}, function(data) {
                console.log ("RS Detail", data);

                
                
                data.forEach(row => {
                    if (row.qty - row.qty_ordered > 0){
                    
                        let brand = ((row.item.brand) != null)?  row.item.brand.name:'';
                        html += `
                        <tr data-id="${row.id}" data-rs-id="${id}" class="new-row">
                            <td><input type="checkbox" class="row-check"></td>
                            <td>—</td>
                            <td style="display:none;" class="item_id">${row.item.id}</td>
                            <td>${row.item.description}</td>
                            <td>${row.item?.category?.name ?? ''}</td>    
                            <td>${brand}</td>            
                            <td contenteditable="true" class="quantity"> ${row.qty - row.qty_ordered}</td>
                            <td>${row.item.unit.name}</td>
                            <td contenteditable="true" class="price"></td>
                            <td class="amount">${row.amount}</td>
                        </tr>`
                    }
                });

                $('#itemTable tbody').html(html);
                // initSelect2();
                updateTotal();
                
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


