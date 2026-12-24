@extends('layouts.app')
@section('title', 'Client Portal Login — Md Sagor Hossain')
@section('meta_description', 'Client portal login: track your project progress, files and messages with Md Sagor Hossain.')
@section('content')
<section class="section container">
    <div class="card" style="max-width:480px;margin-inline:auto;background:var(--yellow);color:#111;transform:rotate(-.5deg)">
        <div class="text-center">
            <span class="logo-mark" style="font-size:1.6rem">&lt;/S&gt;</span>
            <h1 style="font-size:2.2rem" class="mt-2" data-en="Client Portal" data-bn="ক্লায়েন্ট পোর্টাল">Client Portal</h1>
            <p data-en="Login to see your project progress, files and messages." data-bn="প্রজেক্টের অগ্রগতি, ফাইল ও মেসেজ দেখতে লগইন করুন।">Login to see your project progress, files and messages.</p>
        </div>
        <form action="/portal/login" method="POST">
            @csrf
            <div class="field"><label for="portal-email">Email *</label>
                <input class="input" id="portal-email" type="email" name="email" required value="{{ old('email') }}" autocomplete="email" placeholder="you@example.com"></div>
            <div class="field"><label for="portal-password" data-en="Password *" data-bn="পাসওয়ার্ড *">Password *</label>
                <input class="input" id="portal-password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••"></div>
            <div class="field flex items-center" style="gap:.5rem">
                <input type="checkbox" id="remember" name="remember" value="1" style="width:20px;height:20px">
                <label for="remember" style="margin:0" data-en="Remember me" data-bn="মনে রাখুন">Remember me</label>
            </div>
            <button class="btn btn-dark w-full" type="submit" style="justify-content:center" data-en="Login →" data-bn="লগইন করুন →">Login →</button>
        </form>
        <p class="small text-center mt-2" data-en="No account yet? Sagor creates portal accounts for clients when a project starts." data-bn="অ্যাকাউন্ট নেই? প্রজেক্ট শুরু হলে সাগর ক্লায়েন্টদের পোর্টাল অ্যাকাউন্ট তৈরি করে দেন।">No account yet? Sagor creates portal accounts for clients when a project starts.</p>
        <p class="text-center"><a class="btn btn-sm btn-green" href="https://wa.me/8801704907407" target="_blank" rel="noopener" data-en="💬 Ask on WhatsApp" data-bn="💬 WhatsApp-এ জিজ্ঞেস করুন">💬 Ask on WhatsApp</a></p>
    </div>
</section>
@endsection
