@extends('layouts.app')
@section('title', 'Search — Md Sagor Hossain Portfolio')
@section('meta_description', 'Search projects and blog posts on Md Sagor Hossain portfolio.')
@section('content')
@php
    $v = fn($o,$k,$d=null)=> is_array($o) ? ($o[$k] ?? $d) : ($o->$k ?? $d);
    $q = $q ?? request('q','');
    $projectsList = collect($projects ?? []); $postsList = collect($posts ?? []);
    $img = function($o,$fallback){ $p = is_array($o)?($o['image']??$o['cover_image']??null):($o->image??$o->cover_image??null);
        if(!$p) return $fallback;
        return str_starts_with((string)$p,'http')||str_starts_with((string)$p,'/') ? $p : '/storage/'.ltrim((string)$p,'/'); };
@endphp
<section class="page-hero container">
    <p class="breadcrumb"><a href="/">Home</a> / <span data-en="Search" data-bn="সার্চ">Search</span></p>
    <h1>🔍 <span data-en="Search" data-bn="সার্চ">Search</span></h1>
    <form action="/search" method="GET" class="flex" style="max-width:640px">
        <input class="input" type="search" name="q" value="{{ $q }}" placeholder="Search projects & blog posts…" aria-label="Search">
        <button class="btn btn-yellow" type="submit" data-en="Search" data-bn="খুঁজুন">Search</button>
    </form>
    @if($q)<p class="lead mt-2"><span data-en="Results for" data-bn="ফলাফল:">Results for</span> “<strong>{{ $q }}</strong>” — {{ $projectsList->count() + $postsList->count() }} <span data-en="found" data-bn="পাওয়া গেছে">found</span></p>@endif
</section>

<section class="section-sm container">
    @if($projectsList->isNotEmpty())
        <h2 data-en="Projects" data-bn="প্রজেক্ট">Projects</h2>
        <div class="grid grid-3 mb-2">
            @foreach($projectsList as $project)
                <article class="card card-hover project-card">
                    <img class="thumb" src="{{ $img($project,'/images/projects/wordpress-concept.svg') }}" alt="{{ $v($project,'title','Project') }}" loading="lazy">
                    <div class="body">
                        <span class="badge badge-blue">{{ $v($project,'category','Work') }}</span>
                        @if($v($project,'is_concept'))<span class="badge concept-label">Concept Design</span>@endif
                        <h3><a class="title" href="/work/{{ $v($project,'slug','') }}">{{ $v($project,'title','Project') }}</a></h3>
                        <p class="muted">{{ $v($project,'description',$v($project,'excerpt','')) }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
    @if($postsList->isNotEmpty())
        <h2 data-en="Blog Posts" data-bn="ব্লগ পোস্ট">Blog Posts</h2>
        <div class="grid grid-3">
            @foreach($postsList as $post)
                <article class="card card-hover blog-card">
                    <img class="thumb" src="{{ $img($post,'/images/blog/seo-guide.svg') }}" alt="{{ $v($post,'title','Post') }}" loading="lazy">
                    <div class="body">
                        <span class="badge badge-green">{{ $v($post,'category','Blog') }}</span>
                        <h3 class="mt-1"><a href="/blog/{{ $v($post,'slug','') }}" style="text-decoration:none">{{ $v($post,'title','Post') }}</a></h3>
                        <p class="muted">{{ $v($post,'excerpt','') }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
    @if($q && $projectsList->isEmpty() && $postsList->isEmpty())
        <div class="card text-center" style="background:var(--pink);color:#111">
            <p style="font-size:3rem;margin:0">🕵️</p>
            <h2 data-en="Nothing found" data-bn="কিছু পাওয়া যায়নি">Nothing found</h2>
            <p data-en="Try a different word — or ask Sagor directly on WhatsApp." data-bn="অন্য শব্দ দিয়ে চেষ্টা করুন — অথবা WhatsApp-এ সাগরকে জিজ্ঞেস করুন।">Try a different word — or ask Sagor directly on WhatsApp.</p>
            <a class="btn btn-dark" href="https://wa.me/8801704907407" target="_blank" rel="noopener">💬 WhatsApp</a>
            <a class="btn btn-yellow" href="/work" data-en="Browse Work" data-bn="কাজ দেখুন">Browse Work</a>
        </div>
    @endif
</section>
@endsection
