<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<form action="<?= site_url('equipment-operators/update/'.$equipmentoperator['id']) ?>" method="post">
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc($equipmentoperator['name']) ?>" required>
    </div>    

    <div class="form-group">
        <label>Address</label>
        <input type="text" name="address" class="form-control" value="<?= esc($equipmentoperator['address']) ?>">
    </div>

    <div class="form-group">
        <label>Contact No</label>
        <input type="text" name="contact_no" class="form-control" value="<?= esc($equipmentoperator['contact_no']) ?>">
    </div>

    

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= site_url('equipment-operators') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>


