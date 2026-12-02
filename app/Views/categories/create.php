<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?=base_url('categories/store') ?>" method="post">
    <div class="form-group">
        <label>Category Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <input type="text" name="description" class="form-control">
    </div>  
    
    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('categories') ?>" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->endSection() ?>
