<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  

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
                                <input type="text" class="form-control" id="document_no" name="document_no" value="<?=@$po['document_no']?>" placeholder="Enter document no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                value="<?=sprintf("%02d", @$po['revision_no'])?>"  placeholder="Enter revision no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">

                                <label for="effectivity_date" class="form-label">Effectivity Date</label>                        
                                <div class="input-group date" id="effectivity_date">
                                    <input type="date" id="effectivity_date" name="effectivity_date"  
                                    value="<?=@$po['effectivity_date']?>"  class="form-control" placeholder="YYYY-MM-DD">   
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
                <div class="p-3   h-100" >
                   
                    <div class="row">
                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="date" class="form-label">Date</label>                        
                                <div class="input-group date" id="date">
                                    <input type="date" id="date" name="date" value="<?=@$po['date']?>" class="form-control" placeholder="YYYY-MM-DD">   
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
                                <input type="text" class="form-control" id="po_no" name="po_no"   value="<?=@$po['po_no']?>" placeholder="">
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
                                <div class="input-group date" id="date_needed">
                                    <input type="date" id="delivery_date" name="delivery_date" value="<?=@$po['delivery_date']?>" class="form-control" placeholder="YYYY-MM-DD">   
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
                                <input type="text" class="form-control" id="terms" name="terms"   value="<?=@$po['terms']?>" placeholder="" readonly>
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
                                <textarea class="form-control" id="remarks" name="remarks"><?=@$po['remarks']?></textarea>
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
                                <input class="form-check-input" type="checkbox" value="yes" id="cancelled" 
                                name="cancelled" <?=@$po['cancelled']?'checked':''?>>
                                <label class="form-check-label" for="checkbox">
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
                                        <input type="date" id="date_cancelled" name="date_cancelled" value="<?=@$po['date_cancelled']?>"
                                        class="form-control" placeholder="YYYY-MM-DD">   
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

        <input type="hidden" name="page" id="page" value="<?= esc($page) ?>">
        <input type="hidden" name="search" id="search" value="<?= esc($search) ?>">
    </form>

    <div class="row g-3 mb-3">
        <!-- Left column -->
        <div class="col-12 col-md-12">
            <div class="p-3   h-100">
                <?=view('po/create-materials',["mode"=>"view"])?>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3" >           
        <div class="col-12 col-md-12">
            <div class="p-3   h-100" >
                <div class="row">
                    <div class="col-md-6">
                        <div class="container mt-3">
                            <label for="prepared_by" class="form-label">Prepared by</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="prepared_by" id="prepared_by" style="width:100%"></select>
                                    
                                </div>
                        </div>
                    </div>
                
                    <div class="col-md-6">
                        <div class="container mt-3">                    
                            <label for="approved_by" class="form-label">Approved by</label>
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
    
    <a href="<?= base_url('report/po/'.$po['po_no']) ?>" class="btn btn-primary" target="_blank"><i class="bi bi-printer"></i> Print</a>
    <a href="<?=base_url('po?page=')?>" class="btn btn-secondary cancel-btn">Cancel</a>

    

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

        var page = $('#page').val();
        var search = $('#search').val();
        if (search){
            $('.cancel-btn').attr('href', "<?= base_url('po') ?>?page=" + page+"&search="+search);
        }else{
            $('.cancel-btn').attr('href', "<?= base_url('po') ?>?page=" + page);
        }
        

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
        // Create and set the default option
        var defaultSupplier= new Option('<?=@$po['supplier']['name']?>', '<?=@$po['supplier']['id']?>', true, true);
        $('#supplier').append(defaultSupplier).trigger('change');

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
        // Create and set the default option
        // var defaultRS= new Option('<?=@$po['rs']['rs_no']?>', '<?=@$po['rs']['id']?>', true, true);
        // $('#rs_no').append(defaultRS).trigger('change');

       
        
        var rsList = <?= json_encode($po['rs_nos']) ?>;

        rsList.forEach(function(rs){
            var option = new Option(rs.rs_no, rs.id, true, true);
            $('#rs_no').append(option);
        });

        
        
        $("#project_code").val('<?=implode(', ',$po['projects'])?>');
        
        $('#rs_no').on('change', function() {
            console.log("RS_ID",  $('#rs_no').val());
            loadData(  $('#rs_no').val() );
        });      

        $('#rs_no').trigger('change');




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
        var defaultProject= new Option('<?=@$po['project']['code']?>', '<?=@$po['project']['id']?>', true, true);
        $('#project').append(defaultProject).trigger('change');

        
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
        // Create and set the default option
        var defaultClient= new Option('<?=@$po['prepared_by']['formatted_name']?>', '<?=@$po['prepared_by']['id']?>', true, true);
        $('#prepared_by').append(defaultClient).trigger('change');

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
        // Create and set the default option
        var defaultClient= new Option('<?=@$po['approved_by']['formatted_name']?>', '<?=@$po['approved_by']['id']?>', true, true);
        $('#approved_by').append(defaultClient).trigger('change');

        
       
        

       

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            //save materials
            let rows = [];
            $('#itemTable tbody tr').each(function() {
                const row = $(this);
                
                rows.push({
                    id: row.data('id'),                                          
                    item_id: row.find('.item_id').text(),
                    amount: row.find('.amount').text().trim(),
                    orig_qty: row.find('.orig-quantity').text().trim(),
                    qty: row.find('.quantity').text().trim(),
                    price: row.find('.price').text().trim()
                });
                
            });

            var po = $('#poForm').serializeArray();
            
            po.push({ name: "prepared_by", value: $("#prepared_by").val()});
            po.push({ name: "approved_by", value: $("#approved_by").val()});
            po.push({ name: "materials", value: rows});

            console.log("PO",po);
            // return;

            $.ajax({
                url: "<?= base_url('po/update/'.$po['po_no']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(po),
                success: function(res) {


                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        window.location.href = "<?=base_url('po?page=')?>" + $('#page').val() + "&search=" + $('#search').val();
                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });
            
        });
        /* For the Project Materials */
        

        // Select/Deselect all
        $('#selectAll').on('change', function() {
            $('.row-check').prop('checked', this.checked);
        });

        // Delete selected rows
        $('#deleteSelectedBtn').click(function() {
            let selectedIds = [];
            

            $('#itemTable tbody tr').each(function() {
                if ($(this).find('.row-check').is(':checked')) {
                    let id = $(this).data('id');

                    if (id !== '—' && id !== ''){
                        console.log(id);

                        selectedIds.push(id);
                    }else{
                        (this).remove();
                        return ;
                    }
                }
            });

            // console.log('selectedIds',selectedIds);
            // return;

            if (selectedIds.length === 0) {
                alert('Please select rows to delete.');
                return;
            }

            if (!confirm('Delete selected rows?')) return;
            //zzz
            $.ajax({
                url: "<?= base_url('po/delete-selected'); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(selectedIds),
                success: function(res) {
                    if (res.status === 'success') {


                        console.log('res',res);
                        alert('Selected rows deleted successfully!');
                        // return;

                        // console.log('xxxxxx', $('#rs_no').val());
                        
                        loadData($('#rs_no').val());
                        
                    } else {
                        alert('Delete failed.');
                    }
                }
            });
        });
        
        $(document).on('input', '.price, .quantity', function() {
            updateTotal();
        });
        
        $('input, select, textarea, button').prop('disabled', true);

        $('#discount').attr('contenteditable', false);
        $('#otherFees').attr('contenteditable', false);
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

        console.log('loadData', ids);

        const requests = ids.map(function(id) {

            const poRequest = $.getJSON(
                "<?= base_url('po/fetch2')?>",
                {
                    po_no: '<?=$po['po_no']?>',
                    rs_id: id
                }
            );

            const rsRequest = $.getJSON(
                "<?= base_url('rs/fetch')?>",
                { rs_id: id }
            );

            return Promise.all([poRequest, rsRequest]).then(function(results) {

                const poData = results[0];
                const rsData = results[1];

                console.log('PO Detail', id, poData);
                console.log('RS Detail', id, rsData);

                // Include ALL PO details, including soft-deleted ones,
                // to prevent deleted items from reappearing.
                const poItemIds = new Set(
                    poData.map(row => String(row.item_id))
                );

                // Render active PO details only.
                poData.forEach(function(row) {

                    if (Number(row.is_removed) === 1) return;

                    let brand = row.item?.brand?.name ?? '';
                    let unitName = row.item?.unit?.name ?? '';

                    html += `
                        <tr data-id="${row.id}"
                            data-rs-id="${row.rs_id ?? id}"
                            class="new-row">

                            <td><input type="checkbox" class="row-check" disabled></td>
                            <td>${row.id}</td>

                            <td style="display:none;" class="item_id">
                                ${row.item.id}
                            </td>

                            <td>${row.item.description ?? ''}</td>
                            <td>${row.item?.category?.name ?? ''}</td>
                            <td>${brand}</td>

                            <td style="display:none;" class="orig-quantity">
                                ${row.qty}
                            </td>

                            <td class="quantity">${row.qty}</td>
                            <td>${unitName}</td>
                            <td class="price">${row.price}</td>
                            <td class="amount">${row.amount}</td>
                        </tr>
                    `;
                });

                // Render remaining RS items only if they are not
                // already represented in this PO.
                rsData.forEach(function(row) {

                    const itemId = String(row.item.id);

                    if (poItemIds.has(itemId)) return;

                    const remainingQty =
                        Number(row.qty) - Number(row.qty_ordered);

                    if (remainingQty <= 0) return;

                    let brand = row.item?.brand?.name ?? '';
                    let unitName = row.item?.unit?.name ?? '';

                    html += `
                        <tr data-id=""
                            data-rs-id="${id}"
                            class="new-row">

                            <td><input type="checkbox" class="row-check" disabled></td>
                            <td>—</td>

                            <td style="display:none;" class="item_id">
                                ${itemId}
                            </td>

                            <td>${row.item.description ?? ''}</td>
                            <td>${row.item?.category?.name ?? ''}</td>
                            <td>${brand}</td>

                            <td style="display:none;" class="orig-quantity">
                                ${remainingQty}
                            </td>

                            <td class="quantity">${remainingQty}</td>
                            <td>${unitName}</td>
                            <td class="price"></td>
                            <td class="amount">${row.amount ?? ''}</td>
                        </tr>
                    `;
                });
            });
        });

        // Render only after all RS requests have completed.
        Promise.all(requests)
            .then(function() {
                $('#itemTable tbody').html(html);
                updateTotal();
            })
            .catch(function(error) {
                console.error('Error loading PO materials:', error);
                alert('Unable to load Purchase Order materials.');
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

    // var rsList = <?= json_encode($po['rs_nos']) ?>;
    // loadData( rsList );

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


