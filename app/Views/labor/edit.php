<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="" method="post" id="laborForm">
        <div class="row g-3 mb-3" >     
                  
            <div class="col-12 col-md-12">
                <div class="" >
                    <div class="row">
                        <div class="col-md-3">
                            <div class=" p-2">
                                <label for="date" class="form-label">Date</label>                        
                                <div class="input-group date" id="date">
                                    <input type="text" id="date" name="date" class="form-control" 
                                    value="<?=$labor_pakyawan['date']?>"
                                    placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>           
                            </div>   
                        </div>
                        <div class="col-md-5">
                            <div class="p-2">
                                <label for="project" class="form-label">Project</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="project" id="project" style="width:100%"></select>                                    
                                </div>
                            </div>
                        </div>
                 
                        <div class="col-md-4">
                            <div class="p-2">
                                <label for="pakyawan_leader" class="form-label">Pakyawan Leader</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="pakyawan_leader" id="pakyawan_leader" style="width:100%"></select>                                    
                                </div>
                            </div>
                        </div>  
                    </div>   
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="card card-secondary card-outline mb-4">
                  <!--begin::Header-->
                  <div class="card-header">
                    <div class="card-title">Payroll Period</div>
                  </div>
                  <!--end::Header-->
                  <!--begin::Body-->
                  <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class=" p-2">
                                <label for="from" class="form-label">From</label>                        
                                <div class="input-group date" id="from">
                                    <input type="text" id="from" name="from" class="form-control" 
                                    value="<?=$labor_pakyawan['payroll_from']?>"
                                    >   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>           
                            </div>   
                        </div>

                        <div class="col-md-6">
                            <div class=" p-2">
                                <label for="to" class="form-label">To</label>                        
                                <div class="input-group date" id="to">
                                    <input type="text" id="to" name="to" class="form-control" 
                                    value="<?=$labor_pakyawan['payroll_to']?>"
                                    >   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>           
                            </div>   
                        </div>
                    </div>
                  </div>
                  <!--end::Body-->
                </div>
            </div>
        </div>


    </form>

    <div class="row g-3 mb-3" >           
        <div class="col-12 col-md-12">   
            
            <div class="accordion" id="accordionExample">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        Accomplishment
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample" style="">
                        <div class="accordion-body">
                            <?=view('labor/accomplishment',[])?> 
                        </div>
                    </div>
                </div>


                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                        Daily Allowance
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse show" data-bs-parent="#accordionExample" style="">
                        <div class="accordion-body">
                            <?=view('labor/dailyallowance',[])?> 
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <div class="accordion-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle w-10" id="grandtotalTable">
                                <thead class="">
                                    <tr>
                                    <th class="text-right">GRAND TOTAL</th>
                                    <th class="grand_total">0.00</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
   
    <br />
    <button type="submit" class="btn btn-success btnSave <?=GotAccess('Labor',0,0,1)?>">Save</button>
    <a href="<?= base_url('report/labor/'.$labor_pakyawan['id']) ?>" class="btn btn-primary" target="_blank"><i class="bi bi-printer"></i> Print</a>
    <a href="<?= base_url('labor') ?>" class="btn btn-secondary">Cancel</a>
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
    $(function(){
        $('#date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        $('#from').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        $('#to').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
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
        var defaultClient= new Option('<?=@$labor_pakyawan['project']['code']?>', '<?=@$labor_pakyawan['project']['id']?>', true, true);
        $('#project').append(defaultClient).trigger('change');       

        $('#pakyawan_leader').select2({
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
                        text: user.fullname
                    }))
                    };
                },
                cache: true
            }
        });
        // Create and set the default option
        var defaultClient= new Option('<?=@$labor_pakyawan['pakyawan_leader']['fullname']?>', '<?=@$labor_pakyawan['pakyawan_leader']['id']?>', true, true);
        $('#pakyawan_leader').append(defaultClient).trigger('change');


        $(document).on('input', '.rate, .quantity, .no_of_days, .rate2, .ot_hours, .ot_rate, .ca2, .late', function() {
            updateTotal();
        });

        $(document).on("input", "table td[contenteditable='true']", function () {
            updateTotal();
        });


        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            var labor = $('#laborForm').serializeArray();           

            let rows_accomplishment = [];
            let rows_dailyallowance = [];
            //get line items of accomplishments
            $('#accomplishmentTable tbody tr').each(function() {
                const row = $(this);
                
                rows_accomplishment.push({
                    id: row.data('id'),                    
                    activity: row.find('.activity').text(),
                    qty: row.find('.quantity').text().trim(),
                    unit_id: row.find('.unit-select').val(),
                    rate: row.find('.rate').text().trim(),
                });
               

            });

            //extract ca and retention
            let retention;
            let ca;
            $('#accomplishmentTable tfoot tr').each(function() {
                const row = $(this);
                retention = row.find('#retention').text();
                ca = row.find('.ca').text();

                if (retention!=''){
                    labor.push({ name: "retention", value: retention});
                }
                if (ca!=''){
                    labor.push({ name: "ca", value: ca});
                }
            });
            labor.push({ name: "accomplishments", value: rows_accomplishment});

            //get line items of daily allowance
            $('#dailyallowanceTable tbody tr').each(function() {
                const row = $(this);
                
                rows_dailyallowance.push({
                    id: row.data('id'),      
                    worker: row.find('.worker-select').text(),              
                    no_of_days: row.find('.no_of_days').text().trim(),
                    rate2: row.find('.rate2').text().trim(),                    
                    ot_hours: row.find('.ot_hours').text().trim(),
                    ot_rate: row.find('.ot_rate').text().trim(),
                    ca2: row.find('.ca2').text().trim(),
                    late: row.find('.late').text().trim(),
                });
            });
            labor.push({ name: "daily_allowance", value: rows_dailyallowance});

            //extract grand total
            let gtotal;            
            $('#grandtotalTable thead tr').each(function() {
                const row = $(this);
                gtotal = toNumber(row.find('.grand_total').text());
                
                if (gtotal!=''){
                    labor.push({ name: "grand_total", value: gtotal});
                }
                
            });

            console.log(labor);
            $.ajax({
                url: "<?= base_url('labor/update/'.$labor_pakyawan['id']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(labor),
                success: function(res) {

                    console.log("res",res);
                    if (res.status === 'success') {                        
                        console.log("success");
                        window.location.href = "<?= base_url('labor/'); ?>";
                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });
        });  

        // Delete selected rows
        $('#deleteSelectedBtn').click(function() {
            let selectedIds = [];

            $('#accomplishmentTable tbody tr').each(function() {
            if ($(this).find('.row-check').is(':checked')) {
                let id = $(this).data('id');
                if (id !== '—'){ 
                    selectedIds.push(id);
                }else{
                    $(this).remove();
                    updateTotal();
                }
            }
            });

            if (selectedIds.length === 0) {
                alert('Please select rows to delete.');
                return;
            }

            if (!confirm('Delete selected rows?')) return;

            $.ajax({
            url: "<?= base_url('labor/delete-selected'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    loadData("<?=$labor_pakyawan['id']?>");
                    updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });

        $('#deleteSelectedBtn2').click(function() {
            let selectedIds = [];

            $('#dailyallowanceTable tbody tr').each(function() {
                if ($(this).find('.row-check2').is(':checked')) {
                    let id = $(this).data('id');
                    if (id !== '—'){ 
                        selectedIds.push(id);
                    }else{
                        $(this).remove();
                        updateTotal();
                    }
                }
            });

            if (selectedIds.length === 0) {
                alert('Please select rows to delete.');
                return;
            }

            if (!confirm('Delete selected rows?')) return;

            $.ajax({
            url: "<?= base_url('labor/delete-selected2'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    loadData("<?=$labor_pakyawan['id']?>");
                    updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });


        // Select/Deselect all
        $('#selectAll').on('change', function() {
            $('.row-check').prop('checked', this.checked);
        });

        $('#selectAll2').on('change', function() {
            $('.row-check2').prop('checked', this.checked);
        });

        // Add new row for Accomplishment
        $('#addRowBtn').click(function() {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td><input type="checkbox" class="row-check"></td>
                <td>—</td>
                <td contenteditable="true" class="activity"></td>
                <td contenteditable="true" class="quantity"></td>  
                <td>${createUnitDropdown()}</td>   
                <td contenteditable="true" class="rate"></td> 
                <td class="total">0.00</td>
            </tr>`;
            
            $('#accomplishmentTable tbody').append(newRow);
            initSelect2();
        }); 

        $('#addRowBtn2').click(function() {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td><input type="checkbox" class="row-check2"></td>
                <td>—</td>
                <td contenteditable="true" class="worker-select"></td>
                <td contenteditable="true" class="no_of_days"></td>  
                <td contenteditable="true" class="rate2"></td>   
                <td contenteditable="true" class="ot_hours"></td>  
                <td contenteditable="true" class="ot_rate"></td>                  
                <td contenteditable="true" class="ca2"></td> 
                <td contenteditable="true" class="late"></td> 
                <td class="total_pay_daily">0.00</td>
            </tr>`;
            
            $('#dailyallowanceTable tbody').prepend(newRow);
            // initSelect2_2();
        });

        $(document).on('input', '.rate2', function() {
            $('#dailyallowanceTable tbody tr').each(function() {
               
                const rate2 = parseFloat($(this).find('.rate2').text()) || 0;
                $(this).find('.ot_rate').text( rate2 / 8);

            });
        });
        
    });


    function updateTotal() {
        let total = 0;
        let totalAcc = 0;
        let retention = 0;
        let ca = 0;
        let total_ded = 0;
        let total_labor = 0;
        
        let total_pay_daily_total=0;
        let grand_total=0;

        $('#accomplishmentTable tbody tr').each(function() {
            
            const rate = parseFloat($(this).find('.rate').text()) || 0;
            const quantity = parseFloat($(this).find('.quantity').text()) || 0;

            total = rate*quantity;
            $(this).find('.total').text(toMoney(total));

            totalAcc += total;
        });

        $('#dailyallowanceTable tbody tr').each(function() {
            let total_pay_daily = 0;
            const no_of_days = parseFloat($(this).find('.no_of_days').text()) || 0;
            const rate2 = parseFloat($(this).find('.rate2').text()) || 0;
            const ot_hours = parseFloat($(this).find('.ot_hours').text()) || 0;
            const ot_rate = parseFloat($(this).find('.ot_rate').text()) || 0;
            const ca2 = parseFloat($(this).find('.ca2').text()) || 0;
            const late = parseFloat($(this).find('.late').text()) || 0;

            total_pay_daily = ((no_of_days*rate2) + (ot_hours*ot_rate)) - (ca2+late) ;
            $(this).find('.total_pay_daily').text(toMoney(total_pay_daily));

            total_pay_daily_total += total_pay_daily;
        });

        ca = parseFloat($('.ca').text()) || 0;
        retention = totalAcc * 0.05;
        total_ded = ca + retention;
        total_labor = totalAcc-total_ded;
        // console.log("Total", total);

        grand_total = total_labor +total_pay_daily_total;

        $('#totalAcc').text(toMoney(totalAcc));
        $('#retention').text(toMoney(retention));        
        $('#total_ded').text(toMoney(total_ded));
        $('#total_labor').text(toMoney(total_labor));

        $('#totalAcc2').text(toMoney(total_pay_daily_total));

        $('.grand_total').text(toMoney(grand_total));
    }
    
    // Initialize Select2 for all category dropdowns
    function initSelect2() {
        $('.unit-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');

            $select.select2({
                // theme: 'bootstrap5',
                dropdownParent: $('#accomplishmentTable'),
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
    }

   

    function createWorkerDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm worker-select" data-selected="${selectedId ?? ''}"></select>`;
    }
    function createUnitDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm unit-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    function loadData(id) {
        $.getJSON("<?= base_url('labor/fetch-accomplishment')?>",{id:id}, function(data) {
            console.log ("Data", data);

            let html = '';
            
            data.forEach(row => {

                let total = row.qty * row.rate;
                html += `
                <tr data-id="${row.id}" class="new-row">
                    <td><input type="checkbox" class="row-check"></td>
                    <td>${row.id}</td>
                    <td contenteditable="true" class="activity">${row.activity}</td>
                    <td contenteditable="true" class="quantity">${row.qty}</td> 
                    <td>${createUnitDropdown(row.unit_id)}</td>
                    <td contenteditable="true" class="rate" >${row.rate}</td> 
                    <td class="total">${toMoney(total)}</td>                                      
                    
                   
                </tr>`
            });

            $('#accomplishmentTable tbody').html(html);          
            updateTotal();
            initSelect2();
           
            
        });

        $.getJSON("<?= base_url('labor/fetch-daily-allowance')?>",{id:id}, function(data) {
            html='';
            data.forEach(row => {

                let total = ((parseFloat(row.no_of_days) * parseFloat(row.rate)) + 
                (parseFloat(row.ot_hours)+parseFloat(row.ot_rate))) -
                (parseFloat(row.ca)+parseFloat(row.late));

                html += `
                <tr data-id="${row.id}" class="new-row">
                    <td><input type="checkbox" class="row-check2"></td>
                    <td>${row.id}</td>
                    <td contenteditable="true" class="worker-select">${row.pakyaw}</td>
                    <td contenteditable="true" class="no_of_days">${row.no_of_days}</td>
                    <td contenteditable="true" class="rate2">${row.rate}</td>                     
                    <td contenteditable="true" class="ot_hours" >${row.ot_hours}</td> 
                    <td contenteditable="true" class="ot_rate" >${row.ot_rate}</td>
                    <td contenteditable="true" class="ca2" >${row.ca}</td>
                    <td contenteditable="true" class="late" >${row.late}</td>
                    <td class="total_pay_daily">${total.toFixed(2)}</td>                                      
                    
                   
                </tr>`
            });
            $('#dailyallowanceTable tbody').html(html);
            updateTotal();
            // initSelect2_2();
        });

        


    }

    loadData("<?=$labor_pakyawan['id']?>");

</script>
<?= $this->endSection() ?>


