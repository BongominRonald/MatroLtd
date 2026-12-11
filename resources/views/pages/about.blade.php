@extends('pages.layout')

@section('title', 'About BRX Agro Global — Brazilian Agricultural Commodity Exporter')
@section('description', 'Learn about BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA, a São Paulo based export house connecting Brazilian producers of soybeans, sugar, corn, coffee and proteins with institutional buyers worldwide.')

@section('content')
<header class="page-header text-center">
    <div class="container">
        <nav class="small mb-3" aria-label="breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb-link">Home</a> / <span class="text-white-50">About</span>
        </nav>
        <h1 class="display-6 mb-3">About BRX Agro Global</h1>
        <p class="lead mx-auto mb-0" style="max-width: 720px;">A Brazilian export house built around traceable origination, independent quality assurance and disciplined contract execution.</p>
    </div>
</header>

<main class="container py-5" style="max-width: 960px;">
    <article class="content-card p-4 p-md-5 content-section">

        <p class="fs-5">BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA is an agricultural commodity trading and export company headquartered in São Paulo, Brazil. We connect Brazilian farmers, cooperatives and processors with industrial buyers, importers, distributors and food manufacturers across Europe, the Middle East, Asia, Africa and the Americas.</p>

        <p>Our work sits at the intersection of three disciplines that matter in commodity trade: dependable sourcing, verified quality and precise documentation. Every contract we execute is supported by a documented chain that begins at the producing region and ends at the discharge port agreed with the buyer.</p>

        <h2>Who we are</h2>
        <p>We are a privately held Brazilian company registered under CNPJ 38.471.480/0001-41, operating from Av. Brig. Faria Lima in the Itaim Bibi district of São Paulo. Our commercial team manages the full export cycle — from the first request for quotation to the final settlement — while our quality and logistics partners operate at the principal Brazilian ports and production regions.</p>
        <p>Because Brazil is a continental producer with distinct harvest windows, grades and logistics corridors, successful export programmes depend on knowing where a specific quality originates and when it is available. Our sourcing model is built around that reality: we maintain direct relationships with producers, cooperatives and processing plants in the states that lead Brazilian agricultural output, including Mato Grosso, Paraná, Rio Grande do Sul, Goiás, Minas Gerais, São Paulo and Bahia.</p>

        <div class="highlight-box my-4">
            <h5 class="fw-bold mb-1"><i class="bi bi-bullseye me-2"></i>Our mission</h5>
            <p class="mb-0">To make Brazilian agricultural supply simpler, safer and more transparent for international buyers by combining verified quality, clear commercial terms and reliable execution from origin to destination.</p>
        </div>

        <h2>What we export</h2>
        <p>Our portfolio focuses on commodity and semi-commodity products with established international demand and well-defined quality standards:</p>
        <ul>
            <li><strong>Grains and oilseeds:</strong> soybeans, yellow corn and other feed and food grains in bulk and container shipments.</li>
            <li><strong>Sugar:</strong> refined cane sugar, including ICUMSA 45, packed in bags, big bags or bulk according to contract.</li>
            <li><strong>Coffee:</strong> Brazilian Arabica green coffee from the producing regions of Minas Gerais, São Paulo and Bahia, specified by screen, defect count and cup profile.</li>
            <li><strong>Proteins:</strong> frozen poultry and beef cuts from establishments operating under Brazilian federal inspection (SIF), with cold-chain documentation.</li>
            <li><strong>Pulses, nuts, spices and dairy ingredients:</strong> a complementary range of Brazilian agricultural products supplied against buyer specifications.</li>
        </ul>
        <p>The public catalogue on our <a href="{{ route('home') }}#products">product page</a> shows current commodity categories and indicative offers. Final specifications, packaging, pricing and delivery terms are always confirmed in the commercial contract.</p>

        <h2>How we work</h2>
        <h3>Origination with accountability</h3>
        <p>We source against the buyer's specification, not from a fixed stock position. Before an offer is confirmed, our team verifies availability, harvest window, producer documentation and the logistics corridor that will move the cargo to port. This approach reduces the gap between the sample a buyer approves and the lot that is actually loaded.</p>

        <h3>Quality verified by third parties</h3>
        <p>Quality claims are settled with evidence, not opinion. For commercial consignments we coordinate sampling and analysis with internationally recognised inspection companies such as SGS, Bureau Veritas or Cotecna, and we align phytosanitary certification with the Brazilian Ministry of Agriculture, Livestock and Food Supply (MAPA). The resulting certificates travel with the shipment and form the basis for acceptance at destination.</p>

        <h3>Documentation without surprises</h3>
        <p>International trade penalises incomplete paperwork. Our export desk prepares and checks the commercial invoice, packing list, bill of lading, certificate of origin, phytosanitary or health certificates and any buyer-specific attestations before documents are released to the bank or the buyer. Where a letter of credit is used, we review its terms against the contract so that document presentation is clean at first presentation.</p>

        <h3>Logistics aligned with Incoterms</h3>
        <p>We quote and execute under Incoterms 2020, most commonly FOB, CFR and CIF. The chosen term defines where our responsibility ends and the buyer's begins, which vessel or container programme is used, and who arranges insurance. Our logistics partners operate at the Port of Santos, Port of Paranaguá, Port of Rio Grande and other Brazilian gateways, giving us flexibility when a corridor is congested or a harvest schedule shifts.</p>

        <h2>Our values</h2>
        <div class="row g-3 my-3">
            <div class="col-md-6">
                <div class="border rounded-3 p-3 h-100">
                    <h3 class="mt-0"><i class="bi bi-patch-check text-success me-2"></i>Integrity</h3>
                    <p class="small mb-0">We describe what we can deliver, document what we ship and honour the terms we sign.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded-3 p-3 h-100">
                    <h3 class="mt-0"><i class="bi bi-eyedropper text-success me-2"></i>Quality first</h3>
                    <p class="small mb-0">Independent inspection and contractual specifications govern every consignment.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded-3 p-3 h-100">
                    <h3 class="mt-0"><i class="bi bi-chat-square-text text-success me-2"></i>Transparency</h3>
                    <p class="small mb-0">Buyers receive clear pricing structures, timelines and documentation requirements up front.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded-3 p-3 h-100">
                    <h3 class="mt-0"><i class="bi bi-globe-americas text-success me-2"></i>Long-term partnership</h3>
                    <p class="small mb-0">We aim to become a repeatable supply line, not a one-off transaction.</p>
                </div>
            </div>
        </div>

        <h2>Responsible sourcing</h2>
        <p>Brazilian agriculture is subject to a comprehensive environmental and labour framework, and international buyers increasingly require evidence of compliance. We request producer documentation on land use, environmental registration and labour practices as part of our sourcing due diligence, and we work with suppliers who can demonstrate traceability from the producing region to the port warehouse. For buyers preparing for emerging due-diligence regulations in Europe and elsewhere, we can discuss origin documentation at the quotation stage.</p>

        <h2>Corporate information</h2>
        <div class="table-responsive">
            <table class="table table-bordered spec-table mb-0">
                <tbody>
                    <tr><th class="bg-light" style="width: 40%;">Legal name</th><td>BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA</td></tr>
                    <tr><th class="bg-light">CNPJ</th><td>38.471.480/0001-41</td></tr>
                    <tr><th class="bg-light">Headquarters</th><td>Av. Brig. Faria Lima, 3064 – Itaim Bibi, São Paulo – SP, 01451-001, Brazil</td></tr>
                    <tr><th class="bg-light">Trade desk</th><td><a href="mailto:brxagroglobal@gmail.com">brxagroglobal@gmail.com</a> · WhatsApp <a href="https://wa.me/5511958353433" target="_blank" rel="noopener noreferrer">+55 11 95835-3433</a></td></tr>
                    <tr><th class="bg-light">Business hours</th><td>Monday to Friday, 08:00 – 18:00 BRT</td></tr>
                    <tr><th class="bg-light">Commercial terms</th><td>Incoterms 2020; payment by letter of credit, documentary collection or bank transfer per contract</td></tr>
                </tbody>
            </table>
        </div>

        <h2>Start a conversation</h2>
        <p>Whether you are qualifying a new supplier, comparing Brazilian origin against another market, or planning a shipment tied to a specific harvest window, our trade desk can prepare an indicative offer against your specification. Share the product, volume, destination port, required quality and target shipment period, and we will respond with availability, documentation requirements and commercial terms.</p>
        <p class="mb-0">For detailed guidance before you contact us, read our <a href="{{ route('export.process') }}">export process</a> and <a href="{{ route('quality.compliance') }}">quality and compliance</a> pages, or review common commercial questions in our <a href="{{ route('faq') }}">FAQ</a>.</p>

        <div class="text-center mt-5">
            <a href="{{ route('home') }}#rfq-desk" class="btn btn-success btn-lg rounded-pill px-4"><i class="bi bi-file-earmark-text me-2"></i>Request a Quotation</a>
        </div>
    </article>
</main>
@endsection
