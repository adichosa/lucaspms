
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
        
    <a href="<?= base_url('equipment-operators/create') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Add Equipment Operator
    </a>

    <?= form_open(base_url('equipment-operators/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" placeholder="Enter equipment name, address or contact_no">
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
                <th class="d-none">ID</th><th>Name</th><th>Address</th><th>Contact No</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($equipmentoperators as $e): ?>
            
            <tr>
                <td class="d-none"><?= esc($e['id']) ?></td>                           
                <td><?= esc($e['name']) ?></td>
                <td><?= esc($e['address']) ?></td>
                <td><?= esc($e['contact_no']) ?></td>
                
                <td>
                    <a href="<?= site_url('equipment-operators/edit/'.$e['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <a href="<?= site_url('equipment-operators/delete/'.$e['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this equipment operator?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
            
    <?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>


</div>
<?= $this->endSection() ?>
