<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?=base_url('suppliers/store') ?>" method="post">
    <div class="form-group">
        <label>Supplier Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Contact Person</label>
        <input type="text" name="contact_person" class="form-control">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control">
    </div>

    <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control"></textarea>
    </div>

    <div class="form-group">
        <label>Terms</label>
        <input type="text" name="terms" class="form-control">
    </div>

    
    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('suppliers') ?>" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->endSection() ?>
