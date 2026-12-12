<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<?php
$equipmentInfo = $equipment['info'] ?? [];
$historyRows = $equipment['jo'] ?? [];
$filters = $filters ?? ['start' => '', 'end' => '', 'search' => '', 'status' => 'all'];
?>
<div class="module-list-page">
    <div class="module-list-heading d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h2><?= esc($title ?? 'Equipment History') ?></h2>
            <p>Job order history for this equipment.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('equipments/fuel/' . $id) ?>" class="btn btn-info">
                <i class="bi bi-droplet-fill"></i> Fuel Transactions
            </a>
            <a href="<?= site_url('equipments') ?>" class="btn btn-secondary">Back to Equipment</a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Equipment:</strong> <?= esc($equipmentInfo['name'] ?? '') ?></div>
                <div class="col-md-4"><strong>Code:</strong> <?= esc($equipmentInfo['code'] ?? '') ?></div>
                <div class="col-md-4"><strong>Plate No.:</strong> <?= esc($equipmentInfo['plate_no'] ?? '') ?></div>
            </div>
        </div>
    </div>

    <form method="get" action="<?= site_url('equipments/history/' . $id) ?>" class="card card-body mb-3">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="start" class="form-label">From date</label>
                <input type="date" class="form-control" name="start" id="start" value="<?= esc($filters['start']) ?>">
            </div>
            <div class="col-md-3">
                <label for="end" class="form-label">To date</label>
                <input type="date" class="form-control" name="end" id="end" value="<?= esc($filters['end']) ?>">
            </div>
            <div class="col-md-2">
                <label for="search" class="form-label">Search history</label>
                <input type="search" class="form-control" name="search" id="search" value="<?= esc($filters['search']) ?>" placeholder="JO number or work details">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" name="status" id="status">
                    <option value="all" <?= $filters['status'] === 'all' ? 'selected' : '' ?>>All</option>
                    <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="cancelled" <?= $filters['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
            </div>
        </div>
        <div class="mt-3">
            <a href="<?= site_url('equipments/history/' . $id) ?>" class="btn btn-sm btn-outline-secondary">Clear filters</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>JO No.</th>
                    <th>Work Period</th>
                    <th>Estimated Repair</th>
                    <th>Problems Encountered</th>
                    <th>Work Done</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($historyRows)): ?>
                    <tr><td colspan="7" class="text-center py-4">No job order history matches these filters.</td></tr>
                <?php else: ?>
                    <?php foreach ($historyRows as $jo): ?>
                        <tr>
                            <td><?= esc($jo['date'] ?? '') ?></td>
                            <td>
                                <a href="<?= site_url('jo/edit/' . $jo['id'] . '/1') ?>" target="_blank" rel="noopener">
                                    <?= esc($jo['jo_no'] ?? '') ?>
                                </a>
                            </td>
                            <td>
                                <?php if (!empty($jo['date_started']) || !empty($jo['date_completed'])): ?>
                                    <?= esc($jo['date_started'] ?? '—') ?> to <?= esc($jo['date_completed'] ?? '—') ?>
                                    <?php if (!empty($jo['time_started']) || !empty($jo['time_completed'])): ?>
                                        <small class="d-block text-muted"><?= esc($jo['time_started'] ?? '') ?><?= !empty($jo['time_started']) && !empty($jo['time_completed']) ? ' – ' : '' ?><?= esc($jo['time_completed'] ?? '') ?></small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">Not recorded</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($jo['est_days_for_repair'])): ?>
                                    <?= esc($jo['est_days_for_repair']) ?> <?= esc($jo['est_days_for_repair_unit'] ?? 'days') ?>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="history-description"><?= nl2br(esc($jo['problems_encountered'] ?? '')) ?></td>
                            <td class="history-description"><?= nl2br(esc($jo['details_of_work_done'] ?? '')) ?></td>
                            <td>
                                <?php if (!empty($jo['cancelled'])): ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                    <?php if (!empty($jo['date_cancelled'])): ?><small class="d-block mt-1"><?= esc($jo['date_cancelled']) ?></small><?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-success">Active</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pager->getPageCount() > 1): ?>
        <?= $pager->links() ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
