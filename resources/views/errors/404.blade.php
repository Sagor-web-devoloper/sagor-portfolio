@extends('layouts.app')
@section('title', '404 — Page Not Found | Md Sagor Hossain')
@section('meta_description', 'Oops! This page does not exist. Go back home or see Md Sagor Hossain work.')
@section('content')
<section class="section container text-center">
    <div class="relative" style="display:inline-block">
        <span class="sticker" style="top:-18px;right:-30px;background:var(--pink);transform:rotate(10deg)">Oops! 😅</span>
        <span class="sticker" style="bottom:8px;left:-46px;background:var(--green);transform:rotate(-8deg)">Lost?</span>
        <h1 style="font-size:clamp(5rem,18vw,11rem);margin:0;line-height:1">
            <span style="background:var(--yellow);border:4px solid #111;border-radius:1.2rem;padding:0 .18em;box-shadow:8px 8px 0 #111;display:inline-block;transform:rotate(-3deg);color:#111">4</span>
            <span style="background:var(--pink);border:4px solid #111;border-radius:50%;padding:0 .22em;box-shadow:8px 8px 0 #111;display:inline-block;transform:rotate(4deg);color:#111">0</span>
            <span style="background:var(--blue);border:4px solid #111;border-radius:1.2rem;padding:0 .18em;box-shadow:8px 8px 0 #111;display:inline-block;transform:rotate(-2deg);color:#111">4</span>
        </h1>
    </div>
    <h2 class="mt-3" data-en="This page went on vacation 🏖" data-bn="এই পেজটি ছুটিতে গেছে 🏖">This page went on vacation 🏖</h2>
    <p class="lead" data-en="The page you are looking for does not exist — but a great website for your business can!" data-bn="আপনি যে পেজ খুঁজছেন তা নেই — কিন্তু আপনার ব্যবসার জন্য দারুণ ওয়েবসাইট হতে পারে!">The page you are looking for does not exist — but a great website for your business can!</p>
    <div class="hero-cta" style="justify-content:center">
        <a class="btn btn-yellow" href="/" data-en="🏠 Go Home" data-bn="🏠 হোমে যান">🏠 Go Home</a>
        <a class="btn btn-pink" href="/work" data-en="See My Work" data-bn="আমার কাজ দেখুন">See My Work</a>
        <a class="btn btn-green" href="https://wa.me/8801704907407" target="_blank" rel="noopener">💬 WhatsApp Sagor</a>
    </div>
    <form action="/search" method="GET" class="flex" style="max-width:520px;margin:2rem auto 0">
        <input class="input" type="search" name="q" placeholder="Search instead…" aria-label="Search">
        <button class="btn btn-blue" type="submit" data-en="Search" data-bn="খুঁজুন">Search</button>
    </form>
</section>
@endsection
