<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $project_from_rs = $rir['po']['rs']['project_id'];?>
    <form action="" method="post" id="rirForm">
        <div class="row g-3 mb-3">           
            <div class="col-12 col-md-12">
                <div class="p-3 border rounded h-100">
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="code" class="form-label">Document No</label>
                                <input type="text" class="form-control" id="document_no" name="document_no" value="<?=@$rir['document_no']?>" placeholder="Enter document no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">                   
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                value="<?=sprintf("%02d", @$rir['revision_no'])?>"  placeholder="Enter revision no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="effectivity_date" class="form-label">Effectivity Date</label>                        
                                <div class="input-group date" id="effectivity_date">
                                    <input type="date" id="effectivity_date" name="effectivity_date"  value="<?=@$rir['effectivity_date']?>"  class="form-control" placeholder="YYYY-MM-DD">   
                                    <!-- <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div> -->
                                </div> 
                            </div>
                        </div>

                        <div class="col-md-3 d-none">
                            <div class=" p-2">
                                <label for="page_no" class="form-label">Page No</label>
                                <input type="text" class="form-control" id="page_no" name="page_no"  value="<?=@$rir['page_no']?>"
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
                                    <input type="date" id="date_received" name="date_received" class="form-control" value="<?=@$rir['date_received']?>"
                                    placeholder="YYYY-MM-DD">   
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
                                <!-- <div class="input-group date" id="control_no"> -->
                                    <input type="text" id="control_no" name="control_no" 
                                    value="<?=@$rir['control_no']?>"
                                    class="form-control" placeholder="">   
                                    <!-- <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>            -->
                            </div>   
                        </div>
                        
                        
                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="project_code" class="form-label">Project Code</label>
                                <input type="text" class="form-control" id="project_code" 
                                name="project_code" readonly>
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
                            <div class=" p-2">                    
                                <label for="po_date" class="form-label">PO Date</label>                        
                                <input type="text" class="form-control" id="po_date" name="po_date" placeholder="" readonly>  
                            </div>
                        </div>                  
                       
                        <div class="col-md-2">
                            <div class=" p-2">
                                <label for="dr_no" class="form-label">SI/ DR No</label>
                                <input type="text" class="form-control" id="dr_no" name="dr_no" 
                                 value="<?=@$rir['dr_no']?>" placeholder="">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class=" p-2">
                                <label for="mrs_no" class="form-label">RS No</label>
                                <input type="text" class="form-control" id="mrs_no" name="mrs_no"  value="<?=@$rir['mrs_no']?>" 
                                placeholder="" readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class=" p-2">                    
                                <label for="mrs_date" class="form-label">RS Date</label>       
                                <input type="text" id="mrs_date" name="mrs_date" class="form-control"  value="<?=@$rir['mrs_date']?>" readonly
                                >   
                                    
                                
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
                                <input class="form-check-input" type="checkbox" value="yes" 
                                id="cancelled" name="cancelled" <?=@$rir['cancelled']?'checked':''?>>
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
                                        <input type="date" id="date_cancelled" name="date_cancelled" 
                                        class="form-control" placeholder="YYYY-MM-DD"
                                        value="<?=$rir['date_cancelled']?>">   
                                        
                                    </div>  
                                
                                
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" name="page" id="page" value="<?= esc($page) ?>">
        <input type="hidden" name="search" id="search" value="<?= esc($search) ?>">
        <input type="hidden" name="project" id="project" value="<?= esc($project) ?>">
    </form>

    <div class="row g-3 mb-3">
        <!-- Left column -->
        <div class="col-12 col-md-12">
            <div class="p-3   h-100">
                <?=view('rir/create-materials',[])?>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3" >           
        <div class="col-12 col-md-12">
            <div class="p-3   h-100" >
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
    <button type="submit" class="btn btn-success btnSave" <?=GotAccess('RIR',0,0,1,$rir['id'])?>><i class="bi bi-save"></i> Save</button>
    <!-- <a href="<?= base_url('report/rir/'.$rir['control_no']) ?>" class="btn btn-primary" target="_blank"><i class="bi bi-printer"></i> Print</a> -->
        
    <a href="<?= base_url('rir/?page='.$page.'&search='.$search.'&project='.$project) ?>" class="btn btn-secondary cancel-btn">Cancel</a>

    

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

        // $('#date_needed').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });  
        
    });


    $(document).ready(function() {
        var page = $('#page').val();
        var search = $('#search').val();
        // var search = $('#search').val() === '00000' ? '' : $('#search').val();
        var project = "<?=($project=='00000')?'':$project?>";

        console.log("project", project);
        
        if (search){
            search = $('#search').val() === '00000' ? '' : $('#search').val();
            $('.cancel-btn').attr('href', "<?= base_url('rir') ?>?page=" + page+"&search="+search+"&project="+project);


            //Get project detail if project_id is not available


        }else{

            $('.cancel-btn').attr('href', "<?= base_url('rir') ?>?page=" + page+"&search=&project="+project);
        }
         
        if (project){
            $('.cancel-btn').attr('href', "<?= base_url('rir') ?>?page=" + page+"&search="+search+"&project="+project);
        }

        $(document).on('input', '.price, .quantity', function() {
            updateTotal();
        });

        $('#po_no').select2({
            placeholder: 'Search or select RS No',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("po/get-po2")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(po => ({
                        id: po.po_no,
                        text: po.po_no
                    }))
                    };
                },
                cache: true
            }
        });
        // Create and set the default option
        var defaultRS= new Option('<?=$rir['po']['po_no']?>', '<?=$rir['po']['po_no']?>', true, true);
        $('#po_no').append(defaultRS).trigger('change');
        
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
        // Create and set the default option
        var defaultClient= new Option('<?=@$rir['inspected_by']['formatted_name']?>', '<?=@$rir['inspected_by']['id']?>', true, true);
        $('#inspected_by').append(defaultClient).trigger('change');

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
        var defaultClient= new Option('<?=@$rir['approved_by']['formatted_name']?>', '<?=@$rir['approved_by']['id']?>', true, true);
        $('#approved_by').append(defaultClient).trigger('change');

        $('#po_no').on('change', function() {
            console.log("PO_ID",  $('#po_no').val());
            // loadData(  $('#rs_no').val() );
            loadData("<?=$rir['id']?>");
            
        });      

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            //save materials
            let rows = [];
            $('#itemTable tbody tr').each(function() {
                const row = $(this);
                

                rows.push({
                    id: row.data('id'),                                          
                    item_id: row.find('.item_id').text(),
                    amount: parseMoney(row.find('.amount').text().trim()),
                    qty: row.find('.quantity').text().trim(),
                    orig_qty: row.find('.orig-quantity').text().trim(),
                    price: parseMoney(row.find('.price').text().trim())
                });
            });

            var rir = $('#rirForm').serializeArray();
            
            rir.push({ name: "inspected_by", value: $("#inspected_by").val()});
            rir.push({ name: "approved_by", value: $("#approved_by").val()});
            rir.push({ name: "materials", value: rows});

            console.log("RIR",rir);

            // return;
            $.ajax({
                url: "<?= base_url('rir/update/'.$rir['control_no']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(rir),
                success: function(res) {

                    console.log("res",res);
                    // return;

                    if (res.status === 'success') {
                        console.log("success");    
                        window.location.href = "<?=base_url('rir?page=')?>" + $('#page').val() + "&search=" + $('#search').val()+"&project=" + $('#project').val();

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
            url: "<?= base_url('rir/delete-selected'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    loadData("<?=$rir['id']?>");
                   
                    // updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });
    });

    function updateTotal() {
        let total = 0;
        $('#itemTable tbody tr').each(function() {
            let amount = 0;
            const price = parseMoney($(this).find('.price').text()) || 0;
            const quantity = parseMoney($(this).find('.quantity').text()) || 0;

            amount = price*quantity;
            $(this).find('.amount').text(formatMoney(amount));

            total += amount;
        });

        console.log("Total", total);
        $('#totalPrice').text(total.toFixed(2));
      
    }

    // function formatMoney(amount) {
    //     return amount.toLocaleString('en-PH', {
    //         minimumFractionDigits: 2,
    //         maximumFractionDigits: 2
    //     });
    // }

    
    
    function createItemDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm item-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    function createUnitDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm unit-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    function createCategoryDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm category-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    // Load data
    function loadData(rir_id,po_id=null, project=null) {
        //Retrieve project, supplier and po info
        $.getJSON("<?= base_url('po/fetch-project')?>",{po_id:po_id}, function(data) {
            console.log ("Project", data);
            
            $("#project_code").val(data.project.code);
            $("#supplier").val(data.supplier.name);
            $("#po_date").val(data.po.date);
        });


        $.getJSON("<?= base_url('rir/fetch')?>",{rir_id:rir_id,project:project}, function(data) {
            console.log ("RIR", data);

            // return;

            let html = '';
            
            data.forEach(row => {
                let unit_name = '';
                // if (Object.values(row.unit).length > 0) {
                if (row.unit) unit_name= row.unit.name;
                html += `
                <tr data-id="${row.id}" class="new-row">
                        <td><input type="checkbox" class="row-check"></td>
                        <td>${row.id}</td>
                        <td style="display:none;" class="item_id">${row.item.id}</td>
                        <td>${row.item.description}</td>
                        <td>${row.item?.category?.name ?? ''}</td>            
                        <td style="display:none;" class="orig-quantity"> ${row.qty}</td>   
                        <td contenteditable="true" class="quantity"> ${row.qty}</td>
                        <td>${unit_name}</td>
                        <td contenteditable="true" class="price">${formatMoney(row.price)}</td>
                        <td class="amount">${formatMoney(row.amount)}</td>
                    </tr>`
            });

            $('#itemTable tbody').html(html);
            initSelect2();
        });
    }


    console.log('RIR ID', "<?=$rir['id']?>");
    console.log('PO ID', "<?=$rir['po_id']?>");
    

    loadData("<?=$rir['id']?>","<?=$rir['po_id']?>", "<?=$project_from_rs?>");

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


