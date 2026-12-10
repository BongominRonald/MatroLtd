@extends('pages.layout')

@section('title', 'Brazilian Agro Export Process — From RFQ to Vessel Departure')
@section('description', 'A practical walkthrough of the BRX Agro Global export process: request for quotation, contract, sourcing, pre-shipment inspection, export documentation, port logistics and post-shipment support.')

@section('content')
<header class="page-header text-center">
    <div class="container">
        <nav class="small mb-3" aria-label="breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb-link">Home</a> / <span class="text-white-50">Export Process</span>
        </nav>
        <h1 class="display-6 mb-3">The Brazilian Agro Export Process</h1>
        <p class="lead mx-auto mb-0" style="max-width: 760px;">How a commodity moves from a Brazilian producing region to an international discharge port — and where each responsibility sits.</p>
    </div>
</header>

<main class="container py-5" style="max-width: 960px;">
    <article class="content-card p-4 p-md-5 content-section">

        <p class="fs-5">Exporting agricultural commodities from Brazil is a sequence of commercial, technical and documentary steps. Each step has its own risks and deadlines. Understanding the sequence helps buyers plan working capital, vessel nominations, import permits and downstream commitments.</p>
        <p>This page describes the standard process used by BRX AGRO GLOBAL. Individual transactions may add or omit steps depending on the product, Incoterm, destination country and contract terms.</p>

        <div class="d-flex gap-3 my-4">
            <span class="step-number">1</span>
            <div>
                <h3 class="mt-0">Inquiry and requirement definition</h3>
                <p>The process starts with a clear specification. We ask buyers to provide the product, volume, required quality parameters, packaging, destination port, target shipment window, preferred Incoterm and payment structure. A well-defined requirement lets us identify the right origin, supplier and logistics corridor instead of offering a generic product.</p>
                <p>Typical details requested at this stage include protein or polarization levels, moisture limits, defect tolerances, container or bulk preference, labelling requirements and any certification the importer must present to its own authorities.</p>
            </div>
        </div>

        <div class="d-flex gap-3 my-4">
            <span class="step-number">2</span>
            <div>
                <h3 class="mt-0">Offer and commercial contract</h3>
                <p>We respond with an indicative or firm offer stating the product specification, quantity, price basis, Incoterm, port of loading, shipment period, payment terms and validity. Agricultural prices move with international futures markets and freight, so offers are time-bound.</p>
                <p>On acceptance, the parties execute a sales contract that records the specification, tolerances, inspection method, documentary requirements, payment mechanism, delay provisions and dispute resolution. Where payment is by letter of credit, we review the draft LC terms against the contract to avoid discrepancies at presentation.</p>
            </div>
        </div>

        <div class="d-flex gap-3 my-4">
            <span class="step-number">3</span>
            <div>
                <h3 class="mt-0">Sourcing and allocation</h3>
                <p>With the contract in place, we allocate volume with producers, cooperatives or processing plants in the relevant region. Allocation considers harvest timing, storage capacity, inland freight and the vessel or container schedule at the chosen port.</p>
                <p>This is also the stage where origin documentation is collected: producer registration, environmental records, establishment registrations for animal products and any buyer-specific supplier declarations.</p>
            </div>
        </div>

        <div class="d-flex gap-3 my-4">
            <span class="step-number">4</span>
            <div>
                <h3 class="mt-0">Pre-shipment inspection and sampling</h3>
                <p>Before loading, the cargo is sampled and analysed against the contract specification. Depending on the product, tests cover grade, moisture, purity, oil or protein content, polarization (ICUMSA), microbiological parameters or cold-chain condition.</p>
                <p>We coordinate independent inspection with recognised agencies such as SGS, Bureau Veritas or Cotecna. Their certificates are issued at the port of loading and become part of the shipping documents. Read more about our approach on the <a href="{{ route('quality.compliance') }}">quality and compliance</a> page.</p>
            </div>
        </div>

        <div class="d-flex gap-3 my-4">
            <span class="step-number">5</span>
            <div>
                <h3 class="mt-0">Export documentation</h3>
                <p>Documentary accuracy determines whether a shipment clears customs and whether a bank honours a letter of credit. Our export desk prepares and cross-checks the full document set before release.</p>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered spec-table mb-0">
                        <thead>
                            <tr><th style="width: 32%;">Document</th><th>Purpose</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Commercial invoice</td><td>States the parties, goods, quantity, price and Incoterm; used for customs valuation and payment.</td></tr>
                            <tr><td>Packing list</td><td>Details packages, weights, marks and dimensions; supports cargo handling and customs verification.</td></tr>
                            <tr><td>Bill of lading</td><td>Contract of carriage and title document; must match invoice and contract terms for LC presentation.</td></tr>
                            <tr><td>Certificate of origin</td><td>Confirms Brazilian origin; may support preferential tariff treatment where an agreement applies.</td></tr>
                            <tr><td>Phytosanitary certificate</td><td>Issued by MAPA for plant products; confirms compliance with the importing country's plant health requirements.</td></tr>
                            <tr><td>Health certificate</td><td>Required for animal products such as poultry and beef; issued by the competent Brazilian authority.</td></tr>
                            <tr><td>Inspection certificate</td><td>Issued by SGS, Bureau Veritas, Cotecna or an agreed surveyor; confirms quality, weight or condition.</td></tr>
                            <tr><td>Insurance certificate</td><td>Provided where the Incoterm assigns insurance responsibility to the seller (e.g. CIF).</td></tr>
                            <tr><td>Fumigation / treatment certificate</td><td>Where required by the destination country or product protocol.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3 my-4">
            <span class="step-number">6</span>
            <div>
                <h3 class="mt-0">Port logistics and loading</h3>
                <p>Inland cargo moves by truck or rail from warehouses and processing plants to the port terminal. Bulk grains are stored in silos and loaded through terminal infrastructure; containerised cargo is stuffed and gated at the terminal. Our logistics partners monitor loading progress, draft survey results and vessel departure.</p>
                <p>Principal load ports include Santos (SP), Paranaguá (PR), Rio Grande (RS), Salvador (BA) and Itaqui (MA), selected according to product origin, vessel availability and freight economics.</p>
            </div>
        </div>

        <div class="d-flex gap-3 my-4">
            <span class="step-number">7</span>
            <div>
                <h3 class="mt-0">Shipment tracking and after-sales support</h3>
                <p>After departure we share the bill of lading, inspection certificates and vessel schedule, and we monitor arrival at destination. If a quality or condition issue arises, our <a href="{{ route('return.policy') }}">return and quality inspection policy</a> defines the notification window, joint survey process and remedies.</p>
            </div>
        </div>

        <h2 id="incoterms">Incoterms used in our contracts</h2>
        <p>Incoterms 2020 rules define delivery, risk transfer and cost allocation. The table below summarises the terms most often used in our commodity transactions. The contract always prevails.</p>
        <div class="table-responsive">
            <table class="table table-bordered spec-table">
                <thead>
                    <tr><th>Incoterm</th><th>Seller delivers / pays</th><th>Risk transfers</th><th>Typical use</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>FOB</strong> — Free On Board</td>
                        <td>Cargo loaded on board the vessel nominated by the buyer; export clearance.</td>
                        <td>When goods are on board at the load port.</td>
                        <td>Buyers with their own freight and insurance arrangements.</td>
                    </tr>
                    <tr>
                        <td><strong>CFR</strong> — Cost and Freight</td>
                        <td>Freight to the destination port; export clearance.</td>
                        <td>When goods are on board at the load port.</td>
                        <td>Buyers who want seller-arranged freight but their own insurance.</td>
                    </tr>
                    <tr>
                        <td><strong>CIF</strong> — Cost, Insurance and Freight</td>
                        <td>Freight and cargo insurance to the destination port; export clearance.</td>
                        <td>When goods are on board at the load port.</td>
                        <td>Buyers seeking a delivered-to-port cost structure.</td>
                    </tr>
                    <tr>
                        <td><strong>FCA</strong> — Free Carrier</td>
                        <td>Goods handed to the buyer's carrier at the agreed point; export clearance.</td>
                        <td>On handover to the carrier.</td>
                        <td>Containerised cargo where the buyer controls inland movement.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2>Indicative timelines</h2>
        <p>Timelines depend on product availability, vessel schedules and documentation. The table below is indicative only and is confirmed per contract.</p>
        <div class="table-responsive">
            <table class="table table-bordered spec-table">
                <thead>
                    <tr><th>Stage</th><th>Indicative duration</th><th>Drivers</th></tr>
                </thead>
                <tbody>
                    <tr><td>Offer and contract</td><td>2 – 10 business days</td><td>Specification clarity, price validity, LC negotiation.</td></tr>
                    <tr><td>Sourcing and allocation</td><td>1 – 3 weeks</td><td>Harvest window, producer availability, warehouse capacity.</td></tr>
                    <tr><td>Inspection and documentation</td><td>3 – 10 business days</td><td>Sampling, laboratory turnaround, certificate issuance.</td></tr>
                    <tr><td>Port loading</td><td>3 – 10 days after cargo readiness</td><td>Vessel schedule, terminal queue, weather.</td></tr>
                    <tr><td>Ocean transit</td><td>15 – 45 days</td><td>Route, transhipment, destination port.</td></tr>
                </tbody>
            </table>
        </div>

        <div class="highlight-box my-4">
            <h5 class="fw-bold mb-1"><i class="bi bi-lightbulb me-2"></i>Buyer checklist</h5>
            <ul class="mb-0 small">
                <li>Confirm the exact quality specification and tolerance levels.</li>
                <li>Check whether your country requires an import permit or prior registration.</li>
                <li>Align the Incoterm with your freight, insurance and customs capabilities.</li>
                <li>Review LC terms against the contract before issuance.</li>
                <li>Plan discharge logistics and storage before the vessel arrives.</li>
            </ul>
        </div>

        <p class="mb-0">Questions about a specific step? Review the <a href="{{ route('faq') }}">FAQ</a> or send your requirement to our trade desk for a tailored response.</p>

        <div class="text-center mt-5">
            <a href="{{ route('home') }}#rfq-desk" class="btn btn-success btn-lg rounded-pill px-4"><i class="bi bi-send me-2"></i>Discuss Your Shipment</a>
        </div>
    </article>
</main>
@endsection
