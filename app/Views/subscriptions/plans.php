<?php
$demoEmail = 'lucaspmsllc@gmail.com';
$supportEmail = trim((string) ($supportEmail ?? '')) ?: $demoEmail;
$demoVideoUrl = base_url('public/images/demo.mp4') . '?v=2';
$canonicalUrl = current_url();
$demoRequestErrors = session()->getFlashdata('demo_request_errors') ?? [];
$demoRequestSuccess = session()->getFlashdata('demo_request_success');
$demoMinDate = (new DateTimeImmutable('today', new DateTimeZone('Asia/Manila')))->format('Y-m-d');
$softwareOffers = array_map(static fn (array $plan): array => [
    '@type' => 'Offer',
    'name' => $plan['name'] . ' monthly plan',
    'price' => (int) $plan['monthly'],
    'priceCurrency' => 'PHP',
    'description' => 'Billed monthly.',
], $plans);
$softwareStructuredData = [
    '@context' => 'https://schema.org',
    '@type' => 'SoftwareApplication',
    'name' => 'LucasPMS',
    'applicationCategory' => 'BusinessApplication',
    'operatingSystem' => 'Web browser',
    'description' => 'Cloud-based construction project management software for projects, purchasing, inventory, and cost monitoring. Includes a ' . (int) $trialDays . '-day free trial.',
    'url' => $canonicalUrl,
    'offers' => $softwareOffers,
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Construction Management Software Philippines | LucasPMS</title>
    <meta name="description" content="Manage construction projects, material inventory, purchase orders, and project costs in one cloud-based system. Start your 14-day LucasPMS free trial.">
    <link rel="canonical" href="<?= esc($canonicalUrl, 'attr') ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Construction Management Software Philippines | LucasPMS">
    <meta property="og:description" content="Manage construction projects, material inventory, purchase orders, and project costs in one cloud-based system. Start your 14-day LucasPMS free trial.">
    <meta property="og:url" content="<?= esc($canonicalUrl, 'attr') ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Construction Management Software Philippines | LucasPMS">
    <meta name="twitter:description" content="Manage construction projects, material inventory, purchase orders, and project costs in one cloud-based system. Start your 14-day LucasPMS free trial.">
    <script type="application/ld+json"><?= json_encode($softwareStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <link rel="stylesheet" href="<?= base_url('public/css/bootstrap@5.3.2/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        :root { --ink:#172b4d; --muted:#61718a; --blue:#1459d9; --blue-dark:#0d347a; --pale:#f2f6ff; --line:#e1e8f2; }
        html { scroll-behavior:smooth; scroll-padding-top:5rem; }
        body { color:var(--ink); font-family:system-ui,-apple-system,"Segoe UI",sans-serif; }
        .site-nav { background:#fff; border-bottom:1px solid var(--line); }
        .brand-logo { width:3.5rem; height:3.5rem; object-fit:contain; }
        .nav-link { color:var(--ink); font-weight:600; }
        .hero { overflow:hidden; background-image:linear-gradient(90deg,rgba(247,250,255,.97) 0%,rgba(237,244,255,.91) 48%,rgba(237,244,255,.76) 100%),url('<?= base_url('public/images/lucaspms-dashboard.png') ?>'); background-position:center,right center; background-size:cover,140% auto; background-repeat:no-repeat; }
        .hero-inner { padding-top:5.5rem; padding-bottom:5.5rem; }
        .eyebrow { color:var(--blue); font-size:.78rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
        .hero h1 { max-width:720px; font-size:clamp(2.7rem,5vw,4.7rem); line-height:1.04; letter-spacing:-.055em; }
        .hero-copy { max-width:610px; color:var(--muted); font-size:1.2rem; }
        .btn-primary { background:var(--blue); border-color:var(--blue); }
        .btn-primary:hover { background:#1049b3; border-color:#1049b3; }
        .demo-request-modal .modal-content { border:1px solid var(--line); border-radius:1rem; box-shadow:0 20px 60px rgba(24,34,48,.2); }
        .demo-request-modal .modal-header { border-bottom-color:var(--line); }
        .demo-request-modal .modal-title { color:var(--ink); letter-spacing:-.03em; }
        .demo-request-modal .form-label { color:var(--ink); font-weight:600; }
        .demo-request-modal .form-control:focus { border-color:var(--blue); box-shadow:0 0 0 .2rem rgba(20,89,217,.15); }
        .demo-request-trap { position:absolute; left:-10000px; width:1px; height:1px; overflow:hidden; }
        .hero-art { min-height:370px; position:relative; display:grid; place-items:center; }
        .flow-card { z-index:1; width:min(100%,470px); padding:1.5rem; border:1px solid #dce5f2; border-radius:1.35rem; background:#fff; box-shadow:0 25px 70px rgba(25,55,105,.15); transform:rotate(-2deg); }
        .flow-title { font-size:.85rem; color:var(--muted); }
        .flow-grid { display:grid; grid-template-columns:1fr 1fr; gap:.75rem; margin-top:1.1rem; }
        .flow-item { min-height:102px; padding:1rem; border:1px solid var(--line); border-radius:.9rem; background:#fbfdff; }
        .flow-item i { display:block; margin-bottom:.55rem; color:var(--blue); font-size:1.25rem; }
        .flow-item strong { display:block; font-size:.91rem; }
        .flow-item span { color:var(--muted); font-size:.76rem; }
        .flow-lines { position:absolute; width:92%; height:87%; border:1px dashed #9ab8ed; border-radius:48% 52% 45% 55%; transform:rotate(14deg); }
        .section-pad { padding:5.5rem 0; }
        .section-heading { max-width:760px; margin:0 auto 3rem; text-align:center; }
        .section-heading h2 { margin-top:.7rem; font-size:clamp(2rem,3.5vw,3rem); letter-spacing:-.04em; }
        .section-heading p { color:var(--muted); font-size:1.08rem; }
        .problem-section { background:#fff; }
        .problem-card,.feature-card { height:100%; padding:1.5rem; border:1px solid var(--line); border-radius:1rem; background:#fff; }
        .problem-card { display:flex; align-items:flex-start; gap:1rem; }
        .problem-card i { display:grid; flex:0 0 2.5rem; width:2.5rem; height:2.5rem; place-items:center; border-radius:.75rem; color:#b44b32; background:#fff1eb; }
        .problem-card p { margin:0; font-weight:650; }
        .feature-section { background:var(--pale); }
        .feature-card { border-color:transparent; box-shadow:0 8px 25px rgba(25,55,105,.045); }
        .feature-card i { display:grid; width:3rem; height:3rem; margin-bottom:1rem; place-items:center; border-radius:.9rem; color:var(--blue); background:#e8f0ff; font-size:1.35rem; }
        .feature-card h3 { font-size:1.05rem; }
        .feature-card p { margin:0; color:var(--muted); font-size:.92rem; }
        .demo-section { background:#fff; }
        .media-placeholder { height:100%; min-height:270px; display:grid; place-items:center; padding:2rem; border:1px dashed #9db5da; border-radius:1.2rem; color:var(--muted); background:linear-gradient(145deg,#f7faff,#eef4ff); text-align:center; }
        .media-placeholder i { display:block; margin-bottom:.8rem; color:var(--blue); font-size:2rem; }
        .media-placeholder strong { display:block; margin-bottom:.4rem; color:var(--ink); }
        .demo-screenshot { margin:0; overflow:hidden; border:1px solid var(--line); border-radius:1.2rem; background:#fff; box-shadow:0 12px 35px rgba(24,34,48,.08); }
        .demo-screenshot img { display:block; width:100%; height:auto; }
        .demo-screenshot video { display:block; width:100%; height:auto; }
        .demo-feature-row .demo-screenshot { height:100%; }
        .demo-feature-row .demo-screenshot video { height:100%; object-fit:cover; }
        .demo-screenshot figcaption { padding:.8rem 1rem; color:var(--muted); font-size:.9rem; }
        .pricing-section { background:#f7f9fc; }
        .plan-card { height:100%; border:1px solid var(--line); border-radius:1rem; box-shadow:0 12px 35px rgba(24,34,48,.055); }
        .plan-card.popular { border:2px solid var(--blue); transform:translateY(-7px); }
        .plan-price { font-size:2.4rem; font-weight:750; letter-spacing:-.045em; }
        .plan-price small { font-size:.92rem; font-weight:450; letter-spacing:0; color:var(--muted); }
        .faq-section { background:#fff; }
        .accordion-item { border:1px solid var(--line); border-radius:.8rem!important; overflow:hidden; }
        .accordion-button { color:var(--ink); font-weight:700; }
        .accordion-button:not(.collapsed) { color:var(--blue); background:#f4f7ff; box-shadow:none; }
        .accordion-button:focus { box-shadow:0 0 0 .2rem rgba(20,89,217,.15); }
        .final-cta { padding:4rem 1rem; color:#fff; background:linear-gradient(120deg,#0d347a,#1459d9); text-align:center; }
        .final-cta p { color:#d9e6ff; }
        footer { padding:1.5rem 0; color:var(--muted); background:#f7f9fc; font-size:.9rem; }
        @media(max-width:767.98px) { .hero-inner { padding-top:4rem; padding-bottom:3.5rem; } .hero-art { min-height:320px; } .section-pad { padding:4rem 0; } .plan-card.popular { transform:none; } }
        @media(prefers-reduced-motion:reduce) { html { scroll-behavior:auto; } *,*::before,*::after { animation-duration:.01ms!important; transition-duration:.01ms!important; } }
    </style>
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/images/favicon.ico') ?>?v=2">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav sticky-top" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= base_url('plans') ?>"><img class="brand-logo" src="<?= base_url('public/images/jvc-logo.png') ?>" alt="LucasPMS logo">LucasPMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="siteNav">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <a class="nav-link" href="#features">Features</a><a class="nav-link" href="#product-demo">Product demo</a><a class="nav-link" href="#pricing">Pricing</a><a class="nav-link" href="#faq">FAQ</a>
                <a class="btn btn-outline-primary ms-lg-2" href="<?= base_url('login') ?>">Sign in</a><a class="btn btn-primary ms-lg-1" href="<?= base_url('register') ?>">Start free trial</a>
            </div>
        </div>
    </div>
</nav>

<main>
    <section class="hero">
        <div class="container hero-inner">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <p class="eyebrow">Construction project management software</p>
                    <h1 class="fw-bold mb-4">Construction Project Management Software Built for Filipino Contractors</h1>
                    <p class="hero-copy mb-4">One platform for project management, purchasing, inventory and cost monitoring.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <button class="btn btn-primary btn-lg px-4" type="button" data-bs-toggle="modal" data-bs-target="#demoRequestModal"><i class="bi bi-calendar2-check me-2" aria-hidden="true"></i>Book a Free Demo</button>
                        <a class="btn btn-outline-primary btn-lg px-4" href="<?= base_url('register') ?>">Start Free Trial</a>
                    </div>
                    <p class="mt-3 mb-0 small text-secondary"><i class="bi bi-check-circle-fill text-success me-1"></i><?= (int) $trialDays ?> days to explore LucasPMS</p>
                </div>
                <div class="col-lg-5">
                    <div class="hero-art" role="img" aria-label="Infographic showing construction projects connected to purchasing, inventory and cost monitoring">
                        <div class="flow-lines" aria-hidden="true"></div>
                        <div class="flow-card" aria-hidden="true">
                            <div class="d-flex justify-content-between align-items-center"><strong>Construction operations</strong><span class="badge rounded-pill text-bg-success">Connected</span></div>
                            <div class="flow-title mt-1">One workspace from project to cost</div>
                            <div class="flow-grid">
                                <div class="flow-item"><i class="bi bi-building"></i><strong>Projects</strong><span>Plan and monitor work</span></div>
                                <div class="flow-item"><i class="bi bi-cart-check"></i><strong>Purchasing</strong><span>Requests to receiving</span></div>
                                <div class="flow-item"><i class="bi bi-box-seam"></i><strong>Inventory</strong><span>Track stock movement</span></div>
                                <div class="flow-item"><i class="bi bi-graph-up-arrow"></i><strong>Project costs</strong><span>See costs and reports</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="problem-section section-pad" aria-labelledby="problems-title">
        <div class="container">
            <div class="section-heading"><p class="eyebrow">The day-to-day challenge</p><h2 id="problems-title">Still managing construction operations through spreadsheets?</h2><p>Bring the key workflows together and give your team a clearer view of the work.</p></div>
            <div class="row g-3">
                <?php foreach ([['bi-boxes','Disorganized material inventory.'],['bi-currency-dollar','Difficult expense monitoring.'],['bi-file-earmark-text','Manual purchase order processing.'],['bi-eye','Limited visibility into project costs.']] as [$icon, $problem]): ?>
                    <div class="col-md-6"><div class="problem-card"><i class="bi <?= esc($icon) ?>" aria-hidden="true"></i><p><?= esc($problem) ?></p></div></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="feature-section section-pad" id="features" aria-labelledby="features-title">
        <div class="container">
            <div class="section-heading"><p class="eyebrow">One connected workspace</p><h2 id="features-title">Everything your construction team needs</h2><p>Coordinate field and office workflows with tools designed around construction operations.</p></div>
            <div class="row g-3">
                <?php $features = [
                    ['bi-building-gear','Project management','Organize project activity and follow progress in one workspace.'],
                    ['bi-clipboard2-check','Requisition and job order management','Keep requests and job orders connected to project work.'],
                    ['bi-cart-check','Purchase orders and receiving','Manage purchasing and record received materials.'],
                    ['bi-box-seam','Stock cards and inventory','Track stock activity and material balances.'],
                    ['bi-graph-up-arrow','Project cost monitoring','Review costs alongside project information.'],
                    ['bi-bar-chart-line','Reports and analytics','Use reports and dashboards to review operations.'],
                ]; foreach ($features as [$icon, $title, $description]): ?>
                    <div class="col-sm-6 col-lg-4"><article class="feature-card"><i class="bi <?= esc($icon) ?>" aria-hidden="true"></i><h3><?= esc($title) ?></h3><p><?= esc($description) ?></p></article></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="demo-section section-pad" id="product-demo" aria-labelledby="demo-title">
        <div class="container">
            <div class="section-heading"><p class="eyebrow">A closer look</p><h2 id="demo-title">See LucasPMS in action</h2><p>Explore the workflows for projects, purchasing, inventory and cost monitoring.</p></div>
            <?php if ($demoRequestSuccess): ?><div class="alert alert-success" role="status"><?= esc($demoRequestSuccess) ?></div><?php endif; ?>
            <div class="row g-4 align-items-stretch demo-feature-row">
                <div class="col-lg-7"><figure class="demo-screenshot"><img src="<?= base_url('public/images/lucaspms-dashboard-public.png') ?>" alt="LucasPMS construction dashboard showing project counts and project cost analytics" loading="lazy"><figcaption>LucasPMS project dashboard and cost analytics</figcaption></figure></div>
                <div class="col-lg-5">
                    <figure class="demo-screenshot">
                        
                        <video
                            id="productDemoVideo"
                            controls
                            preload="none"
                            playsinline
                            aria-label="LucasPMS product demo video"
                            poster="<?= base_url('public/images/lucaspms-dashboard-public.png') ?>"
                        >
                            <source src="<?= esc($demoVideoUrl, 'attr') ?>" type="video/mp4">
                            Your browser does not support HTML5 video. <a href="<?= esc($demoVideoUrl, 'attr') ?>">Open the demo video</a>.
                        </video>
                        <p id="productDemoVideoError" class="small text-danger mt-2 mb-0" role="status" hidden>
                            The demo video could not be loaded. <a href="<?= esc($demoVideoUrl, 'attr') ?>">Try opening it directly</a>.
                        </p>
                        <script>
                            document.getElementById('productDemoVideo').addEventListener('error', function () {
                                document.getElementById('productDemoVideoError').hidden = false;
                            });
                        </script>
                        
                </figure>
                </div>
            </div>
            <div class="row g-3 mt-1" aria-label="Additional product screenshots">
                <div class="col-md-4">
                    <figure class="demo-screenshot"><img src="<?= base_url('public/images/stock-card-public.png') ?>" alt="LucasPMS construction Stock card" loading="lazy"><figcaption>Stock card</figcaption></figure>
                </div>
                <div class="col-md-4">
                    <figure class="demo-screenshot"><img src="<?= base_url('public/images/purchase-order-public.png') ?>" alt="LucasPMS construction Purchase Order" loading="lazy"><figcaption>Purchase Order</figcaption></figure>
                </div>
                <div class="col-md-4">
                    <figure class="demo-screenshot"><img src="<?= base_url('public/images/cost-monitoring-public.png') ?>" alt="LucasPMS construction Cost Monitoring" loading="lazy"><figcaption>Cost Monitoring</figcaption></figure>
                </div>
            </div>
            <p class="text-center mt-4 mb-0">Want a guided look? <button class="btn btn-link p-0 align-baseline" type="button" data-bs-toggle="modal" data-bs-target="#demoRequestModal">Request a free demo</button>.</p>
        </div>
    </section>

    <section class="pricing-section section-pad" id="pricing" aria-labelledby="pricing-title">
        <div class="container">
            <div class="section-heading"><p class="eyebrow">Straightforward monthly plans</p><h2 id="pricing-title">Choose a plan that fits your business</h2><p>Every new workspace starts with a <?= (int) $trialDays ?>-day trial. No payment is collected during the trial.</p></div>
            <div class="row g-4 align-items-stretch">
                <?php foreach ($plans as $key => $plan): ?>
                    <div class="col-md-4"><section class="card plan-card <?= !empty($plan['popular']) ? 'popular' : '' ?>"><div class="card-body p-4 d-flex flex-column">
                        <?php if (!empty($plan['popular'])): ?><span class="badge text-bg-primary align-self-start mb-3">Most popular</span><?php endif; ?>
                        <h3 class="h4 fw-bold"><?= esc($plan['name']) ?></h3><p class="text-secondary"><?= esc($plan['summary']) ?></p>
                        <div class="plan-price">₱<?= number_format((int) $plan['monthly']) ?><small> / month</small></div>
                        <p class="small text-secondary mt-2">Monthly billing. Annual billing can be arranged with LucasPMS.</p><hr>
                        <ul class="list-unstyled mb-4">
                            <?php foreach (($plan['user_limits'] ?? []) as $role => $limit): ?><li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i><?= (int) $limit ?> <?= esc(ucfirst($role)) ?> account<?= (int) $limit === 1 ? '' : 's' ?></li><?php endforeach; ?>
                            <?php foreach ($plan['features'] as $feature): ?><li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i><?= esc($feature) ?></li><?php endforeach; ?>
                        </ul>
                        <a class="btn <?= !empty($plan['popular']) ? 'btn-primary' : 'btn-outline-primary' ?> mt-auto" href="<?= base_url('register/' . $key) ?>">Start free trial <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                    </div></section></div>
                <?php endforeach; ?>
            </div>
            <p class="text-center text-secondary small mt-4 mb-0">Choose GCash or PayPal when billing is arranged for your workspace.</p>
        </div>
    </section>

    <section class="faq-section section-pad" id="faq" aria-labelledby="faq-title">
        <div class="container">
            <div class="section-heading"><p class="eyebrow">Helpful details</p><h2 id="faq-title">Frequently asked questions</h2></div>
            <div class="accordion mx-auto" id="faqAccordion" style="max-width:850px">
                <?php
                $priceSummary = implode('; ', array_map(
                    static fn (array $plan): string => $plan['name'] . ': ₱' . number_format((int) $plan['monthly']) . ' per month',
                    array_values($plans)
                ));
                $userLimitSummary = implode('; ', array_map(
                    static function (array $plan): string {
                        $limits = [];
                        foreach (($plan['user_limits'] ?? []) as $role => $limit) {
                            $limits[] = (int) $limit . ' ' . $role . ((int) $limit === 1 ? '' : 's');
                        }
                        return $plan['name'] . ': ' . implode(', ', $limits);
                    },
                    array_values($plans)
                ));
                $faqs = [
                    ['Is LucasPMS accessible online?', 'Yes. LucasPMS is a cloud-based system that your team can access online through a web browser.'],
                    ['Can multiple employees access the system?', 'Yes. Employees sign in with their own accounts. User allowances depend on the selected plan: ' . $userLimitSummary . '.'],
                    ['What happens after the ' . (int) $trialDays . '-day trial?', 'No payment is collected automatically during the trial. After it ends, a 7-day grace period is available to arrange payment. Workspace access is restricted after the grace period until a subscription payment is confirmed.'],
                    ['How much does LucasPMS cost?', $priceSummary . '. Annual billing can be arranged with LucasPMS.'],
                    ['Can I upgrade my subscription?', 'Yes. Choose an available plan from the Billing screen. The plan and access update after payment is confirmed. If your workspace has an active PayPal renewal, cancel that renewal before starting another subscription.'],
                    ['How are payments handled?', 'No payment is collected during the free trial. Afterward, GCash is a one-time monthly payment that must be paid again each month, while PayPal supports automatic monthly renewal. Payment options are available when the payment provider is configured.'],
                    ['What happens to my project data?', 'Workspace data is associated with your company workspace. Contact LucasPMS before subscribing if you need details about data retention, export, or account closure.'],
                    ['Can I control what each employee can access?', 'Workspace members use separate accounts with role-based access. The plan cards show the admin, editor, and viewer account limits for each plan.'],
                    ['Is onboarding available?', 'Guided onboarding is included with the Business plan. Contact LucasPMS to ask about setup assistance on other plans.'],
                    ['Is customer support available?', 'The Business plan includes priority support. Contact LucasPMS at ' . $supportEmail . ' with questions about plans, onboarding, or support.'],
                ]; foreach ($faqs as $index => [$question, $answer]): ?>
                    <div class="accordion-item mb-2"><h3 class="accordion-header" id="faqHeading<?= $index ?>"><button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse<?= $index ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="faqCollapse<?= $index ?>"><?= esc($question) ?></button></h3><div id="faqCollapse<?= $index ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" aria-labelledby="faqHeading<?= $index ?>" data-bs-parent="#faqAccordion"><div class="accordion-body text-secondary"><?= esc($answer) ?></div></div></div>
                <?php endforeach; ?>
            </div>
            <?php if (!empty($supportEmail)): ?><p class="text-center mt-4"><a href="mailto:<?= esc($supportEmail, 'attr') ?>?subject=<?= rawurlencode('LucasPMS plans and support') ?>">Ask LucasPMS about plans and support</a></p><?php endif; ?>
        </div>
    </section>

    <section class="final-cta" aria-labelledby="final-cta-title"><div class="container"><h2 class="fw-bold" id="final-cta-title">Ready to Simplify Your Construction Operations?</h2><p class="lead mt-3 mb-4">Bring projects, purchasing, inventory and cost monitoring into one workspace.</p><a class="btn btn-light btn-lg px-4" href="<?= base_url('register') ?>">Start Your <?= (int) $trialDays ?>-Day Free Trial</a></div></section>
</main>

<div class="modal fade demo-request-modal" id="demoRequestModal" tabindex="-1" aria-labelledby="demoRequestTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header px-4 pt-4">
                <div><p class="eyebrow mb-1">See LucasPMS in action</p><h2 class="modal-title fs-4 fw-bold" id="demoRequestTitle">Request a free demo</h2></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('demo-request') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <p class="text-secondary mb-4">Share your details and preferred schedule. Our team will contact you to confirm a time.</p>
                    <?php if (!empty($demoRequestErrors)): ?>
                        <div class="alert alert-danger" role="alert"><p class="fw-semibold mb-1">Please review your request:</p><ul class="mb-0"><?php foreach ($demoRequestErrors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div>
                    <?php endif; ?>
                    <div class="demo-request-trap" aria-hidden="true"><label for="demo_website">Leave this empty</label><input id="demo_website" name="website" tabindex="-1" autocomplete="off"></div>
                    <div class="mb-3"><label for="demo_company_name" class="form-label">Company name</label><input id="demo_company_name" name="company_name" class="form-control form-control-lg" maxlength="150" required autocomplete="organization" value="<?= esc(old('company_name', '')) ?>"></div>
                    <div class="mb-3"><label for="demo_contact_person" class="form-label">Contact person</label><input id="demo_contact_person" name="contact_person" class="form-control" maxlength="150" required autocomplete="name" value="<?= esc(old('contact_person', '')) ?>"></div>
                    <div class="mb-3"><label for="demo_email" class="form-label">Email address</label><input id="demo_email" name="email" type="email" class="form-control" maxlength="100" required autocomplete="email" value="<?= esc(old('email', '')) ?>"></div>
                    <fieldset>
                        <legend class="form-label mb-2">Preferred demo schedule</legend>
                        <div class="row g-3">
                            <div class="col-sm-7"><label for="demo_preferred_date" class="form-label small">Date</label><input id="demo_preferred_date" name="preferred_date" type="date" class="form-control" min="<?= esc($demoMinDate, 'attr') ?>" required value="<?= esc(old('preferred_date', '')) ?>"></div>
                            <div class="col-sm-5"><label for="demo_preferred_time" class="form-label small">Time</label><input id="demo_preferred_time" name="preferred_time" type="time" class="form-control" required value="<?= esc(old('preferred_time', '')) ?>"></div>
                        </div>
                        <div class="form-text">Use Philippine time (UTC+8). We’ll confirm the schedule by email.</div>
                    </fieldset>
                </div>
                <div class="modal-footer px-4 pb-4 border-0"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary px-4"><i class="bi bi-send me-1" aria-hidden="true"></i>Send request</button></div>
            </form>
        </div>
    </div>
</div>
<footer><div class="container d-flex flex-wrap justify-content-between gap-2"><span>© <?= date('Y') ?> LucasPMS</span><a href="<?= base_url('login') ?>">Sign in</a></div></footer>
<script src="<?= base_url('public/js/bootstrap.bundle.min.js') ?>"></script>
<?php if (!empty($demoRequestErrors)): ?><script>document.addEventListener('DOMContentLoaded',function(){bootstrap.Modal.getOrCreateInstance(document.getElementById('demoRequestModal')).show();});</script><?php endif; ?>
</body>
</html>
