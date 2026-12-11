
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
        
    <a href="<?= base_url('po/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('RS',1,0,0)?>">
        <i class="bi bi-plus"></i> Start New PO
    </a>

    <?= form_open(base_url('po/search')) ?>
        <div class="form-group">
            <div class="row"> 

                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= $search ?>" 
                    placeholder="Enter  project code, rs no, po no or supplier name.">
                </div>
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i>&nbsp;Search</button>
                </div>  
                    
            
            </div>
        </div>

    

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
    <?= form_close() ?>
    <table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th class="d-none">ID</th><th>Project Code</th><th>RS No</th><th>PO No</th><th>Date</th><th>Supplier</th><th>Status</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($po as $p): ?>
    
    <tr  data-status="<?= strtolower($p['status']) ?>">
        <td class="d-none"><?= esc($p['id']) ?></td>
        <td><?=implode(", ", $p['projects'])?></td>                
        <td><?=implode(", ", $p['rs_nos'])?></td>
        <td><?= esc($p['po_no']) ?></td> 
        <td><?= date("m/d/Y",strtotime($p['date'])) ?></td>
        <td><?= esc(@$p['supplier']['name']) ?></td>
        <td style="color:<?=$p['color']?>"><?= esc($p['status']) ?></td>
        <td>
            <a href="<?= base_url('po/edit/'.$p['id'].'/'.$page.'/'.$search) ?>" class="btn btn-sm btn-warning <?=GotAccess('PO',0,0,1,$p['id'])?>"><i class="bi bi-pencil-fill "></i></a>
            <a href="<?= base_url('po/view/'.$p['id'].'/'.$page.'/'.$search) ?>" class="btn btn-sm btn-info"><i class="bi bi-folder "></i></a>
            <a href="<?= base_url('po/delete/'.$p['po_no'].'/'.$page.'/'.$search) ?>" class="btn btn-sm btn-danger <?=GotAccess('PO',0,1,0)?>" onclick="return confirm('Delete this PO slip?')"><i class="bi bi-trash"></i></a>
            
            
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
