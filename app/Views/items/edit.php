<?= $this->extend('main') ?>
<?= $this->section('content') ?>


<form action="<?= base_url('items/update/'.$item['id']) ?>" method="post" id="itemForm">
    <div class="form-group">
        <label>Item Name</label>
        <input type="text" name="name" id="name" class="form-control" value="<?= esc($item['name']) ?>" required>
    </div>    

    <div class="form-group">
        <label>Description</label>
        <input type="test" name="description" id="description" class="form-control" value="<?= esc($item['description']) ?>">
    </div>

    <div class="form-group">
        <label>SKU</label>
        <input type="test" name="sku" class="form-control" value="<?= esc($item['sku']) ?>">
    </div>

    <div class="form-group">
        <div class="row">
            <div class="col col-6">
                <label>Category</label>
                
                <select class="form-select" name="category" id="category">
                    <option value=""></option>
                    <?php foreach ($categories as $key => $c) {?>
                        <option value="<?=$c['id']?>" <?=($c['id']==$item['category_id'])?'selected':''?>><?=$c['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
            <div class="col col-6">
                <label>Unit</label>
                
                <select class="form-control form-select" name="unit">
                    <option value=""></option>
                    <?php foreach ($units as $key => $u) {?>
                        <option value="<?=$u['id']?>"  <?=($u['id']==$item['unit_id'])?'selected':''?>><?=$u['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
        </div>
    </div>

    <div class="form-group">
        <div class="row">
            <div class="col col-6">
                <label>Brand</label>
                
                <select class="form-select" name="brand">
                    <option value=""></option>
                    <?php foreach ($brands as $key => $b) {?>
                        <option value="<?=$b['id']?>" <?=($b['id']==$item['brand_id'])?'selected':''?>><?=$b['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
            <div class="col col-6">
                <label>Model</label>
                
                <select class="form-control form-select" name="model">
                    <option value=""></option>
                    <?php foreach ($models as $key => $m) {?>
                        <option value="<?=$m['id']?>"  <?=($m['id']==$item['model_id'])?'selected':''?>><?=$m['name']?></option>
                    <?php } ?>
                    
                </select>
            </div>
        </div>
    </div>

    <input type="hidden" name="page" id="page" value="<?= esc($page) ?>">
    <input type="hidden" name="search" id="search" value="<?= esc($search) ?>">

    <button type="submit" class="btn btn-success">Update</button>
    <!-- <a href="<?= base_url('items') ?>" class="btn btn-secondary">Cancel</a> -->
    <a href="<?= base_url('?page=') ?>" class="btn btn-secondary cancel-btn">Cancel</a>
</form>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        var page = $('#page').val();
        var search = $('#search').val();
        if (search){
            $('.cancel-btn').attr('href', "<?= base_url('items') ?>?page=" + page+"&search="+search);
        }else{
            $('.cancel-btn').attr('href', "<?= base_url('items') ?>?page=" + page);
        }
    });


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


