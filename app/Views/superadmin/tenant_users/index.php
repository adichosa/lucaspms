
<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<div class="container-fluid module-list-page">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3><?= esc($tenant['company_name']) ?></h3>
            <p class="text-muted mb-0">Tenant User Management</p>
        </div>

        <a href="<?= base_url('superadmin/tenants/' . $tenant['id'] . '/users/create') ?>"
           class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Add User
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= esc($user['id']) ?></td>
                                <td><?= esc($user['fullname']) ?></td>
                                <td><?= esc($user['username']) ?></td>
                                <td><?= esc($user['email']) ?></td>
                                <td><?= esc($user['role_name'] ?? 'N/A') ?></td>
                                <td>
                                    <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : 'secondary' ?>">
                                        <?= esc(ucfirst($user['status'])) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No users found for this tenant.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

    <a href="<?= base_url('superadmin/tenants') ?>" class="btn btn-secondary mt-3">
        Back to Tenants
    </a>

    

</div>

<?= $this->endSection() ?>
