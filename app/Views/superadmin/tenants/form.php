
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

            <form method="post" action="<?= $action ?>" enctype="multipart/form-data">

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

                    <?php foreach ([
                        'logo' => ['Tenant logo', 'logo_path', 'Max 1 MB · JPEG, PNG, or WebP · 100×50 to 1200×800 px'],
                        'letterhead' => ['Report letterhead', 'letterhead_path', 'Max 3 MB · JPEG, PNG, or WebP · 800×120 to 2400×600 px'],
                    ] as $uploadField => [$uploadLabel, $pathField, $uploadHelp]): ?>
                        <div class="col-md-6">
                            <label class="form-label" for="<?= esc($uploadField) ?>"><?= esc($uploadLabel) ?></label>
                            <label class="tenant-upload-zone w-100 border border-2 border-dashed rounded-3 p-3 text-center" for="<?= esc($uploadField) ?>" data-upload-zone>
                                <input class="d-none" type="file" id="<?= esc($uploadField) ?>" name="<?= esc($uploadField) ?>" accept="image/jpeg,image/png,image/webp" data-upload-input>
                                <i class="bi bi-cloud-arrow-up fs-3 text-primary d-block"></i>
                                <span class="d-block fw-semibold" data-upload-name>Drop image here or browse</span>
                                <small class="text-muted d-block mt-1"><?= esc($uploadHelp) ?></small>
                                <img class="img-fluid mt-3 rounded border <?= empty($tenant[$pathField] ?? null) ? 'd-none' : '' ?>" style="max-height:120px" data-upload-preview
                                     src="<?= !empty($tenant[$pathField]) ? base_url('public/' . $tenant[$pathField]) : '' ?>" alt="Current <?= esc(strtolower($uploadLabel)) ?>">
                            </label>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($isEdit): ?>
                        <div class="col-12"><hr><h5 class="mb-0">Manual Subscription</h5></div>
                        <div class="col-md-4">
                            <label class="form-label">Plan</label>
                            <input type="text" name="subscription_plan" class="form-control" maxlength="80" required
                                   value="<?= esc(old('subscription_plan', $tenant['subscription_plan'] ?? 'Legacy')) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Subscription Status</label>
                            <?php $subscriptionStatus = old('subscription_status', $tenant['subscription_status'] ?? 'active'); ?>
                            <select name="subscription_status" class="form-control" required>
                                <?php foreach (['trialing' => 'Trialing', 'active' => 'Active', 'past_due' => 'Past due', 'suspended' => 'Suspended', 'cancelled' => 'Cancelled'] as $statusValue => $statusLabel): ?>
                                    <option value="<?= esc($statusValue) ?>" <?= $subscriptionStatus === $statusValue ? 'selected' : '' ?>><?= esc($statusLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Paid Through / Trial Ends</label>
                            <input type="date" name="subscription_expires_at" class="form-control"
                                   value="<?= esc(old('subscription_expires_at', $tenant['subscription_expires_at'] ?? '')) ?>">
                            <small class="text-muted">Access continues for 7 days after this date.</small>
                        </div>
                    <?php endif; ?>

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

<style>
.tenant-upload-zone { cursor: pointer; min-height: 150px; background: var(--bs-tertiary-bg); transition: border-color .15s, background .15s; }
.tenant-upload-zone.is-dragging { border-color: var(--bs-primary) !important; background: rgba(var(--bs-primary-rgb), .08); }
</style>
<script>
document.querySelectorAll('[data-upload-zone]').forEach((zone) => {
    const input = zone.querySelector('[data-upload-input]');
    const name = zone.querySelector('[data-upload-name]');
    const preview = zone.querySelector('[data-upload-preview]');
    const showFile = (file) => {
        if (!file) return;
        name.textContent = file.name;
        if (file.type.startsWith('image/')) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    };
    input.addEventListener('change', () => showFile(input.files[0]));
    ['dragenter', 'dragover'].forEach((eventName) => zone.addEventListener(eventName, (event) => {
        event.preventDefault(); zone.classList.add('is-dragging');
    }));
    ['dragleave', 'drop'].forEach((eventName) => zone.addEventListener(eventName, (event) => {
        event.preventDefault(); zone.classList.remove('is-dragging');
    }));
    zone.addEventListener('drop', (event) => {
        const file = event.dataTransfer.files[0];
        if (!file) return;
        const transfer = new DataTransfer(); transfer.items.add(file); input.files = transfer.files; showFile(file);
    });
});
</script>

<?= $this->endSection() ?>
