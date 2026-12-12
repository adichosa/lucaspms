<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h3>Project closeout</h3>
            <p class="text-muted mb-0"><?= esc($project['code']) ?> · <?= esc($project['name']) ?></p>
        </div>
        <a href="<?= base_url('projects/edit/' . $project['id']) ?>" class="btn btn-outline-secondary">Back to project</a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-warning"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if ($materials): ?>
        <div class="alert alert-info">Review the remaining stock below. Transfer it to an On-going project using a WRS. The transfer will record stock out, stock in, and FIFO allocations together.</div>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white"><h5 class="mb-0">Materials remaining on hand</h5></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Item</th><th>Description</th><th class="text-end">Remaining quantity</th></tr></thead>
                    <tbody>
                    <?php foreach ($materials as $material): ?>
                        <tr>
                            <td><?= esc($material['item_name'] ?? ('Item #' . $material['item_id'])) ?></td>
                            <td><?= esc($material['description'] ?? '') ?></td>
                            <td class="text-end"><?= esc(rtrim(rtrim(number_format((float) $material['remaining_qty'], 3, '.', ''), '0'), '.')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($ongoingProjects): ?>
            <form action="<?= base_url('wrs/create') ?>" method="get" class="card border-0 shadow-sm">
                <input type="hidden" name="closeout" value="1">
                <input type="hidden" name="origin_project_id" value="<?= (int) $project['id'] ?>">
                <div class="card-body row g-3 align-items-end">
                    <div class="col-md-8">
                        <label for="destination_project_id" class="form-label">Transfer remaining materials to</label>
                        <select id="destination_project_id" name="destination_project_id" class="form-select" required>
                            <option value="">Select an On-going project</option>
                            <?php foreach ($ongoingProjects as $destination): ?>
                                <option value="<?= (int) $destination['id'] ?>"><?= esc($destination['code'] . ' — ' . $destination['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">Create transfer WRS</button>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-warning">There are no other On-going projects available as a transfer destination. Update another project to On-going or reconcile these materials before closeout.</div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-success">No positive material balances remain on this project.</div>
        <form action="<?= base_url('projects/closeout/' . $project['id'] . '/finish') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-success">Mark project Finished</button>
        </form>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
