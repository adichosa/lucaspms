<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Plans | LucasPMS</title>
    <link rel="stylesheet" href="<?= base_url('public/css/adminlte.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body { background: #f4f7fb; color: #182230; }
        .pricing-shell { max-width: 1180px; }
        .pricing-hero { padding: 3.5rem 1rem 2.25rem; text-align: center; }
        .plan-card { height: 100%; border: 1px solid #e4e9f0; border-radius: 1rem; box-shadow: 0 12px 35px rgba(24,34,48,.06); }
        .plan-card.popular { border: 2px solid #0d6efd; transform: translateY(-6px); }
        .plan-price { font-size: 2.4rem; font-weight: 700; letter-spacing: -.04em; }
        .feature-list { min-height: 142px; }
        @media (max-width: 768px) { .plan-card.popular { transform: none; } .feature-list { min-height: 0; } }
    </style>
</head>
<body>
<main class="container pricing-shell pb-5">
    <header class="pricing-hero">
        <a href="<?= base_url('login') ?>" class="text-decoration-none fw-semibold">LucasPMS</a>
        <h1 class="display-5 fw-bold mt-3">Choose a plan for your team</h1>
        <p class="lead text-secondary mb-2">Construction projects, purchasing, stock, and cost tracking in one workspace.</p>
        <span class="badge text-bg-primary-subtle text-primary-emphasis">Every new workspace starts with a <?= (int) $trialDays ?>-day trial</span>
    </header>

    <div class="row g-4 align-items-stretch">
        <?php foreach ($plans as $key => $plan): ?>
            <div class="col-md-4">
                <section class="card plan-card <?= !empty($plan['popular']) ? 'popular' : '' ?>">
                    <div class="card-body p-4 d-flex flex-column">
                        <?php if (!empty($plan['popular'])): ?><span class="badge text-bg-primary align-self-start mb-3">Most popular</span><?php endif; ?>
                        <h2 class="h4 fw-bold"><?= esc($plan['name']) ?></h2>
                        <p class="text-secondary"><?= esc($plan['summary']) ?></p>
                        <div class="plan-price">₱<?= number_format((int) $plan['monthly']) ?><span class="fs-6 fw-normal text-secondary"> / month</span></div>
                        <p class="small text-secondary">Monthly billing. Annual billing can be arranged with LucasPMS.</p>
                        <hr>
                        <ul class="list-unstyled feature-list mb-4">
                            <?php foreach (($plan['user_limits'] ?? []) as $role => $limit): ?>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i><?= (int) $limit ?> <?= esc(ucfirst($role)) ?> account<?= (int) $limit === 1 ? '' : 's' ?></li>
                            <?php endforeach; ?>
                            <?php foreach ($plan['features'] as $feature): ?>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i><?= esc($feature) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="btn <?= !empty($plan['popular']) ? 'btn-primary' : 'btn-outline-primary' ?> mt-auto" href="<?= base_url('register/' . $key) ?>">
                            Start free trial <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </section>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center text-secondary small mt-4">
        <p class="mb-2">No payment is collected during the trial. Choose GCash or PayPal when billing is arranged for your workspace.</p>
        <a href="<?= base_url('login') ?>">Already have an account? Sign in</a>
        <?php if (!empty($supportEmail)): ?>
            <span class="mx-2">·</span><a href="mailto:<?= esc($supportEmail) ?>">Ask about plans</a>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
