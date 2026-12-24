@extends('admin.layout')
@section('title', 'Site Settings')
@section('content')
@php
    $s = array_merge([
        'owner_name'=>'Md Sagor Hossain','tagline'=>'Web Developer & Designer',
        'hero_title'=>'I build websites that grow your business',
        'hero_subtitle'=>'Websites, WordPress & WooCommerce, logo & branding, custom software and SEO.',
        'about_text'=>'','photo'=>'/images/sagor.jpg','whatsapp'=>'+8801704907407',
        'email'=>'sagorking909@gmail.com','location'=>'Bamondanga Bazar, Bangladesh',
        'facebook'=>'https://facebook.com/sagorfreelancerbd',
        'linkedin'=>'https://www.linkedin.com/in/md-sagor-hossain-wordpress',
        'github'=>'https://github.com/Sagor-web-devoloper',
        'fiverr'=>'https://www.fiverr.com/sagor_writer','telegram'=>'https://t.me/sagorking1',
        'offer_banner_enabled'=>false,'offer_banner_text'=>'','analytics_id'=>'',
        'right_click_protection'=>false,'years_experience'=>5,'projects_done'=>50,'happy_clients'=>40,
    ], array_filter($settings ?? [], fn($v)=>$v!==null));
    $textFields = [
        'owner_name'=>'Owner Name','tagline'=>'Tagline','hero_title'=>'Hero Title',
        'whatsapp'=>'WhatsApp Number','email'=>'Email','location'=>'Location',
        'facebook'=>'Facebook URL','linkedin'=>'LinkedIn URL','github'=>'GitHub URL',
        'fiverr'=>'Fiverr URL','telegram'=>'Telegram URL','analytics_id'=>'Google Analytics ID (G-XXXX)',
        'offer_banner_text'=>'Offer Banner Text',
    ];
@endphp
<span class="eyebrow">Admin</span>
<h1>Site Settings ⚙️</h1>
<p class="lead">Control the whole website from here — name, hero text, photo, socials, offer banner and more.</p>

<div class="card" style="max-width:860px">
    <form action="/admin/settings" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @foreach($textFields as $key => $label)
            <div class="field"><label for="set-{{ $key }}">{{ $label }}</label>
                <input class="input" id="set-{{ $key }}" name="{{ $key }}" value="{{ old($key, $s[$key]) }}"></div>
        @endforeach
        <div class="field"><label for="set-hero_subtitle">Hero Subtitle</label>
            <textarea class="input" id="set-hero_subtitle" name="hero_subtitle" rows="3">{{ old('hero_subtitle', $s['hero_subtitle']) }}</textarea></div>
        <div class="field"><label for="set-about_text">About Text</label>
            <textarea class="input" id="set-about_text" name="about_text" rows="6">{{ old('about_text', $s['about_text']) }}</textarea></div>
        <div class="grid grid-3">
            <div class="field"><label for="set-years_experience">Years Experience</label>
                <input class="input" id="set-years_experience" type="number" min="0" name="years_experience" value="{{ old('years_experience', $s['years_experience']) }}"></div>
            <div class="field"><label for="set-projects_done">Projects Done</label>
                <input class="input" id="set-projects_done" type="number" min="0" name="projects_done" value="{{ old('projects_done', $s['projects_done']) }}"></div>
            <div class="field"><label for="set-happy_clients">Happy Clients</label>
                <input class="input" id="set-happy_clients" type="number" min="0" name="happy_clients" value="{{ old('happy_clients', $s['happy_clients']) }}"></div>
        </div>
        <div class="field">
            <label for="set-photo">Profile Photo</label>
            @if(!empty($s['photo']))<p><img src="{{ str_starts_with((string)$s['photo'],'http')||str_starts_with((string)$s['photo'],'/') ? $s['photo'] : '/storage/'.ltrim((string)$s['photo'],'/') }}" alt="Current photo" style="width:110px;border:3px solid var(--border);border-radius:1rem"></p>@endif
            <input class="input" id="set-photo" type="file" name="photo" accept="image/*">
            <p class="small muted">Leave empty to keep the current photo.</p>
        </div>
        <div class="field flex items-center" style="gap:.5rem">
            <input type="hidden" name="offer_banner_enabled" value="0">
            <input type="checkbox" id="set-offer" name="offer_banner_enabled" value="1" @checked(old('offer_banner_enabled', $s['offer_banner_enabled'])) style="width:22px;height:22px">
            <label for="set-offer" style="margin:0">🎉 Show offer banner</label>
        </div>
        <div class="field flex items-center" style="gap:.5rem">
            <input type="hidden" name="right_click_protection" value="0">
            <input type="checkbox" id="set-rc" name="right_click_protection" value="1" @checked(old('right_click_protection', $s['right_click_protection'])) style="width:22px;height:22px">
            <label for="set-rc" style="margin:0">🔒 Right-click protection (deterrent only — cannot fully stop copying)</label>
        </div>
        <button class="btn btn-yellow" type="submit">💾 Save Settings</button>
    </form>
</div>
@endsection
