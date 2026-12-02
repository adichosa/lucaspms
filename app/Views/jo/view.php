<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="" method="post" id="joForm">

        <div class="row g-3 mb-3">           
            <div class="col-12 col-md-12">
                <div class="p-3 border rounded h-100">
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="code" class="form-label">Document No</label>
                                <input type="text" class="form-control" id="document_no" name="document_no" 
                                value="<?=$jo['document_no']?>"
                                placeholder="Enter document no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                value="<?=sprintf("%02d", $jo['revision_no'])?>"
                                placeholder="Enter revision no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">

                                <!-- <label for="effectivity_date" class="form-label">Effectivity Date</label>                        
                                <div class="input-group date" id="effectivity_date">
                                    <input type="text" id="effectivity_date" name="effectivity_date" 
                                    value="<?=$jo['effectivity_date']?>"
                                    class="form-control" placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>  -->
                                <label for="terms" class="form-label">Effectivity Date</label>                                
                                <div class="input-group date" id="effectivity_date">
                                    <input type="date" id="effectivity_date" name="effectivity_date" 
                                    class="form-control" placeholder=""
                                    value="<?=date("Y-m-d", strtotime($jo['effectivity_date']))?>">   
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
                                <label for="jo_no" class="form-label">Job Order No</label>
                                <input type="text" name="jo_no" id="jo_no" value="<?=$jo['jo_no']?>"
                                class="form-control" />
                            </div>   
                        </div> 

                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <!-- <label for="date" class="form-label">Date</label>                        
                                <div class="input-group date" id="date">
                                    <input type="text" id="date" name="date" class="form-control" value="<?=$jo['date']?>"
                                    placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>            -->

                                <label for="terms" class="form-label">Date</label>                                
                                <div class="input-group date" id="date">
                                    <input type="date" id="date" name="date" 
                                    class="form-control" placeholder=""
                                    value="<?=date("Y-m-d", strtotime($jo['date']))?>">   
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
                            <div class="p-2">
                                <label for="plate_no" class="form-label">Equipment/ Plate No.</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="plate_no" id="plate_no" style="width:100%"></select>                                    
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
                        <div class="col-md-6">
                            <div class=" p-2">                   
                                <label for="driver" class="form-label">Driver's Name</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="driver" id="driver" style="width:100%"></select>                                    
                                </div>
                            </div>   
                        </div>
                        <div class="col-md-6">
                            <div class=" p-2">                   
                                <label for="project_engineer" class="form-label">Project Engineer</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="project_engineer" id="project_engineer" style="width:100%"></select>                                    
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
                        <div class="col-md-12">
                            <div class=" p-2">                   
                                <label for="problem" class="form-label">Problems Encountered</label>
                                    <textarea class="form-control" name="problem" id="problem"><?=$jo['problems_encountered']?></textarea>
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
                        <div class="col-md-6">
                            <div class=" p-2">                   
                                <label for="inspected_by" class="form-label">Inspected By</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="inspected_by" id="inspected_by" style="width:100%"></select>                                    
                                </div>
                            </div>   
                        </div>
                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="est_days_for_repair" class="form-label">Estimated Time of Repair</label>
                                <input type="number" name="est_days_for_repair" id="est_days_for_repair" value="<?=$jo['est_days_for_repair']?>"
                                class="form-control" />
                            </div>   
                        </div>     
                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <label for="est_days_for_repair_unit" class="form-label">Time Unit</label>
                                <input type="text" name="est_days_for_repair_unit" id="est_days_for_repair_unit" value="<?=$jo['est_days_for_repair_unit']?>"
                                class="form-control" />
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
                        <div class="col-md-12">
                            <div class=" p-2">                   
                                <label for="details_of_work_done" class="form-label">Details of Work Done</label>
                                    <textarea class="form-control" name="details_of_work_done" id="details_of_work_done"><?=$jo['details_of_work_done']?>
                                    </textarea>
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
                            <div class=" p-2">                   
                                <label for="conducted_by" class="form-label">Conducted By</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="conducted_by" id="conducted_by" style="width:100%"></select>                                    
                                </div>
                            </div>   
                        </div>
                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <!-- <label for="date_started" class="form-label">Date Started:</label>
                                <div class="input-group date" id="date_started">
                                    <input type="text" id="date_started" name="date_started" class="form-control" value="<?=$jo['date_started']?>"
                                    placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>  -->
                                <label for="terms" class="form-label">Date Started</label>                                
                                <div class="input-group date" id="">
                                    <input type="date" id="date_started" name="date_started" 
                                    class="form-control" placeholder=""
                                    value="<?=date("Y-m-d", strtotime($jo['date_started']))?>">   
                                </div>
                            </div>   
                        </div>  
                        <div class="col-md-2">
                            <div class=" p-2">                   
                                <label for="time_started" class="form-label">Time Started</label>
                                <input type="time" name="time_started" id="time_started" value="<?=$jo['time_started']?>"
                                class="form-control" />
                            </div>   
                        </div>    
                        <div class="col-md-3">
                            <div class=" p-2">                   
                                <!-- <label for="date_completed" class="form-label">Date Comp</label>
                                <div class="input-group date" id="date_completed">
                                    <input type="text" id="date_completed" name="date_completed" class="form-control" value="<?=$jo['date_completed']?>"
                                    placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>  -->

                                <label for="terms" class="form-label">Date Completed</label>                                
                                <div class="input-group date" id="">
                                    <input type="date" id="date_completed" name="date_completed" 
                                    class="form-control" placeholder=""
                                    value="<?=date("Y-m-d", strtotime($jo['date_completed']))?>">   
                                </div>
                            </div>   
                        </div> 
                        <div class="col-md-2">
                            <div class=" p-2">                   
                                <label for="time_completed" class="form-label">Time Comp</label>
                                <input type="time" name="time_completed" id="time_completed" value="<?=$jo['time_completed']?>"
                                class="form-control" />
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
                                id="cancelled" name="cancelled" <?=@$jo['cancelled']?'checked':''?>>
                                <label class="form-check-label" for="defaultCheck1">
                                    Mark As Cancelled
                                </label>
                                </div>
                            </div>

                            
                        </div>
                       <div class="col-md-3">
                                <div class=" p-2">
                                    <!-- <label for="terms" class="form-label">Date Cancelled</label>
                                    
                                    <div class="input-group date" id="date_cancelled">
                                        <input type="date" id="date_cancelled" name="date_cancelled" 
                                        class="form-control" placeholder="YYYY-MM-DD"
                                        value="<?=$jo['date_cancelled']?>">   
                                        
                                    </div>   -->

                                    <label for="terms" class="form-label">Date Cancelled</label>                                
                                    <div class="input-group date" id="">
                                        <input type="date" id="date_cancelled" name="date_cancelled" 
                                        class="form-control" placeholder=""
                                        value="<?=date("Y-m-d", strtotime($jo['date_cancelled']))?>">   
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
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Material/ Spare Part Requirements</h3>

                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                        </button>
                    </div>
                    <!-- /.card-tools -->
                </div>
                <!-- /.card-header -->
                <div class="card-body" style="box-sizing: border-box; display: block;">
                    <div class="row">     
                        <?=view('jo/create-materials',['mode'=>'view'])?>
                    </div>
                </div>
            </div>
        </div>

            
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Trial Run/ Turn-over</h3>

                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                        </button>
                    </div>
                    <!-- /.card-tools -->
                </div>
                <!-- /.card-header -->
                <div class="card-body" style="box-sizing: border-box; display: block;">
                    <div class="row">                        
                        <div class="col-md-6">
                            <div class=" p-2">                   
                                <label for="conducted_by2" class="form-label">Conducted By</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="conducted_by2" id="conducted_by2" style="width:100%"></select>                                    
                                </div>
                            </div>   
                        </div>

                        <div class="col-md-6">
                            <div class=" p-2">                   
                                <!-- <label for="conducted_by2_date" class="form-label">Date</label>
                                <div class="input-group date" id="conducted_by2_date">
                                    <input type="text" id="conducted_by2_date" name="conducted_by2_date" class="form-control conducted_by2_date" 
                                    value="<?=$jo['trial_run']['conducted_date']?>"
                                    placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>  -->

                                <label for="terms" class="form-label">Date</label>                                
                                <div class="input-group date" id="">
                                    <input type="date" id="conducted_by2_date" name="conducted_by2_date" 
                                    class="form-control" placeholder=""
                                    value="<?=date("Y-m-d", strtotime($jo['trial_run']['conducted_date']))?>">   
                                </div>
                            </div>   
                        </div>                                                                             
                    </div>   

                    <div class="row">                        
                        <div class="col-md-12">
                            <div class=" p-2">                   
                                <label for="results" class="form-label">Results</label>
                                    <textarea class="form-control" name="results" id="results"><?=$jo['trial_run']['results']?></textarea>
                            </div>   
                        </div>                                                                        
                    </div> 

                     <div class="row">                        
                        <div class="col-md-6">
                            <div class=" p-2">                   
                                <label for="inspected_by2" class="form-label">Inspected By</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="inspected_by2" id="inspected_by2" style="width:100%"></select>                                    
                                </div>
                            </div>   
                        </div>

                        <div class="col-md-6">
                            <div class=" p-2">                   
                                <!-- <label for="inspected_by2_date" class="form-label">Date</label>
                                <div class="input-group date" id="inspected_by2_date">
                                    <input type="text" id="inspected_by2_date" name="inspected_by2_date" class="form-control inspected_by2_date" 
                                    value="<?=$jo['trial_run']['inspected_date']?>"
                                    placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>  -->

                                <label for="terms" class="form-label">Date</label>                                
                                <div class="input-group date" id="">
                                    <input type="date" id="inspected_by2_date" name="inspected_by2_date" 
                                    class="form-control" placeholder=""
                                    value="<?=date("Y-m-d", strtotime($jo['trial_run']['inspected_date']))?>">   
                                </div>
                            </div>   
                        </div> 
                                                                            
                    </div>  
                
                
                
                
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
         


    </div>



    <br />
    <a href="<?= base_url('report/jo/'.$jo['id']) ?>" class="btn btn-primary" target="_blank"><i class="bi bi-printer"></i> Print</a>
    <a href="<?= base_url('jo') ?>" class="btn btn-secondary cancel-btn">Cancel</a>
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

        // $('#date_started').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#date_completed').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#conducted_by_date').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#conducted_by2_date').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#inspected_by2_date').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });
    });


    $(document).ready(function() {
        var page = $('#page').val();
        var search = $('#search').val();
        if (search){
            $('.cancel-btn').attr('href', "<?= base_url('jo') ?>?page=" + page+"&search="+search);
        }else{
            $('.cancel-btn').attr('href', "<?= base_url('jo') ?>?page=" + page);
        }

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
        var defaultClient= new Option('<?=@$jo['project']['code']?>', '<?=@$jo['project']['id']?>', true, true);
        $('#project').append(defaultClient).trigger('change');       

        $('#plate_no').select2({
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
        var defaultClient= new Option('<?=@$jo['equipment']['code']?>', '<?=@$jo['equipment']['id']?>', true, true);
        $('#plate_no').append(defaultClient).trigger('change');

        $('#driver').select2({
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
        var defaultClient= new Option('<?=@$jo['driver']['name']?>', '<?=@$jo['driver']['id']?>', true, true);
        $('#driver').append(defaultClient).trigger('change');

        $('#project_engineer').select2({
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
        var defaultClient= new Option('<?=@$jo['project_engineer']['fullname']?>', '<?=@$jo['project_engineer']['id']?>', true, true);
        $('#project_engineer').append(defaultClient).trigger('change');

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
                        text: user.fullname
                    }))
                    };
                },
                cache: true
            }
        });
        var defaultClient= new Option('<?=@$jo['inspected_by']['fullname']?>', '<?=@$jo['inspected_by']['id']?>', true, true);
        $('#inspected_by').append(defaultClient).trigger('change');


        $('#conducted_by').select2({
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
        var defaultClient= new Option('<?=@$jo['conducted_by']['formatted_name']?>', '<?=@$jo['conducted_by']['id']?>', true, true);
        $('#conducted_by').append(defaultClient).trigger('change');

        $('#inspected_by2').select2({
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
        var defaultClient= new Option('<?=@$jo['trial_run']['inspected_by']['formatted_name']?>', '<?=@$jo['trial_run']['inspected_by']['id']?>', true, true);
        $('#inspected_by2').append(defaultClient).trigger('change');

        $('#conducted_by2').select2({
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
        var defaultClient= new Option('<?=@$jo['trial_run']['conducted_by']['formatted_name']?>', '<?=@$jo['trial_run']['conducted_by']['id']?>', true, true);
        $('#conducted_by2').append(defaultClient).trigger('change');


        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            //save materials
            let rows = [];
            $('#itemTable tbody tr').each(function() {
                const row = $(this);
                if (row.find('.item-select').val()){
                    rows.push({
                        id: row.data('id'),                    
                        item_id: row.find('.item-select').val(),                        
                        qty: row.find('.quantity').text().trim()                        
                        
                    });
                }
            });

            var jo = $('#joForm').serializeArray();                     
            var conducted_by2_date = $('.conducted_by2_date').val();
            var inspected_by2_date = $('.inspected_by2_date').val();

            jo.push({name: "materials", value: rows});
            jo.push({name: "conducted_by2", value: $('#conducted_by2').val()});
            jo.push({name: "conducted_by2_date", value: conducted_by2_date });
            jo.push({name: "results", value: $('#results').val()});
            jo.push({name: "inspected_by2", value: $('#inspected_by2').val()});
            jo.push({name: "inspected_by2_date", value: inspected_by2_date});

            console.log(jo);
            $.ajax({
                url: "<?= base_url('jo/update/'.$jo['id']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(jo),
                success: function(res) {


                    console.log("res",res);
                    if (res.status === 'success') {                        
                        console.log("success");                        
                        window.location.href = "<?=base_url('jo?page=')?>" + $('#page').val() + "&search=" + $('#search').val();
                    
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
                <td contenteditable="true" class="quantity"></td> 
                <td class="rs_no"></td>
                <td class="po_no"></td>
            </tr>`;

            $('#itemTable tbody').prepend(newRow);
            initSelect2();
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
            url: "<?= base_url('jo/delete-selected'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    loadData("<?=$jo['id']?>");
                    // updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });
        $('input, select, textarea, button').prop('disabled', true);
        
    });
    
    function createItemDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm item-select" data-selected="${selectedId ?? ''}"></select>`;
    }    

    // Load data
    function loadData(id) {
        $.getJSON("<?= base_url('jo/fetch')?>",{jo_id:id}, function(data) {

            console.log ("Data", data);

            let html = '';
            
            data.forEach(row => {
                html += `
                <tr data-id="${row.id}" class="new-row">
                    <td><input type="checkbox" class="row-check" disabled></td>
                    <td>${row.id}</td>
                    <td>${row.item.description}</td>
                    <td class="quantity">${row.qty}</td> 
                    <td></td>
                    <td></td>
                </tr>`
            });

            $('#itemTable tbody').html(html);
            initSelect2();
            
        });
    }

    loadData("<?=$jo['id']?>");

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

        $('.supplier-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');

            $select.select2({
                // theme: 'bootstrap5',
                ajax: {
                    url: "<?= base_url('suppliers/fetch'); ?>",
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
                $.getJSON("<?= base_url('suppliers/fetch'); ?>", function(data) {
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


