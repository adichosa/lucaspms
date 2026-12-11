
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
        
    <a href="<?= base_url('gas-stations/create') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Add Gas Station
    </a>

    <?= form_open(base_url('gas-stations/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" placeholder="Enter gas station name or description">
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
                <th>ID</th><th>Name</th><th>Description</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($gasstations as $gs): ?>
            
            <tr>
                <td><?= esc($gs['id']) ?></td>
                <td><?= esc($gs['name']) ?></td>                
                <td><?= esc($gs['description']) ?></td>                
                <td>
                    <a href="<?= base_url('gas-stations/edit/'.$gs['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <a href="<?= base_url('gas-stations/delete/'.$gs['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this gas station?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
    <?= $pager->links() ?>
    


</div>
<?= $this->endSection() ?>
