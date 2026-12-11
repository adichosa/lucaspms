
<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<div class="module-list-page">
    <div class="module-list-heading">
        <div>
            <h2><?= esc($title ?? $page_name ?? 'Records') ?></h2>
            <p>Search and manage records for your workspace.</p>
        </div>
    </div>


<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<?php if (!empty($search)):?>
<a href="<?= base_url('items/create/'.$page. "/". $search) ?>" class="btn btn-primary mb-3">
<?php else: ?>
<a href="<?= base_url('items/create') ?>" class="btn btn-primary mb-3">
<?php endif; ?>
    <i class="fas fa-plus"></i> Add Item
</a>

<?= form_open(base_url('items/search')) ?>
    <div class="form-group">
        <div class="row">

            <div class="col col-10">     
                <input type="text" class="form-control" name="search" id="search" value="<?=esc($search)?>" 
                placeholder="Enter item name, description or sku">
            </div>
            <div class="col col-2">                    
                <button type="submit" class="btn btn-primary">Search</button>
            </div>  
        </div>
    </div>

<?= form_close() ?>

         
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th class="d-none">ID</th><th>Item Name</th><th>Description</th><th>SKU</th><th>Category</th><th>Unit</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($items as $i): ?>
    
    <tr>
        <td class="d-none"><?= esc($i['id']) ?></td>
        <td><?= esc($i['name']) ?></td>                
        <td><?= esc($i['description']) ?></td>     
        <td><?= esc($i['sku']) ?></td>
        <td><?= esc(@$i['category']['name']) ?></td>                
        <td><?= esc(@$i['unit']['name']) ?></td>
        <td>
            <a href="<?= base_url('items/edit/'.$i['id'].'/'.$page.'/'.esc($search))?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
            
            <button id="moveToBOQ" onclick="moveToBOQ('<?=$i['id']?>','<?=$page?>','<?=esc($search)?>')" class="btn btn-info btn-sm <?=GotAccess('RS',0,1,0)?>" data-bs-toggle="tooltip" title="Move to BOQ"><i class="bi bi-arrow-repeat"></i></button>
            <a href="<?= base_url('items/delete/'.$i['id'] .'/'.$page ) .'?search=' .urlencode($search)?>" 
                class="btn btn-sm btn-danger" 
                onclick="return confirm('Delete this item?')">
                <i class="bi bi-trash"></i>
            </a>
            
            
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>




<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>


</div>
<?= $this->endSection() ?>



<?= $this->section('scripts') ?>
<script>
function moveToBOQ(id,page=1,search=null) {
    // let rs=null;

    console.log(id,page,search);
    if (!confirm('Are you sure you want to move this to BOQ?')) return;

    $.ajax({
        url: "<?= base_url('items/move/'); ?>"+id+"/"+page+"/"+search,
        method: "GET",
        contentType: "application/json",
        // data: JSON.stringify(selectedIds),
        success: function(res) {

            console.log("res", res);
            if (res.status === 'success') {
                alert('Item moved to BOQ successfully!');
                window.location.href = "<?=base_url('items?page=')?>" + page + "&search="+search;
            } else {
                alert('Something went wrong! Unable to move item to BOQ.');
            }
        }
    });
}

</script>
<?= $this->endSection() ?>