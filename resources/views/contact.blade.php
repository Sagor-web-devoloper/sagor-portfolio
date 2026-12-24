@extends('layouts.app')
@section('title', 'Contact Md Sagor Hossain — Start Your Project')
@section('meta_description', 'Contact Md Sagor Hossain for websites, WordPress, logo design and SEO. WhatsApp +8801704907407, email sagorking909@gmail.com, Bamondanga Bazar.')
@section('content')
@php
    $s = array_merge(['whatsapp'=>'+8801704907407','email'=>'sagorking909@gmail.com','location'=>'Bamondanga Bazar, Bangladesh'],
        array_filter($settings ?? [], fn($v)=>$v!==null && $v!==''));
    $wa = preg_replace('/\D+/','',(string)$s['whatsapp']);
@endphp
<section class="page-hero container">
    <p class="breadcrumb"><a href="/">Home</a> / <span data-en="Contact" data-bn="যোগাযোগ">Contact</span></p>
    <span class="eyebrow" data-en="Contact" data-bn="যোগাযোগ">Contact</span>
    <h1><span data-en="Let's build something" data-bn="চলুন কিছু">Let's build something</span> <span class="highlight" data-en="great!" data-bn="দারুণ বানাই!">great!</span> 🚀</h1>
    <p class="lead" data-en="Tell me about your project. I usually reply within a few hours." data-bn="প্রজেক্ট সম্পর্কে বলুন। সাধারণত কয়েক ঘণ্টার মধ্যে উত্তর দিই।">Tell me about your project. I usually reply within a few hours.</p>
</section>

<section class="section-sm container">
    <div class="grid grid-4">
        <a class="card card-hover" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" style="text-decoration:none;background:var(--green);color:#111">
            <div class="service-icon bg-yellow">💬</div><h3>WhatsApp</h3><p>{{ $s['whatsapp'] }}</p><span class="badge" data-en="Fastest reply →" data-bn="সবচেয়ে দ্রুত উত্তর →">Fastest reply →</span>
        </a>
        <a class="card card-hover" href="mailto:{{ $s['email'] }}" style="text-decoration:none;background:var(--blue);color:#111">
            <div class="service-icon bg-yellow">✉️</div><h3>Email</h3><p style="word-break:break-all">{{ $s['email'] }}</p><span class="badge" data-en="Send email →" data-bn="ইমেইল পাঠান →">Send email →</span>
        </a>
        <div class="card" style="background:var(--pink);color:#111">
            <div class="service-icon bg-yellow">📍</div><h3 data-en="Location" data-bn="ঠিকানা">Location</h3><p>{{ $s['location'] }}</p><span class="badge" data-en="Working worldwide 🌍" data-bn="সারাবিশ্বে কাজ করি 🌍">Working worldwide 🌍</span>
        </div>
        <a class="card card-hover" href="https://t.me/sagorking1" target="_blank" rel="noopener" style="text-decoration:none;background:var(--yellow);color:#111">
            <div class="service-icon bg-pink">✈️</div><h3>Telegram</h3><p>@sagorking1</p><span class="badge" data-en="Message me →" data-bn="মেসেজ করুন →">Message me →</span>
        </a>
    </div>

    <div class="grid grid-2 mt-3" style="align-items:start">
        <article class="card">
            <h2 data-en="📩 Send a Message" data-bn="📩 মেসেজ পাঠান">📩 Send a Message</h2>
            <form action="/contact" method="POST">
                @csrf
                <input class="hp" type="text" name="website_url_hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div class="field"><label for="name" data-en="Your Name *" data-bn="আপনার নাম *">Your Name *</label>
                    <input class="input" id="name" name="name" required value="{{ old('name') }}" placeholder="e.g. Rahim Uddin"></div>
                <div class="field"><label for="email">Email *</label>
                    <input class="input" id="email" type="email" name="email" required value="{{ old('email') }}" placeholder="you@example.com"></div>
                <div class="field"><label for="phone" data-en="Phone / WhatsApp" data-bn="ফোন / WhatsApp">Phone / WhatsApp</label>
                    <input class="input" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+8801XXXXXXXXX"></div>
                <div class="field"><label for="service" data-en="Service Needed" data-bn="কোন সার্ভিস দরকার">Service Needed</label>
                    <select class="input" id="service" name="service">
                        @foreach(['Website Development','WordPress / WooCommerce','Logo & Branding','Custom Software','UI/UX Design','SEO','Maintenance','Other'] as $opt)
                            <option value="{{ $opt }}" @selected(old('service')===$opt)>{{ $opt }}</option>
                        @endforeach
                    </select></div>
                <div class="field"><label for="budget" data-en="Budget (optional)" data-bn="বাজেট (ঐচ্ছিক)">Budget (optional)</label>
                    <select class="input" id="budget" name="budget">
                        @foreach(['Under ৳10,000','৳10,000 – ৳25,000','৳25,000 – ৳50,000','৳50,000+','Not sure yet'] as $opt)
                            <option value="{{ $opt }}" @selected(old('budget')===$opt)>{{ $opt }}</option>
                        @endforeach
                    </select></div>
                <div class="field"><label for="message" data-en="Project Details *" data-bn="প্রজেক্টের বিবরণ *">Project Details *</label>
                    <textarea class="input" id="message" name="message" rows="5" required placeholder="Tell me about your business and what you need…">{{ old('message') }}</textarea></div>
                <button class="btn btn-yellow w-full" type="submit" style="justify-content:center" data-en="Send Message →" data-bn="মেসেজ পাঠান →">Send Message →</button>
                <p class="small muted mt-1 text-center" data-en="50% advance to start · Price negotiable · Free consultation" data-bn="শুরুতে ৫০% অগ্রিম · দাম আলোচনা সাপেক্ষে · ফ্রি পরামর্শ">50% advance to start · Price negotiable · Free consultation</p>
            </form>
        </article>

        <article class="card" style="background:var(--yellow);color:#111;transform:rotate(.6deg)">
            <h2 data-en="📞 Book a Free Call" data-bn="📞 ফ্রি কল বুক করুন">📞 Book a Free Call</h2>
            <p data-en="Prefer talking? Pick a time — I will call or WhatsApp you for a free 15-minute consultation." data-bn="কথা বলতে চান? সময় বেছে নিন — ফ্রি ১৫ মিনিটের পরামর্শের জন্য কল বা WhatsApp করব।">Prefer talking? Pick a time — I will call or WhatsApp you for a free 15-minute consultation.</p>
            <form action="/book-call" method="POST">
                @csrf
                <input class="hp" type="text" name="website_url_hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div class="field"><label for="call-name" data-en="Your Name *" data-bn="আপনার নাম *">Your Name *</label>
                    <input class="input" id="call-name" name="name" required value="{{ old('name') }}"></div>
                <div class="field"><label for="call-phone" data-en="Phone / WhatsApp *" data-bn="ফোন / WhatsApp *">Phone / WhatsApp *</label>
                    <input class="input" id="call-phone" name="phone" required placeholder="+8801XXXXXXXXX"></div>
                <div class="field"><label for="call-email">Email</label>
                    <input class="input" id="call-email" type="email" name="email"></div>
                <div class="field"><label for="call-date" data-en="Preferred Date *" data-bn="পছন্দের তারিখ *">Preferred Date *</label>
                    <input class="input" id="call-date" type="date" name="date" required min="{{ date('Y-m-d') }}"></div>
                <div class="field"><label for="call-time" data-en="Preferred Time *" data-bn="পছন্দের সময় *">Preferred Time *</label>
                    <select class="input" id="call-time" name="time" required>
                        @foreach(['10:00 AM','12:00 PM','3:00 PM','5:00 PM','7:00 PM','9:00 PM'] as $t)<option value="{{ $t }}">{{ $t }}</option>@endforeach
                    </select></div>
                <div class="field"><label for="call-topic" data-en="What do you want to discuss?" data-bn="কী নিয়ে আলোচনা করতে চান?">What do you want to discuss?</label>
                    <textarea class="input" id="call-topic" name="message" rows="3" placeholder="New website for my shop…"></textarea></div>
                <button class="btn btn-dark w-full" type="submit" style="justify-content:center" data-en="Book My Free Call →" data-bn="ফ্রি কল বুক করুন →">Book My Free Call →</button>
            </form>
        </article>
    </div>
</section>
@endsection
