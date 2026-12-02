<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?= site_url('contractors/update/'.$contractor['id']) ?>" method="post">
    <div class="row">
        <div class="col-6">
            <div class="form-group">
                <label>Contractor Name</label>
                <input type="text" name="name" class="form-control" value="<?= esc($contractor['name']) ?>" required>
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                <label>Contact Person</label>
                <input type="text" name="contact_person" class="form-control" value="<?= esc($contractor['contact_person']) ?>">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-6">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc($contractor['email']) ?>">
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= esc($contractor['phone']) ?>">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control"><?= esc($contractor['address']) ?></textarea>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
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
                <td>
                    <?php if (!$p['special']){?>
                        <?= toMoney(is_null($p['occ'])?0:$p['occ'], "PHP") ?>            
                    <?php }?>
                </td>
                <td>
                    <?php if (!$p['special']){?>
                        <?= esc($p['status']) ?>            
                    <?php }?>
                </td>
                <td>
                    <?php if (!$p['special']){?>
                        <?=$p['est_proj_mat'];?>%      
                    <?php }?>
                </td>
            
                <td>
                    <?php if (!$p['special']){?>
                    <a href="<?= base_url('projects/edit/'.$p['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    
                    <?php }?>
                </td>
            </tr>
        <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= site_url('contractors') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
