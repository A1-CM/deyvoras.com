@extends('layouts.marketing')

@section('title', 'Privacy Policy')

@section('content')
<section class="legal-page">
    <div class="container legal-container">
        <p class="eyebrow">DEYVORAS · YOUR INFORMATION</p>
        <h1>Privacy Policy</h1>
        <p class="legal-updated">Effective date: November 30, 2026</p>
        <p class="legal-lede">This policy describes information handled when you visit the Deyvoras website, contact us, or use a Deyvoras workspace.</p>

        <section><h2>Information you provide</h2><p>We handle account details such as your name, email address, sign-in information, and organization. Workspace users may add agreement files and related records, notes, clauses, commitments, dates, assignments, and activity. If you contact us, we receive the details and message you submit.</p></section>
        <section><h2>How we use information</h2><p>We use this information to operate and secure accounts and workspaces, provide requested features, respond to enquiries, maintain service reliability, and address abuse or legal obligations. We do not use workspace information to provide legal advice.</p></section>
        <section><h2>Service providers and sign-in</h2><p>Google sign-in uses Google to authenticate you and return the profile details needed to create or access your account. The contact form uses Cloudflare Turnstile for bot and abuse protection; its verification script and service may process technical request information.</p><p>If enabled, the public website assistant sends the question you type to Groq to generate a response. The workspace assistant can send your question and matching organization workspace details needed to answer it to Groq. Deyvoras does not save assistant chat transcripts. Do not include confidential information in the public assistant. These providers process information under their own terms and privacy practices.</p></section>
        <section><h2>Cookies and browser storage</h2><p>Deyvoras uses essential session and security mechanisms to support sign-in, protect forms, and operate the service. The cookie choices panel stores your selection in this browser’s local storage. No optional analytics or advertising cookies are currently enabled. You can reopen the panel using “Cookie settings” in the footer.</p></section>
        <section><h2>Sharing and retention</h2><p>Workspace information is available to authorized members of your organization according to their workspace roles. We share information with service providers only as needed to operate the service, respond to you, or protect it. We keep information for as long as needed for those purposes and applicable obligations, then delete or de-identify it when appropriate.</p></section>
        <section><h2>Your choices and requests</h2><p>You can access and update some account and workspace information through the service. For questions or requests about personal information, contact <a href="mailto:support@deyvoras.com">support@deyvoras.com</a>. We may need to verify your identity and account authority before responding.</p></section>
        <section><h2>Security and changes</h2><p>We use safeguards designed to protect information, but no online service can promise absolute security. We may update this policy as the service changes; the effective date above shows when this version applies.</p></section>
        <section><h2>Contact the company</h2><p>Email <a href="mailto:support@deyvoras.com">support@deyvoras.com</a> or use our <a href="{{ route('contact') }}">Contact page</a>.</p></section>
        <p class="legal-company">Deyvoras Digital Labs (Pvt) Ltd · No. 37, Hospital Road, Jaffna 40000, Sri Lanka<br>Deyvoras Digital Labs Inc. · 350 South Grand Avenue, Los Angeles, CA 90071, USA</p>
    </div>
</section>
@endsection
