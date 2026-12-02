<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?= base_url('categories/update/'.$category['id']) ?>" method="post">
    <div class="form-group">
        <label>Unit Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc($category['name']) ?>" required>
    </div>    

    <div class="form-group">
        <label>Description</label>
        <input type="test" name="description" class="form-control" value="<?= esc($category['description']) ?>">
    </div>

   

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('categories') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
