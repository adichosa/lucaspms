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
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
        
    <?php if (!empty($canManageUsers)): ?>
        <a href="<?= base_url('users/create') ?>" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Add User
        </a>
    <?php endif; ?>

    <form action="<?= base_url('users') ?>" method="get" class="mb-3">
        <div class="form-group">
            <div class="row">  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= esc($search ?? '') ?>" placeholder="Enter username, name, or email">
                </div>
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>  
                    
               
            </div>
        </div>
       
    </form>
        
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th class="d-none">ID</th><th>Fullname</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($users as $u): ?>
            
            <tr>
                <td class="d-none"><?= esc($u['id']) ?></td>
                <td><?= esc($u['fullname']) ?></td> 
                <td><?= esc($u['username']) ?></td>                
                <td><?= esc($u['email']) ?></td> 
                <td ><span class="badge bg-info"><?= @ucfirst(esc($u['role']['name'])) ?></span></td> 
                <td>
                    <span class="badge <?= $u['status'] == 'active' ? 'bg-success' : 'bg-secondary' ?>">
                        <?= ucfirst($u['status']) ?>
                    </span>
                </td>              
                <td>
                    <?php if (!empty($canManageUsers) && (int) $u['role_id'] !== 4): ?>
                    <a href="<?= base_url('users/edit/'.$u['id']) ?>" class="btn btn-sm btn-warning" aria-label="Edit user"><i class="bi bi-pencil-fill"></i></a>
                    <form action="<?= base_url('users/delete/'.$u['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this user?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger" aria-label="Delete user"><i class="bi bi-trash"></i></button>
                    </form>
                    <?php endif; ?>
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
