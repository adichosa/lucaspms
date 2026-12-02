<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?= site_url('suppliers/update/'.$supplier['id']) ?>" method="post">
    <div class="form-group">
        <label>Supplier Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc($supplier['name']) ?>" required>
    </div>

    <div class="form-group">
        <label>Contact Person</label>
        <input type="text" name="contact_person" class="form-control" value="<?= esc($supplier['contact_person']) ?>">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= esc($supplier['email']) ?>">
    </div>

    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= esc($supplier['phone']) ?>">
    </div>

    <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control"><?= esc($supplier['address']) ?></textarea>
    </div>

    <div class="form-group">
        <label>Terms</label>
        <input type="text" name="terms" class="form-control" value="<?= esc($supplier['terms']) ?>">
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= site_url('suppliers') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
