<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#fffcf7" media="(prefers-color-scheme: light)"><meta name="theme-color" content="#171411" media="(prefers-color-scheme: dark)">
    <meta name="description" content="A clearer place for teams to organize agreements, review important terms, and keep commitments moving.">
    <link rel="canonical" href="https://deyvoras.com">
    <title><?php echo $__env->yieldContent('title', 'Contract intelligence, made clear'); ?> · Deyvoras</title>
    <link rel="icon" type="image/webp" href="<?php echo e(asset('images/favicon.webp')); ?>">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="marketing-body">
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="<?php echo e(route('home')); ?>" aria-label="Deyvoras home"><img class="brand-mark-image" src="<?php echo e(asset('images/logo.webp')); ?>" alt="Deyvoras"></a>
            <button class="menu-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Open navigation"><span></span><span></span></button>
            <nav class="site-nav" id="site-nav" aria-label="Main navigation">
                <a href="<?php echo e(route('home')); ?>#about">About</a>
                <a href="<?php echo e(route('home')); ?>#features">Features</a>
                <a href="<?php echo e(route('contact')); ?>">Contact</a>
                <a href="<?php echo e(route('home')); ?>#plans">Plans</a>
                <a href="<?php echo e(route('home')); ?>#faq">FAQ</a>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>">Workspace</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>">Sign in</a>
                <?php endif; ?>
                <a class="button button-small" href="<?php echo e(route('product')); ?>">Explore product <span aria-hidden="true">→</span></a>
            </nav>
        </div>
    </header>

    <main id="main"><?php echo $__env->yieldContent('content'); ?></main>

    <footer class="site-footer">
        <div class="container footer-top">
            <div class="footer-brand"><a class="brand" href="<?php echo e(route('home')); ?>" aria-label="Deyvoras home"><img class="brand-mark-image" src="<?php echo e(asset('images/logo.webp')); ?>" alt="Deyvoras"></a><p>Make every agreement easier to find, review, and follow through.</p><div class="footer-socials"><span class="eyebrow">Follow Deyvoras</span><div class="footer-social-links"><a href="https://medium.com/@deyvoras_digital_labs" target="_blank" rel="noopener noreferrer">Medium</a><a href="https://www.facebook.com/Deyvoras/" target="_blank" rel="noopener noreferrer">Facebook</a><a href="https://www.youtube.com/@DeyvorasDigitalLabs" target="_blank" rel="noopener noreferrer">YouTube</a></div></div></div>
            <div class="footer-column"><span class="eyebrow">Explore</span><a href="<?php echo e(route('product')); ?>">Product</a><a href="<?php echo e(route('home')); ?>#about">About</a><a href="<?php echo e(route('home')); ?>#features">Features</a><a href="<?php echo e(route('home')); ?>#workflow">How it works</a><a href="<?php echo e(route('home')); ?>#plans">Plans</a><a href="<?php echo e(route('home')); ?>#faq">FAQ</a></div>
            <div class="footer-column"><span class="eyebrow">Get started</span><a href="<?php echo e(route('register')); ?>">Create a workspace</a><a href="<?php echo e(route('login')); ?>">Sign in</a><a href="<?php echo e(route('contact')); ?>">Contact us</a><a href="mailto:support@deyvoras.com">support@deyvoras.com</a></div>
            <div class="footer-column"><span class="eyebrow">Legal & privacy</span><a href="<?php echo e(route('terms')); ?>">Terms of service</a><a href="<?php echo e(route('privacy')); ?>">Privacy policy</a><button class="cookie-settings-link" type="button" data-cookie-settings>Cookie settings</button></div>
            <div class="footer-column footer-company"><span class="eyebrow">Deyvoras Digital Labs</span><span>Deyvoras Digital Labs (Pvt) Ltd</span><span>No. 37, Hospital Road<br>Jaffna 40000, Sri Lanka</span><a href="tel:+94210170264">+94 21 017 0264</a><span>Deyvoras Digital Labs Inc.</span><span>350 South Grand Avenue<br>Los Angeles, CA 90071, USA</span><a href="tel:+12130850264">+1 213 085 0264</a><small>Founded 24 July 2024<br>Founder: Dhilakshan Kirubakaran</small><span class="eyebrow footer-company-profiles-title">Company profiles</span><a href="https://www.f6s.com/deyvoras" target="_blank" rel="noopener noreferrer">F6S</a><a href="https://www.crunchbase.com/organization/deyvoras" target="_blank" rel="noopener noreferrer">Crunchbase</a><a href="https://www.linkedin.com/company/deyvoras/" target="_blank" rel="noopener noreferrer">LinkedIn</a></div>
        </div>
        <div class="container footer-bottom"><span>© <?php echo e(date('Y')); ?> Deyvoras Digital Labs</span><span>Built for clarity. Reviewed by people.</span></div>
    </footer>
    <aside class="cookie-consent" data-cookie-consent hidden aria-labelledby="cookie-consent-title" role="dialog" aria-modal="false">
        <span class="eyebrow">YOUR PRIVACY</span>
        <h2 id="cookie-consent-title">Cookie choices</h2>
        <p>Deyvoras uses essential cookies for secure sign-in and site protection. No optional analytics or advertising cookies are currently enabled. Your choice is saved in this browser.</p>
        <a class="cookie-privacy-link" href="<?php echo e(route('privacy')); ?>">Read our privacy policy <span aria-hidden="true">→</span></a>
        <div class="cookie-consent-actions">
            <button type="button" class="button cookie-primary" data-cookie-choice="all">Accept all</button>
            <button type="button" class="cookie-secondary" data-cookie-choice="essential">Essential only</button>
        </div>
    </aside>
    <?php if(config('services.groq.site_enabled')): ?> <?php echo $__env->make('site.partials.assistant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endif; ?>
</body>
</html>
<?php /**PATH /home/macm/projects/temp/deyvoras/resources/views/layouts/marketing.blade.php ENDPATH**/ ?>