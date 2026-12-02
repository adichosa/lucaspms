<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
  

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="" method="post" id="stockcardForm">
        <div class="row g-3 mb-3">           
            <div class="col-12 col-md-12">
                <div class="p-3 border rounded h-100">
                    <!-- <h5 class="mb-3">Project Info</h5>
                    <p class="small text-muted">Below are the basic infor regarding the project.</p> -->
                    <div class="row">
                        <div class="col-md-3">
                            <div class=" p-2">
                                <label for="code" class="form-label">Document No</label>
                                <input type="text" class="form-control" id="document_no" name="document_no" 
                                value="<?=@session()->get('settings')['forms']['stock-cards']['doc_no']?>" placeholder="Enter document no">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class=" p-2">
                   
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                value="<?=@session()->get('settings')['forms']['stock-cards']['rev_no']?>"  placeholder="Enter revision no">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class=" p-2">
                                <label for="effectivity_date" class="form-label">Effectivity Date</label>                        
                                <div class="input-group date" id="effectivity_date">
                                    <input type="date" id="effectivity_date" name="effectivity_date"  
                                    value="<?=@session()->get('settings')['forms']['stock-cards']['eff_date']?>"  class="form-control" placeholder="YYYY-MM-DD">   
                                    <!-- <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div> -->
                                </div> 
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class=" p-2">
                                <label for="name" class="form-label">Page No</label>
                                <input type="text" class="form-control" id="page_no" name="page_no" 
                                value="<?=@$stockcard['page_no']?>" placeholder="Enter page no">
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="p-3   h-100" >
                    <!-- <h5 class="mb-3">Project Info</h5>
                    <p class="small text-muted">Below are the basic infor regarding the project.</p> -->
                    <div class="row">
                        
                        <div class="col-md-5">
                            <div class="p-2">
                                <label for="project" class="form-label">Project</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="project" id="project" style="width:100%"></select>                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-2">
                                <label for="item" class="form-label">Item</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="item" id="item" style="width:100%"></select>                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="p-2">
                                <label for="item" class="form-label">Unit</label>
                                <div class="input-group mb-3">
                                    <!-- <select class="form-select" name="item" id="item" style="width:100%"></select>    -->
                                     <select style="width:100%" class="form-select form-select-sm unit-select" ></select>                                 
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class=" p-2">
                                <label for="reorder_point" class="form-label">Re-order Point</label>
                                <input type="text" class="form-control" id="reorder_point" name="reorder_point" value="<?=@$stockcard['reorder_point']?>" placeholder="">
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
                                <input type="text" class="form-control" id="dr_no" name="dr_no" value="<?=@$stockcard['dr_no']?>" placeholder="">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="invoice_no" class="form-label">Invoice No</label>
                                <input type="text" class="form-control" id="invoice_no" name="invoice_no" value="<?=@$stockcard['invoice_no']?>" placeholder="">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="po_no" class="form-label">PO No</label>
                                <input type="text" class="form-control" id="po_no" name="po_no" value="<?=@$stockcard['po_no']?>" placeholder="">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="or_no" class="form-label">OR No</label>
                                <input type="text" class="form-control" id="or_no" name="or_no" value="<?=@$stockcard['or_no']?>" placeholder="">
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
                

                    <?=view('stock-cards/create-materials',[])?>
            </div>
        </div>
    </div>

    <br />
    <button type="submit" class="btn btn-success btnSave <?=GotAccess('Stock Card',0,0,1)?>">Save</button>
    <a href="<?= base_url('stock-cards') ?>" class="btn btn-secondary">Cancel</a>
<?= $this->endSection() ?>





<?= $this->section('scripts') ?>
<script>
    $(function(){
        // $('#effectivity_date').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });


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
        var defaultClient= new Option('<?=@$stockcard['project']['code']?>', '<?=@$stockcard['project']['id']?>', true, true);
        $('#project').append(defaultClient).trigger('change');

        
         $('#item').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("items/get-items")?>', // your backend endpoint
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
                        text: item.description
                    }))
                    };
                },
                cache: true
            }
        });  

        // Create and set the default option
        var defaultClient= new Option('<?=@$stockcard['item']['description']?>', '<?=@$stockcard['item']['id']?>', true, true);
        $('#item').append(defaultClient).trigger('change');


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
        var defaultClient= new Option('<?=@$stockcard['item']['unit']['name']?>', '<?=@$stockcard['item']['unit']['id']?>', true, true);
        $('.unit-select').append(defaultClient).trigger('change');

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            var stockcard = $('#stockcardForm').serializeArray();
            $.ajax({
                url: "<?= base_url('stock-cards/update/'.$stockcard['id']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(stockcard),
                success: function(res) {


                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        window.location.href = "<?= base_url('stock-cards/'); ?>";
                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });
        });
      
        $('#checkAll').on('change', function() {
            $('.delete-checkbox').prop('checked', this.checked);
        });

        $('#deleteSelected').on('click', function() {
            let ids = [];

            $('.delete-checkbox:checked').each(function() {
                ids.push($(this).val());
            });

            if (ids.length === 0) {
                alert('Please select at least one record to delete.');
                return;
            }

            if (!confirm('Are you sure you want to delete the selected records?')) {
                return;
            }

            $.ajax({
                url: "<?= base_url('stock-cards/delete-selected') ?>",
                type: "POST",
                data: {
                    ids: ids
                },
                dataType: "json",
                success: function(response) {

                    if (response.status === 'success') {

                        alert(response.message);

                        // Reload table
                        // loadData($('#stockcard_id').val());
                        loadData("<?=$stockcard['id']?>");
                    } else {
                        alert(response.message);
                    }

                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('An error occurred while deleting the records.');
                }
            });

        });
    });    
    


    // Load data
    function loadData(id) {
        $.getJSON("<?= base_url('stock-cards/fetch')?>",{stockcard_id:id}, function(data) {

            console.log ("Data", data);
            // return;


            let html = '';
            let prev_qty_onhand=0;
            let qty_in=0;
            let qty_out=0;
            data.forEach(row => {
                qty_in = (row.quantity>0)?row.quantity:0;
                qty_out = (row.quantity<0)?(-1*row.quantity):0;

                // prev_qty_onhand += parseFloat(qty_in) + parseFloat(-1 * qty_out);
                // prev_qty_onhand = (
                //     parseFloat(prev_qty_onhand) +
                //     parseFloat(qty_in) -
                //     parseFloat(qty_out)
                // ).toFixed(3);

                prev_qty_onhand = parseFloat(
                    (
                        parseFloat(prev_qty_onhand) +
                        parseFloat(qty_in) -
                        parseFloat(qty_out)
                    ).toFixed(3)
                );


                var disp = `<?=GotAccess('Stock Card',0,1,0)?>`;

                html += `
                <tr data-id="${row.id}" class="new-row">       
                    <td class="${disp}">
                        <input type="checkbox"
                               class="delete-checkbox "
                               value="${row.id}">
                    </td>             
                    <td>${row.date}</td>                    
                    
                    <td>${qty_in?row.ref_no:''}</td>
                    <td>${row.rir_no}</td>
                    <td>${row.supplier.name}</td>
                    <td>${row.unit_price}</td>
                    <td>${(row.reference=="WRS")?row.ref_no:''}</td>
                    <td>${row.issued_to}</td>
                    <td>${qty_in?qty_in:''}</td>
                    <td>${qty_out?qty_out:''}</td>
                    <td class="balance-onhand">${prev_qty_onhand}</td>                    
                    <td>${row.remarks}</td>
                </tr>`;


            });

            $('#itemTable tbody').html(html);
            
            
        });
    }

    loadData("<?=$stockcard['id']?>");


</script>
<?= $this->endSection() ?>


