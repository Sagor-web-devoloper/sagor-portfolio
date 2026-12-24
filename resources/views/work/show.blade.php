@extends('layouts.app')
@php
    $v = fn($o,$k,$d=null)=> is_array($o) ? ($o[$k] ?? $d) : (is_object($o) ? ($o->$k ?? $d) : $d);
    $project = $project ?? null;
    $title = $v($project,'title','Case Study');
    $img = function($p,$fallback='/images/projects/wordpress-concept.svg'){ if(!$p) return $fallback;
        return str_starts_with((string)$p,'http')||str_starts_with((string)$p,'/') ? $p : '/storage/'.ltrim((string)$p,'/'); };
    $cover = $img($v($project,'image') ?? $v($project,'cover_image') ?? $v($project,'thumbnail'));
    $gallery = $v($project,'gallery',[]);
    if (is_string($gallery)) $gallery = json_decode($gallery,true) ?: [];
    $tech = $v($project,'tech_stack') ?? $v($project,'technologies') ?? $v($project,'tools',[]);
    if (is_string($tech)) $tech = json_decode($tech,true) ?: array_filter(array_map('trim',explode(',',$tech)));
    $relatedList = collect($related ?? []);
@endphp
@section('title', $title . ' — Case Study | Md Sagor Hossain')
@section('meta_description', $v($project,'description','Case study by Md Sagor Hossain, Web Developer & Designer.'))
@section('content')
<section class="page-hero container">
    <p class="breadcrumb"><a href="/">Home</a> / <a href="/work">Work</a> / {{ $title }}</p>
    <div class="chips mb-2">
        <span class="badge badge-blue">{{ $v($project,'category','Work') }}</span>
        @if($v($project,'is_concept'))<span class="badge concept-label">Concept Design — not a live client site</span>@endif
        @if($v($project,'client'))<span class="badge badge-yellow">Client: {{ $v($project,'client') }}</span>@endif
        @if($v($project,'year'))<span class="badge">{{ $v($project,'year') }}</span>@endif
    </div>
    <h1>{{ $title }}</h1>
    <p class="lead">{{ $v($project,'description',$v($project,'excerpt','')) }}</p>
    <div class="hero-cta">
        @if($v($project,'live_url') ?? $v($project,'url'))
            <a class="btn btn-green" href="{{ $v($project,'live_url') ?? $v($project,'url') }}" target="_blank" rel="noopener" data-en="🌐 View Live Site" data-bn="🌐 লাইভ সাইট দেখুন">🌐 View Live Site</a>
        @endif
        <a class="btn btn-yellow" href="/contact" data-en="I Want Something Like This →" data-bn="আমি এমন কিছু চাই →">I Want Something Like This →</a>
    </div>
    <img src="{{ $cover }}" alt="{{ $title }}" style="border:3px solid var(--border);border-radius:1.5rem;box-shadow:var(--shadow);width:100%">
</section>

@if(!empty($gallery))
<section class="section-sm container">
    <h2 data-en="Gallery" data-bn="গ্যালারি">Gallery</h2>
    <div class="gallery">
        @foreach(collect($gallery) as $g)
            <img src="{{ $img(is_array($g) ? ($g['image'] ?? $g['url'] ?? null) : $g) }}" alt="{{ $title }} gallery image" loading="lazy">
        @endforeach
    </div>
</section>
@endif

<section class="section container">
    <div class="grid grid-2">
        <article class="card reveal" style="background:var(--pink);color:#111">
            <h3>😖 <span data-en="The Problem" data-bn="সমস্যা">The Problem</span></h3>
            <p>{{ $v($project,'problem','The client needed a professional online presence that builds trust and brings customers — the old setup was slow, hard to update and not mobile-friendly.') }}</p>
        </article>
        <article class="card reveal" style="background:var(--blue);color:#111">
            <h3>🛠 <span data-en="The Process" data-bn="প্রসেস">The Process</span></h3>
            <p>{{ $v($project,'process','Discuss goals → show demo design → build with real content → test on mobile & desktop → SEO setup → launch with training.') }}</p>
        </article>
        <article class="card reveal" style="background:var(--yellow);color:#111">
            <h3>💡 <span data-en="The Solution" data-bn="সমাধান">The Solution</span></h3>
            <p>{{ $v($project,'solution',$v($project,'description','A fast, mobile-friendly website with clear services, WhatsApp contact and an easy admin panel.')) }}</p>
        </article>
        <article class="card reveal" style="background:var(--green);color:#111">
            <h3>🏆 <span data-en="The Result" data-bn="ফলাফল">The Result</span></h3>
            <p>{{ $v($project,'result','A professional online presence the client can update easily, ready for Google and social media promotion.') }}</p>
        </article>
    </div>

    @if(!empty($v($project,'content')) || !empty($v($project,'body')))
        <div class="prose mt-3">{!! $v($project,'content') ?? $v($project,'body') !!}</div>
    @endif

    @if(collect($tech)->isNotEmpty())
        <h2 class="mt-3" data-en="Tech Used" data-bn="ব্যবহৃত টেকনোলজি">Tech Used</h2>
        <div class="chips">@foreach(collect($tech) as $t)<span class="pill skill-chip">{{ is_array($t) ? ($t['name'] ?? '') : $t }}</span>@endforeach</div>
    @endif
</section>

@if($relatedList->isNotEmpty())
<section class="section-sm container">
    <h2 data-en="Related Projects" data-bn="সম্পর্কিত প্রজেক্ট">Related Projects</h2>
    <div class="grid grid-3">
        @foreach($relatedList as $rel)
            <article class="card card-hover project-card">
                <img class="thumb" src="{{ $img($v($rel,'image') ?? $v($rel,'cover_image')) }}" alt="{{ $v($rel,'title','Project') }}" loading="lazy">
                <div class="body">
                    <span class="badge badge-blue">{{ $v($rel,'category','Work') }}</span>
                    @if($v($rel,'is_concept'))<span class="badge concept-label">Concept Design</span>@endif
                    <h3><a class="title" href="/work/{{ $v($rel,'slug','') }}">{{ $v($rel,'title','Project') }}</a></h3>
                    <p class="muted">{{ $v($rel,'description',$v($rel,'excerpt','')) }}</p>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif
@endsection
