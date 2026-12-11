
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
        
    <a href="<?= base_url('jo/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('Job Order',0,0,1)?>">
        <i class="bi bi-plus"></i> Start New JO
    </a>

    <?= form_open(base_url('jo/search')) ?>
        <div class="form-group">
            <div class="row">
                

                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= $search?>"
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
                        <label class="mr-3 d-none">
                            <input class="" type="checkbox" id="filterAll" <?=($status_n==0 || $status_n==3)?'checked':'';?> />
                            All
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
            <th class="d-none">ID</th><th>Project Code</th><th>Date</th><th>JO No</th><th>Equipment Code</th><th>Plate No</th><th>Remarks</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($jo)){?>
    <?php foreach ($jo as $j): ?>
    
    <tr>
        <td class="d-none"><?= esc($j['id']) ?></td>
        <td><a href="<?=base_url('projects/edit/'.@$j['project']['id'])?>" target="_blank"><?= esc(@$j['project']['code']) ?></a></td> 
        <td><?= date("m/d/Y",strtotime($j['date'])) ?></td>    
        <td><?= esc(@$j['jo_no']) ?></td>    
        <td><?= esc(@$j['equipment']['code']) ?></td>  
        <td><?= esc(@$j['equipment']['plate_no']) ?></td>    
        <td style="color:<?=$j['color']?>"><?= (@$j['cancelled'])?"Cancelled | ".date("m/d/Y",strtotime($j['date_cancelled'])):"" ?></td>    
        <td>            
            <a href="<?= base_url('jo/edit/'.$j['id'].'/'.$page.'/'.$search) ?>" class="btn btn-sm btn-warning <?=GotAccess('JO',0,0,1,$j['id'])?>"><i class="bi bi-pencil-fill"></i></a>
            <a href="<?= base_url('jo/view/'.$j['id'].'/'.$page.'/'.$search) ?>" class="btn btn-sm btn-info"><i class="bi bi-folder"></i></a>
            <a href="<?= base_url('jo/delete/'.$j['id']. '/'.$page.'/'.$search) ?>" class="btn btn-sm btn-danger <?=GotAccess('JO',0,1,0)?>" onclick="return confirm('Delete this JO?')"><i class="bi bi-trash"></i></a>
            
            
        </td>
    </tr>
<?php endforeach; ?>
<?php } ?>  
    </tbody>
</table>

<?php if ($pager){?>
    <?php if ($pager->getPageCount() > 1 ):?>
    <?= $pager->links() ?>
    <?php endif;?>
<?php } ?>
</div>
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>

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
