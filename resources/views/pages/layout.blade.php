<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BRX Agro Global') — BRX AGRO GLOBAL</title>
    <meta name="description" content="@yield('description', 'BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA — Brazilian agricultural commodity export house supplying soybeans, sugar, corn, coffee and proteins worldwide.')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="google-adsense-account" content="{{ config('services.adsense.client_id', 'ca-pub-2252067205687343') }}">
    @include('partials.google-analytics')
    @if(config('services.adsense.enabled', true) && !empty(config('services.adsense.client_id')))
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('services.adsense.client_id', 'ca-pub-2252067205687343') }}" crossorigin="anonymous"></script>
    @endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA">
    <meta property="og:title" content="@yield('title', 'BRX Agro Global') — BRX AGRO GLOBAL">
    <meta property="og:description" content="@yield('description', 'Brazilian agricultural commodity export house supplying soybeans, sugar, corn, coffee and proteins worldwide.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="{{ asset('img/BRX Agro Global Product Emblem.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('img/brx-badge-favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sh-primary: #78a22f;
            --sh-primary-dark: #5f8125;
            --sh-dark: #121820;
            --sh-surface: #f6f8f4;
        }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #ffffff;
            color: #1e293b;
            line-height: 1.7;
        }
        .page-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            padding: 56px 0 44px;
            border-bottom: 3px solid var(--sh-primary);
        }
        .page-header h1 { font-weight: 700; letter-spacing: -0.5px; }
        .page-header .lead { color: rgba(255,255,255,0.72); }
        .brand-mark { color: var(--sh-primary); }
        .content-card {
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.04);
            background: #fff;
        }
        .content-section h2 {
            font-size: 1.45rem;
            font-weight: 700;
            margin-top: 2.4rem;
            margin-bottom: 0.9rem;
            color: #0f172a;
        }
        .content-section h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-top: 1.6rem;
            margin-bottom: 0.6rem;
            color: #1e293b;
        }
        .content-section p, .content-section li { color: #334155; }
        .highlight-box {
            background-color: rgba(120, 162, 47, 0.08);
            border-left: 4px solid var(--sh-primary);
            padding: 18px 20px;
            border-radius: 6px;
        }
        .spec-table thead th {
            background: #0f172a;
            color: #fff;
            font-size: 0.8rem;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            vertical-align: middle;
        }
        .spec-table tbody td { vertical-align: top; font-size: 0.93rem; }
        .step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(120, 162, 47, 0.14);
            color: var(--sh-primary-dark);
            font-weight: 700;
            flex-shrink: 0;
        }
        .site-footer {
            background: #0f172a;
            color: rgba(255,255,255,0.65);
            padding: 48px 0 24px;
            margin-top: 64px;
        }
        .site-footer h6 {
            color: #fff;
            font-size: 0.78rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .site-footer a { color: rgba(255,255,255,0.65); text-decoration: none; }
        .site-footer a:hover { color: var(--sh-primary); }
        .site-footer ul { padding-left: 0; list-style: none; }
        .site-footer li { margin-bottom: 8px; font-size: 0.9rem; }
        .site-footer .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 32px;
            padding-top: 20px;
            font-size: 0.82rem;
        }
        .navbar-brand span { letter-spacing: 0.4px; }
        .nav-cta { border-radius: 999px; padding: 0.4rem 1.1rem; }
        .article-card { transition: transform 0.15s ease, box-shadow 0.15s ease; height: 100%; }
        .article-card:hover { transform: translateY(-3px); box-shadow: 0 10px 26px rgba(0,0,0,0.09); }
        .article-meta { font-size: 0.78rem; letter-spacing: 0.4px; text-transform: uppercase; color: #64748b; }
        .breadcrumb-link { color: var(--sh-primary); text-decoration: none; }
        a { color: var(--sh-primary-dark); }
        a:hover { color: var(--sh-primary); }
    </style>
    @stack('head')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: #0f172a;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('img/brx-emblem-nav.png') }}" alt="BRX AGRO GLOBAL" width="38" height="38" class="rounded-circle" style="border: 2px solid var(--sh-primary); object-fit: cover;">
                <span class="fw-bold">BRX <span class="brand-mark">AGRO GLOBAL</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#contentNav" aria-controls="contentNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="contentNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('export.process') }}">Export Process</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('quality.compliance') }}">Quality &amp; Compliance</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('insights.index') }}">Insights</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('faq') }}">FAQ</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-success nav-cta fw-semibold" href="{{ route('home') }}#rfq-desk">Request Quote</a></li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="{{ asset('img/brx-emblem-nav.png') }}" alt="BRX AGRO GLOBAL" width="42" height="42" class="rounded-circle" style="border: 2px solid var(--sh-primary); object-fit: cover;">
                        <div>
                            <div class="fw-bold text-white">BRX <span class="brand-mark">AGRO GLOBAL</span></div>
                            <div class="small" style="font-size: 0.7rem; letter-spacing: 1px; text-transform: uppercase;">Importação e Exportação Ltda</div>
                        </div>
                    </div>
                    <p class="small mb-2">CNPJ: 38.471.480/0001-41</p>
                    <p class="small mb-2">Av. Brig. Faria Lima, 3064 – Itaim Bibi<br>São Paulo – SP, 01451-001, Brazil</p>
                    <p class="small mb-0"><i class="bi bi-envelope me-1"></i> <a href="mailto:brxagroglobal@gmail.com">brxagroglobal@gmail.com</a></p>
                    <p class="small mb-0"><i class="bi bi-whatsapp me-1"></i> <a href="https://wa.me/5511958353433" target="_blank" rel="noopener noreferrer">+55 11 95835-3433</a></p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Company</h6>
                    <ul>
                        <li><a href="{{ route('about') }}">About BRX Agro Global</a></li>
                        <li><a href="{{ route('export.process') }}">Export Process</a></li>
                        <li><a href="{{ route('quality.compliance') }}">Quality &amp; Compliance</a></li>
                        <li><a href="{{ route('faq') }}">Frequently Asked Questions</a></li>
                        <li><a href="{{ route('home') }}#rfq-desk">Contact Trade Desk</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6>Trade Insights</h6>
                    <ul>
                        <li><a href="{{ route('insights.index') }}">All Guides &amp; Articles</a></li>
                        <li><a href="{{ route('insights.soybean') }}">Brazil Soybean Export Guide</a></li>
                        <li><a href="{{ route('insights.sugar') }}">ICUMSA 45 Sugar Explained</a></li>
                        <li><a href="{{ route('insights.coffee') }}">Brazilian Arabica Coffee Quality</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6>Legal &amp; Privacy</h6>
                    <ul>
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}">Terms of Use</a></li>
                        <li><a href="{{ route('return.policy') }}">Return &amp; Refund Policy</a></li>
                        <li><a href="{{ route('home') }}#faq">Incoterms &amp; Trade Terms</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center">
                <div>&copy; 2026 BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA. CNPJ: 38.471.480/0001-41. All rights reserved.</div>
                <div class="d-flex gap-3 flex-wrap justify-content-center">
                    <a href="{{ route('privacy') }}">Privacy Policy</a>
                    <span>&bull;</span>
                    <a href="{{ route('terms') }}">Terms of Use</a>
                    <span>&bull;</span>
                    <a href="{{ route('return.policy') }}">Return Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
