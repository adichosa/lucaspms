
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
        
    <a href="#" class="btn btn-primary mb-3 generate_sc <?=GotAccess('RS',0,0,1)?>">
        <!-- <i class="bi bi-plus"></i> Start A Stock Card -->
         Generate/Re-generate Stock Cards
    </a>


    <?= form_open(base_url('stock-cards/search')) ?>
        <div class="form-group">
            <div class="row">
                <div class="col col-4">  
                    <select class="form-select" name="project" id="project" style="width:100%"></select>
                </div>
                <div class="col col-6">     
                    <input type="text" class="form-control" name="search" id="search" value="<?=$search?>" 
                    placeholder="Search for Item Name or Item Description">
                </div>
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i>&nbsp;Search</button>
                </div>  
            </div>
        </div>

    <?= form_close() ?>

         
<table class="table table-bordered table-striped " id="itemTable">
    <thead>
        <tr>
            <th class="d-none">ID</th><th>Project Code</th><th>Item Description</th><th>Re-order Point</th><th>Balance On-Hand</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($stockcards as $stockcard): ?>
    
    <tr class="<?= !empty($stockcard['requires_reorder']) ? 'table-danger' : '' ?>">
        <td class="d-none"><?= esc($stockcard['id']) ?></td>
        <td><a href="<?=base_url('projects/edit/'.@$stockcard['project']['id'])?>" target="_blank"><?= esc(@$stockcard['project']['code']) ?></a></td> 
        <td>
            <?= esc($stockcard['item']['description'] ?? '') ?>

            <?php if (!empty($stockcard['requires_reorder'])): ?>
                <span class="badge bg-danger ms-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    REORDER REQUIRED
                </span>
            <?php endif; ?>
        </td>
        <td><?= @esc($stockcard['reorder_point']) ?></td>
        <td><?= round(@esc($stockcard['on-hand-qty']),2) ?></td>
        <td>
            <a href="<?= base_url('stock-cards/edit/'.$stockcard['id']) ?>"
            class="btn btn-sm btn-warning"
            title="Edit">
                <i class="bi bi-pencil-fill"></i>
            </a>

            <?php if (!$stockcard['has_movements']): ?>
                <a href="<?= base_url('stock-cards/delete/'.$stockcard['id']) ?>"
                class="btn btn-sm btn-danger"
                title="Delete"
                onclick="return confirm('Are you sure you want to delete this empty stock card?');">
                    <i class="bi bi-trash-fill"></i>
                </a>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>

<div id="loader" style="display:none; margin-top:10px;width:100%;text-align:center;">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <span> Generating Stock Cards...</span>
</div>


<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>

    $(document).ready(function() {
        let selectedValue = "<?= $project ?>";

        $('.generate_sc').on('click', function() {
            console.log('Generate button pressed!');
            
            $('#loader').show();
            $('.generate_sc').prop('disabled',true);
            $('.pagination').hide();
            $('#itemTable tbody').html('');
            $.ajax({
                url: "<?= base_url('stock-cards/generate'); ?>",
                method: "POST",
                contentType: "application/json",
                // data: JSON.stringify(rs),
                success: function(data) {

                    console.log("data",data);

                    $('#loader').hide();
                    $('.generate_sc').prop('disabled',false);
                    
                    window.location.href = "<?= base_url('stock-cards/'); ?>";
            
                    
                }
            });
        });

        $('#project').select2({
            placeholder: 'Filter by project',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("projects/get-projects")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(project => ({
                        id: project.id,
                        text: project.code
                    }))
                    };
                },
                cache: true
            }
        }); 

        if (selectedValue) {
            projectDetail(selectedValue);
        }

        function projectDetail(id){
            $.ajax({
                url: '<?=base_url('projects/get-project-detail-by-id')?>', 
                type: 'GET', 
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                    
                    let option = new Option(response.code,id, true, true);
                    $('#project').append(option).trigger('change');
                   
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

    });

</script>
<?= $this->endSection() ?>