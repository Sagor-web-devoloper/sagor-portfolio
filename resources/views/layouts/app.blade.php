@php
    $s = array_merge([
        'owner_name' => 'Md Sagor Hossain',
        'tagline' => 'Web Developer & Designer',
        'hero_title' => 'I build websites that grow your business',
        'hero_subtitle' => 'Websites, WordPress & WooCommerce, logo & branding, custom software and SEO — fast, mobile-friendly and made to bring customers.',
        'about_text' => 'I am Md Sagor Hossain, a Web Developer & Designer with 5+ years of experience, based at Bamondanga Bazar. I help businesses, institutes and online shops look professional and sell more with clean design and solid code.',
        'photo' => '/images/sagor.jpg',
        'whatsapp' => '+8801704907407',
        'email' => 'sagorking909@gmail.com',
        'location' => 'Bamondanga Bazar, Bangladesh',
        'facebook' => 'https://facebook.com/sagorfreelancerbd',
        'linkedin' => 'https://www.linkedin.com/in/md-sagor-hossain-wordpress',
        'github' => 'https://github.com/Sagor-web-devoloper',
        'fiverr' => 'https://www.fiverr.com/sagor_writer',
        'telegram' => 'https://t.me/sagorking1',
        'offer_banner_enabled' => false,
        'offer_banner_text' => '',
        'analytics_id' => '',
        'right_click_protection' => false,
        'years_experience' => 5,
        'projects_done' => 50,
        'happy_clients' => 40,
    ], array_filter($settings ?? [], fn ($v) => $v !== null && $v !== ''));
    $waDigits = preg_replace('/\D+/', '', (string) $s['whatsapp']);
    $socialUrl = function ($value, $prefix) {
        $value = trim((string) $value);
        if ($value === '') return $prefix;
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) return $value;
        return $prefix . ltrim($value, '@/');
    };
    $facebookUrl = $socialUrl($s['facebook'], 'https://facebook.com/');
    $linkedinUrl = $socialUrl($s['linkedin'], 'https://www.linkedin.com/in/');
    $githubUrl = $socialUrl($s['github'], 'https://github.com/');
    $fiverrUrl = $socialUrl($s['fiverr'], 'https://www.fiverr.com/');
    $telegramUrl = $socialUrl($s['telegram'], 'https://t.me/');
    $photoUrl = str_starts_with((string) $s['photo'], 'http') || str_starts_with((string) $s['photo'], '/')
        ? $s['photo'] : '/storage/' . ltrim((string) $s['photo'], '/');
    $pageTitle = trim($__env->yieldContent('title')) ?: $s['owner_name'] . ' — ' . $s['tagline'];
    $pageDesc = trim($__env->yieldContent('meta_description')) ?: $s['hero_subtitle'];
    $canonical = url()->current();
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta name="author" content="{{ $s['owner_name'] }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $s['owner_name'] }} Portfolio">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ url('/images/og-image.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDesc }}">
    <meta name="twitter:image" content="{{ url('/images/og-image.jpg') }}">
    <meta name="theme-color" content="#FFD02E">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <script>try{document.documentElement.setAttribute('data-theme',localStorage.getItem('sagor-theme')||'light')}catch(e){}</script>
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Person',
                'name' => $s['owner_name'],
                'jobTitle' => $s['tagline'],
                'url' => 'https://portfolio.bismillastore.xyz',
                'email' => $s['email'],
                'telephone' => $s['whatsapp'],
                'image' => url($photoUrl),
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Bamondanga Bazar', 'addressCountry' => 'BD'],
                'sameAs' => [$facebookUrl, $linkedinUrl, $githubUrl, $fiverrUrl, $telegramUrl],
            ],
            [
                '@type' => 'ProfessionalService',
                'name' => $s['owner_name'] . ' — Web Development & Design',
                'url' => 'https://portfolio.bismillastore.xyz',
                'email' => $s['email'],
                'telephone' => $s['whatsapp'],
                'priceRange' => '৳৳',
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Bamondanga Bazar', 'addressCountry' => 'BD'],
                'areaServed' => 'Worldwide',
                'founder' => ['@type' => 'Person', 'name' => $s['owner_name']],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @if(!empty($s['analytics_id']))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $s['analytics_id'] }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','{{ $s['analytics_id'] }}');</script>
    @endif
    @livewireStyles
    @stack('head')
</head>
<body data-right-click-protection="{{ !empty($s['right_click_protection']) ? '1' : '0' }}">
@if(!empty($s['offer_banner_enabled']) && !empty($s['offer_banner_text']))
    <div class="offer-banner">🎉 {{ $s['offer_banner_text'] }} <a href="/contact" data-en="Claim offer" data-bn="অফার নিন">Claim offer</a></div>
@endif

<header class="site-header">
    <div class="container nav">
        <a class="logo" href="/" aria-label="{{ $s['owner_name'] }} home">
            <span class="logo-mark">&lt;/S&gt;</span> Sagor
        </a>
        <nav class="nav-links" aria-label="Main">
            <a href="/" data-en="Home" data-bn="হোম">Home</a>
            <a href="/work" data-en="Work" data-bn="কাজ">Work</a>
            <a href="/#services" data-en="Services" data-bn="সার্ভিস">Services</a>
            <a href="/blog" data-en="Blog" data-bn="ব্লগ">Blog</a>
            <a href="/contact" data-en="Contact" data-bn="যোগাযোগ">Contact</a>
        </nav>
        <div class="nav-tools">
            <button type="button" class="toggle-btn" data-currency-toggle title="Toggle currency">$ USD</button>
            <button type="button" class="toggle-btn" data-lang-toggle title="Toggle language">বাংলা</button>
            <button type="button" class="toggle-btn" data-theme-toggle title="Toggle theme">🌙 Dark</button>
            <a class="btn btn-yellow btn-sm" href="/contact" data-en="Hire Me" data-bn="হায়ার করুন">Hire Me</a>
            <button type="button" class="toggle-btn menu-btn" data-menu-btn aria-label="Menu">☰</button>
        </div>
    </div>
    <div class="container mobile-menu" data-mobile-menu>
        <a href="/" data-en="Home" data-bn="হোম">Home</a>
        <a href="/work" data-en="Work" data-bn="কাজ">Work</a>
        <a href="/#services" data-en="Services" data-bn="সার্ভিস">Services</a>
        <a href="/blog" data-en="Blog" data-bn="ব্লগ">Blog</a>
        <a href="/contact" data-en="Contact" data-bn="যোগাযোগ">Contact</a>
        <a href="/contact" data-en="Hire Me →" data-bn="হায়ার করুন →">Hire Me →</a>
    </div>
</header>

<main>
    @if(session('success'))<div class="container mt-2"><div class="alert alert-success">{{ session('success') }}</div></div>@endif
    @if(session('error'))<div class="container mt-2"><div class="alert alert-error">{{ session('error') }}</div></div>@endif
    @if($errors->any())
        <div class="container mt-2"><div class="alert alert-error"><ul style="margin:0;padding-left:1.2rem">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div></div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a class="logo" href="/" style="color:#FFF6E5"><span class="logo-mark">&lt;/S&gt;</span> Sagor</a>
                <p class="mt-2" style="color:#d8cfba">{{ $s['owner_name'] }} — {{ $s['tagline'] }}. {{ $s['location'] }}.</p>
                <div class="social-row">
                    <a class="social-btn" href="{{ $facebookUrl }}" target="_blank" rel="noopener">Facebook</a>
                    <a class="social-btn" href="{{ $linkedinUrl }}" target="_blank" rel="noopener">LinkedIn</a>
                    <a class="social-btn" href="{{ $githubUrl }}" target="_blank" rel="noopener">GitHub</a>
                    <a class="social-btn" href="{{ $fiverrUrl }}" target="_blank" rel="noopener">Fiverr</a>
                    <a class="social-btn" href="{{ $telegramUrl }}" target="_blank" rel="noopener">Telegram</a>
                </div>
            </div>
            <div>
                <h3 style="color:#FFD02E" data-en="Quick Links" data-bn="দ্রুত লিংক">Quick Links</h3>
                <p><a href="/" data-en="Home" data-bn="হোম">Home</a><br>
                <a href="/work" data-en="Work" data-bn="কাজ">Work</a><br>
                <a href="/#services" data-en="Services" data-bn="সার্ভিস">Services</a><br>
                <a href="/blog" data-en="Blog" data-bn="ব্লগ">Blog</a><br>
                <a href="/contact" data-en="Contact" data-bn="যোগাযোগ">Contact</a></p>
            </div>
            <div>
                <h3 style="color:#FF6B9D" data-en="Services" data-bn="সার্ভিস">Services</h3>
                <p><a href="/#services">Website Development</a><br>
                <a href="/#services">WordPress &amp; WooCommerce</a><br>
                <a href="/#services">Logo &amp; Branding</a><br>
                <a href="/#services">Custom Software</a><br>
                <a href="/#services">SEO</a></p>
            </div>
            <div>
                <h3 style="color:#4D96FF" data-en="Get in Touch" data-bn="যোগাযোগ করুন">Get in Touch</h3>
                <p>📱 <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener">{{ $s['whatsapp'] }}</a><br>
                ✉️ <a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a><br>
                📍 {{ $s['location'] }}<br>
                🌐 portfolio.bismillastore.xyz</p>
                <form action="/search" method="GET" class="flex" style="gap:.5rem">
                    <input class="input" type="search" name="q" placeholder="Search…" aria-label="Search" style="box-shadow:none">
                    <button class="btn btn-yellow btn-sm" type="submit">🔍</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} {{ $s['owner_name'] }}. <span data-en="All rights reserved." data-bn="সর্বস্বত্ব সংরক্ষিত।">All rights reserved.</span></span>
            <span><a href="/audit" data-en="Free Website Audit" data-bn="ফ্রি ওয়েবসাইট অডিট">Free Website Audit</a> · <a href="/portal/login" data-en="Client Portal" data-bn="ক্লায়েন্ট পোর্টাল">Client Portal</a></span>
        </div>
    </div>
</footer>

<a class="wa-float" href="https://wa.me/{{ $waDigits }}?text={{ urlencode('Hello Sagor! I want a website.') }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp" title="WhatsApp">💬</a>
<button type="button" class="back-top" data-back-top aria-label="Back to top">↑</button>

<button type="button" class="chatbot-btn" data-chatbot-btn>🤖 <span data-en="Ask Sagor AI" data-bn="সাগর AI-কে জিজ্ঞেস করুন">Ask Sagor AI</span></button>
<div class="card chatbot-panel" data-chatbot-panel role="dialog" aria-label="Chatbot">
    <div class="chatbot-head"><span>🤖 Sagor Assistant</span><button type="button" class="toggle-btn" data-chatbot-close aria-label="Close chat">✕</button></div>
    <div class="chatbot-log" data-chatbot-log>
        <div class="chat-msg bot" data-en="Hello! Ask me about services, prices or timelines. For a fast reply, WhatsApp +8801704907407." data-bn="হ্যালো! সার্ভিস, দাম বা সময় নিয়ে জিজ্ঞেস করুন। দ্রুত উত্তরের জন্য WhatsApp +8801704907407।">Hello! Ask me about services, prices or timelines. For a fast reply, WhatsApp +8801704907407.</div>
    </div>
    <form class="chatbot-form" data-chatbot-form>
        <input class="input" type="text" data-chatbot-input placeholder="Type your question…" autocomplete="off" aria-label="Chat message">
        <button class="btn btn-pink btn-sm" type="submit" data-en="Send" data-bn="পাঠান">Send</button>
    </form>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script defer src="/js/app.js"></script>
@livewireScripts
@stack('scripts')
</body>
</html>
