<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?= base_url('brands/update/'.$brand['id']) ?>" method="post">
    <div class="form-group">
        <label>Brand Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc($brand['name']) ?>" required>
    </div>    

    <div class="form-group">
        <label>Description</label>
        <input type="test" name="description" class="form-control" value="<?= esc($brand['description']) ?>">
    </div>

   

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('brands') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
