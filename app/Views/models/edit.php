<?= $this->extend('main') ?>
<?= $this->section('content') ?>


<form action="<?= base_url('models/update/'.$model['id']) ?>" method="post">
    <div class="form-group">
        <label>Model Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc($model['name']) ?>" required>
    </div>    

    <div class="form-group">
        <label>Description</label>
        <input type="test" name="description" class="form-control" value="<?= esc($model['description']) ?>">
    </div>

   

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('models') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
