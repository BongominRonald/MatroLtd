@extends('pages.layout')

@section('title', 'Trade Insights — Brazilian Agricultural Commodity Guides')
@section('description', 'Practical guides for buyers of Brazilian agricultural commodities: soybean export seasonality and grades, ICUMSA 45 sugar specifications, and Arabica coffee quality from Minas Gerais, Cerrado and Mogiana.')

@section('content')
<header class="page-header text-center">
    <div class="container">
        <nav class="small mb-3" aria-label="breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb-link">Home</a> / <span class="text-white-50">Insights</span>
        </nav>
        <h1 class="display-6 mb-3">Trade Insights &amp; Commodity Guides</h1>
        <p class="lead mx-auto mb-0" style="max-width: 760px;">Original, practical guides to help international buyers understand Brazilian origin, quality and logistics before they contract.</p>
    </div>
</header>

<main class="container py-5" style="max-width: 1000px;">
    <div class="content-section mb-4">
        <p class="fs-5">Buying agricultural commodities from Brazil requires more than comparing a price per tonne. Harvest timing, regional quality, port corridors, inspection standards and documentary requirements all affect whether a shipment arrives on specification and on schedule.</p>
        <p>Our guides explain how these factors work in practice. They are written for procurement managers, traders and quality teams who need to ask the right questions during supplier qualification and contract negotiation.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <article class="card content-card article-card h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="article-meta mb-2"><i class="bi bi-flower1 me-1"></i>Grains &amp; Oilseeds</div>
                    <h2 class="h5 fw-bold">Brazil Soybean Export Guide: Season, Grades and Ports</h2>
                    <p class="small flex-grow-1">How the Brazilian soybean crop moves from Mato Grosso and Paraná to Santos and Paranaguá, what protein and moisture limits buyers should specify, and how seasonality affects FOB offers.</p>
                    <a href="{{ route('insights.soybean') }}" class="fw-semibold text-decoration-none">Read the guide <i class="bi bi-arrow-right"></i></a>
                </div>
            </article>
        </div>
        <div class="col-md-6 col-lg-4">
            <article class="card content-card article-card h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="article-meta mb-2"><i class="bi bi-droplet-half me-1"></i>Sugar</div>
                    <h2 class="h5 fw-bold">ICUMSA 45 Sugar Explained: Specs, Packaging and Inspection</h2>
                    <p class="small flex-grow-1">What the ICUMSA colour scale measures, the parameters that define refined ICUMSA 45 cane sugar, packaging options and the certificates a buyer should require.</p>
                    <a href="{{ route('insights.sugar') }}" class="fw-semibold text-decoration-none">Read the guide <i class="bi bi-arrow-right"></i></a>
                </div>
            </article>
        </div>
        <div class="col-md-6 col-lg-4">
            <article class="card content-card article-card h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="article-meta mb-2"><i class="bi bi-cup-hot me-1"></i>Coffee</div>
                    <h2 class="h5 fw-bold">Brazilian Arabica Coffee Quality: Regions, Screens and Cup</h2>
                    <p class="small flex-grow-1">Why Sul de Minas, Cerrado Mineiro and Mogiana produce different cup profiles, how screen size and defect counts are used in export contracts, and when the harvest reaches port.</p>
                    <a href="{{ route('insights.coffee') }}" class="fw-semibold text-decoration-none">Read the guide <i class="bi bi-arrow-right"></i></a>
                </div>
            </article>
        </div>
    </div>

    <div class="highlight-box mt-5">
        <h5 class="fw-bold mb-1"><i class="bi bi-info-circle me-2"></i>General information only</h5>
        <p class="mb-0 small">These guides describe common market practice and indicative specifications. They are not a substitute for the contractual specification, inspection protocol and legal advice applicable to your transaction. Specifications vary by crop, origin and buyer requirement.</p>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('home') }}#rfq-desk" class="btn btn-success rounded-pill px-4"><i class="bi bi-file-earmark-text me-2"></i>Request a Quotation</a>
    </div>
</main>
@endsection
