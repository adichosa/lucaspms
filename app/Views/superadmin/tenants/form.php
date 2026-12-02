
<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($tenant);
$action = $isEdit
    ? base_url('superadmin/tenants/update/'.$tenant['id'])
    : base_url('superadmin/tenants/store');

$errors = session()->getFlashdata('errors') ?? [];
?>

<div class="container-fluid py-4">

    <div class="mb-4">
        <h3>
            <i class="bi bi-building-add"></i>
            <?= esc($title) ?>
        </h3>
        <small class="text-muted">Company registration information</small>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="post" action="<?= $action ?>">

                <?= csrf_field() ?>

                <div class="row g-3">

                    <div class="col-md-8">
                        <label class="form-label">
                            Company Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="company_name"
                               class="form-control"
                               required
                               value="<?= esc(old('company_name', $tenant['company_name'] ?? '')) ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Company Code <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="company_code"
                               class="form-control text-uppercase"
                               required
                               value="<?= esc(old('company_code', $tenant['company_code'] ?? '')) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= esc(old('email', $tenant['email'] ?? '')) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="text"
                               name="contact_number"
                               class="form-control"
                               value="<?= esc(old('contact_number', $tenant['contact_number'] ?? '')) ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Company Address</label>
                        <textarea name="address"
                                  class="form-control"
                                  rows="3"><?= esc(old('address', $tenant['address'] ?? '')) ?></textarea>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="<?= base_url('superadmin/tenants') ?>"
                       class="btn btn-light">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        <?= $isEdit ? 'Update Tenant' : 'Register Tenant' ?>
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
