<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#fffcf7" media="(prefers-color-scheme: light)"><meta name="theme-color" content="#171411" media="(prefers-color-scheme: dark)">
    <meta name="description" content="A clearer place for teams to organize agreements, review important terms, and keep commitments moving.">
    <link rel="canonical" href="https://deyvoras.com">
    <title>@yield('title', 'Contract intelligence, made clear') · Deyvoras</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/favicon.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="marketing-body {{ request()->routeIs('login') ? 'login-standalone' : '' }}">
    <a class="skip-link" href="#main">Skip to content</a>
    @unless (request()->routeIs('login'))
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Deyvoras home"><img class="brand-mark-image" src="{{ asset('images/logo.webp') }}" alt="Deyvoras"></a>
            <button class="menu-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Open navigation"><span></span><span></span></button>
            <nav class="site-nav" id="site-nav" aria-label="Main navigation">
                <a href="{{ route('home') }}#about" data-nav-section="about">About</a>
                <a href="{{ route('home') }}#features" data-nav-section="features">Features</a>
                <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
                <a href="{{ route('home') }}#plans" data-nav-section="plans">Plans</a>
                <a href="{{ route('home') }}#faq" data-nav-section="faq">FAQ</a>
                @auth
                    <a href="{{ route('dashboard') }}" target="_blank" rel="noopener noreferrer">Dashboard <span aria-hidden="true">↗</span></a>
                @else
                    <a href="{{ route('login') }}">Sign in</a>
                @endauth
                <a class="button button-small" href="{{ route('product') }}" @if (request()->routeIs('product')) aria-current="page" @endif>Explore product <span aria-hidden="true">→</span></a>
            </nav>
        </div>
    </header>
    @endunless

    <main id="main">@yield('content')</main>

    @unless (request()->routeIs('login'))
    <footer class="site-footer">
        <div class="container footer-top">
            <div class="footer-brand"><a class="brand" href="{{ route('home') }}" aria-label="Deyvoras home"><img class="brand-mark-image" src="{{ asset('images/logo.webp') }}" alt="Deyvoras"></a><p>Make every agreement easier to find, review, and follow through.</p><div class="footer-socials"><span class="eyebrow">Follow Deyvoras</span><div class="footer-social-links"><a href="https://medium.com/@deyvoras_digital_labs" target="_blank" rel="noopener noreferrer">Medium</a><a href="https://www.facebook.com/Deyvoras/" target="_blank" rel="noopener noreferrer">Facebook</a><a href="https://www.youtube.com/@DeyvorasDigitalLabs" target="_blank" rel="noopener noreferrer">YouTube</a></div></div></div>
            <div class="footer-column"><span class="eyebrow">Explore</span><a href="{{ route('home') }}#about">About</a><a href="{{ route('home') }}#features">Features</a><a href="{{ route('home') }}#workflow">How it works</a><a href="{{ route('home') }}#plans">Plans</a><a href="{{ route('home') }}#faq">FAQ</a></div>
            <div class="footer-column"><span class="eyebrow">Get started</span><a href="{{ route('register') }}">Create a workspace</a><a href="{{ route('contact') }}">Contact us</a><a href="mailto:support@deyvoras.com">support@deyvoras.com</a></div>
            <div class="footer-column"><span class="eyebrow">Legal & privacy</span><a href="{{ route('terms') }}">Terms of service</a><a href="{{ route('privacy') }}">Privacy policy</a><a href="{{ route('sitemap') }}">Sitemap</a><button class="cookie-settings-link" type="button" data-cookie-settings>Cookie settings</button></div>
            <div class="footer-column footer-company"><span class="eyebrow">Deyvoras Digital Labs</span><span>Deyvoras Digital Labs (Pvt) Ltd</span><span>No. 37, Hospital Road<br>Jaffna 40000, Sri Lanka</span><a href="tel:+94210170264">+94 21 017 0264</a><span>Deyvoras Digital Labs Inc.</span><span>350 South Grand Avenue<br>Los Angeles, CA 90071, USA</span><a href="tel:+12130850264">+1 213 085 0264</a><small>Founded 24 July 2024<br>Founder: Dhilakshan Kirubakaran</small><span class="eyebrow footer-company-profiles-title">Company profiles</span><a href="https://www.f6s.com/deyvoras" target="_blank" rel="noopener noreferrer">F6S</a><a href="https://www.crunchbase.com/organization/deyvoras" target="_blank" rel="noopener noreferrer">Crunchbase</a><a href="https://www.linkedin.com/company/deyvoras/" target="_blank" rel="noopener noreferrer">LinkedIn</a></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} Deyvoras Digital Labs</span><span>Built for clarity. Reviewed by people.</span></div>
    </footer>
    @endunless
    <aside class="cookie-consent" data-cookie-consent hidden aria-labelledby="cookie-consent-title" role="dialog" aria-modal="false">
        <span class="eyebrow">YOUR PRIVACY</span>
        <h2 id="cookie-consent-title">Cookie choices</h2>
        <p>Deyvoras uses essential cookies for secure sign-in and site protection. No optional analytics or advertising cookies are currently enabled. Your choice is saved in this browser.</p>
        <a class="cookie-privacy-link" href="{{ route('privacy') }}">Read our privacy policy <span aria-hidden="true">→</span></a>
        <div class="cookie-consent-actions">
            <button type="button" class="button cookie-primary" data-cookie-choice="all">Accept all</button>
            <button type="button" class="cookie-secondary" data-cookie-choice="essential">Essential only</button>
        </div>
    </aside>
    @if (config('services.groq.site_enabled')) @include('site.partials.assistant') @endif
</body>
</html>
