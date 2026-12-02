<?= $this->extend('main') ?>
<?= $this->section('content') ?>




<form action="<?= site_url('clients/update/'.$client['id']) ?>" method="post">
    <div class="form-group">
        <label>Client Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc($client['name']) ?>" required>
    </div>    

    <div class="form-group">
        <label>Contact Person</label>
        <input type="text" name="contact_person" class="form-control"  value="<?= esc($client['contact_person']) ?>">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= esc($client['email']) ?>">
    </div>

    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= esc($client['phone']) ?>">
    </div>

    <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control"><?= esc($client['address']) ?></textarea>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= site_url('clients') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
