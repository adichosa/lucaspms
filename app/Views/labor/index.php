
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
        
    <a href="<?= base_url('labor/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('Labor',0,0,1)?>">
        <i class="bi bi-plus"></i> Start New Labor Entry
    </a>

    <?= form_open(base_url('labor/search')) ?>
        <div class="form-group">
            <div class="row">
                <div class="col col-10">  
                    <select class="form-select" name="project" id="project" style="width:100%"></select>
                </div>
               
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i>&nbsp;Search</button>
                </div>  
            </div>
        </div>

    <?= form_close() ?>
         
<table class="table table-bordered table-striped text-center ">
    <thead>
        <tr>
            <th class="d-none" rowspan="2" class="align-middle">ID</th><th rowspan="2" class="align-middle">Project Code</th><th colspan="2">Period</th><th rowspan="2" class="align-middle">Amount</th><th rowspan="2" class="align-middle">Action</th>
        </tr>
        <tr>
            <th>From</th><th>To</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($labor_pakyawan)){?>
        <?php foreach ($labor_pakyawan as $l): ?>
        
        <tr>
            <td class="d-none"><?= esc($l['id']) ?></td>
            <td><a href="<?=base_url('projects/edit/'.@$l['project']['id'])?>" target="_blank"><?= esc(@$l['project']['code']) ?></a></td> 
            <td><?= date("m/d/Y",strtotime($l['payroll_from'])) ?></td>    
            <td><?= date("m/d/Y", strtotime($l['payroll_to'])) ?></td>    
            <td><?= esc(toMoney($l['grand_total'])) ?></td>
            <td>
                
                <a href="<?= base_url('labor/edit/'.$l['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                <a href="<?= base_url('labor/delete/'.$l['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('Labor',0,1,0)?>" onclick="return confirm('Delete this labor entry?')"><i class="bi bi-trash"></i></a>
                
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

