<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="mb-4">
        <h3><i class="bi bi-credit-card"></i> Subscription &amp; Billing</h3>
        <p class="text-muted mb-0"><?= esc($tenant['company_name']) ?></p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-warning"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if ($isRestricted): ?>
        <div class="alert alert-danger">
            <strong>Access is restricted.</strong> Contact LucasPMS support to renew or restore your subscription.
        </div>
    <?php elseif ($inGracePeriod): ?>
        <div class="alert alert-warning">
            <strong>Payment is due.</strong> Your account is in its 7-day grace period. Contact LucasPMS support to renew.
        </div>
    <?php else: ?>
        <div class="alert alert-success">Your subscription is active.</div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="max-width: 760px">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Plan</dt>
                <dd class="col-sm-8"><?= esc($tenant['subscription_plan'] ?? 'Legacy') ?></dd>
                <dt class="col-sm-4">Subscription status</dt>
                <dd class="col-sm-8"><?= esc(ucwords(str_replace('_', ' ', $tenant['subscription_status'] ?? 'active'))) ?></dd>
                <dt class="col-sm-4">Paid through / trial ends</dt>
                <dd class="col-sm-8">
                    <?= !empty($tenant['subscription_expires_at']) ? esc($tenant['subscription_expires_at']) : 'No expiry set' ?>
                </dd>
            </dl>
            <hr>
            <p class="mb-0">LucasPMS billing is managed manually. Please contact your LucasPMS account representative to arrange payment or discuss renewal.</p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
