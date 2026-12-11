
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

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
        
    <a href="<?= base_url('units/create') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Add Unit
    </a>

    <?= form_open(base_url('units/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" placeholder="Enter unit name or description">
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
                <th class="d-none">ID</th><th>Name</th><th>Description</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($units as $s): ?>
            
            <tr>
                <td class="d-none"><?= esc($s['id']) ?></td>
                <td><?= esc($s['name']) ?></td>                
                <td><?= esc($s['description']) ?></td>       

                <td>
                    <a href="<?= base_url('units/edit/'.$s['id'].'/'.$page.'/'.$search) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <a href="<?= base_url('units/delete/'.$s['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this unit?')"><i class="bi bi-trash"></i></a>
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
