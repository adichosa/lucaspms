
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
        
    <a href="<?= base_url('wrs/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('WRS',0,0,1)?>">
        <i class="bi bi-plus"></i> Start New WRS
    </a>

    <?= form_open(base_url('wrs/search')) ?>
        <div class="form-group">
            <div class="row">
                <div class="col col-4">  
                    <select class="form-select" name="project" id="project" style="width:100%"></select>
                </div>
                <div class="col col-6">     
                    <input type="text" class="form-control" name="search" id="search" value="<?=$search?>" 
                    placeholder="Enter WRS No., Item Name or Item Description">
                </div>
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i>&nbsp;Search</button>
                </div>  
            </div>
        </div>

    <?= form_close() ?>

         
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th class="d-none">ID</th><th>Origin-Project Code</th><th>Destination-Project Code</th><th>WRS No</th><th>Date Requested</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($wrs)){?>
        <?php foreach ($wrs as $w): ?>
        
        <tr>
            <td class="d-none"><?= esc($w['id']) ?></td>
            <td><a href="<?=base_url('projects/edit/'.@$w['origin_project']['id'])?>" target="_blank"><?= esc(@$w['origin_project']['code']) ?></a></td> 
            <td><a href="<?=base_url('projects/edit/'.@$w['destination_project']['id'])?>" target="_blank"><?= esc(@$w['destination_project']['code']) ?></a></td>          
            <td><?= esc($w['wrs_no']) ?></td>    
            <td><?= date("m/d/Y", strtotime($w['date_requested'])) ?></td>
            <td>

                <?php
                $search = empty($search) ? '00000' : $search;
                $project = empty($project) ? '00000' : $project;
                ?>
                <!-- <a href="<?= base_url('wrs/edit/'.$w['id'].'/'.$page.'/'.$search) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                <a href="<?= base_url('wrs/view/'.$w['id'].'/'.$page.'/'.$search) ?>" class="btn btn-sm btn-info"><i class="bi bi-folder"></i></a>
                <a href="<?= base_url('wrs/delete/'.$w['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('WRS',0,1,0)?>" 
                onclick="return confirm('Delete this withdrawal request slip?')"><i class="bi bi-trash"></i></a> -->


                <a href="<?= base_url('wrs/edit/'.$w['id'].'/'.$page.'/'.$search.'/'.$project) ?>" class="btn btn-sm btn-warning <?=GotAccess('WRS',0,0,1,$w['id'])?>"><i class="bi bi-pencil-fill"></i></a>
                <a href="<?= base_url('wrs/view/'.$w['id'].'/'.$page.'/'.$search.'/'.$project) ?>" class="btn btn-sm btn-info"><i class="bi bi-folder"></i></a>
                <a href="<?= base_url('wrs/delete/'.$w['id'].'/'.$page.'/'.$search.'/'.$project) ?>" class="btn btn-sm btn-danger <?=GotAccess('WRS',0,1,0)?>" onclick="return confirm('Delete this withdrawal request slip?')"><i class="bi bi-trash"></i></a>
            
                
            </td>
        </tr>
        <?php endforeach; ?>
    <?php }?>
    </tbody>
</table>

<?php if ($pager){?>
    <?php if ($pager->getPageCount() > 1 ):?>
    <?= $pager->links() ?>
    <?php endif;?>
<?php }?>



</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>

    $(document).ready(function() {
        let selectedValue = "<?= $project ?>";

        console.log('project',selectedValue);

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

