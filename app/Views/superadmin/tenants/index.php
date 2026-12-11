
<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4 module-list-page">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">
                <i class="bi bi-buildings"></i> Tenant Management
            </h3>
            <small class="text-muted">Manage registered LucasPMS companies</small>
        </div>

        <a href="<?= base_url('superadmin/tenants/create') ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Tenant
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Company Code</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Tenant Status</th>
                            <th>Plan / Subscription</th>
                            <th width="160">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($tenants)): ?>
                            <?php foreach ($tenants as $tenant): ?>
                                <tr>
                                    <td><?= esc($tenant['id']) ?></td>

                                    <td>
                                        <strong><?= esc($tenant['company_name']) ?></strong>
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= esc($tenant['company_code']) ?>
                                        </span>
                                    </td>

                                    <td><?= esc($tenant['email'] ?? '') ?></td>

                                    <td><?= esc($tenant['contact_number'] ?? '') ?></td>

                                    <td>
                                        <?php
                                        $statusClass = match ($tenant['status']) {
                                            'active' => 'success',
                                            'suspended' => 'danger',
                                            default => 'secondary'
                                        };
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?>">
                                            <?= esc(ucfirst($tenant['status'])) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong><?= esc($tenant['subscription_plan'] ?? 'Legacy') ?></strong><br>
                                        <small class="text-muted">
                                            <?= esc(ucwords(str_replace('_', ' ', $tenant['subscription_status'] ?? 'active'))) ?>
                                            <?php if (!empty($tenant['subscription_expires_at'])): ?>
                                                · through <?= esc($tenant['subscription_expires_at']) ?>
                                            <?php else: ?>
                                                · no expiry
                                            <?php endif; ?>
                                        </small>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-1">
                                            <form method="post"
                                                action="<?= base_url('superadmin/tenants/manage/'.$tenant['id']) ?>">

                                                <?= csrf_field() ?>

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-success"
                                                        title="Manage Tenant"
                                                        <?= $tenant['status'] !== 'active' ? 'disabled' : '' ?>>

                                                    <i class="bi bi-box-arrow-in-right"></i>
                                                </button>
                                            </form>
                                            
                                            <a href="<?= base_url('superadmin/tenants/edit/'.$tenant['id']) ?>"
                                               class="btn btn-sm btn-outline-primary"
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?= base_url('superadmin/tenants/' . $tenant['id'] . '/users') ?>"
                                                class="btn btn-sm btn-outline-info">
                                                    <i class="bi bi-people"></i>
                                            </a>

                                            <?php if ($tenant['status'] !== 'suspended'): ?>
                                                <form method="post"
                                                      action="<?= base_url('superadmin/tenants/status/'.$tenant['id']) ?>"
                                                      onsubmit="return confirm('Change this tenant status?')">
                                                    <?= csrf_field() ?>

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-warning"
                                                            title="Activate/Deactivate">
                                                        <i class="bi bi-power"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No registered tenants found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
