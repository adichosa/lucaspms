<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?=base_url('equipments/store') ?>" method="post">
    <div class="row">
        <div class="col col-5">
            <div class="form-group">
                <label>Equipment Code</label>
                <input type="text" name="code" class="form-control" required>
            </div>
        </div>
        <div class="col col-7">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control">
            </div>
        </div> 
    </div>

    <div class="row">
        <div class="col col-6">
            <div class="form-group">
                <label>Plate No</label>
                <input type="text" name="plate_no" class="form-control">
            </div>
        </div>
        <div class="col col-6">
            <div class="form-group">
                <label>Status</label>
                <select class="form-select" name="status" id="status">
                    <option value="Storage">Storage</option>
                    <option value="Under-repair">Under-repair</option>
                    <option value="Operational">Operational</option>
                </select>
               
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-md-3 text-left d-flex align-items-center">
            <div class="p-2">
                <div class="form-check">
                <input class="form-check-input" type="checkbox" value="yes" id="renewable" name="renewable">
                <label class="form-check-label" for="renewable">
                    For Renewal
                </label>
                </div>
            </div>

            
        </div>

        <div class="col col-4">
            <div class="form-group">
                <label>Renewal Schedule</label>
                
                 <select class="form-select" name="renewal_schedule" id="renewal_schedule">
                    <option value=""></option>
                    <option value="January">January</option>
                    <option value="February">February</option>
                    <option value="March">March</option>
                    <option value="April">April</option>
                    <option value="May">May</option>
                    <option value="June">June</option>
                    <option value="July">July</option>
                    <option value="August">August</option>
                    <option value="September">September</option>
                    <option value="October">October</option>
                    <option value="November">November</option>
                    <option value="December">December</option>
                </select>
            
            </div>
        </div>

        <div class="col col-5">
            <div class="form-group">
                <label>Actual Renewal Date</label>
                
                <div class="input-group date" id="actual_renewal_date">
                    <!-- <input type="text" id="ntp" class="form-control" placeholder="YYYY-MM-DD">    -->
                     <input type="date" id="actual_renewal_date" name="actual_renewal_date" class="form-control" 
                     placeholder="YYYY-MM-DD">
                    <!-- <div class="input-group-append">
                        <span class="input-group-text">
                        <i class="bi bi-calendar"></i>
                        </span>
                    </div> -->
                </div>      
            
            </div>
        </div>

    </div>
    
    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('equipments') ?>" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
  $(function(){
    // $('#actual_renewal_date').datepicker({
    //   format: 'yyyy-mm-dd',
    //   autoclose: true,
    //     todayHighlight: true
    // });
    
  });


  


</script>
<?= $this->endSection() ?>
