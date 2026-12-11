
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
    
<a href="<?= base_url('boq/create') ?>" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Add BOQ
</a>

<?= form_open(base_url('boq/search')) ?>
    <div class="form-group">
        <div class="row">

            <div class="col col-10">     
                <input type="text" class="form-control" name="search" id="search" value="<?=$search?>" 
                placeholder="Enter item name, description or sku">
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
            <th class="d-none">ID</th><th>Item Name</th><th>Description</th><th>SKU</th><th>Category</th><th>Unit</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($boq as $b): ?>
    
    <tr>
        <td class="d-none"><?= esc($b['id']) ?></td>
        <td><?= esc($b['name']) ?></td>                
        <td><?= esc($b['description']) ?></td>     
        <td><?= esc($b['sku']) ?></td>
        <td><?= esc(@$b['category']['name']) ?></td>                
        <td><?= esc(@$b['unit']['name']) ?></td>
        <td>
            <a href="<?= base_url('boq/edit/'.$b['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>            
            <a href="<?= base_url('boq/delete/'.$b['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this BOQ?')"><i class="bi bi-trash"></i></a>
            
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
