
<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">
    

    <h3 class="mb-4">
        <i class="bi bi-shield-lock"></i>
        Super Admin Dashboard
    </h3>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Tenants</div>
                    <h2><?= $total_tenants ?></h2>
                    <i class="bi bi-buildings fs-3 text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Active Tenants</div>
                    <h2><?= $active_tenants ?></h2>
                    <i class="bi bi-check-circle fs-3 text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Tenant Users</div>
                    <h2><?= $total_users ?></h2>
                    <i class="bi bi-people fs-3 text-info"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h5>Platform Management</h5>

            <a href="<?= base_url('superadmin/tenants') ?>"
               class="btn btn-primary mt-2">
                <i class="bi bi-buildings"></i>
                Manage Tenants
            </a>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
