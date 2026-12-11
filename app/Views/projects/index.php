<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<?php
$projectCount = count($projects);
$ongoingCount = count(array_filter($projects, static fn ($project) => ($project['status'] ?? '') === 'On-going'));
$searchValue = service('request')->getGet('search') ?? '';
?>

<div class="container-fluid py-3">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Projects</h2>
            <p class="text-muted mb-0">Review project status, contract value, and material progress.</p>
        </div>
        <a href="<?= base_url('projects/create') ?>" class="btn btn-primary <?= GotAccess('RS', 0, 0, 1) ?>">
            <i class="bi bi-plus-lg me-1"></i> New Project
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Projects on this page</div>
                        <div class="fs-3 fw-semibold"><?= number_format($projectCount) ?></div>
                    </div>
                    <span class="rounded-circle bg-primary-subtle text-primary p-3"><i class="bi bi-buildings fs-5"></i></span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">On-going on this page</div>
                        <div class="fs-3 fw-semibold"><?= number_format($ongoingCount) ?></div>
                    </div>
                    <span class="rounded-circle bg-success-subtle text-success p-3"><i class="bi bi-activity fs-5"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="mb-1">Project List</h5>
                    <small class="text-muted">Search by project code, name, description, or status.</small>
                </div>
                <?= form_open(base_url('projects/search2'), ['class' => 'd-flex gap-2', 'role' => 'search']) ?>
                    <input type="search" class="form-control" name="search" id="search"
                           value="<?= esc($searchValue) ?>" placeholder="Search projects" aria-label="Search projects">
                    <button type="submit" class="btn btn-outline-primary text-nowrap">
                        <i class="bi bi-search me-1"></i> Search
                    </button>
                    <?php if ($searchValue !== ''): ?>
                        <a href="<?= base_url('projects/') ?>" class="btn btn-outline-secondary">Clear</a>
                    <?php endif; ?>
                <?= form_close() ?>
            </div>
        </div>

        <div class="card-body p-0">
            <?php if (empty($projects)): ?>
                <div class="text-center py-5 px-3">
                    <i class="bi bi-folder2-open fs-1 text-muted"></i>
                    <h5 class="mt-3">No projects found</h5>
                    <p class="text-muted mb-3"><?= $searchValue !== '' ? 'Try changing your search.' : 'Create a project to get started.' ?></p>
                    <?php if ($searchValue === ''): ?>
                        <a href="<?= base_url('projects/create') ?>" class="btn btn-primary <?= GotAccess('RS', 0, 0, 1) ?>">New Project</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Project</th>
                                <th>Description</th>
                                <th class="text-end">Original Contract Cost</th>
                                <th>Status</th>
                                <th style="min-width: 180px">Material Progress</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $project): ?>
                                <?php
                                    $isSpecial = !empty($project['special']);
                                    $status = $project['status'] ?? '';
                                    $statusClass = match ($status) {
                                        'On-going' => 'success',
                                        'Pending' => 'warning',
                                        'Finished' => 'secondary',
                                        'Not Started' => 'primary',
                                        default => 'light text-dark',
                                    };
                                    $progress = max(0, (float) ($project['est_proj_mat'] ?? 0));
                                    $barWidth = min(100, $progress);
                                    $progressClass = $progress >= 100 ? 'bg-danger' : ($progress >= 80 ? 'bg-warning' : 'bg-info');
                                ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold"><?= esc($project['name'] ?? 'Unnamed project') ?></div>
                                        <span class="badge text-bg-light border mt-1"><?= esc($project['code'] ?? '') ?></span>
                                    </td>
                                    <td class="text-muted" style="max-width: 320px">
                                        <?= !empty($project['description']) ? character_limiter(esc($project['description']), 110) : '<span class="fst-italic">No description</span>' ?>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <?= !$isSpecial ? esc(toMoney((float) ($project['occ'] ?? 0), 'PHP')) : '—' ?>
                                    </td>
                                    <td>
                                        <?php if (!$isSpecial): ?>
                                            <span class="badge text-bg-<?= esc($statusClass) ?>"><?= esc($status ?: 'Unspecified') ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!$isSpecial): ?>
                                            <?php if ((float) ($project['est_proj_mat'] ?? 0) > 0): ?>
                                                <div class="d-flex justify-content-between small mb-1">
                                                    <span><?= number_format($progress, 1) ?>%</span>
                                                    <?php if ($progress > 100): ?><span class="text-danger">Over estimate</span><?php endif; ?>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Material cost progress" aria-valuenow="<?= esc((string) min(100, $progress)) ?>" aria-valuemin="0" aria-valuemax="100" style="height: 7px">
                                                    <div class="progress-bar <?= $progressClass ?>" style="width: <?= esc((string) $barWidth) ?>%"></div>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted small">No material estimate</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end text-nowrap pe-3">
                                        <?php if (!$isSpecial): ?>
                                            <a href="<?= base_url('projects/edit/' . (int) $project['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit project" aria-label="Edit project">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?= base_url('projects/delete/' . (int) $project['id']) ?>" class="btn btn-sm btn-outline-danger <?= GotAccess('RS', 0, 1, 0) ?>" title="Delete project" aria-label="Delete project" onclick="return confirm('Delete this project?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">Not editable</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($pager->getPageCount() > 1): ?>
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">Page <?= number_format((int) $page) ?> of <?= number_format($pager->getPageCount()) ?></small>
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
