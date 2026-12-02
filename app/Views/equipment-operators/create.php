<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?=base_url('equipment-operators/store') ?>" method="post">
    <div class="row">
        <div class="col col-12">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col col-12">
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" class="form-control">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col col-12">
            <div class="form-group">
                <label>Contact No</label>
                <input type="text" name="contact_no" class="form-control">
            </div>
        </div>
    </div>

   
    
    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('equipment-operators') ?>" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->endSection() ?>

