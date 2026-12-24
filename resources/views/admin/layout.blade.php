<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') — Md Sagor Hossain Portfolio</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <script>try{document.documentElement.setAttribute('data-theme',localStorage.getItem('sagor-theme')||'light')}catch(e){}</script>
    @livewireStyles
</head>
<body>
<div class="admin-shell">
    <aside class="admin-side">
        <a class="logo" href="/admin" style="color:#FFF6E5;margin-bottom:1rem"><span class="logo-mark">&lt;/S&gt;</span> Admin</a>
        <nav aria-label="Admin">
            <a href="/admin">📊 Dashboard</a>
            <a href="/admin/projects">💼 Projects</a>
            <a href="/admin/services">🛠 Services</a>
            <a href="/admin/pricing">💰 Pricing</a>
            <a href="/admin/testimonials">⭐ Testimonials</a>
            <a href="/admin/faqs">❓ FAQs</a>
            <a href="/admin/posts">📝 Blog Posts</a>
            <a href="/admin/client-projects">🤝 Client Projects</a>
            <a href="/admin/messages">📩 Messages</a>
            <a href="/admin/leads">🎯 Leads</a>
            <a href="/admin/media">🖼 Media</a>
            <a href="/admin/settings">⚙️ Settings</a>
            <a href="/" target="_blank" rel="noopener">🌐 View Site</a>
        </nav>
        <form action="/admin/logout" method="POST" style="margin-top:1.2rem">
            @csrf
            <button class="btn btn-pink btn-sm" type="submit">Logout</button>
            <button type="button" class="toggle-btn" data-theme-toggle>🌙 Dark</button>
        </form>
    </aside>
    <main class="admin-main">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-error"><ul style="margin:0;padding-left:1.2rem">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script defer src="/js/app.js"></script>
@livewireScripts
@stack('scripts')
</body>
</html>
