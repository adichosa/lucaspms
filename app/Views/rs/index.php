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
        
    <a href="<?= base_url('rs/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('RS',0,0,1)?>">
        <i class="bi bi-plus"></i> Start New RS
    </a>

   

    <?= form_open(base_url('rs/search'), []) ?>
        <div class="form-group">
            <div class="row">
                <div class="col col-4">  
                    <select class="form-select" name="project" id="project" style="width:100%"></select>
                </div>
                
                <div class="col col-6">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= $search ?>" 
                    placeholder="">
                </div>
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i>&nbsp;Search</button>
                </div>  
                    
            
            </div>

            
            <div class="row pt-2">
                <div class="col col-12">
                    <div class="mb-3">

                        <?php
                        $status_n = count($status);
                        ?>
                        <label class="mr-3">
                            <input type="checkbox" id="filterAll" <?=($status_n==0 || $status_n==3)?'checked':'';?> />
                            All
                        </label>

                        <label class="mr-3">                            
                            <input type="checkbox"
                                name="status[]"
                                class="status-filter"
                                value="completed" 
                                <?=(in_array('completed',$status) || $status_n==0)?'checked':'';?>
                                
                                />
                            Completed
                        </label>

                        <label class="mr-3">
                            
                            <input type="checkbox"
                                name="status[]"
                                class="status-filter"
                                value="pending" 
                                <?=(in_array('pending',$status) || $status_n==0)?'checked':'';?>
                                
                                />
                            Pending
                        </label>

                        <label class="mr-3">
                            
                            <input type="checkbox"
                                name="status[]"
                                class="status-filter"
                                value="cancelled" 
                                <?=(in_array('cancelled',$status) || $status_n==0)?'checked':'';?>
                                
                                />
                            Cancelled
                        </label>

                    </div>
                </div>
            </div>
        </div>

    <?= form_close() ?>


<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th class="d-none">ID</th><th>Project Code</th><th>RS No</th><th>Date Requested</th><th>Status</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($rs)){?>
    <?php foreach ($rs as $r): ?>

        <?php
        $rowClass = '';

        switch (strtolower(@$r['status'])) {
            case 'completed':
                $rowClass = 'text-success';
                break;
            case 'cancelled':
                $rowClass = 'text-danger';
                break;
            case 'pending':
                $rowClass = 'text-warning';
                break;
        }
        ?>

        <tr class="<?= $rowClass ?>" data-status="<?= strtolower(@$r['status']) ?>">
            <td class="d-none"><?= esc($r['id']) ?></td>
            <td>
                <a href="<?=base_url('projects/edit/'.@$r['project']['id'])?>" target="_blank"
                    >
                    <?= esc(@$r['project']['code']) ?>
                </a>
            </td>
            <td><?= esc($r['rs_no']) ?></td>
            <td><?= esc(date("m/d/Y", strtotime($r['date_requested']))) ?></td>
            <td style="color:<?=@$r['color']?>"><?= @$r['status'] ?></td>
            <td>
                <?php
                $search = empty($search) ? '00000' : $search;
                $project = empty($project) ? '00000' : $project;
                ?>
                <a href="<?= base_url('rs/edit/'.$r['id'].'/'.$page.'/'.$search.'/'.$project) ?>" class="btn btn-sm btn-warning <?=GotAccess('RS',0,0,1,$r['id'])?>">
                    <i class="bi bi-pencil-fill"></i>
                </a>
                <a href="<?= base_url('rs/view/'.$r['id'].'/'.$page.'/'.$search.'/'.$project) ?>" class="btn btn-sm btn-info">
                    <i class="bi bi-folder"></i>
                </a>
                <a href="<?= base_url('rs/delete/'.$r['id'].'/'.$page.'/'.$search.'/'.$project) ?>" class="btn btn-sm btn-danger <?=GotAccess('RS',0,1,0)?>" onclick="return confirm('Delete this request slip?')">
                    <i class="bi bi-trash"></i>
                </a>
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
                    console.log("Project Detail:",response);
                    
                    if (response != null){
                        let option = new Option(response.code,id, true, true);
                        $('#project').append(option).trigger('change');
                    }
                   
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    });


    document.addEventListener('DOMContentLoaded', function () {

        const allCheckbox = document.getElementById('filterAll');
        const statusCheckboxes = document.querySelectorAll('.status-filter');

        function applyFilter() {

            const selectedStatuses = [];

            statusCheckboxes.forEach(cb => {
                if (cb.checked) {
                    selectedStatuses.push(cb.value);
                }
            });

            // document.querySelectorAll('tbody tr[data-status]').forEach(row => {
            //     const status = row.dataset.status;

            //     if (
            //         allCheckbox.checked ||
            //         selectedStatuses.includes(status)
            //     ) {
            //         row.style.display = '';
            //     } else {
            //         row.style.display = 'none';
            //     }
            // });
        }

        allCheckbox.addEventListener('change', function () {

            if (this.checked) {
                statusCheckboxes.forEach(cb => cb.checked = true);
            }

            applyFilter();
        });

        statusCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {

                const checkedCount =
                    document.querySelectorAll('.status-filter:checked').length;

                allCheckbox.checked =
                    checkedCount === statusCheckboxes.length;

                applyFilter();
            });
        });

        applyFilter();
    });


</script>
<?= $this->endSection() ?>
