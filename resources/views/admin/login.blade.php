<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login — Md Sagor Hossain Portfolio</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<section class="section container">
    <div class="card" style="max-width:460px;margin-inline:auto;background:var(--pink);color:#111;transform:rotate(-.5deg)">
        <div class="text-center">
            <span class="logo-mark" style="font-size:1.6rem">&lt;/S&gt;</span>
            <h1 style="font-size:2.2rem" class="mt-2">Admin Login 🔐</h1>
            <p>Md Sagor Hossain Portfolio</p>
        </div>
        @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        <form action="/admin/login" method="POST">
            @csrf
            <div class="field"><label for="admin-email">Email *</label>
                <input class="input" id="admin-email" type="email" name="email" required value="{{ old('email') }}" autocomplete="email"></div>
            <div class="field"><label for="admin-password">Password *</label>
                <input class="input" id="admin-password" type="password" name="password" required autocomplete="current-password"></div>
            <div class="field flex items-center" style="gap:.5rem">
                <input type="checkbox" id="admin-remember" name="remember" value="1" style="width:20px;height:20px">
                <label for="admin-remember" style="margin:0">Remember me</label>
            </div>
            <button class="btn btn-dark w-full" type="submit" style="justify-content:center">Login →</button>
        </form>
        <p class="small text-center mt-2"><a href="/">← Back to website</a></p>
    </div>
</section>
<script defer src="/js/app.js"></script>
</body>
</html>
