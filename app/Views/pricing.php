<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LucasPM Pricing Plans</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f8fafc;
        }

        .hero{
            background: linear-gradient(135deg,#0d6efd,#084298);
            color:#fff;
            padding:80px 0;
        }

        .pricing-card{
            border:none;
            border-radius:15px;
            transition:all .3s ease;
            overflow:hidden;
        }

        .pricing-card:hover{
            transform:translateY(-10px);
            box-shadow:0 15px 35px rgba(0,0,0,.12);
        }

        .popular{
            border:3px solid #0d6efd;
        }

        .badge-popular{
            position:absolute;
            top:15px;
            right:15px;
        }

        .price{
            font-size:3rem;
            font-weight:700;
        }

        .feature-list li{
            margin-bottom:10px;
        }

        .cta-section{
            background:#0d6efd;
            color:white;
            border-radius:20px;
            padding:50px;
        }
    </style>
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/images/favicon.ico') ?>?v=2">
</head>
<body>

<!-- HERO -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-100">

            <div class="col-lg-6">
                <span class="badge bg-primary mb-3">
                    Construction Project Monitoring & Cost Management
                </span>

                <h1 class="display-3 fw-bold mb-4">
                    Manage Construction Projects with Complete Cost Visibility
                </h1>

                <p class="lead text-muted mb-4">
                    Track project expenses, monitor procurement, control inventory,
                    manage purchase orders, and oversee multiple construction projects
                    from a single cloud-based platform.
                </p>

                <div class="d-flex gap-3">
                    <a href="/register" class="btn btn-primary btn-lg px-5">
                        Start Free Trial
                    </a>

                    <a href="/demo" class="btn btn-outline-dark btn-lg px-5">
                        Request Demo
                    </a>
                </div>

                <div class="mt-4">
                    <small class="text-muted">
                        ✓ No Credit Card Required
                        ✓ 30-Day Free Trial
                        ✓ Setup in Minutes
                    </small>
                </div>
            </div>

            <div class="col-lg-6">
                <img src="<?= base_url('assets/img/dashboard-preview.png') ?>"
                     class="img-fluid rounded shadow-lg"
                     alt="LucasPM Dashboard">
            </div>

        </div>
    </div>
</section>

<!-- PRICING -->
<section class="py-5">
    <div class="container">

        <div class="row g-4 justify-content-center">

            <!-- FREE TRIAL -->
            <div class="col-lg-4">
                <div class="card pricing-card h-100 shadow-sm">
                    <div class="card-body text-center p-5">

                        <h3>Free Trial</h3>

                        <div class="price text-success">
                            FREE
                        </div>

                        <p class="text-muted">
                            30 Days
                        </p>

                        <ul class="list-unstyled feature-list mt-4">
                            <li>✓ Full System Access</li>
                            <li>✓ Project Monitoring</li>
                            <li>✓ Material Tracking</li>
                            <li>✓ Cost Monitoring</li>
                            <li>✓ Email Support</li>
                            <li>✓ Up to 5 Users</li>
                        </ul>

                        <a href="/register"
                           class="btn btn-success btn-lg w-100 mt-4">
                            Start Free Trial
                        </a>

                    </div>
                </div>
            </div>

            <!-- PREMIUM -->
            <div class="col-lg-4">
                <div class="card pricing-card popular h-100 shadow">

                    <span class="badge bg-primary badge-popular">
                        MOST POPULAR
                    </span>

                    <div class="card-body text-center p-5">

                        <h3>Premium</h3>

                        <div class="price text-primary">
                            ₱4,999
                        </div>

                        <p class="text-muted">
                            per month
                        </p>

                        <ul class="list-unstyled feature-list mt-4">
                            <li>✓ Unlimited Projects</li>
                            <li>✓ Procurement Management</li>
                            <li>✓ Inventory Monitoring</li>
                            <li>✓ Cost Control Dashboard</li>
                            <li>✓ Multi-User Access</li>
                            <li>✓ Reports & Analytics</li>
                            <li>✓ Priority Support</li>
                            <li>✓ API Access</li>
                        </ul>

                        <a href="/subscribe/premium"
                           class="btn btn-primary btn-lg w-100 mt-4">
                            Subscribe Now
                        </a>

                    </div>
                </div>
            </div>

            <!-- ENTERPRISE -->
            <div class="col-lg-4">
                <div class="card pricing-card h-100 shadow-sm">
                    <div class="card-body text-center p-5">

                        <h3>Enterprise</h3>

                        <div class="price">
                            Custom
                        </div>

                        <p class="text-muted">
                            Tailored Pricing
                        </p>

                        <ul class="list-unstyled feature-list mt-4">
                            <li>✓ Everything in Premium</li>
                            <li>✓ Unlimited Users</li>
                            <li>✓ Dedicated Account Manager</li>
                            <li>✓ Custom Integrations</li>
                            <li>✓ Advanced Security</li>
                            <li>✓ Onboarding Assistance</li>
                            <li>✓ SLA Support</li>
                            <li>✓ Private Cloud Deployment</li>
                        </ul>

                        <a href="/contact"
                           class="btn btn-dark btn-lg w-100 mt-4">
                            Contact Sales
                        </a>

                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- CTA -->
<section class="py-5">
    <div class="container">
        <div class="cta-section text-center">

            <h2 class="fw-bold">
                Ready to Streamline Your Construction Projects?
            </h2>

            <p class="lead mt-3">
                Track costs, monitor materials, manage procurement,
                and oversee multiple projects from a single platform.
            </p>

            <a href="/register"
               class="btn btn-light btn-lg mt-3">
                Start Your Free 30-Day Trial
            </a>

        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-5 bg-white">
    <div class="container">

        <h2 class="text-center mb-5">
            Frequently Asked Questions
        </h2>

        <div class="accordion" id="faq">

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq1">
                        What happens after the trial?
                    </button>
                </h2>

                <div id="faq1"
                     class="accordion-collapse collapse show"
                     data-bs-parent="#faq">

                    <div class="accordion-body">
                        You can upgrade to Premium or Enterprise at any time.
                        No credit card is required for the trial.
                    </div>

                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq2">
                        Can I cancel anytime?
                    </button>
                </h2>

                <div id="faq2"
                     class="accordion-collapse collapse"
                     data-bs-parent="#faq">

                    <div class="accordion-body">
                        Yes. You may cancel your subscription anytime.
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

<footer class="bg-dark text-white text-center py-4">
    <div class="container">
        <h5>LucasPM</h5>
        <p class="mb-0">
            Construction Project Monitoring & Cost Management System
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>