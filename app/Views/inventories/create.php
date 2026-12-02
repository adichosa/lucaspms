<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<div class="container">
<h2><?= esc($title) ?></h2>

<form action="<?=base_url('products/inventory_store') ?>" method="post">
    <div class="form-group">
        <label>Warehouse</label>
        <input type="text" name="" value="<?=@$inventory['warehouse']['code']?>" class="form-control" readonly >
        <input type="hidden" name="warehouse_id" value="<?=$warehouse_id?>" class="form-control" >
        <input type="hidden" name="movement_type" value="IN" class="form-control" >
        <input type="hidden" name="reference" value="Opening Stock" class="form-control" >
    </div>

    <div class="form-group">
        <label>Product</label>
        <!-- <input type="text" name="description" class="form-control" value="<?=@$inventory['product']['name']?>"> -->
        <select class="form-control form-select" name="product" disabled>
            <option value=""></option>
            <?php foreach ($products as $key => $p) {?>
                <option value="<?=$p['id']?>"   <?=($p['id']==$inventory['product']['id'])?'selected':''?>             ><?=$p['name']?></option>
            <?php } ?>
            
        </select>
        <input type="hidden" name="product_id" class="form-control" value="<?=@$inventory['product']['id']?>">
    </div>  

    <div class="form-group">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" value="<?=@$inventory[0]['quantity']?@$inventory[0]['quantity']:0?>">
    </div>  

    <div class="form-group">
        <label>Critical Level</label>
        <input type="number" name="critical_level" class="form-control" value="<?=@$inventory[0]['critical_level']?@$inventory[0]['critical_level']:0?>">
    </div>  
    
    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('products') ?>" class="btn btn-secondary">Cancel</a>
    
</form>
</div>
<?= $this->endSection() ?>
