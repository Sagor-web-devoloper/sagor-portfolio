@extends('layouts.app')
@section('title', 'Md Sagor Hossain — Web Developer & Designer | Websites, WordPress, Logo, SEO')
@section('meta_description', 'Md Sagor Hossain, Web Developer & Designer with 5+ years experience. Business websites, WordPress & WooCommerce, logo & branding, custom software and SEO. WhatsApp +8801704907407.')
@section('content')
@php
    $s = array_merge([
        'owner_name'=>'Md Sagor Hossain','tagline'=>'Web Developer & Designer',
        'hero_title'=>'I build websites that grow your business',
        'hero_subtitle'=>'Websites, WordPress & WooCommerce, logo & branding, custom software and SEO — fast, mobile-friendly and made to bring customers.',
        'about_text'=>'I am Md Sagor Hossain, a Web Developer & Designer with 5+ years of experience, based at Bamondanga Bazar. I help businesses, institutes and online shops look professional and sell more with clean design and solid code. My work covers business websites, WordPress/WooCommerce stores, logo & brand identity, custom software (institute management, LMS, POS), UI/UX and full SEO — technical, on-page, off-page, local and e-commerce, with white-hat backlink building.',
        'photo'=>'/images/sagor.jpg','whatsapp'=>'+8801704907407','email'=>'sagorking909@gmail.com','location'=>'Bamondanga Bazar, Bangladesh',
        'facebook'=>'https://facebook.com/sagorfreelancerbd','linkedin'=>'https://www.linkedin.com/in/md-sagor-hossain-wordpress',
        'github'=>'https://github.com/Sagor-web-devoloper','fiverr'=>'https://www.fiverr.com/sagor_writer','telegram'=>'https://t.me/sagorking1',
        'years_experience'=>5,'projects_done'=>50,'happy_clients'=>40,
    ], array_filter($settings ?? [], fn($v)=>$v!==null && $v!==''));
    $wa = preg_replace('/\D+/','',(string)$s['whatsapp']);
    $photo = str_starts_with((string)$s['photo'],'http')||str_starts_with((string)$s['photo'],'/') ? $s['photo'] : '/storage/'.ltrim((string)$s['photo'],'/');
    $v = fn($o,$k,$d=null)=> is_array($o) ? ($o[$k] ?? $d) : ($o->$k ?? $d);
    $img = function($o,$fallback){ $p = is_array($o)?($o['image']??$o['cover_image']??$o['thumbnail']??null):($o->image??$o->cover_image??$o->thumbnail??null);
        if(!$p) return $fallback; return str_starts_with((string)$p,'http')||str_starts_with((string)$p,'/') ? $p : '/storage/'.ltrim((string)$p,'/'); };
    $servicesList = collect($services ?? []);
    if ($servicesList->isEmpty()) $servicesList = collect([
        ['title'=>'Website Development','icon'=>'💻','color'=>'bg-yellow','description'=>'Fast, mobile-friendly business & landing websites that turn visitors into customers.','price_bdt'=>15000,'price_usd'=>300],
        ['title'=>'WordPress & WooCommerce','icon'=>'🛒','color'=>'bg-pink','description'=>'WordPress sites and WooCommerce online shops with payment, delivery and easy admin.','price_bdt'=>25000,'price_usd'=>500],
        ['title'=>'Logo & Branding','icon'=>'🎨','color'=>'bg-blue','description'=>'Memorable logo and full brand identity — colors, fonts and social kit.','price_bdt'=>3000,'price_usd'=>50],
        ['title'=>'Custom Software','icon'=>'⚙️','color'=>'bg-green','description'=>'Institute management, LMS, POS and custom web apps built around your workflow.','price_bdt'=>50000,'price_usd'=>1000],
        ['title'=>'UI/UX Design','icon'=>'✏️','color'=>'bg-purple','description'=>'Clean, user-friendly interfaces for websites, dashboards and apps.','price_bdt'=>8000,'price_usd'=>150],
        ['title'=>'SEO Services','icon'=>'🚀','color'=>'bg-orange','description'=>'Technical, on-page, off-page & local SEO with white-hat backlinks. No ranking guarantees — honest work.','price_bdt'=>1500,'price_usd'=>30],
    ]);
    $projectsList = collect($featuredProjects ?? []);
    if ($projectsList->isEmpty()) $projectsList = collect([
        ['title'=>'NIIMS — Institute Management System','slug'=>'niims-institute-management','category'=>'Custom Software','description'=>'Laravel system for an IT institute: students, courses, fees, results and roles.','image'=>'/images/projects/niims-dashboard.svg','is_concept'=>false],
        ['title'=>'E-commerce Store Concept','slug'=>'ecommerce-store-concept','category'=>'WooCommerce','description'=>'Concept online shop design with product grid, cart and checkout flow.','image'=>'/images/projects/ecommerce-concept.svg','is_concept'=>true],
        ['title'=>'Logo & Brand Identity Concept','slug'=>'logo-brand-concept','category'=>'Logo & Branding','description'=>'Concept logo suite with color palette and brand guidelines.','image'=>'/images/projects/logo-brand-concept.svg','is_concept'=>true],
        ['title'=>'WordPress Business Site Concept','slug'=>'wordpress-business-concept','category'=>'WordPress','description'=>'Concept WordPress business website — hero, services, blog and contact.','image'=>'/images/projects/wordpress-concept.svg','is_concept'=>true],
        ['title'=>'SEO Growth Concept','slug'=>'seo-growth-concept','category'=>'SEO','description'=>'Concept SEO dashboard: keywords, traffic growth and audit checklist.','image'=>'/images/projects/seo-concept.svg','is_concept'=>true],
        ['title'=>'LMS Learning Platform Concept','slug'=>'lms-platform-concept','category'=>'Custom Software','description'=>'Concept learning platform with courses, lessons and student progress.','image'=>'/images/projects/lms-concept.svg','is_concept'=>true],
    ]);
    $pricingList = collect($pricing ?? []);
    if ($pricingList->isEmpty()) $pricingList = collect([
        ['name'=>'Starter','description'=>'Landing page / small site','price_bdt'=>8000,'price_usd'=>150,'features'=>['1–5 pages','Mobile-friendly design','Contact form + WhatsApp button','Basic SEO setup','7 days support']],
        ['name'=>'Business','description'=>'WordPress business website','price_bdt'=>15000,'price_usd'=>300,'popular'=>true,'features'=>['Up to 10 pages','WordPress admin panel','Blog + gallery','On-page SEO','Google Map & social links','30 days support']],
        ['name'=>'E-commerce','description'=>'WooCommerce online shop','price_bdt'=>25000,'price_usd'=>500,'features'=>['Product & order management','Payment gateway setup','Delivery / shipping setup','Coupons & offers','Training video','60 days support']],
    ]);
    $faqList = collect($faqs ?? []);
    if ($faqList->isEmpty()) $faqList = collect([
        ['question'=>'How long does a website take?','answer'=>'A landing page usually takes 3–5 days, a business website 7–14 days, and an e-commerce store 2–3 weeks, depending on content and features.'],
        ['question'=>'How does payment work?','answer'=>'50% advance to start, 50% after delivery. Prices are starting prices and negotiable depending on scope — message me on WhatsApp for an exact quote.'],
        ['question'=>'Can you redesign my old website?','answer'=>'Yes. I can redesign and speed up your existing site, keep your content and improve SEO without losing your Google ranking structure.'],
        ['question'=>'Do you provide support after delivery?','answer'=>'Yes — free support period is included in every package, and monthly maintenance starts at ৳3,000/month.'],
        ['question'=>'Can you help my site rank on Google?','answer'=>'I do full white-hat SEO: technical, on-page, off-page, local and e-commerce SEO with keyword research and backlink building. I never guarantee #1 ranking — nobody honestly can — but I do the work that gives you the best chance.'],
    ]);
    $testimonialsList = collect($testimonials ?? []);
    $postsList = collect($latestPosts ?? []);
    if ($postsList->isEmpty()) $postsList = collect([
        ['title'=>'SEO Guide: Rank Your Website on Google','slug'=>'seo-guide-rank-website-google','excerpt'=>'Simple, practical SEO steps any business owner can follow.','image'=>'/images/blog/seo-guide.svg','category'=>'SEO'],
        ['title'=>'WordPress Tips Every Shop Owner Should Know','slug'=>'wordpress-tips-shop-owners','excerpt'=>'Speed, security and sales tips for WooCommerce stores.','image'=>'/images/blog/wordpress-tips.svg','category'=>'WordPress'],
        ['title'=>'How a Good Logo Builds Trust','slug'=>'good-logo-builds-trust','excerpt'=>'Why your logo is the first handshake with your customer.','image'=>'/images/blog/logo-design.svg','category'=>'Branding'],
    ]);
    $cats = $projectsList->map(fn($p)=>$v($p,'category','Work'))->unique()->values();
    $colors = ['bg-yellow','bg-pink','bg-blue','bg-green','bg-purple','bg-orange'];
@endphp

{{-- HERO --}}
<section class="hero container">
    <div class="hero-grid">
        <div>
            <span class="availability"><span class="dot"></span> <span data-en="Available for new projects" data-bn="নতুন প্রজেক্টের জন্য উপলব্ধ">Available for new projects</span></span>
            <p class="lead" style="font-weight:800" data-en="👋 Hello, I am" data-bn="👋 হ্যালো, আমি">👋 Hello, I am</p>
            <h1>{{ $s['owner_name'] }}<br>
                <span class="rotating-role" data-rotating-roles="Web Developer|Web Designer|WordPress Expert|SEO Specialist">Web Developer</span>
            </h1>
            <p class="lead">{{ $s['hero_title'] }}. {{ $s['hero_subtitle'] }}</p>
            <div class="hero-cta">
                <a class="btn btn-yellow" href="/contact" data-en="Start a Project →" data-bn="প্রজেক্ট শুরু করুন →">Start a Project →</a>
                <a class="btn btn-pink" href="/work" data-en="See My Work" data-bn="আমার কাজ দেখুন">See My Work</a>
                <a class="btn" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">💬 WhatsApp</a>
            </div>
            <div class="chips">
                <span class="pill badge-yellow">⭐ {{ $s['years_experience'] }}+ <span data-en="years experience" data-bn="বছরের অভিজ্ঞতা">years experience</span></span>
                <span class="pill badge-blue">📍 {{ $s['location'] }}</span>
                <span class="pill badge-green" data-en="🌍 Working worldwide" data-bn="🌍 সারাবিশ্বে কাজ করি">🌍 Working worldwide</span>
            </div>
        </div>
        <div class="hero-photo-wrap reveal">
            <span class="sticker sticker-1">5+ Years ⭐</span>
            <span class="sticker sticker-2">WordPress Pro 🛒</span>
            <span class="sticker sticker-3">SEO Expert 🚀</span>
            <div class="hero-photo-frame">
                <img src="{{ $photo }}" alt="{{ $s['owner_name'] }} — {{ $s['tagline'] }}" width="420" height="525">
            </div>
        </div>
    </div>
    <div class="stats">
        <div class="card stat reveal"><div class="stat-num" data-counter="{{ (int)$s['years_experience'] }}" data-suffix="+">0</div><div data-en="Years Experience" data-bn="বছরের অভিজ্ঞতা">Years Experience</div></div>
        <div class="card stat reveal"><div class="stat-num" data-counter="{{ (int)$s['projects_done'] }}" data-suffix="+">0</div><div data-en="Projects Done" data-bn="প্রজেক্ট সম্পন্ন">Projects Done</div></div>
        <div class="card stat reveal"><div class="stat-num" data-counter="{{ (int)$s['happy_clients'] }}" data-suffix="+">0</div><div data-en="Happy Clients" data-bn="সন্তুষ্ট ক্লায়েন্ট">Happy Clients</div></div>
        <div class="card stat reveal"><div class="stat-num" data-counter="24" data-suffix="/7">0</div><div data-en="Support" data-bn="সাপোর্ট">Support</div></div>
    </div>
</section>

<div class="marquee" aria-hidden="true"><div class="marquee-track">
    @for($i=0;$i<2;$i++)<span>WEBSITES ✦ WORDPRESS ✦ WOOCOMMERCE ✦ LOGO DESIGN ✦ BRANDING ✦ SEO ✦ CUSTOM SOFTWARE ✦ UI/UX ✦ LMS ✦ POS ✦</span>@endfor
</div></div>

{{-- SERVICES --}}
<section class="section container" id="services">
    <div class="section-head reveal">
        <span class="eyebrow" data-en="Services" data-bn="সার্ভিস">Services</span>
        <h2><span data-en="What I can" data-bn="আমি যা">What I can</span> <span class="highlight" data-en="do for you" data-bn="করতে পারি">do for you</span></h2>
        <p class="lead" data-en="Everything your business needs online — design, development and growth, from one person." data-bn="আপনার ব্যবসার অনলাইনের সবকিছু — ডিজাইন, ডেভেলপমেন্ট ও গ্রোথ, এক জায়গা থেকে।">Everything your business needs online — design, development and growth, from one person.</p>
    </div>
    <div class="grid grid-3">
        @foreach($servicesList as $i => $service)
            <article class="card card-hover reveal">
                <div class="service-icon {{ $v($service,'color',$colors[$i % 6]) }}">{{ $v($service,'icon','💻') }}</div>
                <h3>{{ $v($service,'title',$v($service,'name','Service')) }}</h3>
                <p class="muted">{{ $v($service,'description','') }}</p>
                @if($v($service,'price_bdt') || $v($service,'starting_price'))
                    <p><span class="badge badge-yellow" data-bdt="Starting ৳{{ number_format((float)($v($service,'price_bdt') ?? $v($service,'starting_price'))) }}" data-usd="Starting ${{ number_format((float)($v($service,'price_usd') ?? 0)) }}">Starting ৳{{ number_format((float)($v($service,'price_bdt') ?? $v($service,'starting_price'))) }}</span></p>
                @endif
                <a class="btn btn-sm" href="/contact" data-en="Order Now →" data-bn="অর্ডার করুন →">Order Now →</a>
            </article>
        @endforeach
    </div>
    <div class="chips mt-3">
        @foreach(['Landing Page','Business Website','E-commerce','Logo Design','Brand Identity','SEO Blog Writing','Website Maintenance','Speed Optimization','Institute Software','LMS','POS System','Social Media Kit'] as $chip)
            <span class="pill">{{ $chip }}</span>
        @endforeach
    </div>
</section>

{{-- SELECTED WORK --}}
<section class="section container" id="work">
    <div class="section-head reveal">
        <span class="eyebrow" data-en="Selected Work" data-bn="নির্বাচিত কাজ">Selected Work</span>
        <h2><span data-en="Recent" data-bn="সাম্প্রতিক">Recent</span> <span class="highlight-pink" data-en="projects" data-bn="প্রজেক্ট">projects</span></h2>
        <p class="lead" data-en="Real systems and clearly-labelled concept designs." data-bn="আসল সিস্টেম ও স্পষ্টভাবে চিহ্নিত কনসেপ্ট ডিজাইন।">Real systems and clearly-labelled concept designs.</p>
    </div>
    <div class="filter-pills" data-filter-group data-filter-target="[data-home-project]">
        <button type="button" class="pill filter-pill active" data-filter="all" data-en="All" data-bn="সব">All</button>
        @foreach($cats as $cat)<button type="button" class="pill filter-pill" data-filter="{{ $cat }}">{{ $cat }}</button>@endforeach
    </div>
    <div class="grid grid-3">
        @foreach($projectsList as $project)
            <article class="card card-hover project-card reveal" data-home-project data-category="{{ $v($project,'category','Work') }}">
                <img class="thumb" src="{{ $img($project,'/images/projects/wordpress-concept.svg') }}" alt="{{ $v($project,'title','Project') }}" loading="lazy">
                <div class="body">
                    <div class="chips">
                        <span class="badge badge-blue">{{ $v($project,'category','Work') }}</span>
                        @if($v($project,'is_concept'))<span class="badge concept-label">Concept Design</span>@endif
                    </div>
                    <h3><a class="title" href="/work/{{ $v($project,'slug','') }}">{{ $v($project,'title','Project') }}</a></h3>
                    <p class="muted">{{ $v($project,'description',$v($project,'excerpt','')) }}</p>
                    <a class="btn btn-sm btn-yellow" href="/work/{{ $v($project,'slug','') }}" style="align-self:flex-start" data-en="View Case Study →" data-bn="কেস স্টাডি দেখুন →">View Case Study →</a>
                </div>
            </article>
        @endforeach
    </div>
    <p class="text-center mt-3"><a class="btn btn-blue" href="/work" data-en="View All Work →" data-bn="সব কাজ দেখুন →">View All Work →</a></p>
</section>

{{-- BEFORE / AFTER --}}
<section class="section container">
    <div class="section-head reveal">
        <span class="eyebrow" data-en="Redesign" data-bn="রিডিজাইন">Redesign</span>
        <h2><span data-en="Before →" data-bn="আগে →">Before →</span> <span class="highlight-blue" data-en="After" data-bn="পরে">After</span></h2>
        <p class="lead" data-en="Drag the handle. Old, dull website on the left — fresh, bold redesign on the right. (Concept illustration)" data-bn="হ্যান্ডলটি টানুন। বামে পুরনো ওয়েবসাইট — ডানে নতুন ডিজাইন। (কনসেপ্ট ছবি)">Drag the handle. Old, dull website on the left — fresh, bold redesign on the right. (Concept illustration)</p>
    </div>
    <div class="ba-wrap reveal" data-ba>
        <img src="/images/before-after/before.svg" alt="Before redesign — old website concept">
        <img class="ba-after" src="/images/before-after/after.svg" alt="After redesign — new website concept">
        <span class="ba-tag before">BEFORE</span><span class="ba-tag after">AFTER</span>
        <div class="ba-handle"></div>
        <input class="ba-range" type="range" min="0" max="100" value="50" aria-label="Before after slider">
    </div>
</section>

{{-- ABOUT + SKILLS --}}
<section class="section container" id="about">
    <div class="grid grid-2" style="align-items:center">
        <div class="reveal">
            <span class="eyebrow" data-en="About Me" data-bn="আমার সম্পর্কে">About Me</span>
            <h2>{{ $s['owner_name'] }}</h2>
            <p class="lead">{{ $s['tagline'] }} · {{ $s['location'] }}</p>
            <p>{{ $s['about_text'] }}</p>
            <div class="hero-cta">
                <a class="btn btn-green" href="/cv" data-en="⬇ Download CV" data-bn="⬇ সিভি ডাউনলোড">⬇ Download CV</a>
                <a class="btn" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" data-en="Chat on WhatsApp" data-bn="WhatsApp-এ কথা বলুন">Chat on WhatsApp</a>
            </div>
        </div>
        <div class="card reveal" style="background:var(--yellow);color:#111;transform:rotate(1deg)">
            <h3 data-en="🛠 My Skills" data-bn="🛠 আমার স্কিল">🛠 My Skills</h3>
            <div class="chips">
                @foreach(['HTML','CSS','JavaScript','PHP','Laravel','WordPress','WooCommerce','MySQL','Tailwind CSS','Alpine.js','Livewire','UI/UX','Logo Design','Illustrator','Photoshop','SEO','Backlink Building','Speed Optimization'] as $skill)
                    <span class="pill skill-chip">{{ $skill }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- PROCESS --}}
<section class="section container">
    <div class="section-head reveal">
        <span class="eyebrow" data-en="Process" data-bn="প্রসেস">Process</span>
        <h2 data-en="How we will work together" data-bn="আমরা যেভাবে কাজ করব">How we will work together</h2>
    </div>
    <div class="grid process-grid">
        @foreach([
            ['1','bg-yellow','💬 Discuss','We talk about your business, goals and budget on WhatsApp or a call.'],
            ['2','bg-pink','🎨 Design','I show you a demo design first. You choose and request changes.'],
            ['3','bg-blue','💻 Build','I build the full website with your content, photos and features.'],
            ['4','bg-green','🚀 Launch','Testing, SEO setup and go-live on your domain.'],
            ['5','bg-purple','🤝 Support','Training + free support period, then affordable maintenance.'],
        ] as $step)
            <article class="card card-hover reveal">
                <div class="step-num {{ $step[1] }}">{{ $step[0] }}</div>
                <h3>{{ $step[2] }}</h3><p class="muted">{{ $step[3] }}</p>
            </article>
        @endforeach
    </div>
</section>

{{-- TIMELINE --}}
<section class="section container">
    <div class="section-head reveal">
        <span class="eyebrow" data-en="Journey" data-bn="যাত্রা">Journey</span>
        <h2 data-en="My journey so far" data-bn="আমার যাত্রা">My journey so far</h2>
    </div>
    <div class="timeline">
        @foreach([
            ['Started learning design & web','Began with logo design and basic websites, learning HTML, CSS and design tools.'],
            ['WordPress & WooCommerce specialist','Built business websites and online shops for local and international clients.'],
            ['Custom software with Laravel','Developed institute management (NIIMS), LMS and POS-style systems.'],
            ['Full SEO services','Added technical, on-page, off-page and local SEO with white-hat backlink building.'],
            ['Today — 5+ years','Helping businesses grow online with design, development and SEO from Bamondanga Bazar to the world.'],
        ] as $item)
            <div class="timeline-item reveal"><h3>{{ $item[0] }}</h3><p class="muted">{{ $item[1] }}</p></div>
        @endforeach
    </div>
</section>

{{-- TESTIMONIALS --}}
<section class="section container">
    <div class="section-head reveal">
        <span class="eyebrow" data-en="Testimonials" data-bn="ক্লায়েন্ট মতামত">Testimonials</span>
        <h2 data-en="What clients say" data-bn="ক্লায়েন্টরা যা বলেন">What clients say</h2>
    </div>
    @if($testimonialsList->isEmpty())
        <div class="card text-center reveal">
            <p style="font-size:2rem;margin:0">⭐⭐⭐⭐⭐</p>
            <p class="lead" data-en="Client reviews will appear here soon. Worked with Sagor? Your review could be the first!" data-bn="ক্লায়েন্ট রিভিউ শীঘ্রই এখানে আসবে। সাগরের সাথে কাজ করেছেন? আপনার রিভিউই হতে পারে প্রথম!">Client reviews will appear here soon. Worked with Sagor? Your review could be the first!</p>
            <a class="btn btn-yellow" href="/contact" data-en="Become a Happy Client →" data-bn="সন্তুষ্ট ক্লায়েন্ট হোন →">Become a Happy Client →</a>
        </div>
    @else
        <div data-slider>
            <div class="testimonial-viewport"><div class="testimonial-track" data-slider-track>
                @foreach($testimonialsList as $i => $t)
                    @php $name = $v($t,'name',$v($t,'client_name','Client')); $initials = collect(explode(' ',trim($name)))->map(fn($w)=>mb_substr($w,0,1))->take(2)->implode(''); @endphp
                    <div class="testimonial-slide" data-slider-slide>
                        <article class="card text-center">
                            <div class="stars">{{ str_repeat('★', (int)($v($t,'rating',5))) }}{{ str_repeat('☆', 5-(int)($v($t,'rating',5))) }}</div>
                            <p class="lead">“{{ $v($t,'quote',$v($t,'text',$v($t,'content',''))) }}”</p>
                            <div class="flex items-center" style="justify-content:center">
                                <span class="avatar-initials {{ $colors[$i % 6] }}">{{ strtoupper($initials) }}</span>
                                <span style="text-align:left"><strong>{{ $name }}</strong><br><span class="muted small">{{ $v($t,'role','') }} {{ $v($t,'company','') }}</span></span>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div></div>
            <div class="slider-btns">
                <button type="button" class="btn btn-sm" data-slider-prev aria-label="Previous">←</button>
                <button type="button" class="btn btn-sm btn-pink" data-slider-next aria-label="Next">→</button>
            </div>
        </div>
    @endif
    <div class="logo-wall mt-3">
        @foreach(['Your Brand Here','Client Logo','Partner Logo','Shop Logo'] as $logo)
            <div class="card logo-placeholder reveal">{{ $logo }}</div>
        @endforeach
    </div>
    <p class="small muted text-center mt-1" data-en="Client logo wall — real client logos will be added with permission." data-bn="ক্লায়েন্ট লোগো ওয়াল — অনুমতি নিয়ে আসল লোগো যোগ করা হবে।">Client logo wall — real client logos will be added with permission.</p>
</section>

{{-- PRICING --}}
<section class="section container" id="pricing">
    <div class="section-head reveal">
        <span class="eyebrow" data-en="Pricing" data-bn="দাম">Pricing</span>
        <h2><span data-en="Simple," data-bn="সহজ,">Simple,</span> <span class="highlight" data-en="honest pricing" data-bn="সৎ দাম">honest pricing</span></h2>
        <p class="lead" data-en="Starting prices — final price depends on features and is negotiable. 50% advance to start, 50% after delivery." data-bn="শুরুর দাম — ফিচার অনুযায়ী চূড়ান্ত দাম আলোচনা সাপেক্ষে। শুরুতে ৫০% অগ্রিম, ডেলিভারির পর ৫০%।">Starting prices — final price depends on features and is negotiable. 50% advance to start, 50% after delivery.</p>
        <button type="button" class="toggle-btn" data-currency-toggle>$ USD</button>
    </div>
    <div class="grid grid-3">
        @foreach($pricingList as $plan)
            @php $features = $v($plan,'features',[]); if(is_string($features)) $features = json_decode($features,true) ?: array_filter(array_map('trim',explode("\n",$features))); @endphp
            <article class="card card-hover price-card reveal {{ $v($plan,'popular') ? 'popular' : '' }}">
                @if($v($plan,'popular'))<span class="sticker popular-tag">Most Popular ⭐</span>@endif
                <h3>{{ $v($plan,'name',$v($plan,'title','Package')) }}</h3>
                <p class="muted">{{ $v($plan,'description','') }}</p>
                <p class="price"><span data-bdt="৳{{ number_format((float)($v($plan,'price_bdt') ?? $v($plan,'price') ?? 0)) }}" data-usd="${{ number_format((float)($v($plan,'price_usd') ?? 0)) }}">৳{{ number_format((float)($v($plan,'price_bdt') ?? $v($plan,'price') ?? 0)) }}</span><span class="small" data-en=" starting" data-bn=" থেকে শুরু"> starting</span></p>
                <ul>@foreach(collect($features) as $f)<li>{{ $f }}</li>@endforeach</ul>
                <a class="btn {{ $v($plan,'popular') ? 'btn-dark' : 'btn-yellow' }}" href="/contact" style="margin-top:auto;justify-content:center" data-en="Choose {{ $v($plan,'name','Package') }} →" data-bn="বেছে নিন →">Choose {{ $v($plan,'name','Package') }} →</a>
            </article>
        @endforeach
    </div>
    <div class="chips mt-3" style="justify-content:center">
        <span class="pill badge-pink">Logo <span data-bdt="৳3,000" data-usd="$50">৳3,000</span></span>
        <span class="pill badge-blue">Brand Identity <span data-bdt="৳8,000" data-usd="$150">৳8,000</span></span>
        <span class="pill badge-green">Custom App <span data-bdt="৳50,000+" data-usd="$1,000+">৳50,000+</span></span>
        <span class="pill badge-yellow">SEO Blog <span data-bdt="৳1,500/article" data-usd="$30/article">৳1,500/article</span></span>
        <span class="pill">Maintenance <span data-bdt="৳3,000/month" data-usd="$60/month">৳3,000/month</span></span>
    </div>
    <p class="text-center muted mt-2" data-en="💬 Price is negotiable — tell me your budget on WhatsApp and I will suggest the best package. 50% advance, 50% after delivery." data-bn="💬 দাম আলোচনা সাপেক্ষে — WhatsApp-এ বাজেট বলুন, সেরা প্যাকেজ সাজেস্ট করব। ৫০% অগ্রিম, ডেলিভারির পর ৫০%।">💬 Price is negotiable — tell me your budget on WhatsApp and I will suggest the best package. 50% advance, 50% after delivery.</p>
</section>

{{-- QUOTE CALCULATOR --}}
<section class="section container" id="quote">
    <div class="section-head reveal">
        <span class="eyebrow" data-en="Instant Quote" data-bn="ইনস্ট্যান্ট কোট">Instant Quote</span>
        <h2 data-en="Calculate your project price" data-bn="প্রজেক্টের দাম হিসাব করুন">Calculate your project price</h2>
        <p class="lead" data-en="Pick your options and get an estimated price instantly. Final quote confirmed on WhatsApp." data-bn="অপশন বেছে নিন, সাথে সাথে আনুমানিক দাম দেখুন। চূড়ান্ত কোট WhatsApp-এ নিশ্চিত হবে।">Pick your options and get an estimated price instantly. Final quote confirmed on WhatsApp.</p>
    </div>
    <div class="card reveal">
        @livewire('quote-calculator')
        <p class="mt-2 no-print"><button type="button" class="btn btn-sm" data-print-quote data-en="🖨 Print Quote" data-bn="🖨 কোট প্রিন্ট করুন">🖨 Print Quote</button></p>
    </div>
</section>

{{-- REFERRAL + GITHUB + SOCIAL --}}
<section class="section container">
    <div class="grid grid-2">
        <article class="card reveal" style="background:var(--pink);color:#111;transform:rotate(-1deg)">
            <h3 data-en="🎁 Refer a Friend, Earn Reward" data-bn="🎁 বন্ধুকে রেফার করুন, রিওয়ার্ড পান">🎁 Refer a Friend, Earn Reward</h3>
            <p data-en="Know someone who needs a website? Refer them — when their project starts, you get a discount on your next project or a cash thank-you." data-bn="কারো ওয়েবসাইট দরকার? রেফার করুন — প্রজেক্ট শুরু হলে আপনার পরের প্রজেক্টে ডিসকাউন্ট বা ক্যাশ ধন্যবাদ পাবেন।">Know someone who needs a website? Refer them — when their project starts, you get a discount on your next project or a cash thank-you.</p>
            <a class="btn btn-dark" href="https://wa.me/{{ $wa }}?text={{ urlencode('Hello Sagor! I want to refer a friend for a website.') }}" target="_blank" rel="noopener" data-en="Refer on WhatsApp →" data-bn="WhatsApp-এ রেফার করুন →">Refer on WhatsApp →</a>
        </article>
        <article class="card reveal" style="background:#111;color:#FFF6E5;transform:rotate(1deg)">
            <h3 style="color:#FFD02E">🐙 GitHub</h3>
            <p data-en="See my code, projects and experiments on GitHub." data-bn="GitHub-এ আমার কোড, প্রজেক্ট ও এক্সপেরিমেন্ট দেখুন।">See my code, projects and experiments on GitHub.</p>
            <p><span class="badge badge-yellow">github.com/Sagor-web-devoloper</span></p>
            <a class="btn btn-yellow" href="https://github.com/Sagor-web-devoloper" target="_blank" rel="noopener" data-en="View GitHub Profile →" data-bn="GitHub প্রোফাইল দেখুন →">View GitHub Profile →</a>
        </article>
    </div>
    <div class="grid grid-4 mt-3">
        @foreach([
            ['Facebook','@sagorfreelancerbd','https://facebook.com/sagorfreelancerbd','bg-blue','👍'],
            ['LinkedIn','md-sagor-hossain-wordpress','https://www.linkedin.com/in/md-sagor-hossain-wordpress','bg-yellow','💼'],
            ['Fiverr','@sagor_writer','https://www.fiverr.com/sagor_writer','bg-green','🟢'],
            ['Telegram','@sagorking1','https://t.me/sagorking1','bg-pink','✈️'],
        ] as $social)
            <a class="card card-hover reveal" href="{{ $social[2] }}" target="_blank" rel="noopener" style="text-decoration:none">
                <div class="service-icon {{ $social[3] }}">{{ $social[4] }}</div>
                <h3>{{ $social[0] }}</h3><p class="muted small">{{ $social[1] }}</p>
                <span class="badge" data-en="Follow →" data-bn="ফলো করুন →">Follow →</span>
            </a>
        @endforeach
    </div>
</section>

{{-- BLOG PREVIEW --}}
<section class="section container">
    <div class="section-head reveal">
        <span class="eyebrow" data-en="Blog" data-bn="ব্লগ">Blog</span>
        <h2 data-en="Latest from the blog" data-bn="ব্লগের সর্বশেষ লেখা">Latest from the blog</h2>
    </div>
    <div class="grid grid-3">
        @foreach($postsList->take(3) as $post)
            <article class="card card-hover blog-card reveal">
                <img class="thumb" src="{{ $img($post,'/images/blog/seo-guide.svg') }}" alt="{{ $v($post,'title','Blog post') }}" loading="lazy">
                <div class="body">
                    <span class="badge badge-green">{{ $v($post,'category','Blog') }}</span>
                    <h3 class="mt-1"><a class="title" href="/blog/{{ $v($post,'slug','') }}" style="text-decoration:none">{{ $v($post,'title','Post') }}</a></h3>
                    <p class="muted">{{ $v($post,'excerpt',$v($post,'description','')) }}</p>
                    <a class="btn btn-sm btn-blue" href="/blog/{{ $v($post,'slug','') }}" data-en="Read More →" data-bn="আরও পড়ুন →">Read More →</a>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- FAQ --}}
<section class="section container" id="faq">
    <div class="section-head reveal">
        <span class="eyebrow">FAQ</span>
        <h2 data-en="Frequently asked questions" data-bn="সাধারণ জিজ্ঞাসা">Frequently asked questions</h2>
    </div>
    <div style="max-width:860px">
        @foreach($faqList as $faq)
            <div class="card faq-item reveal" x-data="{ open: false }" data-faq>
                <button type="button" class="faq-q" @click="open = !open" data-faq-q>
                    <span>{{ $v($faq,'question','Question') }}</span><span x-text="open ? '−' : '+'">+</span>
                </button>
                <div class="faq-a" x-show="open" x-cloak data-faq-a>{{ $v($faq,'answer','') }}</div>
            </div>
        @endforeach
    </div>
</section>

{{-- NEWSLETTER + LEAD MAGNET --}}
<section class="section container">
    <div class="grid grid-2">
        <article class="card reveal" style="background:var(--blue);color:#111">
            <h3 data-en="📬 Join My Newsletter" data-bn="📬 নিউজলেটারে যোগ দিন">📬 Join My Newsletter</h3>
            <p data-en="Website tips, SEO tricks and special offers — once in a while, no spam." data-bn="ওয়েবসাইট টিপস, SEO ট্রিকস ও স্পেশাল অফার — মাঝে মাঝে, স্প্যাম নয়।">Website tips, SEO tricks and special offers — once in a while, no spam.</p>
            <form action="/newsletter" method="POST">
                @csrf
                <input class="hp" type="text" name="website_url_hp" tabindex="-1" autocomplete="off">
                <div class="flex" style="gap:.6rem">
                    <input class="input" type="email" name="email" required placeholder="Your email" aria-label="Email">
                    <button class="btn btn-dark" type="submit" data-en="Subscribe" data-bn="সাবস্ক্রাইব">Subscribe</button>
                </div>
            </form>
        </article>
        <article class="card reveal" style="background:var(--green);color:#111">
            <h3 data-en="🎁 Free: Website Checklist" data-bn="🎁 ফ্রি: ওয়েবসাইট চেকলিস্ট">🎁 Free: Website Checklist</h3>
            <p data-en="Get my free checklist — 25 things every business website must have. Enter email and I will send it." data-bn="আমার ফ্রি চেকলিস্ট নিন — প্রতিটি ব্যবসায়িক ওয়েবসাইটে থাকা উচিত এমন ২৫টি জিনিস। ইমেইল দিন, পাঠিয়ে দেব।">Get my free checklist — 25 things every business website must have. Enter email and I will send it.</p>
            <form action="/lead-magnet" method="POST">
                @csrf
                <input class="hp" type="text" name="website_url_hp" tabindex="-1" autocomplete="off">
                <div class="flex" style="gap:.6rem">
                    <input class="input" type="email" name="email" required placeholder="Your email" aria-label="Email">
                    <button class="btn btn-dark" type="submit" data-en="Send Me Free" data-bn="ফ্রি পাঠান">Send Me Free</button>
                </div>
            </form>
        </article>
    </div>
</section>

{{-- CONTACT CTA --}}
<section class="section container">
    <div class="card text-center reveal" style="background:var(--yellow);color:#111;padding:3rem 1.5rem;transform:rotate(-.5deg)">
        <h2 data-en="Ready to grow your business online? 🚀" data-bn="অনলাইনে ব্যবসা বাড়াতে প্রস্তুত? 🚀">Ready to grow your business online? 🚀</h2>
        <p class="lead" style="color:#333" data-en="Tell me about your project — free consultation, honest price, no pressure." data-bn="প্রজেক্ট সম্পর্কে বলুন — ফ্রি পরামর্শ, সৎ দাম, কোনো চাপ নেই।">Tell me about your project — free consultation, honest price, no pressure.</p>
        <div class="hero-cta" style="justify-content:center">
            <a class="btn btn-dark" href="/contact" data-en="Start a Project →" data-bn="প্রজেক্ট শুরু করুন →">Start a Project →</a>
            <a class="btn btn-pink" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">💬 {{ $s['whatsapp'] }}</a>
            <a class="btn" href="/audit" data-en="Free Website Audit" data-bn="ফ্রি ওয়েবসাইট অডিট">Free Website Audit</a>
        </div>
    </div>
</section>
@endsection
