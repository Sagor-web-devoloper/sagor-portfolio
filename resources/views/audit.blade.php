@extends('layouts.app')
@section('title', 'Free Website Audit — Md Sagor Hossain')
@section('meta_description', 'Free instant website audit estimate: check SEO basics, speed signals, mobile-friendliness and security headers. By Md Sagor Hossain.')
@section('content')
@php $result = session('audit_result'); @endphp
<section class="page-hero container">
    <p class="breadcrumb"><a href="/">Home</a> / <span data-en="Free Audit" data-bn="ফ্রি অডিট">Free Audit</span></p>
    <span class="eyebrow" data-en="Free Tool" data-bn="ফ্রি টুল">Free Tool</span>
    <h1><span data-en="Free Website" data-bn="ফ্রি ওয়েবসাইট">Free Website</span> <span class="highlight-blue" data-en="Audit" data-bn="অডিট">Audit</span> 🔍</h1>
    <p class="lead" data-en="Enter your website URL and get an instant checklist score. This is an automated estimate — for a full manual SEO audit, message me on WhatsApp." data-bn="ওয়েবসাইটের URL দিন, সাথে সাথে চেকলিস্ট স্কোর পান। এটি অটোমেটেড আনুমানিক ফল — পূর্ণ ম্যানুয়াল SEO অডিটের জন্য WhatsApp করুন।">Enter your website URL and get an instant checklist score. This is an automated estimate — for a full manual SEO audit, message me on WhatsApp.</p>
</section>

<section class="section-sm container">
    <div class="card" style="max-width:760px;background:var(--yellow);color:#111">
        <form action="/audit" method="POST">
            @csrf
            <input class="hp" type="text" name="website_url_hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            <div class="field"><label for="audit-url" data-en="Website URL *" data-bn="ওয়েবসাইট URL *">Website URL *</label>
                <input class="input" id="audit-url" type="url" name="url" required placeholder="https://yourwebsite.com" value="{{ old('url') }}"></div>
            <div class="field"><label for="audit-email" data-en="Your Email (to send the report)" data-bn="আপনার ইমেইল (রিপোর্ট পাঠাতে)">Your Email (to send the report)</label>
                <input class="input" id="audit-email" type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}"></div>
            <button class="btn btn-dark" type="submit" data-en="Run Free Audit →" data-bn="ফ্রি অডিট চালান →">Run Free Audit →</button>
        </form>
        <p class="small mt-2">⚠️ <span data-en="Estimate only: automated checks can miss things. No ranking guarantees — honest advice only." data-bn="শুধু আনুমানিক: অটোমেটেড চেকে কিছু বাদ যেতে পারে। র‍্যাংকিং গ্যারান্টি নেই — সৎ পরামর্শই পাবেন।">Estimate only: automated checks can miss things. No ranking guarantees — honest advice only.</span></p>
    </div>

    @if($result)
        @php
            $score = is_array($result) ? ($result['score'] ?? null) : ($result->score ?? null);
            $checks = is_array($result) ? ($result['checks'] ?? $result['items'] ?? []) : ($result->checks ?? []);
            $auditedUrl = is_array($result) ? ($result['url'] ?? '') : ($result->url ?? '');
        @endphp
        <div class="card mt-3" style="max-width:860px">
            <h2 data-en="📊 Audit Result (Estimate)" data-bn="📊 অডিট ফলাফল (আনুমানিক)">📊 Audit Result (Estimate)</h2>
            @if($auditedUrl)<p class="muted">{{ $auditedUrl }}</p>@endif
            @if($score !== null)
                <p><span class="audit-score">{{ $score }}</span><span class="lead"> / 100</span></p>
                <div class="progress mb-2"><div class="progress-bar" style="width:{{ max(0,min(100,(int)$score)) }}%"></div></div>
            @endif
            @if(collect($checks)->isNotEmpty())
                <div class="table-wrap"><table class="table">
                    <thead><tr><th data-en="Check" data-bn="চেক">Check</th><th data-en="Status" data-bn="অবস্থা">Status</th><th data-en="Details" data-bn="বিবরণ">Details</th></tr></thead>
                    <tbody>
                    @foreach(collect($checks) as $check)
                        @php
                            $label = is_array($check) ? ($check['label'] ?? $check['name'] ?? $check['title'] ?? 'Check') : ($check->label ?? $check->name ?? 'Check');
                            $passed = is_array($check) ? ($check['passed'] ?? $check['ok'] ?? $check['status'] ?? false) : ($check->passed ?? $check->ok ?? false);
                            if (is_string($passed)) $passed = in_array(strtolower($passed), ['pass','passed','ok','yes','true','1']);
                            $detail = is_array($check) ? ($check['message'] ?? $check['detail'] ?? $check['details'] ?? '') : ($check->message ?? '');
                        @endphp
                        <tr><td><strong>{{ $label }}</strong></td>
                            <td class="{{ $passed ? 'check-ok' : 'check-bad' }}">{{ $passed ? '✓ Pass' : '✗ Fix needed' }}</td>
                            <td>{{ $detail }}</td></tr>
                    @endforeach
                    </tbody>
                </table></div>
            @endif
            <div class="hero-cta">
                <a class="btn btn-green" href="https://wa.me/8801704907407?text={{ urlencode('Hello Sagor! I ran the free audit. Please help me fix my website.') }}" target="_blank" rel="noopener" data-en="💬 Fix My Website" data-bn="💬 আমার ওয়েবসাইট ঠিক করুন">💬 Fix My Website</a>
                <a class="btn btn-yellow" href="/contact" data-en="Get Full Manual Audit →" data-bn="পূর্ণ ম্যানুয়াল অডিট নিন →">Get Full Manual Audit →</a>
            </div>
        </div>
    @endif

    <div class="grid grid-3 mt-3">
        @foreach([
            ['🔎 SEO Basics','Title, meta description, headings, alt text and sitemap checks.','bg-yellow'],
            ['📱 Mobile & Speed','Viewport, page weight and loading signals for mobile visitors.','bg-pink'],
            ['🔒 Security','HTTPS and basic security header checks.','bg-blue'],
        ] as $box)
            <article class="card card-hover"><div class="service-icon {{ $box[2] }}">{{ mb_substr($box[0],0,1) }}</div><h3>{{ $box[0] }}</h3><p class="muted">{{ $box[1] }}</p></article>
        @endforeach
    </div>
</section>
@endsection
