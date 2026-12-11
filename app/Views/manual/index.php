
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
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('manual/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('Adjustment',0,0,1)?>">
        <i class="bi bi-plus"></i> Start New Manual Entry
    </a>

    <?= form_open(base_url('manual/search')) ?>
        <div class="form-group">
            <div class="row">

                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" placeholder="Enter project code, item name or reference">
                </div>
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i>&nbsp;Search</button>
                </div>  
                    
            
            </div>
        </div>

    <?= form_close() ?>

         
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th class="d-none">ID</th><th>Project Code</th><th>Date</th><th>Reference</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($manual as $m): ?>
    
    <tr>
        <td class="d-none"><?= esc($m['id']) ?></td>
        <td><a href="<?=base_url('projects/edit/'.@$m['project']['id'])?>" target="_blank"><?= esc(@$m['project']['code']) ?></a></td> 
        <td><?= esc($m['date']) ?></td>    
        <td><?= esc($m['reference']) ?></td>    
        <td>
            
            <a href="<?= base_url('manual/edit/'.$m['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
            <a href="<?= base_url('manual/delete/'.$m['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('Adjustment',0,1,0)?>" onclick="return confirm('Delete this manual entry?')"><i class="bi bi-trash"></i></a>
            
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
