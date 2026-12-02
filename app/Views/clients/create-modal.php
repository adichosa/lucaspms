




<form action="" id="clientForm" method="post">
    <div class="form-group">
        <label>Client Name</label>
        <input type="text" name="name" class="form-control" required>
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

    
    <button type="submit" data-bs-dismiss="modal" class="btn btn-success" id="submit">Save</button>
    <a href="#" data-bs-dismiss="modal" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->section('scripts') ?>
<script>


</script>
<?= $this->endSection() ?>