<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?= base_url('units/update/'.$unit['id']) ?>" method="post">
    <div class="form-group">
        <label>Brand Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc($unit['name']) ?>" required>
    </div>    

    <div class="form-group">
        <label>Description</label>
        <input type="test" name="description" class="form-control" value="<?= esc($unit['description']) ?>">
    </div>
   
    <input type="hidden" name="page" id="page" value="<?= esc($page) ?>">
    <input type="hidden" name="search" id="search" value="<?= esc($search) ?>">

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('units/?page='.$page.'&search='.$search) ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
