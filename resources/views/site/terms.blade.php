@extends('layouts.marketing')

@section('title', 'Terms of Service')

@section('content')
<section class="legal-page">
    <div class="container legal-container">
        <p class="eyebrow">DEYVORAS · SERVICE TERMS</p>
        <h1>Terms of Service</h1>
        <p class="legal-updated">Effective date: November 30, 2026</p>
        <p class="legal-lede">These terms explain the basic rules for using the Deyvoras website and contract workspace. By creating an account or using the service, you agree to these terms.</p>

        <section><h2>1. The service</h2><p>Deyvoras provides tools for teams to organize agreement records, note and review important terms, and track related commitments. Features and availability may change as the service develops. Information on the site describes the current offering.</p></section>
        <section><h2>2. Your account and workspace</h2><p>Provide accurate account information and keep your sign-in details secure. You are responsible for activity carried out through your account and for managing who can access your organization’s workspace. Tell us promptly if you believe your account has been accessed without permission.</p></section>
        <section><h2>3. Your content and responsibilities</h2><p>You retain responsibility for the agreements and information you add. You must have the rights and authority needed to store and use that material in Deyvoras. Keep your own copies of important documents and check workspace notes, dates, and summaries against the signed agreement.</p></section>
        <section><h2>4. No legal advice</h2><p>Deyvoras is an organizational and tracking tool. It does not provide legal advice, decide whether an agreement is valid or enforceable, or replace review by a qualified professional. You are responsible for decisions made using information in the service.</p></section>
        <section><h2>5. Acceptable use</h2><p>Do not misuse the service, interfere with its security or availability, attempt to access another person’s account or workspace, or use it in a way that violates applicable law or another person’s rights.</p></section>
        <section><h2>6. Plans and availability</h2><p>Any current plan, feature, or price information is shown on the website. Unless a paid offering is clearly presented as available and you complete its checkout, no paid subscription is formed. We may update the service and will publish material changes to these terms here.</p></section>
        <section><h2>7. Suspension and termination</h2><p>You may stop using Deyvoras at any time. We may suspend access where reasonably needed to protect the service or its users, address misuse, or meet a legal obligation. Contact us to discuss account or data questions.</p></section>
        <section><h2>8. Contact</h2><p>Questions about these terms can be sent to <a href="mailto:support@deyvoras.com">support@deyvoras.com</a> or through our <a href="{{ route('contact') }}">Contact page</a>.</p></section>
        <p class="legal-company">Deyvoras Digital Labs (Pvt) Ltd · No. 37, Hospital Road, Jaffna 40000, Sri Lanka<br>Deyvoras Digital Labs Inc. · 350 South Grand Avenue, Los Angeles, CA 90071, USA</p>
    </div>
</section>
@endsection
