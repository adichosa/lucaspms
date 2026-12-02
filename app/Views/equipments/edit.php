<?= $this->extend('main') ?>
<?= $this->section('content') ?>




<form action="<?= site_url('equipments/update/'.$equipment['id']) ?>" method="post">
     <div class="row">
        <div class="col col-5">
            <div class="form-group">
                <label>Equipment Code</label>
                <input type="text" name="code" class="form-control" 
                value="<?=$equipment['code']?>"
                required>
            </div>
        </div>
        <div class="col col-7">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control"
                value="<?=$equipment['name']?>">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col col-6">
            <div class="form-group">
                <label>Plate No</label>
                <input type="text" name="plate_no" class="form-control"
                value="<?=$equipment['plate_no']?>">
            </div>
        </div>
        <div class="col col-6">
            <div class="form-group">
                <label>Status</label>
                <select class="form-select" name="status" id="status" required>
                    <option value="Storage" <?=($equipment['status']=='Storage')?'selected':''?>>Storage</option>
                    <option value="Under-repair" <?=($equipment['status']=='Under-repair')?'selected':''?>>Under-repair</option>
                    <option value="Operational" <?=($equipment['status']=='Operational')?'selected':''?>>Operational</option>
                </select>
               
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-md-3 text-left d-flex align-items-center">
            <div class="p-2">
                <div class="form-check">
                <input class="form-check-input" type="checkbox" value="yes"
                 <?=@$equipment['renewable']?'checked':''?>
                id="renewable" name="renewable">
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
                    <option value="January" <?=($equipment['renewal_schedule']=='January')?'selected':''?>>January</option>
                    <option value="February" <?=($equipment['renewal_schedule']=='February')?'selected':''?>>February</option>
                    <option value="March" <?=($equipment['renewal_schedule']=='March')?'selected':''?>>March</option>
                    <option value="April" <?=($equipment['renewal_schedule']=='April')?'selected':''?>>April</option>
                    <option value="May" <?=($equipment['renewal_schedule']=='May')?'selected':''?>>May</option>
                    <option value="June" <?=($equipment['renewal_schedule']=='June')?'selected':''?>>June</option>
                    <option value="July" <?=($equipment['renewal_schedule']=='July')?'selected':''?>>July</option>
                    <option value="August" <?=($equipment['renewal_schedule']=='August')?'selected':''?>>August</option>
                    <option value="September" <?=($equipment['renewal_schedule']=='September')?'selected':''?>>September</option>
                    <option value="October" <?=($equipment['renewal_schedule']=='October')?'selected':''?>>October</option>
                    <option value="November" <?=($equipment['renewal_schedule']=='November')?'selected':''?>>November</option>
                    <option value="December" <?=($equipment['renewal_schedule']=='December')?'selected':''?>>December</option>
                </select>
            
            </div>
        </div>

        <div class="col col-5">
            <div class="form-group">
                <label>Actual Renewal Date</label>
                
                <div class="input-group date" id="actual_renewal_date">
                       
                    <input type="date" id="actual_renewal_date" name="actual_renewal_date" 
                    value="<?=$equipment['actual_renewal_date']?>"
                    class="form-control" 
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
    

    <button type="submit" class="btn btn-success <?=GotAccess('Equipments',1,0,0)?>">Update</button>
    <a href="<?= site_url('equipments') ?>" class="btn btn-secondary ">Cancel</a>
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

  console.log('<?=$equipment['renewal_schedule']?>');
</script>
<?= $this->endSection() ?>