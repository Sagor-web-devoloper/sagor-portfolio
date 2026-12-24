@extends('layouts.app')
@section('title', 'Blog — Web, WordPress, Logo & SEO Tips | Md Sagor Hossain')
@section('meta_description', 'Practical tips on websites, WordPress, WooCommerce, logo design and SEO from Md Sagor Hossain, Web Developer & Designer.')
@section('content')
@php
    $v = fn($o,$k,$d=null)=> is_array($o) ? ($o[$k] ?? $d) : ($o->$k ?? $d);
    $img = function($o){ $p = is_array($o)?($o['image']??$o['cover_image']??$o['thumbnail']??null):($o->image??$o->cover_image??$o->thumbnail??null);
        if(!$p) return '/images/blog/seo-guide.svg';
        return str_starts_with((string)$p,'http')||str_starts_with((string)$p,'/') ? $p : '/storage/'.ltrim((string)$p,'/'); };
    $postsList = collect($posts ?? []);
    if ($postsList->isEmpty()) $postsList = collect([
        ['title'=>'SEO Guide: Rank Your Website on Google','slug'=>'seo-guide-rank-website-google','excerpt'=>'Simple, practical SEO steps any business owner can follow — keywords, content, speed and backlinks.','image'=>'/images/blog/seo-guide.svg','category'=>'SEO'],
        ['title'=>'WordPress Tips Every Shop Owner Should Know','slug'=>'wordpress-tips-shop-owners','excerpt'=>'Speed, security and sales tips for WooCommerce stores that actually make a difference.','image'=>'/images/blog/wordpress-tips.svg','category'=>'WordPress'],
        ['title'=>'How a Good Logo Builds Trust','slug'=>'good-logo-builds-trust','excerpt'=>'Why your logo is the first handshake with your customer, and what makes it memorable.','image'=>'/images/blog/logo-design.svg','category'=>'Branding'],
    ]);
@endphp
<section class="page-hero container">
    <p class="breadcrumb"><a href="/">Home</a> / Blog</p>
    <span class="eyebrow" data-en="Blog" data-bn="ব্লগ">Blog</span>
    <h1><span data-en="Tips to" data-bn="টিপস">Tips to</span> <span class="highlight" data-en="grow online" data-bn="অনলাইনে বাড়ুন">grow online</span> 📝</h1>
    <p class="lead" data-en="Websites, WordPress, logo design and SEO — explained in simple words." data-bn="ওয়েবসাইট, WordPress, লোগো ডিজাইন ও SEO — সহজ ভাষায়।">Websites, WordPress, logo design and SEO — explained in simple words.</p>
    <form action="/search" method="GET" class="flex" style="max-width:520px">
        <input class="input" type="search" name="q" placeholder="Search articles…" aria-label="Search articles">
        <button class="btn btn-yellow" type="submit" data-en="Search" data-bn="খুঁজুন">Search</button>
    </form>
</section>

<section class="section-sm container">
    <div class="grid grid-3">
        @forelse($postsList as $post)
            <article class="card card-hover blog-card">
                <img class="thumb" src="{{ $img($post) }}" alt="{{ $v($post,'title','Blog post') }}" loading="lazy">
                <div class="body">
                    <div class="chips">
                        <span class="badge badge-green">{{ $v($post,'category','Blog') }}</span>
                        @if($v($post,'created_at') || $v($post,'published_at'))
                            <span class="badge">{{ \Illuminate\Support\Carbon::parse($v($post,'published_at') ?? $v($post,'created_at'))->format('d M Y') }}</span>
                        @endif
                    </div>
                    <h3 class="mt-1"><a href="/blog/{{ $v($post,'slug','') }}" style="text-decoration:none">{{ $v($post,'title','Post') }}</a></h3>
                    <p class="muted">{{ $v($post,'excerpt',$v($post,'description','')) }}</p>
                    <a class="btn btn-sm btn-blue" href="/blog/{{ $v($post,'slug','') }}" data-en="Read More →" data-bn="আরও পড়ুন →">Read More →</a>
                </div>
            </article>
        @empty
            <div class="card text-center"><p class="lead">Blog posts coming soon.</p></div>
        @endforelse
    </div>
    @if(isset($posts) && method_exists($posts,'links'))<div class="pagination">{{ $posts->links() }}</div>@endif
</section>
@endsection
