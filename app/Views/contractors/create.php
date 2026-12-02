<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?=base_url('contractors/store') ?>" method="post">
    <div class="row">
        <div class="col-6">
            <div class="form-group">
                <label>Contractor Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                <label>Contact Person</label>
                <input type="text" name="contact_person" class="form-control">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-6">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control"></textarea>
            </div>
        </div>
    </div>

    
    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('contractors') ?>" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->endSection() ?>
