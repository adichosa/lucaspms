<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="" method="post" id="misccostForm">
        
        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="p-3   h-100" >
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="date" class="form-label">Date</label>                        
                                <div class="input-group date" id="date">
                                    <input type="text" id="date" name="date" class="form-control" 
                                    value="<?=@$misc_cost['date']?>" placeholder="YYYY-MM-DD">   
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
                                <label for="invoice_no" class="form-label">Invoice No</label>
                                <input type="text" name="invoice_no" id="invoice_no" 
                                value = "<?=@$misc_cost['invoice_no']?>" 
                                class="form-control" />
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

                    <?=view('misc-cost/create-materials',[])?>
                
                
            </div>
        </div>
    </div>
    <br />
    <button type="submit" class="btn btn-success btnSave <?=GotAccess('Misc Cost',0,0,1)?>">Save</button>
    <a href="<?= base_url('misc-cost') ?>" class="btn btn-secondary">Cancel</a>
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
        var defaultClient= new Option('<?=@$misc_cost['project']['code']?>', '<?=@$misc_cost['project']['id']?>', true, true);
        $('#project').append(defaultClient).trigger('change');       

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            //save materials
            let rows = [];
            $('#itemTable tbody tr').each(function() {
                const row = $(this);
                if (row.find('.particular').text().trim() != ''){
                    rows.push({
                        id: row.data('id'),                    
                        particular: row.find('.particular').text(),
                        amount: row.find('.amount').text().trim(),
                        remarks: row.find('.remarks').text(), 
                    });
                }
            });

            var misc_cost = $('#misccostForm').serializeArray();           

            misc_cost.push({ name: "particulars", value: rows});

            //extract grand total     
            $('#itemTable tfoot tr').each(function() {
                const row = $(this);
                let gtotal = row.find('#grand_total').text();
                misc_cost.push({ name: "grand_total", value: toNumber(gtotal)});
            });

            console.log('Misc Cost', misc_cost);
            $.ajax({
                url: "<?= base_url('misc-cost/update/'.$misc_cost['id']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(misc_cost),
                success: function(res) {


                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        window.location.href = "<?= base_url('misc-cost/'); ?>";
                    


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
                <td contenteditable="true" class="particular"></td>                                
                <td contenteditable="true" class="amount"></td>               
                <td contenteditable="true" class="remarks"></td>                 
            </tr>`;

            $('#itemTable tbody').append(newRow);
            
        });

        // Delete selected rows
        $('#deleteSelectedBtn').click(function() {
            let selectedIds = [];

            $('#itemTable tbody tr').each(function() {
            if ($(this).find('.row-check').is(':checked')) {
                let id = $(this).data('id');
                if (id !== '—'){
                    selectedIds.push(id);
                    $(this).remove();
                }else{
                    $(this).remove();
                }
            }
            });

            if (selectedIds.length === 0) {
                alert('Please select rows to delete.');
                return;
            }

            if (!confirm('Delete selected rows?')) return;

            $.ajax({
            url: "<?= base_url('misc-cost/delete-selected'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    
                    updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });

        $(document).on('input', '.amount', function() {
            updateTotal();
        });
    });
    
    function updateTotal() {
            let total = 0;
            let amount=0;
            $('#itemTable tbody tr').each(function() {
                amount = parseFloat($(this).find('.amount').text()) || 0;   
                total += amount;
            });

            console.log("Total", total);
            $('#itemTable tfoot tr').each(function() {
                $(this).find('#grand_total').text(toMoney(total));
            });
        }

    // Load data
    function loadData(id) {
        $.getJSON("<?= base_url('misc-cost/fetch')?>",{misccost_id:id}, function(data) {

            console.log ("Data", data);

            let html = '';
            
            data.forEach(row => {
                html += `
                <tr data-id="${row.id}" class="new-row">
                    <td><input type="checkbox" class="row-check"></td>
                    <td>${row.id}</td>
                    <td contenteditable="true" class="particular">${row.particular}</td>
                    <td contenteditable="true" class="amount">${row.amount}</td>
                    <td contenteditable="true" class="remarks">${row.remarks}</td>                    
                </tr>`
            });

            $('#itemTable tbody').html(html);
            
            
        });
    }

    loadData("<?=$misc_cost['id']?>");

    
</script>
<?= $this->endSection() ?>


