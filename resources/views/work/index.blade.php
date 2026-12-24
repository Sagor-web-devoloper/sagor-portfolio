@extends('layouts.app')
@section('title', 'Work & Case Studies — Md Sagor Hossain')
@section('meta_description', 'Selected work by Md Sagor Hossain: websites, WooCommerce stores, logo & branding, custom software and SEO. Concept designs are clearly labelled.')
@section('content')
@php
    $v = fn($o,$k,$d=null)=> is_array($o) ? ($o[$k] ?? $d) : ($o->$k ?? $d);
    $img = function($o){ $p = is_array($o)?($o['image']??$o['cover_image']??$o['thumbnail']??null):($o->image??$o->cover_image??$o->thumbnail??null);
        if(!$p) return '/images/projects/wordpress-concept.svg';
        return str_starts_with((string)$p,'http')||str_starts_with((string)$p,'/') ? $p : '/storage/'.ltrim((string)$p,'/'); };
    $projectsList = collect($projects ?? []);
    if ($projectsList->isEmpty()) $projectsList = collect([
        ['title'=>'NIIMS — Institute Management System','slug'=>'niims-institute-management','category'=>'Custom Software','description'=>'Laravel system for an IT institute: students, courses, fees, results and roles.','image'=>'/images/projects/niims-dashboard.svg','is_concept'=>false],
        ['title'=>'E-commerce Store Concept','slug'=>'ecommerce-store-concept','category'=>'WooCommerce','description'=>'Concept online shop design with product grid, cart and checkout flow.','image'=>'/images/projects/ecommerce-concept.svg','is_concept'=>true],
        ['title'=>'Logo & Brand Identity Concept','slug'=>'logo-brand-concept','category'=>'Logo & Branding','description'=>'Concept logo suite with color palette and brand guidelines.','image'=>'/images/projects/logo-brand-concept.svg','is_concept'=>true],
        ['title'=>'WordPress Business Site Concept','slug'=>'wordpress-business-concept','category'=>'WordPress','description'=>'Concept WordPress business website — hero, services, blog and contact.','image'=>'/images/projects/wordpress-concept.svg','is_concept'=>true],
        ['title'=>'SEO Growth Concept','slug'=>'seo-growth-concept','category'=>'SEO','description'=>'Concept SEO dashboard: keywords, traffic growth and audit checklist.','image'=>'/images/projects/seo-concept.svg','is_concept'=>true],
        ['title'=>'LMS Learning Platform Concept','slug'=>'lms-platform-concept','category'=>'Custom Software','description'=>'Concept learning platform with courses, lessons and student progress.','image'=>'/images/projects/lms-concept.svg','is_concept'=>true],
    ]);
    $cats = $projectsList->map(fn($p)=>$v($p,'category','Work'))->unique()->values();
@endphp
<section class="page-hero container">
    <p class="breadcrumb"><a href="/">Home</a> / <span data-en="Work" data-bn="কাজ">Work</span></p>
    <span class="eyebrow" data-en="Portfolio" data-bn="পোর্টফোলিও">Portfolio</span>
    <h1><span data-en="My" data-bn="আমার">My</span> <span class="highlight-pink" data-en="Work" data-bn="কাজ">Work</span></h1>
    <p class="lead" data-en="Filter by category. Concept designs are labelled “Concept Design” — real client work is shown as case studies." data-bn="ক্যাটাগরি অনুযায়ী ফিল্টার করুন। কনসেপ্ট ডিজাইনে “Concept Design” লেবেল আছে।">Filter by category. Concept designs are labelled “Concept Design” — real client work is shown as case studies.</p>
</section>

<section class="section-sm container">
    {{-- Livewire filter (interactive); server grid below works without it --}}
    @livewire('work-filter')

    <div class="filter-pills mt-3" data-filter-group data-filter-target="[data-work-project]">
        <button type="button" class="pill filter-pill active" data-filter="all" data-en="All" data-bn="সব">All</button>
        @foreach($cats as $cat)<button type="button" class="pill filter-pill" data-filter="{{ $cat }}">{{ $cat }}</button>@endforeach
    </div>
    <div class="grid grid-3">
        @forelse($projectsList as $project)
            <article class="card card-hover project-card" data-work-project data-category="{{ $v($project,'category','Work') }}">
                <img class="thumb" src="{{ $img($project) }}" alt="{{ $v($project,'title','Project') }}" loading="lazy">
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
        @empty
            <div class="card text-center"><p class="lead" data-en="Projects coming soon." data-bn="প্রজেক্ট শীঘ্রই আসছে।">Projects coming soon.</p></div>
        @endforelse
    </div>
    @if(isset($projects) && method_exists($projects,'links'))<div class="pagination">{{ $projects->links() }}</div>@endif

    <div class="card text-center mt-3" style="background:var(--yellow);color:#111">
        <h2 data-en="Want a project like these?" data-bn="এমন প্রজেক্ট চান?">Want a project like these?</h2>
        <a class="btn btn-dark" href="/contact" data-en="Start Your Project →" data-bn="প্রজেক্ট শুরু করুন →">Start Your Project →</a>
    </div>
</section>
@endsection
