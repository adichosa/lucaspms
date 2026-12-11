<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4" style="max-width: 1080px">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="mb-1">Checkout</h3>
            <p class="text-muted mb-0"><?= esc($tenant['company_name']) ?></p>
        </div>
        <a href="<?= base_url('billing') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back to billing</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <span class="badge text-bg-primary-subtle text-primary-emphasis mb-2">Monthly subscription</span>
                    <h1 class="h3 fw-bold"><?= esc($plan['name']) ?></h1>
                    <p class="text-secondary"><?= esc($plan['summary']) ?></p>
                    <div class="display-6 fw-bold">₱<?= number_format((int) $plan['monthly']) ?><small class="fs-6 fw-normal text-secondary"> / month</small></div>
                    <hr>
                    <p class="small text-secondary mb-0">Your workspace will be marked paid only after the payment provider confirms the charge.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white"><h2 class="h5 mb-0">Choose a payment method</h2></div>
                <div class="card-body p-4">
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                    <?php endif; ?>

                    <section class="border rounded-3 p-3 p-md-4 mb-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="fs-3 text-primary"><i class="bi bi-wallet2"></i></div>
                            <div class="flex-grow-1">
                                <h3 class="h5">GCash</h3>
                                <p class="text-secondary small">Pay this month’s invoice securely through PayMongo. GCash is a one-time payment, so renewals must be paid again each month.</p>
                                <?php if ($paymongoEnabled): ?>
                                    <form method="post" action="<?= base_url('billing/checkout/gcash/' . $planKey) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-primary"><i class="bi bi-arrow-up-right-square me-1"></i>Continue to GCash</button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-primary" type="button" disabled><?= !empty($activePayPalSubscription) ? 'PayPal renewal is active' : 'GCash setup required' ?></button>
                                    <div class="form-text"><?= !empty($activePayPalSubscription) ? 'Cancel PayPal auto-renewal before choosing a separate GCash payment.' : 'GCash checkout is unavailable until PayMongo keys and its webhook are configured.' ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>

                    <section class="border rounded-3 p-3 p-md-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="fs-3 text-primary"><i class="bi bi-paypal"></i></div>
                            <div class="flex-grow-1">
                                <h3 class="h5">PayPal automatic renewal</h3>
                                <p class="text-secondary small">Authorize a monthly subscription through PayPal. You can cancel renewal from the LucasPMS billing page.</p>
                                <?php if ($paypalEnabled): ?>
                                    <div id="paypal-button-container"></div>
                                    <div id="paypal-checkout-message" class="small mt-2" role="status"></div>
                                <?php else: ?>
                                    <button class="btn btn-outline-primary" type="button" disabled><?= !empty($activePayPalSubscription) ? 'PayPal renewal already active' : 'PayPal setup required' ?></button>
                                    <div class="form-text"><?= !empty($activePayPalSubscription) ? 'Your current automatic renewal is active for this workspace.' : 'PayPal credentials, this plan’s PayPal plan ID, and the PayPal webhook must be configured.' ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>

                    <div class="alert alert-light border small mt-3 mb-0"><i class="bi bi-shield-check me-1"></i>LucasPMS never receives or stores your PayPal or GCash credentials.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($paypalEnabled): ?>
<script src="https://www.paypal.com/sdk/js?client-id=<?= esc($paypalClientId, 'url') ?>&vault=true&intent=subscription"></script>
<script>
const paypalMessage = document.getElementById('paypal-checkout-message');
paypal.Buttons({
    createSubscription: function (data, actions) {
        paypalMessage.textContent = 'Preparing PayPal checkout…';
        return fetch('<?= base_url('billing/paypal/attempt/' . $planKey) ?>', {
            method: 'POST',
            headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
        }).then(response => response.json()).then(result => {
            if (result.status !== 'success') throw new Error(result.message || 'Could not start checkout.');
            window.lucasBillingReference = result.reference;
            return actions.subscription.create({
                plan_id: '<?= esc($paypalPlanId, 'js') ?>',
                custom_id: result.reference,
                application_context: {
                    brand_name: 'LucasPMS',
                    shipping_preference: 'NO_SHIPPING',
                    user_action: 'SUBSCRIBE_NOW'
                }
            });
        });
    },
    onApprove: function (data) {
        paypalMessage.textContent = 'Confirming your subscription…';
        const body = new URLSearchParams({
            reference: window.lucasBillingReference || '',
            subscription_id: data.subscriptionID || ''
        });
        return fetch('<?= base_url('billing/paypal/confirm') ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json'},
            body: body.toString()
        }).then(response => response.json()).then(result => {
            if (result.status === 'success') {
                paypalMessage.textContent = result.message;
                window.setTimeout(() => window.location.href = '<?= base_url('billing') ?>', 1800);
            } else {
                paypalMessage.textContent = result.message || 'PayPal confirmation is pending. Refresh billing shortly.';
            }
        }).catch(() => {
            paypalMessage.textContent = 'PayPal confirmation is pending. Refresh billing shortly.';
        });
    },
    onCancel: function () { paypalMessage.textContent = 'PayPal checkout was cancelled; no subscription was activated.'; },
    onError: function () { paypalMessage.textContent = 'PayPal could not complete checkout. Please try again.'; }
}).render('#paypal-button-container');
</script>
<?php endif; ?>

<?= $this->endSection() ?>
