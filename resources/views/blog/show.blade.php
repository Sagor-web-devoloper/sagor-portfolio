@extends('layouts.app')
@php
    $v = fn($o,$k,$d=null)=> is_array($o) ? ($o[$k] ?? $d) : (is_object($o) ? ($o->$k ?? $d) : $d);
    $post = $post ?? null;
    $title = $v($post,'title','Blog Post');
    $img = function($p){ if(!$p) return '/images/blog/seo-guide.svg';
        return str_starts_with((string)$p,'http')||str_starts_with((string)$p,'/') ? $p : '/storage/'.ltrim((string)$p,'/'); };
    $cover = $img($v($post,'image') ?? $v($post,'cover_image') ?? $v($post,'thumbnail'));
    $body = $v($post,'content') ?? $v($post,'body') ?? $v($post,'excerpt','');
    $date = $v($post,'published_at') ?? $v($post,'created_at');
    $shareUrl = urlencode(url()->current()); $shareTitle = urlencode($title);
    $relatedList = collect($related ?? []);
@endphp
@section('title', $title . ' | Md Sagor Hossain Blog')
@section('meta_description', $v($post,'excerpt',$v($post,'description','Blog post by Md Sagor Hossain.')))
@section('content')
<section class="page-hero container">
    <p class="breadcrumb"><a href="/">Home</a> / <a href="/blog">Blog</a> / {{ $title }}</p>
    <div class="chips mb-2">
        <span class="badge badge-green">{{ $v($post,'category','Blog') }}</span>
        @if($date)<span class="badge">{{ \Illuminate\Support\Carbon::parse($date)->format('d M Y') }}</span>@endif
        @if($v($post,'reading_time'))<span class="badge badge-yellow">{{ $v($post,'reading_time') }} min read</span>@endif
    </div>
    <h1 style="max-width:900px">{{ $title }}</h1>
    <p class="lead" style="max-width:820px">{{ $v($post,'excerpt','') }}</p>
    <p class="muted">✍️ <span data-en="By" data-bn="লেখক">By</span> <strong>Md Sagor Hossain</strong> — Web Developer &amp; Designer</p>
    <img src="{{ $cover }}" alt="{{ $title }}" style="border:3px solid var(--border);border-radius:1.5rem;box-shadow:var(--shadow);width:100%;max-width:980px">
</section>

<section class="section-sm container">
    <div class="grid" style="grid-template-columns:280px 1fr;align-items:start" id="post-grid">
        <aside class="card toc" style="background:var(--yellow);color:#111">
            <h3 data-en="📑 On This Page" data-bn="📑 এই পেজে">📑 On This Page</h3>
            <p class="small" data-en="Headings from the article will be listed here. Jump to a section:" data-bn="আর্টিকেলের হেডিং এখানে থাকবে। সেকশনে যান:">Headings from the article will be listed here. Jump to a section:</p>
            <div id="toc-list"><p class="small muted" style="color:#333">—</p></div>
            <hr style="border:1.5px solid #111">
            <p class="small"><strong data-en="Need a website?" data-bn="ওয়েবসাইট দরকার?">Need a website?</strong><br>
            <a href="/contact" data-en="Talk to Sagor →" data-bn="সাগরের সাথে কথা বলুন →">Talk to Sagor →</a></p>
        </aside>
        <article class="prose" id="post-body">
            {!! $body !!}
            <div class="share-row">
                <span class="badge badge-pink" data-en="Share:" data-bn="শেয়ার করুন:">Share:</span>
                <a class="btn btn-sm btn-blue" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}">Facebook</a>
                <a class="btn btn-sm btn-green" target="_blank" rel="noopener" href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}">WhatsApp</a>
                <a class="btn btn-sm" target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}">LinkedIn</a>
                <a class="btn btn-sm btn-yellow" target="_blank" rel="noopener" href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareTitle }}">Telegram</a>
            </div>
            <div class="card" style="background:var(--pink);color:#111">
                <h3 data-en="🚀 Want results like this for your business?" data-bn="🚀 আপনার ব্যবসার জন্য এমন ফল চান?">🚀 Want results like this for your business?</h3>
                <p data-en="I build websites and do SEO for businesses like yours. Free consultation on WhatsApp." data-bn="আমি আপনার মতো ব্যবসার জন্য ওয়েবসাইট বানাই ও SEO করি। WhatsApp-এ ফ্রি পরামর্শ।">I build websites and do SEO for businesses like yours. Free consultation on WhatsApp.</p>
                <a class="btn btn-dark" href="https://wa.me/8801704907407" target="_blank" rel="noopener">💬 +8801704907407</a>
            </div>
        </article>
    </div>
</section>

@if($relatedList->isNotEmpty())
<section class="section-sm container">
    <h2 data-en="Related Posts" data-bn="সম্পর্কিত লেখা">Related Posts</h2>
    <div class="grid grid-3">
        @foreach($relatedList as $rel)
            <article class="card card-hover blog-card">
                <img class="thumb" src="{{ $img($v($rel,'image') ?? $v($rel,'cover_image')) }}" alt="{{ $v($rel,'title','Post') }}" loading="lazy">
                <div class="body">
                    <span class="badge badge-green">{{ $v($rel,'category','Blog') }}</span>
                    <h3 class="mt-1"><a href="/blog/{{ $v($rel,'slug','') }}" style="text-decoration:none">{{ $v($rel,'title','Post') }}</a></h3>
                    <p class="muted">{{ $v($rel,'excerpt','') }}</p>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
  var body=document.getElementById('post-body'),list=document.getElementById('toc-list');
  if(!body||!list)return;
  var heads=body.querySelectorAll('h2,h3');
  if(!heads.length){list.innerHTML='<p class="small">Introduction</p>';return;}
  list.innerHTML='';
  heads.forEach(function(h,i){
    if(!h.id)h.id='section-'+(i+1);
    var a=document.createElement('a');
    a.href='#'+h.id;a.textContent=h.textContent;
    a.style.display='block';a.style.fontWeight='700';a.style.padding='.3rem 0';
    if(h.tagName==='H3')a.style.paddingLeft='1rem';
    list.appendChild(a);
  });
  if(window.innerWidth<860){var g=document.getElementById('post-grid');if(g)g.style.gridTemplateColumns='1fr';}
});
</script>
@endpush
