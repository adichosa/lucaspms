<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?= base_url('gas-stations/update/'.$gasstation['id']) ?>" method="post">
    <div class="form-group">
        <label>Gas Station Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc($gasstation['name']) ?>" required>
    </div>    

    <div class="form-group">
        <label>Description</label>
        <input type="test" name="description" class="form-control" value="<?= esc($gasstation['description']) ?>">
    </div>

   

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('gas-stations') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
