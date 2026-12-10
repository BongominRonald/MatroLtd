@extends('pages.layout')

@section('title', 'Brazilian Arabica Coffee Quality: Regions, Screens and Cup Profile')
@section('description', 'A buyer guide to Brazilian Arabica coffee: producing regions such as Sul de Minas, Cerrado Mineiro and Mogiana, screen sizes and defect grading, processing methods, moisture, cupping, harvest timing and export documentation.')

@push('head')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Brazilian Arabica Coffee Quality: Regions, Screens and Cup Profile",
  "description": "A buyer guide to Brazilian Arabica coffee covering producing regions, screen sizes, defect grading, processing, cupping, harvest timing and export documentation.",
  "author": {"@type": "Organization", "name": "BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA"},
  "publisher": {"@type": "Organization", "name": "BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA"},
  "datePublished": "2026-12-10",
  "dateModified": "2026-12-10",
  "mainEntityOfPage": "https://brxagroglobal-exports.online/insights/brazilian-arabica-coffee-quality"
}
</script>
@endverbatim
@endpush

@section('content')
<header class="page-header text-center">
    <div class="container">
        <nav class="small mb-3" aria-label="breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb-link">Home</a> / <a href="{{ route('insights.index') }}" class="breadcrumb-link">Insights</a> / <span class="text-white-50">Coffee</span>
        </nav>
        <h1 class="display-6 mb-3">Brazilian Arabica Coffee Quality</h1>
        <p class="lead mx-auto mb-0" style="max-width: 760px;">Regions, screen sizes, processing and cup profile for buyers sourcing green coffee from Brazil.</p>
        <p class="small text-white-50 mt-3 mb-0">Published 10 December 2026 · BRX Agro Global Trade Desk</p>
    </div>
</header>

<main class="container py-5" style="max-width: 900px;">
    <article class="content-card p-4 p-md-5 content-section">

        <p class="fs-5">Brazil is the world's largest coffee producer and a major exporter of both Arabica and Robusta (Conilon). For Arabica buyers, the country offers a wide range of cup profiles, screen sizes and processing styles, shaped by region, altitude, variety and post-harvest handling.</p>
        <p>This guide explains the quality variables that matter in a Brazilian Arabica contract: where the coffee comes from, how it is processed, how it is graded and what documentation should accompany an export shipment.</p>

        <h2>1. Producing regions and their profiles</h2>
        <p>Brazilian Arabica is grown mainly in the south-east, with distinct regional characteristics:</p>
        <ul>
            <li><strong>Sul de Minas:</strong> the largest Arabica-producing region, with a range of altitudes and cup profiles. Coffees are often balanced, sweet and nutty, with natural and pulped natural processing widely used.</li>
            <li><strong>Cerrado Mineiro:</strong> a protected designation region in Minas Gerais with defined altitude and climate. Coffees are typically clean, sweet and consistent, with good body and citric or chocolate notes depending on processing.</li>
            <li><strong>Alta Mogiana (São Paulo):</strong> higher-altitude coffees with a reputation for bright acidity and a fruity or floral character in the best lots.</li>
            <li><strong>Matas de Minas:</strong> smaller farms at varied altitudes, often producing distinctive cup profiles and a mix of processing methods.</li>
            <li><strong>Bahia:</strong> expanding Arabica production, including the Chapada Diamantina and Planalto regions, with altitude-driven quality potential.</li>
            <li><strong>Paraná:</strong> a traditional producing state with a shorter history of specialty-focused production but relevant volumes.</li>
        </ul>
        <p>Region alone does not guarantee cup quality. Farm practices, harvest timing, drying and storage all influence the final result. A region name should be supported by lot-level cupping and grading results.</p>

        <h2>2. Harvest timing</h2>
        <p>The Brazilian Arabica harvest generally runs from May to September, with regional variation. Cherry maturation, rainfall and farm logistics determine when a given lot is harvested and dried. Export volumes reach port from the second half of the year onward, and carry-over stocks can remain available between crop years.</p>
        <p>Buyers contracting before harvest should agree on a shipment window and a quality approval mechanism, such as a pre-shipment sample or cupping result, rather than relying on a fixed loading date.</p>

        <h2>3. Processing methods</h2>
        <ul>
            <li><strong>Natural:</strong> the whole cherry is dried, producing heavier body and fruity or fermented notes when well executed.</li>
            <li><strong>Pulped natural (semi-washed):</strong> the skin and pulp are removed but mucilage remains during drying, often yielding sweetness and balance.</li>
            <li><strong>Washed:</strong> mucilage is removed before drying, typically producing cleaner acidity and clarity.</li>
            <li><strong>Fermented and experimental lots:</strong> increasingly common in specialty supply; buyers should confirm process details and lot consistency before contracting.</li>
        </ul>

        <h2>4. Grading: screens and defects</h2>
        <p>Brazilian green coffee is commonly specified by screen size and defect count. Screen size refers to the sieve opening in 1/64-inch units: a 17/18 lot retains on 17/18 screens and is often described as “bold” or “fine cup” depending on the overall grade. Smaller screens (14/16) are common in smaller-bean varieties and regional lots.</p>
        <div class="table-responsive">
            <table class="table table-bordered spec-table">
                <thead><tr><th>Parameter</th><th>Typical export reference</th><th>Comment</th></tr></thead>
                <tbody>
                    <tr><td>Screen size</td><td>14 / 16 / 17 / 18</td><td>Defined per lot and contract.</td></tr>
                    <tr><td>Defect count</td><td>Per grade / contract</td><td>Visual classification against a reference standard.</td></tr>
                    <tr><td>Moisture</td><td>11% – 12%</td><td>Supports stability during ocean transit.</td></tr>
                    <tr><td>Cup profile</td><td>Buyer-approved sample</td><td>Cupping by buyer, supplier or third party.</td></tr>
                    <tr><td>Foreign matter</td><td>Per contract</td><td>Cleaning and handling standard.</td></tr>
                </tbody>
            </table>
        </div>
        <p>Defect grading and cupping are complementary. A lot can have an acceptable defect count and still present a cup profile that does not suit the buyer's blend. Contracts should reference a sample or cupping protocol when the cup is material to the purchase.</p>

        <h2>5. Cup quality and buyer approval</h2>
        <p>Specialty buyers typically evaluate fragrance, flavour, acidity, body, balance, sweetness and cleanliness, often using the SCA cupping protocol or an internal standard. Commercial buyers may focus on consistency and price within a defined grade. In both cases, the approval mechanism should be written into the contract: which sample, who cups it, which laboratory or protocol is used and what happens if results differ.</p>
        <p>For identity-preserved or single-origin lots, buyers may also require information on farm, altitude, variety and processing. This information should be verified with the supplier before it is repeated in marketing materials.</p>

        <h2>6. Documentation and logistics</h2>
        <p>Green coffee exports from Brazil are typically accompanied by the commercial invoice, packing list, bill of lading, certificate of origin, phytosanitary certificate and, where applicable, an ICO Certificate of Origin issued under the International Coffee Organization rules. Inspection for quality and weight may be arranged with an independent surveyor.</p>
        <p>Main coffee export gateways include the Port of Santos, the Port of Rio de Janeiro and the Port of Vitória, with inland consolidation from Minas Gerais, São Paulo and Bahia. Containerised shipment is standard for green coffee, often in lined containers to protect against moisture.</p>

        <h2>7. Buyer checklist</h2>
        <div class="highlight-box">
            <ul class="mb-0 small">
                <li>Define region and, where relevant, farm or cooperative.</li>
                <li>Agree screen size and defect tolerance.</li>
                <li>Confirm processing method and crop year.</li>
                <li>Approve a sample or cup profile before shipment.</li>
                <li>State moisture and packaging requirements.</li>
                <li>Confirm ICO and phytosanitary documentation.</li>
                <li>Check container lining and transit moisture protection.</li>
            </ul>
        </div>

        <p class="mt-4">For more on inspection and certification, read our <a href="{{ route('quality.compliance') }}">quality and compliance</a> page. For the commercial sequence from inquiry to shipment, see the <a href="{{ route('export.process') }}">export process</a>.</p>

        <div class="text-center mt-5">
            <a href="{{ route('home') }}#rfq-desk" class="btn btn-success rounded-pill px-4"><i class="bi bi-envelope me-2"></i>Discuss Coffee Supply</a>
        </div>
    </article>
</main>
@endsection
