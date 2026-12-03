
<?= $this->extend('main') ?>
<?= $this->section('content') ?>
        
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('projects/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('RS',0,0,1)?>">
        <i class="bi bi-plus"></i> Start New Project
    </a>


    <?= form_open(base_url('projects/search2')) ?>
        <div class="form-group">
            <div class="row">

                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" placeholder="Enter project code, name, description or status">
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
            <th class="d-none">ID</th><th>Project Code</th><th>Project Name</th><th>Description</th><th>Original Contract Cost</th><th>Status</th><th>Progress</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($projects as $p): ?>
    
    <tr>
        <td class="d-none"><?= esc($p['id']) ?></td>
        <td><?= esc($p['code']) ?></td>                
        <td><?= esc($p['name']) ?></td>                
        <td><?= character_limiter(esc($p['description']),100) ?></td>     
        <td class="text-end" style="">
            <?php if (!$p['special']){?>
                <?= toMoney(is_null($p['occ'])?0:$p['occ'], "PHP") ?>            
            <?php }?>
        </td>
        <td style="width:100px;">
            <?php if (!$p['special']){?>
                <?= esc($p['status']) ?>            
            <?php }?>
        </td>
        <td class="text-end">
            <?php if (!$p['special']){?>
                <?=round($p['est_proj_mat'],2);?>%      
            <?php }?>
        </td>
      
        <td>
            <?php if (!$p['special']){?>
            
            <a href="<?= base_url('projects/edit/'.$p['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
            <a href="<?= base_url('projects/delete/'.$p['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('RS',0,1,0)?>" onclick="return confirm('Delete this project?')"><i class="bi bi-trash"></i></a>
            <?php }?>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>


<?php if ($pager->getPageCount()> 1 ):?>

   
<?= $pager->links() ?>
<?php endif;?>
<?= $this->endSection() ?>
