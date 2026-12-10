@extends('pages.layout')

@section('title', 'Quality Assurance & Export Compliance — BRX Agro Global')
@section('description', 'How BRX Agro Global verifies Brazilian commodity quality: pre-shipment sampling, SGS and Bureau Veritas inspection, MAPA phytosanitary certification, food safety controls and traceability documentation.')

@section('content')
<header class="page-header text-center">
    <div class="container">
        <nav class="small mb-3" aria-label="breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb-link">Home</a> / <span class="text-white-50">Quality &amp; Compliance</span>
        </nav>
        <h1 class="display-6 mb-3">Quality Assurance &amp; Export Compliance</h1>
        <p class="lead mx-auto mb-0" style="max-width: 760px;">Independent verification, documented specifications and regulatory compliance at every stage of the export chain.</p>
    </div>
</header>

<main class="container py-5" style="max-width: 960px;">
    <article class="content-card p-4 p-md-5 content-section">

        <p class="fs-5">In commodity trade, quality is not a marketing statement — it is a set of measured parameters compared against a contract. Our quality system is built to make that comparison objective, repeatable and visible to the buyer before the vessel sails.</p>

        <h2>Quality framework</h2>
        <p>Every consignment follows four controls:</p>
        <ol>
            <li><strong>Specification control:</strong> the buyer's required parameters and tolerances are written into the sales contract and mirrored in the supplier purchase specification.</li>
            <li><strong>Origin control:</strong> product is allocated from producers and warehouses that can meet the specification for the contracted shipment window.</li>
            <li><strong>Inspection control:</strong> sampling and laboratory analysis are performed by an independent, internationally recognised inspection company agreed with the buyer.</li>
            <li><strong>Documentation control:</strong> certificates, invoices, packing lists and transport documents are cross-checked for consistency before presentation.</li>
        </ol>

        <h2>Pre-shipment inspection</h2>
        <p>Sampling is the foundation of a defensible quality result. Depending on the product and contract, inspection follows recognised sampling protocols and may include:</p>
        <ul>
            <li>Representative sampling from silos, warehouses, containers or production lots.</li>
            <li>Physical analysis of moisture, foreign matter, broken or damaged kernels, defects and screen size.</li>
            <li>Chemical analysis of protein, oil, ash, polarization, free fatty acids or other contracted parameters.</li>
            <li>Microbiological and residue testing for food and feed products where required by the destination market.</li>
            <li>Temperature and condition checks for frozen proteins, including cold-chain records.</li>
        </ul>
        <p>Where a buyer has a preferred inspection company or laboratory, we can incorporate that requirement into the contract provided it is agreed before shipment.</p>

        <h2>Independent inspection partners</h2>
        <p>We routinely coordinate with globally recognised inspection, verification and testing companies, including SGS, Bureau Veritas and Cotecna. Depending on the contract, their scope may cover quality, quantity, weight, condition, packaging and loading supervision. Certificates issued at the port of loading are included in the shipping document set and can be presented under a letter of credit when the LC requires them.</p>

        <h2>Indicative commodity specifications</h2>
        <p>The tables below show parameters commonly requested by our buyers. They are indicative references only; the binding specification is the one written into the sales contract for each shipment.</p>

        <h3>Brazilian soybeans</h3>
        <div class="table-responsive">
            <table class="table table-bordered spec-table">
                <thead><tr><th>Parameter</th><th>Typical export range</th><th>Test method / note</th></tr></thead>
                <tbody>
                    <tr><td>Protein (dry basis)</td><td>34% – 36%</td><td>Depends on origin and crop year</td></tr>
                    <tr><td>Oil content</td><td>18% – 20%</td><td>Contract-specific</td></tr>
                    <tr><td>Moisture</td><td>Max. 14%</td><td>Standard trade limit</td></tr>
                    <tr><td>Foreign matter</td><td>Max. 1%</td><td>Cleaning at terminal</td></tr>
                    <tr><td>Broken / split kernels</td><td>Max. 2%</td><td>Grade-dependent</td></tr>
                    <tr><td>Damaged / heat-damaged</td><td>Per contract</td><td>Visual inspection</td></tr>
                </tbody>
            </table>
        </div>

        <h3>Refined cane sugar — ICUMSA 45</h3>
        <div class="table-responsive">
            <table class="table table-bordered spec-table">
                <thead><tr><th>Parameter</th><th>Typical export range</th><th>Note</th></tr></thead>
                <tbody>
                    <tr><td>ICUMSA colour</td><td>Max. 45 IU</td><td>Defines the grade</td></tr>
                    <tr><td>Polarization</td><td>Min. 99.8%</td><td>Sucrose content</td></tr>
                    <tr><td>Moisture</td><td>Max. 0.04%</td><td>Contract limit</td></tr>
                    <tr><td>Ash content</td><td>Max. 0.04%</td><td>Refining quality indicator</td></tr>
                    <tr><td>Solubility</td><td>100%</td><td>Clear solution</td></tr>
                    <tr><td>Packaging</td><td>50 kg bags / 1 MT big bags / bulk</td><td>Buyer preference</td></tr>
                </tbody>
            </table>
        </div>

        <h3>Yellow corn</h3>
        <div class="table-responsive">
            <table class="table table-bordered spec-table">
                <thead><tr><th>Parameter</th><th>Typical export range</th><th>Note</th></tr></thead>
                <tbody>
                    <tr><td>Moisture</td><td>Max. 14%</td><td>Storage stability</td></tr>
                    <tr><td>Broken kernels</td><td>Max. 2%</td><td>Grade-dependent</td></tr>
                    <tr><td>Foreign matter</td><td>Max. 1%</td><td>Cleaning at terminal</td></tr>
                    <tr><td>Aflatoxin</td><td>Within destination limits</td><td>Laboratory test where required</td></tr>
                </tbody>
            </table>
        </div>

        <h3>Green coffee</h3>
        <div class="table-responsive">
            <table class="table table-bordered spec-table">
                <thead><tr><th>Parameter</th><th>Typical export range</th><th>Note</th></tr></thead>
                <tbody>
                    <tr><td>Screen size</td><td>14 / 16 / 17 / 18</td><td>Lot-specific</td></tr>
                    <tr><td>Defect tolerance</td><td>Per contract / grade</td><td>Visual classification</td></tr>
                    <tr><td>Moisture</td><td>11% – 12%</td><td>Export stability</td></tr>
                    <tr><td>Cup profile</td><td>Per sample approval</td><td>Cupping by buyer or third party</td></tr>
                </tbody>
            </table>
        </div>

        <h3>Frozen poultry and beef</h3>
        <div class="table-responsive">
            <table class="table table-bordered spec-table">
                <thead><tr><th>Control</th><th>Requirement</th><th>Note</th></tr></thead>
                <tbody>
                    <tr><td>Establishment</td><td>SIF-registered plant</td><td>Federal inspection</td></tr>
                    <tr><td>Cold chain</td><td>Per product protocol</td><td>Reefer temperature records</td></tr>
                    <tr><td>Health certificate</td><td>Issued by competent authority</td><td>Destination-specific</td></tr>
                    <tr><td>Microbiological tests</td><td>Per destination requirements</td><td>Accredited laboratory</td></tr>
                </tbody>
            </table>
        </div>

        <h2>Phytosanitary and regulatory compliance</h2>
        <p>Plant products exported from Brazil require phytosanitary certification issued by MAPA, confirming that the consignment meets the plant health requirements of the importing country. Animal products require health certification from the competent Brazilian authority and must originate from establishments approved for the destination market.</p>
        <p>Destination requirements vary widely. Some markets require specific treatments, residue limits, labelling or import permits. We confirm these requirements at the quotation stage and reflect them in the contract so that certification is obtained before loading rather than discovered at the border.</p>

        <h2>Traceability and responsible sourcing</h2>
        <p>We collect supplier and origin documentation as part of our onboarding process, including establishment registrations and, where available, environmental and social compliance records. For buyers subject to supply-chain due diligence obligations, we can discuss available origin documentation and the level of traceability achievable for a given product and region. Claims about origin are supported by the certificate of origin and the underlying supplier records, not by verbal assurance.</p>

        <h2>Documentation integrity</h2>
        <p>Quality is only as strong as the paperwork that proves it. Our export desk performs a consistency check across invoice, packing list, bill of lading, certificates and contract before documents leave our office. Under documentary credits, this discipline reduces the risk of discrepancies that delay payment or force amendments.</p>

        <h2>When something goes wrong</h2>
        <p>If a consignment shows non-conformity at destination, our <a href="{{ route('return.policy') }}">Return, Refund &amp; Quality Inspection Policy</a> sets out the notification window, joint survey requirement and remedies, including replacement, credit or refund against the affected tonnage. Early written notice and an independent survey report are essential to a fair resolution.</p>

        <div class="highlight-box my-4">
            <h5 class="fw-bold mb-1"><i class="bi bi-clipboard-check me-2"></i>Quality documents a buyer should expect</h5>
            <ul class="mb-0 small">
                <li>Contract specification with tolerances</li>
                <li>Sampling and inspection certificate from an agreed surveyor</li>
                <li>Phytosanitary or health certificate as applicable</li>
                <li>Certificate of origin</li>
                <li>Weight and quantity certificate</li>
                <li>Cold-chain records for frozen products</li>
            </ul>
        </div>

        <p class="mb-0">To discuss a specification, inspection protocol or destination requirement, contact our trade desk with the product and intended market. We will confirm which tests and certificates apply.</p>

        <div class="text-center mt-5">
            <a href="{{ route('home') }}#rfq-desk" class="btn btn-success btn-lg rounded-pill px-4"><i class="bi bi-shield-check me-2"></i>Request Specifications</a>
        </div>
    </article>
</main>
@endsection
