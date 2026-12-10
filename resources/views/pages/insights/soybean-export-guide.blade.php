@extends('pages.layout')

@section('title', 'Brazil Soybean Export Guide: Season, Grades and Ports')
@section('description', 'A buyer-focused guide to Brazilian soybean exports: harvest calendar by state, protein and moisture specifications, Santos and Paranaguá logistics, export documentation, seasonality and a pre-contract checklist.')

@push('head')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Brazil Soybean Export Guide: Season, Grades and Ports",
  "description": "A buyer-focused guide to Brazilian soybean exports covering harvest calendar, quality specifications, port logistics, documentation and seasonality.",
  "author": {"@type": "Organization", "name": "BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA"},
  "publisher": {"@type": "Organization", "name": "BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA"},
  "datePublished": "2026-12-10",
  "dateModified": "2026-12-10",
  "mainEntityOfPage": "https://brxagroglobal-exports.online/insights/brazil-soybean-export-guide"
}
</script>
@endverbatim
@endpush

@section('content')
<header class="page-header text-center">
    <div class="container">
        <nav class="small mb-3" aria-label="breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb-link">Home</a> / <a href="{{ route('insights.index') }}" class="breadcrumb-link">Insights</a> / <span class="text-white-50">Soybeans</span>
        </nav>
        <h1 class="display-6 mb-3">Brazil Soybean Export Guide</h1>
        <p class="lead mx-auto mb-0" style="max-width: 760px;">Season, grades, ports and documentation for buyers of Brazilian soybeans.</p>
        <p class="small text-white-50 mt-3 mb-0">Published 10 December 2026 · BRX Agro Global Trade Desk</p>
    </div>
</header>

<main class="container py-5" style="max-width: 900px;">
    <article class="content-card p-4 p-md-5 content-section">

        <p class="fs-5">Brazil is one of the world's largest soybean producers and exporters. For international buyers, the country offers deep port infrastructure, a long harvest window and a well-established export documentation system. It also demands attention to regional quality differences, freight corridors and the timing of the crop year.</p>
        <p>This guide explains what a buyer should know before contracting Brazilian soybeans: when the crop is available, which specifications are commonly traded, how cargo reaches port and which documents should accompany the shipment.</p>

        <h2>1. The Brazilian soybean harvest calendar</h2>
        <p>Soybean planting in Brazil begins after the first substantial rains, generally from late September in the Centre-West and later in the South. Harvest follows in the first half of the following calendar year, with regional variation of several weeks.</p>
        <div class="table-responsive">
            <table class="table table-bordered spec-table">
                <thead><tr><th>Region / state</th><th>Planting window</th><th>Harvest window</th><th>Notes</th></tr></thead>
                <tbody>
                    <tr><td>Mato Grosso</td><td>Oct – Nov</td><td>Jan – Mar</td><td>Largest producing state; early lots can reach port from January.</td></tr>
                    <tr><td>Paraná</td><td>Oct – Nov</td><td>Feb – Apr</td><td>Second major producer; strong port access via Paranaguá.</td></tr>
                    <tr><td>Rio Grande do Sul</td><td>Nov – Dec</td><td>Mar – May</td><td>Southern crop influenced by La Niña / El Niño patterns.</td></tr>
                    <tr><td>Goiás &amp; Mato Grosso do Sul</td><td>Oct – Nov</td><td>Jan – Apr</td><td>Complementary Centre-West volumes.</td></tr>
                    <tr><td>Bahia &amp; Maranhão (Matopiba)</td><td>Nov – Dec</td><td>Mar – Jun</td><td>Expanding frontier; northern ports can reduce freight.</td></tr>
                </tbody>
            </table>
        </div>
        <p>A contract signed before harvest normally carries a shipment window rather than a fixed loading date. Buyers should plan working capital and vessel nominations around the expected harvest, not around a single date.</p>

        <h2>2. Quality specifications buyers commonly request</h2>
        <p>Brazilian soybean contracts typically specify protein, oil, moisture, foreign matter and damage limits. Exact values are negotiated per contract and may vary by region and crop year. The table below shows commonly used commercial ranges.</p>
        <div class="table-responsive">
            <table class="table table-bordered spec-table">
                <thead><tr><th>Parameter</th><th>Typical commercial range</th><th>Why it matters</th></tr></thead>
                <tbody>
                    <tr><td>Protein (dry basis)</td><td>34% – 36%</td><td>Affects meal value for feed millers and crushers.</td></tr>
                    <tr><td>Oil content</td><td>18% – 20%</td><td>Drives crush yield.</td></tr>
                    <tr><td>Moisture</td><td>Max. 14%</td><td>Higher moisture increases spoilage and ocean-transit risk.</td></tr>
                    <tr><td>Foreign matter</td><td>Max. 1%</td><td>Terminal cleaning can reduce but not eliminate dockage.</td></tr>
                    <tr><td>Broken / split kernels</td><td>Max. 2%</td><td>Handling and grading standard.</td></tr>
                    <tr><td>Heat-damaged / damaged</td><td>Per contract</td><td>Indicates storage or drying issues.</td></tr>
                </tbody>
            </table>
        </div>
        <p>A common point of friction is protein content. Buyers purchasing for crush or feed production should agree on the test method and the tolerance for a below-specification result, not only the target value. Inspection certificates issued at the load port are usually the reference for contract compliance.</p>

        <h2>3. Ports and logistics corridors</h2>
        <p>Brazilian soybean exports rely on a relatively small number of maritime gateways, each with a distinct catchment area:</p>
        <ul>
            <li><strong>Port of Santos (SP):</strong> the largest and most diversified port complex in Brazil, serving São Paulo, southern Minas Gerais and parts of the Centre-West. Congestion can occur during peak harvest.</li>
            <li><strong>Port of Paranaguá (PR):</strong> a major grain corridor for Paraná, Mato Grosso do Sul, Paraguay and parts of Mato Grosso. Strong silo and berth capacity, with weather-related delays during heavy rain.</li>
            <li><strong>Port of Rio Grande (RS):</strong> the main outlet for the southern crop, with rail and road access from Rio Grande do Sul.</li>
            <li><strong>Northern ports (Itaqui, Barcarena and others):</strong> increasingly used for Matopiba volumes, reducing inland distance for northern producers.</li>
        </ul>
        <p>Inland transport is mostly by truck, with rail playing a larger role on certain corridors. Freight costs and truck availability fluctuate with the harvest and can materially change the FOB price. A buyer comparing offers should confirm the load port and the inland origin behind each offer.</p>

        <h2>4. Export documentation</h2>
        <p>A typical Brazilian soybean shipment is accompanied by:</p>
        <ul>
            <li>Commercial invoice and packing list.</li>
            <li>Bill of lading (or draft bill for LC purposes).</li>
            <li>Certificate of origin.</li>
            <li>Phytosanitary certificate issued by MAPA.</li>
            <li>Inspection certificate for quality and quantity issued by an agreed surveyor.</li>
            <li>Weight and draft survey documentation for bulk vessels.</li>
            <li>Insurance certificate where the Incoterm assigns insurance to the seller.</li>
        </ul>
        <p>Destination countries may require additional declarations, such as non-GMO attestations or treatment certificates. These should be identified before shipment, because some attestations cannot be obtained retroactively.</p>

        <h2>5. Pricing and seasonality</h2>
        <p>Brazilian soybean prices are commonly expressed as a basis over an international futures benchmark, adjusted for quality, freight and port. Basis levels move with local supply, currency, farmer selling behaviour and logistics costs. Freight rates to the destination port are a separate variable that can change within days.</p>
        <p>Two practical consequences follow. First, an offer is only meaningful with a validity period. Second, buyers should separate the commodity basis from the freight component when comparing suppliers, otherwise a cheaper basis can mask an expensive logistics route.</p>

        <h2>6. Pre-contract checklist for buyers</h2>
        <div class="highlight-box">
            <ul class="mb-0 small">
                <li>Confirm the crop year and the shipment window you need.</li>
                <li>Agree protein, oil, moisture and damage tolerances with the test method.</li>
                <li>Confirm the load port and whether freight is included in the Incoterm.</li>
                <li>Identify any destination-specific phytosanitary or labelling requirement.</li>
                <li>Agree the inspection company, scope and cost allocation.</li>
                <li>Review payment terms and, if applicable, the LC document list.</li>
                <li>Plan discharge storage and inland transport before arrival.</li>
            </ul>
        </div>

        <p class="mt-4">For buyers preparing a soybean inquiry, our <a href="{{ route('export.process') }}">export process</a> page explains how sourcing, inspection and documentation are sequenced, while our <a href="{{ route('quality.compliance') }}">quality and compliance</a> page describes inspection standards in more detail.</p>

        <div class="text-center mt-5">
            <a href="{{ route('home') }}#rfq-desk" class="btn btn-success rounded-pill px-4"><i class="bi bi-envelope me-2"></i>Discuss Soybean Supply</a>
        </div>
    </article>
</main>
@endsection
