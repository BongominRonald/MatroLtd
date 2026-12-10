@extends('pages.layout')

@section('title', 'Frequently Asked Questions — Brazilian Commodity Export')
@section('description', 'Answers to common questions about importing Brazilian agricultural commodities from BRX Agro Global: minimum order quantities, samples, payment terms, Incoterms, documentation, lead times, inspection and quality claims.')

@push('head')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is the minimum order quantity for Brazilian commodities?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Minimum order quantities depend on the product and logistics mode. Container-based shipments typically start at one 20-foot or 40-foot container, while bulk vessel shipments follow the vessel's parcel size. Contact the trade desk with your requirement for a specific minimum."
      }
    },
    {
      "@type": "Question",
      "name": "Can BRX Agro Global provide product samples?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Pre-shipment samples can be arranged for most commodities, subject to availability and courier costs. Samples are representative of the lot under discussion and do not replace the contractual pre-shipment inspection."
      }
    },
    {
      "@type": "Question",
      "name": "Which payment terms are accepted?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Payment terms are agreed per contract and may include irrevocable letter of credit at sight, documentary collection, or bank transfer with agreed advance and balance. The chosen structure is written into the sales contract."
      }
    },
    {
      "@type": "Question",
      "name": "Which Incoterms do you work with?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We quote and execute under Incoterms 2020, most commonly FOB, CFR, CIF and FCA. The Incoterm defines where risk and cost transfer and is confirmed in the sales contract."
      }
    },
    {
      "@type": "Question",
      "name": "How long does shipping take from Brazil?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Ocean transit varies by route and typically ranges from about 15 to 45 days, excluding vessel waiting time and transhipment. Loading readiness depends on product availability, inspection and documentation."
      }
    },
    {
      "@type": "Question",
      "name": "From which Brazilian ports do you ship?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Depending on product origin and vessel availability, we ship through Brazilian gateways including Santos, Paranaguá, Rio Grande, Salvador and Itaqui."
      }
    },
    {
      "@type": "Question",
      "name": "How is quality verified before shipment?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Cargo is sampled and analysed against the contract specification by an independent inspection company such as SGS, Bureau Veritas or Cotecna. Phytosanitary or health certification is obtained from the competent Brazilian authority where applicable."
      }
    },
    {
      "@type": "Question",
      "name": "What documents accompany a shipment?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The standard set includes the commercial invoice, packing list, bill of lading, certificate of origin, inspection certificate and, where applicable, phytosanitary or health certificates. Additional documents may be required by the destination country or letter of credit."
      }
    }
  ]
}
</script>
@endverbatim
@endpush

@section('content')
<header class="page-header text-center">
    <div class="container">
        <nav class="small mb-3" aria-label="breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb-link">Home</a> / <span class="text-white-50">FAQ</span>
        </nav>
        <h1 class="display-6 mb-3">Frequently Asked Questions</h1>
        <p class="lead mx-auto mb-0" style="max-width: 760px;">Practical answers for buyers planning Brazilian agricultural commodity imports.</p>
    </div>
</header>

<main class="container py-5" style="max-width: 900px;">
    <article class="content-card p-4 p-md-5 content-section">
        <p class="fs-5">The questions below reflect the issues buyers raise most often during supplier qualification and shipment planning. If your situation is not covered, contact our trade desk with the product, destination and volume.</p>

        <div class="accordion mt-4" id="exportFaq">
            <div class="accordion-item">
                <h2 class="accordion-header" id="q1h">
                    <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#q1" aria-expanded="true" aria-controls="q1">What is the minimum order quantity?</button>
                </h2>
                <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>Minimum order quantities depend on the product, packaging and logistics mode. Containerised shipments typically begin at one 20-foot or 40-foot container, which suits buyers testing a new origin or running smaller production programmes. Bulk vessel shipments follow the parcel size available on the vessel and the terminal's minimum intake.</p>
                        <p class="mb-0">Because freight economics change quickly, the practical minimum for a given destination may be higher than the container minimum. Share your required volume and destination and we will confirm what is achievable.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q2h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2" aria-expanded="false" aria-controls="q2">Can you provide product samples?</button>
                </h2>
                <div id="q2" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>Yes. Pre-shipment samples can be arranged for most commodities, subject to current availability. The buyer normally covers courier costs. A sample represents the lot under discussion at the time it is drawn; it does not replace the pre-shipment inspection that applies to the commercial consignment.</p>
                        <p class="mb-0">For coffee and proteins, sample approval may be tied to specific analysis or cupping results. We document the sample reference in the contract so that the shipment can be compared against it.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q3h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3" aria-expanded="false" aria-controls="q3">Which payment terms do you accept?</button>
                </h2>
                <div id="q3" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>Payment terms are negotiated per contract. Common structures include:</p>
                        <ul>
                            <li><strong>Irrevocable letter of credit at sight</strong>, issued by a bank acceptable to both parties, with documents presented against the LC terms.</li>
                            <li><strong>Documentary collection</strong> through the banking system, where risk is shared according to the agreed D/P or D/A terms.</li>
                            <li><strong>Bank transfer</strong> with an agreed advance and balance against shipping documents.</li>
                        </ul>
                        <p class="mb-0">The payment mechanism, document list and presentation period are written into the sales contract. Where an LC is used, we review the draft terms before issuance to reduce the risk of discrepancies.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q4h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q4" aria-expanded="false" aria-controls="q4">Which Incoterms do you work with?</button>
                </h2>
                <div id="q4" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>We quote and execute under Incoterms 2020. The most frequently used terms are FOB, CFR, CIF and FCA. FOB and FCA suit buyers who control freight; CFR and CIF suit buyers who prefer the seller to arrange ocean transport, with CIF also including insurance.</p>
                        <p class="mb-0">The Incoterm determines cost allocation, risk transfer and the point at which the seller's obligations end. We confirm the term in the offer and contract so there is no ambiguity at loading or destination.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q5h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q5" aria-expanded="false" aria-controls="q5">How long does shipping take?</button>
                </h2>
                <div id="q5" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>Ocean transit is typically 15 to 45 days depending on the route, transhipment and destination port, and does not include time waiting for a vessel or terminal berth. Total lead time from contract to arrival depends on product availability, inspection, documentation and vessel schedule.</p>
                        <p class="mb-0">As an indicative planning window, buyers should allow several weeks from contract signature to loading, plus ocean transit. We confirm a target shipment period in the contract and update the buyer when the vessel is nominated.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q6h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q6" aria-expanded="false" aria-controls="q6">From which Brazilian ports do you ship?</button>
                </h2>
                <div id="q6" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>We use Brazilian gateways including the Port of Santos (São Paulo), Port of Paranaguá (Paraná), Port of Rio Grande (Rio Grande do Sul), Port of Salvador (Bahia) and Itaqui (Maranhão). The choice depends on where the product originates, vessel availability, terminal capability and freight economics.</p>
                        <p class="mb-0">If your contract specifies a particular load port, we confirm whether the product and schedule can support it before offering.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q7h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q7" aria-expanded="false" aria-controls="q7">How is quality verified before shipment?</button>
                </h2>
                <div id="q7" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>The cargo is sampled and analysed against the contract specification. Independent inspection companies such as SGS, Bureau Veritas or Cotecna verify the agreed quality and quantity parameters at the port of loading. For plant products, MAPA issues the phytosanitary certificate; for animal products, the competent authority issues the health certificate.</p>
                        <p class="mb-0">The inspection scope — quality, weight, condition, packaging or loading supervision — is agreed with the buyer before shipment. Certificates are included in the document set presented to the buyer or bank.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q8h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q8" aria-expanded="false" aria-controls="q8">What documents accompany each shipment?</button>
                </h2>
                <div id="q8" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>The standard set includes the commercial invoice, packing list, bill of lading, certificate of origin and inspection certificate. Plant products also require a phytosanitary certificate; animal products require a health certificate. Insurance documentation is included where the Incoterm assigns insurance to the seller.</p>
                        <p class="mb-0">Destination authorities may require additional attestations, such as fumigation certificates, non-GMO declarations or labelling statements. These are confirmed during contract negotiation so that documents are prepared correctly the first time.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q9h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q9" aria-expanded="false" aria-controls="q9">Do you offer custom packaging or private label?</button>
                </h2>
                <div id="q9" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>Yes, where the product and volume support it. Sugar, coffee, pulses and nuts can be supplied in buyer-branded bags or big bags subject to a minimum quantity and artwork approval lead time. Bulk grains and proteins are shipped in standard terminal or export packaging unless the contract specifies otherwise.</p>
                        <p class="mb-0">Packaging requirements should be included in the request for quotation, along with marking and labelling instructions, so that production and inspection can account for them.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q10h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q10" aria-expanded="false" aria-controls="q10">How are prices determined?</button>
                </h2>
                <div id="q10" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>Agricultural commodity prices are built from a reference market, an origin and quality differential, and logistics costs. Grains and oilseeds often reference international futures markets plus a basis; sugar, coffee and proteins follow their own market conventions. Freight, insurance, port costs and financing are then reflected in the Incoterm price.</p>
                        <p class="mb-0">Because these inputs move daily, offers carry a validity period. We state the price basis and validity in every offer so the buyer can compare offers on a consistent footing.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q11h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q11" aria-expanded="false" aria-controls="q11">What is the lead time from contract to shipment?</button>
                </h2>
                <div id="q11" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>Lead time depends on product availability and the vessel programme. Sourcing and allocation commonly take one to three weeks; inspection and documentation typically take several business days; port loading follows cargo readiness and the vessel schedule.</p>
                        <p class="mb-0">Harvest timing matters for grains and coffee. A contract signed before the new crop is available will have a shipment window tied to harvest and drying. We state realistic windows in the contract rather than promising a loading date the supply chain cannot support.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q12h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q12" aria-expanded="false" aria-controls="q12">Can you handle both container and bulk shipments?</button>
                </h2>
                <div id="q12" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>Yes. Bulk grains and sugar can move in full vessel parcels through terminal silos, while containerised shipments suit smaller volumes, packaged goods and buyers who prefer door-to-door logistics. Frozen proteins are shipped in reefer containers with recorded temperature control.</p>
                        <p class="mb-0">The optimal mode depends on volume, destination infrastructure, freight rates and the buyer's discharge capability. We compare options at the quotation stage and recommend the most practical structure.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q13h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q13" aria-expanded="false" aria-controls="q13">What happens if the goods do not meet specification?</button>
                </h2>
                <div id="q13" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>If a consignment fails the contract specification at destination, the buyer must notify us in writing within the period stated in the contract, normally 14 calendar days from discharge or container release, and support the claim with a joint survey or accredited independent survey report.</p>
                        <p class="mb-0">Once non-conformity is verified, remedies may include replacement, a pro-rata credit note or refund against the affected tonnage, or coordination of return and salvage. The detailed procedure is set out in our <a href="{{ route('return.policy') }}">Return, Refund &amp; Quality Inspection Policy</a>.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q14h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q14" aria-expanded="false" aria-controls="q14">Do you export to my country?</button>
                </h2>
                <div id="q14" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>We serve buyers across Europe, the Middle East, Asia, Africa and the Americas. Whether a specific product can be shipped to a specific country depends on the destination's import rules, sanitary and phytosanitary requirements, and whether the Brazilian establishment is approved for that market.</p>
                        <p class="mb-0">Send us the destination country and product; we will confirm feasibility, required certificates and any import permit the buyer must obtain.</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q15h">
                    <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q15" aria-expanded="false" aria-controls="q15">How do I start a trade inquiry?</button>
                </h2>
                <div id="q15" class="accordion-collapse collapse" data-bs-parent="#exportFaq">
                    <div class="accordion-body">
                        <p>Send an email to <a href="mailto:brxagroglobal@gmail.com">brxagroglobal@gmail.com</a> or message our trade desk on WhatsApp at <a href="https://wa.me/5511958353433" target="_blank" rel="noopener noreferrer">+55 11 95835-3433</a>. Include the product, required specification, volume, destination port, preferred Incoterm and target shipment period.</p>
                        <p class="mb-0">If you already have a contract template or letter of credit draft, share it with the inquiry. Reviewing these early helps us flag requirements that affect price, documentation or timing before the offer is finalised.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="highlight-box mt-5">
            <h5 class="fw-bold mb-1"><i class="bi bi-question-circle me-2"></i>Still have a question?</h5>
            <p class="mb-0 small">Our trade desk responds during business hours, Monday to Friday, 08:00 – 18:00 BRT. For a faster response, include the product, volume and destination in your first message.</p>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}#rfq-desk" class="btn btn-success rounded-pill px-4"><i class="bi bi-envelope me-2"></i>Contact the Trade Desk</a>
        </div>
    </article>
</main>
@endsection
