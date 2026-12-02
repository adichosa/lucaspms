
<?= $this->extend('main') ?>
<?= $this->section('content') ?>

 <?= form_open(base_url('equipments/history/'.$id)) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-3">    
                    <div class="form-group"> 
                        <label>Start</label>
                        <input type="text" class="form-control" name="start" id="start" value="<?= set_value('start') ?>">
                    </div>
                </div>
                <div class="col col-3">    
                    <div class="form-group"> 
                        <label>End</label>
                        <input type="text" class="form-control" name="end" id="end" value="<?= set_value('end') ?>">
                    </div>
                </div>
                <div class="col col-2">   
                    <div class="form-group"> 
                        <label>&nbsp;</label>
                        <button type="submit" class="form-control btn btn-primary">Search</button>
                    </div>
                </div>  
                <div class="col col-4"> </div>
               
            </div>
        </div>
       
    <?= form_close() ?>

<?php foreach ($equipment['jo'] as $key => $jo) {
  ?>
<div class="row">
    <div class="col-md-12">
        <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm">
            <i class="bi bi-truck"></i>
            </span>

            <div class="info-box-content">
                <span class="info-box-text"><strong>Date:</strong> <?=$jo['date']?>  -  <strong>JO No.:</strong> <a href="<?= base_url('jo/edit/'.$jo['id'].'/1') ?>" target="_blank"><?=$jo['jo_no']?></a></span>
                <span class="info-box-number">
                    <?=$equipment['info']['code']?>[<?=$equipment['info']['plate_no']?>]
                    
                </span>
                
                <small><strong>Problems Encountered:</strong> <?=$jo['problems_encountered']?></small>
                <small><strong>Details of Work Done:</strong> <?=$jo['details_of_work_done']?></small>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    <!-- /.col -->
</div>
<?php }?>


  
<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>


<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>

    $(function(){
        $('#start').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });

        $('#end').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
    });

</script>
<?= $this->endSection() ?>


