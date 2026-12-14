<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create your workspace | LucasPMS</title>
    <link rel="stylesheet" href="<?= base_url('public/css/bootstrap@5.3.2/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <?php if (ENVIRONMENT !== 'development'): ?><script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script><?php endif; ?>
    <style>
        :root { --ink:#172b4d; --muted:#61718a; --blue:#1459d9; --blue-dark:#0d347a; --pale:#f2f6ff; --line:#e1e8f2; }
        body { min-height:100vh; color:var(--ink); font-family:system-ui,-apple-system,"Segoe UI",sans-serif; background:radial-gradient(ellipse at 85% 8%,#dceaff 0,transparent 35%),linear-gradient(135deg,#f7faff,#edf4ff); }
        .signup-shell { max-width:1140px; }
        .signup-header { min-height:4rem; border-bottom:1px solid var(--line); background:rgba(255,255,255,.94); }
        .brand-logo { width:3.5rem; height:3.5rem; object-fit:contain; }
        .signup-brand { color:var(--ink); }
        .signup-kicker { color:var(--blue); font-size:.78rem; letter-spacing:.12em; }
        .signup-card,.plan-summary { height:100%; border:1px solid var(--line); border-radius:1rem; background:#fff; box-shadow:0 12px 35px rgba(24,34,48,.055); }
        .plan-summary { height:auto; }
        .signup-card .form-label { color:var(--ink); font-weight:600; }
        .signup-card .form-control { border-color:#cbd7e7; }
        .signup-card .form-control:focus { border-color:var(--blue); box-shadow:0 0 0 .2rem rgba(20,89,217,.15); }
        .btn-primary { background:var(--blue); border-color:var(--blue); }
        .btn-primary:hover { background:#1049b3; border-color:#1049b3; }
        .text-primary { color:var(--blue)!important; }
        .signup-title { letter-spacing:-.04em; }
        .trap-field { position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden; }
    </style>
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/images/favicon.ico') ?>?v=2">
</head>
<body>
<header class="signup-header">
    <div class="container signup-shell d-flex justify-content-between align-items-center">
        <a href="<?= base_url('plans') ?>" class="navbar-brand signup-brand d-flex align-items-center gap-2 fw-bold text-decoration-none"><img class="brand-logo" src="<?= base_url('public/images/jvc-logo.png') ?>" alt="LucasPMS logo">LucasPMS</a>
        <a href="<?= base_url('login') ?>" class="text-decoration-none fw-semibold">Sign in</a>
    </div>
</header>

<main class="container signup-shell py-4 py-md-5">

    <div class="row g-4 align-items-start">
        <div class="col-lg-7">
            <div class="card signup-card">
                <div class="card-body p-4 p-md-5">
                    <p class="signup-kicker text-uppercase fw-bold mb-2">Start your free trial</p>
                    <h1 class="h2 fw-bold signup-title mb-2">Create your workspace</h1>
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
                    <a href="<?= base_url('plans') ?>#pricing" class="small">Change</a>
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
