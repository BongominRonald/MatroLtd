@extends('pages.layout')

@section('title', 'Terms of Use — BRX Agro Global')
@section('description', 'Terms of Use for the BRX Agro Global website, covering acceptable use, product information, quotations, intellectual property, disclaimers, liability and governing law.')

@section('content')
<header class="page-header text-center">
    <div class="container">
        <nav class="small mb-3" aria-label="breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb-link">Home</a> / <span class="text-white-50">Terms of Use</span>
        </nav>
        <h1 class="display-6 mb-3">Terms of Use</h1>
        <p class="lead mx-auto mb-0" style="max-width: 720px;">The conditions that apply to your use of this website and its content.</p>
        <p class="small text-white-50 mt-3 mb-0">Last updated: 10 December 2026</p>
    </div>
</header>

<main class="container py-5" style="max-width: 900px;">
    <article class="content-card p-4 p-md-5 content-section">

        <p class="fs-5">These Terms of Use govern access to and use of the website operated by BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA, CNPJ 38.471.480/0001-41 (“BRX Agro Global”, “we”, “us” or “our”). By accessing this website, you agree to these terms. If you do not agree, please do not use the site.</p>

        <h2>1. Purpose of the website</h2>
        <p>This website provides information about Brazilian agricultural commodities and the export services offered by BRX Agro Global. It allows visitors to submit inquiries, request quotations, register for a buyer account and communicate with our trade desk. The website is intended for business users and does not constitute an offer capable of acceptance unless expressly stated in a signed commercial contract.</p>

        <h2>2. Product information and availability</h2>
        <p>Product descriptions, specifications, images and indicative prices are provided for general information and may change without notice. Agricultural commodities vary by crop, origin and harvest, and the binding specification for any transaction is the one written into the sales contract signed by both parties.</p>
        <p>Indicative offers are valid only for the period stated. Availability, pricing, freight and certification requirements are confirmed at the time of quotation.</p>

        <h2>3. Quotations, contracts and payment</h2>
        <p>Submitting an inquiry through this website does not create a contract. A binding relationship arises only when a written sales contract is executed by authorised representatives of both parties, or when a purchase order is expressly accepted in writing by BRX Agro Global. Payment terms, Incoterms, delivery periods and inspection arrangements are those set out in the contract.</p>

        <h2>4. Acceptable use</h2>
        <p>You agree not to:</p>
        <ul>
            <li>Use the website for unlawful, fraudulent or deceptive purposes.</li>
            <li>Attempt to gain unauthorised access to restricted areas, systems or data.</li>
            <li>Interfere with the security, availability or integrity of the website.</li>
            <li>Submit false information or impersonate another person or entity.</li>
            <li>Scrape, copy or republish substantial portions of the website without written permission.</li>
            <li>Use the website to distribute malware or unsolicited commercial communications.</li>
        </ul>

        <h2>5. Intellectual property</h2>
        <p>The content, design, text, graphics, logos and structure of this website are owned by or licensed to BRX Agro Global and are protected by applicable intellectual property laws. You may view and print pages for legitimate business evaluation, but you may not reproduce, modify, distribute or create derivative works from the content without prior written consent, except where permitted by law.</p>

        <h2>6. Third-party links and services</h2>
        <p>The website may contain links to third-party websites, including advertising and analytics services. We do not control those websites and are not responsible for their content, privacy practices or terms. Accessing third-party services is at your own risk and subject to their terms.</p>

        <h2>7. Disclaimer</h2>
        <p>While we aim to keep information accurate and current, the website is provided on an “as is” and “as available” basis. We make no representation or warranty, express or implied, regarding completeness, accuracy, reliability or fitness for a particular purpose of the website or its content, to the extent permitted by applicable law. Market information published on this site is general commentary and is not investment, legal or financial advice.</p>

        <h2>8. Limitation of liability</h2>
        <p>To the maximum extent permitted by law, BRX Agro Global shall not be liable for indirect, incidental, consequential or punitive damages arising from the use of, or inability to use, this website or its content. Nothing in these terms excludes liability that cannot lawfully be excluded, including liability arising from wilful misconduct or gross negligence.</p>

        <h2>9. Privacy</h2>
        <p>Our handling of personal data is described in our <a href="{{ route('privacy') }}">Privacy Policy</a>, which forms part of these Terms of Use. Cookie preferences can be managed through the controls available on the home page or your browser settings.</p>

        <h2>10. Changes to the website and terms</h2>
        <p>We may modify, suspend or discontinue any part of the website and may update these terms at any time. Updated terms will be published on this page with a revised date. Your continued use of the website after publication constitutes acceptance of the updated terms.</p>

        <h2>11. Governing law and disputes</h2>
        <p>These Terms of Use are governed by the laws of the Federative Republic of Brazil. Subject to mandatory legal provisions, disputes relating to the use of this website shall be submitted to the courts of the District of São Paulo, São Paulo State, Brazil. Commercial disputes arising from a sales contract are governed by the dispute resolution clause of that contract.</p>

        <h2>12. Contact</h2>
        <p>Questions about these terms can be sent to:</p>
        <div class="p-3 bg-light rounded-3">
            <p class="mb-1"><strong>BRX AGRO GLOBAL IMPORTAÇÃO E EXPORTAÇÃO LTDA</strong></p>
            <p class="mb-1">Av. Brig. Faria Lima, 3064 – Itaim Bibi, São Paulo – SP, 01451-001, Brazil</p>
            <p class="mb-1">CNPJ: 38.471.480/0001-41</p>
            <p class="mb-0">Email: <a href="mailto:brxagroglobal@gmail.com">brxagroglobal@gmail.com</a></p>
        </div>
    </article>
</main>
@endsection
