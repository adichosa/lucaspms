<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create your workspace | LucasPMS</title>
    <link rel="stylesheet" href="<?= base_url('public/css/adminlte.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <?php if (ENVIRONMENT !== 'development'): ?><script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script><?php endif; ?>
    <style>
        body { background: #f4f7fb; color: #182230; }
        .signup-shell { max-width: 1060px; }
        .signup-card { border: 0; border-radius: 1rem; box-shadow: 0 16px 45px rgba(24,34,48,.08); }
        .plan-summary { background: #f2f6ff; border-radius: .8rem; }
        .trap-field { position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden; }
    </style>
</head>
<body>
<main class="container signup-shell py-4 py-md-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?= base_url('plans') ?>" class="text-decoration-none fw-bold text-primary">LucasPMS</a>
        <a href="<?= base_url('login') ?>" class="text-decoration-none">Sign in</a>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-lg-7">
            <div class="card signup-card">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h2 fw-bold mb-2">Create your workspace</h1>
                    <p class="text-secondary mb-4">Set up your company and owner account. Your <?= (int) config('SubscriptionPlans')->trialDays ?>-day trial starts after registration.</p>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger"><ul class="mb-0">
                            <?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
                        </ul></div>
                    <?php endif; ?>

                    <form action="<?= base_url('register') ?>" method="post" novalidate>
                        <?= csrf_field() ?>
                        <input type="hidden" name="plan" value="<?= esc($planKey) ?>">
                        <div class="trap-field" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>

                        <h2 class="h6 text-uppercase text-secondary fw-bold mb-3">Company details</h2>
                        <div class="mb-3">
                            <label for="company_name" class="form-label">Company name</label>
                            <input id="company_name" name="company_name" class="form-control form-control-lg" maxlength="150" required value="<?= esc(old('company_name', '')) ?>">
                        </div>
                        <div class="mb-4">
                            <label for="contact_number" class="form-label">Contact number <span class="text-secondary">(optional)</span></label>
                            <input id="contact_number" name="contact_number" class="form-control" maxlength="30" value="<?= esc(old('contact_number', '')) ?>">
                        </div>

                        <h2 class="h6 text-uppercase text-secondary fw-bold mb-3">Workspace owner</h2>
                        <div class="mb-3">
                            <label for="owner_name" class="form-label">Full name</label>
                            <input id="owner_name" name="owner_name" class="form-control" maxlength="150" required autocomplete="name" value="<?= esc(old('owner_name', '')) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Work email</label>
                            <input id="email" name="email" type="email" class="form-control" maxlength="100" required autocomplete="email" value="<?= esc(old('email', '')) ?>">
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input id="password" name="password" type="password" class="form-control" minlength="8" maxlength="72" required autocomplete="new-password">
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirm" class="form-label">Confirm password</label>
                                <input id="password_confirm" name="password_confirm" type="password" class="form-control" minlength="8" maxlength="72" required autocomplete="new-password">
                            </div>
                        </div>

                        <?php if (ENVIRONMENT !== 'development'): ?>
                            <div class="mb-3 d-flex justify-content-center"><div class="cf-turnstile" data-sitekey="<?= esc($siteKey) ?>"></div></div>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary btn-lg w-100">Create workspace and start trial</button>
                        <p class="small text-secondary text-center mt-3 mb-0">By registering, you confirm that you’re authorized to create a workspace for this company.</p>
                    </form>
                </div>
            </div>
        </div>

        <aside class="col-lg-5">
            <div class="plan-summary p-4">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div><span class="badge text-bg-primary-subtle text-primary-emphasis mb-2">Selected plan</span><h2 class="h4 fw-bold mb-1"><?= esc($plan['name']) ?></h2></div>
                    <a href="<?= base_url('plans') ?>" class="small">Change</a>
                </div>
                <div class="h3 fw-bold mt-3 mb-1">₱<?= number_format((int) $plan['monthly']) ?><span class="fs-6 fw-normal text-secondary"> / month</span></div>
                <p class="small text-secondary mb-3">No charge during your <?= (int) config('SubscriptionPlans')->trialDays ?>-day trial.</p>
                <p class="text-secondary"><?= esc($plan['summary']) ?></p>
                <ul class="list-unstyled small mb-3">
                    <?php foreach (($plan['user_limits'] ?? []) as $role => $limit): ?>
                        <li class="mb-1"><i class="bi bi-people text-primary me-2"></i><?= (int) $limit ?> <?= esc(ucfirst($role)) ?> account<?= (int) $limit === 1 ? '' : 's' ?></li>
                    <?php endforeach; ?>
                </ul>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($plan['features'] as $feature): ?><li class="mb-2"><i class="bi bi-check2 text-success me-2"></i><?= esc($feature) ?></li><?php endforeach; ?>
                </ul>
                <hr>
                <p class="small text-secondary mb-0"><i class="bi bi-wallet2 me-1"></i> GCash and PayPal are the planned payment options. Billing will be arranged before the trial ends.</p>
            </div>
            <p class="small text-secondary mt-3">Need help? <a href="<?= base_url('plans') ?>">Review all plans</a>.</p>
        </aside>
    </div>
</main>
</body>
</html>
