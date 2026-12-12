
<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<div class="module-list-page">
    <div class="module-list-heading">
        <div>
            <h2><?= esc($title ?? $page_name ?? 'Records') ?></h2>
            <p>Search and manage records for your workspace.</p>
        </div>
    </div>





    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('equipments/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('Equipments',0,0,1)?>">
        <i class="fas fa-plus"></i> Add Equipment
    </a>

    <?= form_open(base_url('equipments/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" placeholder="Enter equipment code, name, or plate_no">
                </div>
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>  
               
            </div>
        </div>
       
    <?= form_close() ?>
        
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th class="d-none">ID</th><th>Code</th><th>Name</th><th>Plate No</th><th>Renewal Schedule</th><th>Last Renewal Date</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($equipments as $e): ?>
            
            <tr>
                <td class="d-none" style="color:<?=($e['renewal_status']==1 && $e['renewable'])?'red':''?>"><?= esc($e['id']) ?></td>
                <td style="color:<?=($e['renewal_status']==1 && $e['renewable'])?'red':''?>"><?= esc($e['code'])."-".$e['renewal_status'] ?></td>                
                <td style="color:<?=($e['renewal_status']==1 && $e['renewable'])?'red':''?>"><?= esc($e['name']) ?></td>
                <td style="color:<?=($e['renewal_status']==1 && $e['renewable'])?'red':''?>"><?= esc($e['plate_no'])?></td>
                <td style="color:<?=($e['renewal_status']==1 && $e['renewable'])?'red':''?>"><?= esc($e['renewal_schedule']) ?></td>
                <td style="color:<?=($e['renewal_status']==1 && $e['renewable'])?'red':''?>"><?= esc($e['actual_renewal_date']) ?></td>
                <td style="color:<?=($e['renewal_status']==1 && $e['renewable'])?'red':''?>">
                    <a href="<?= site_url('equipments/edit/'.$e['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <a href="<?= site_url('equipments/delete/'.$e['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('Equipments',0,1,0)?>" onclick="return confirm('Delete this equipment?')"><i class="bi bi-trash"></i></a>
                    <a href="<?= site_url('equipments/history/'.$e['id']) ?>" class="btn btn-sm btn-info"><i class="bi bi-file"></i></a>

                    
                    <a href="<?= site_url('equipments/fuel/'.$e['id']) ?>" class="btn btn-sm btn-info"><i class="bi bi-droplet-fill"></i></a>

                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
            <small>*NOTE: Rows in red are equipments subject for renewal.</small>
    <?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>


</div>
<?= $this->endSection() ?>
