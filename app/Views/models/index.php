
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
        
    <a href="<?= base_url('models/create') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Add Model
    </a>

    <?= form_open(base_url('models/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" placeholder="Enter model name or description">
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
                <th class="d-none">ID</th><th>Name</th><th>Description</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($models as $s): ?>
            
            <tr>
                <td class="d-none"><?= esc($s['id']) ?></td>
                <td><?= esc($s['name']) ?></td>                
                <td><?= esc($s['description']) ?></td>                
                <td>
                    <a href="<?= base_url('models/edit/'.$s['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <a href="<?= base_url('models/delete/'.$s['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this model?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
    <?= $pager->links() ?>
    


</div>
<?= $this->endSection() ?>
