<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<?php
$status = $tenant['subscription_status'] ?? 'active';
$currentPlan = null;
foreach ($plans as $plan) {
    if (strcasecmp($plan['name'], (string) ($tenant['subscription_plan'] ?? '')) === 0) {
        $currentPlan = $plan;
        break;
    }
}
$daysRemaining = !empty($tenant['subscription_expires_at'])
    ? max(0, (int) (new DateTimeImmutable('today'))->diff(new DateTimeImmutable($tenant['subscription_expires_at']))->format('%r%a'))
    : null;
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h3><i class="bi bi-credit-card me-2"></i>Subscription &amp; Billing</h3>
            <p class="text-muted mb-0"><?= esc($tenant['company_name']) ?></p>
        </div>
        <a href="<?= base_url('plans') ?>" class="btn btn-outline-primary"><i class="bi bi-grid me-1"></i>Compare plans</a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-warning"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (service('request')->getGet('payment') === 'pending'): ?>
        <div class="alert alert-info">Checkout returned to LucasPMS. We’re waiting for the provider’s payment confirmation before changing your access.</div>
    <?php elseif (service('request')->getGet('payment') === 'cancelled'): ?>
        <div class="alert alert-secondary">Checkout was cancelled. No payment was recorded.</div>
    <?php endif; ?>

    <?php if ($isRestricted): ?>
        <div class="alert alert-danger"><strong>Workspace access is restricted.</strong> Contact LucasPMS to arrange renewal or restore access.</div>
    <?php elseif ($inGracePeriod): ?>
        <div class="alert alert-warning"><strong>Payment is due.</strong> Your workspace is in its 7-day grace period. Arrange renewal to avoid interruption.</div>
    <?php elseif ($status === 'trialing'): ?>
        <div class="alert alert-primary"><strong>Your trial is active.</strong>
            <?php if ($daysRemaining !== null): ?> <?= $daysRemaining ?> day<?= $daysRemaining === 1 ? '' : 's' ?> remaining.<?php endif; ?>
            No payment is collected during the trial.
        </div>
    <?php else: ?>
        <div class="alert alert-success">Your subscription is active.</div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white"><h5 class="mb-0">Current subscription</h5></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Plan</dt>
                        <dd class="col-sm-7"><?= esc($tenant['subscription_plan'] ?? 'Legacy') ?></dd>
                        <?php if ($currentPlan): ?>
                            <dt class="col-sm-5">Standard price</dt>
                            <dd class="col-sm-7">₱<?= number_format((int) $currentPlan['monthly']) ?> / month</dd>
                        <?php endif; ?>
                        <dt class="col-sm-5">Status</dt>
                        <dd class="col-sm-7"><span class="badge <?= $status === 'active' ? 'text-bg-success' : ($status === 'trialing' ? 'text-bg-primary' : 'text-bg-warning') ?>"><?= esc(ucwords(str_replace('_', ' ', $status))) ?></span></dd>
                        <dt class="col-sm-5"><?= $status === 'trialing' ? 'Trial ends' : 'Paid through' ?></dt>
                        <dd class="col-sm-7"><?= !empty($tenant['subscription_expires_at']) ? esc($tenant['subscription_expires_at']) : 'No expiry set' ?></dd>
                        <?php if (!empty($tenant['subscription_provider'])): ?>
                            <dt class="col-sm-5">Payment method</dt>
                            <dd class="col-sm-7"><?= esc($tenant['subscription_provider'] === 'paypal' ? 'PayPal' : 'GCash') ?></dd>
                        <?php endif; ?>
                    </dl>
                    <?php if (!empty($tenant['subscription_cancel_at_period_end'])): ?>
                        <div class="alert alert-warning mt-3 mb-0">PayPal renewal is cancelled. Your access remains available through the paid-through date and grace period.</div>
                    <?php elseif (($tenant['subscription_provider'] ?? '') === 'paypal' && !empty($canManageBilling)): ?>
                        <form method="post" action="<?= base_url('billing/paypal/cancel') ?>" class="mt-3" onsubmit="return confirm('Cancel PayPal automatic renewal? Your access continues through the paid-through date.')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Cancel PayPal auto-renewal</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white"><h5 class="mb-0">Payment options</h5></div>
                <div class="card-body">
                    <p class="text-secondary">Choose a plan below to pay by GCash or start automatic monthly renewal with PayPal. GCash is a one-time payment and must be paid again each month.</p>
                    <div class="d-grid gap-2">
                        <?php if ($supportEmail): ?>
                            <a class="btn btn-outline-secondary" href="mailto:<?= esc($supportEmail) ?>?subject=LucasPMS%20billing%20question%20-%20<?= rawurlencode($tenant['company_name']) ?>"><i class="bi bi-envelope me-1"></i>Contact billing support</a>
                        <?php else: ?>
                            <div class="alert alert-light border mb-0">Checkout availability depends on the LucasPMS payment provider setup.</div>
                        <?php endif; ?>
                        <a class="btn btn-outline-secondary" href="<?= base_url('plans') ?>">View available plans</a>
                    </div>
                    <p class="small text-secondary mt-3 mb-0">Access changes only after a verified payment notification from the provider.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <h5 class="mb-3">Available plans</h5>
        <div class="row g-3">
            <?php foreach ($plans as $planKey => $plan): ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100"><div class="card-body">
                        <h6 class="fw-bold"><?= esc($plan['name']) ?></h6>
                        <div class="h4 mb-1">₱<?= number_format((int) $plan['monthly']) ?><small class="fs-6 text-secondary fw-normal"> / mo</small></div>
                        <p class="small text-secondary mb-0"><?= esc($plan['summary']) ?></p>
                        <ul class="small text-secondary ps-3 mt-2 mb-0">
                            <?php foreach (($plan['user_limits'] ?? []) as $role => $limit): ?>
                                <li><?= (int) $limit ?> <?= esc(ucfirst($role)) ?> account<?= (int) $limit === 1 ? '' : 's' ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if (!empty($canManageBilling)): ?>
                            <a class="btn btn-sm btn-outline-primary mt-3" href="<?= base_url('billing/checkout/' . $planKey) ?>">Choose <?= esc($plan['name']) ?></a>
                        <?php endif; ?>
                    </div></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (!empty($payments)): ?>
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white"><h5 class="mb-0">Recent payment history</h5></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Date</th><th>Plan</th><th>Method</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?= esc($payment['paid_at'] ?: $payment['created_at']) ?></td>
                            <td><?= esc($plans[$payment['plan_key']]['name'] ?? $payment['plan_key']) ?></td>
                            <td><?= esc($payment['provider'] === 'paypal' ? 'PayPal' : 'GCash') ?></td>
                            <td>₱<?= number_format(((int) $payment['amount_cents']) / 100, 2) ?></td>
                            <td><span class="badge <?= $payment['status'] === 'paid' ? 'text-bg-success' : ($payment['status'] === 'failed' ? 'text-bg-danger' : 'text-bg-secondary') ?>"><?= esc(ucfirst($payment['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
