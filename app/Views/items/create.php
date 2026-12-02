<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<form action="<?=base_url('items/store') ?>" method="post" id="itemForm">
    <div class="form-group">
        <label>Item Name</label>
        <input type="text" name="name" id="name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <input type="text" name="description" id="description" class="form-control">
    </div>  

    <div class="form-group">
        <label>SKU</label>
        <input type="text" name="sku" class="form-control">
    </div>  

    <div class="form-group">
        <div class="row">
            <div class="col col-6">
                <label>Category</label>
                
                <select class="form-select" name="category" id="category">
                    <option value=""></option>
                    <?php foreach ($categories as $key => $c) {?>
                        <option value="<?=$c['id']?>"><?=$c['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
            <div class="col col-6">
                <label>Unit</label>
                
                <select class="form-control form-select" name="unit">
                    <option value=""></option>
                    <?php foreach ($units as $key => $u) {?>
                        <option value="<?=$u['id']?>"><?=$u['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
        </div>
    </div> 

    <div class="form-group">
        <div class="row">
            <div class="col col-6">
                <label>Brand</label>
                
                <select class="form-control form-select" name="brand">
                    <option value=""></option>
                    <?php foreach ($brands as $key => $b) {?>
                        <option value="<?=$b['id']?>"><?=$b['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
            <div class="col col-6">
                <label>Model</label>
                
                <select class="form-control form-select" name="model">
                    <option value=""></option>
                    <?php foreach ($models as $key => $m) {?>
                        <option value="<?=$m['id']?>"><?=$m['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
        </div>
    </div> 

    <input type="hidden" name="page" value="<?=$page?>">
    <input type="hidden" name="search" value="<?=$search?>">
    
    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('items/?page='.$page.'&search='.$search) ?>" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('itemForm').addEventListener('submit', function(e) {

    let name = document.getElementById('name').value.trim();
    let description = document.getElementById('description').value.trim();
    let category = document.getElementById('category').value;

    if (name === '' || description === '' || category === '') {
        e.preventDefault();
        alert('Item Name, Description, and Category are required.');
        return false;
    }
});


</script>
<?= $this->endSection() ?>