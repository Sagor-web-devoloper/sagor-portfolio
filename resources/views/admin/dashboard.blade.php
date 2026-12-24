@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
@php
    $statsList = collect($stats ?? []);
    if ($statsList->isEmpty()) $statsList = collect([
        'Projects' => 0, 'Services' => 0, 'Blog Posts' => 0, 'Messages' => 0,
        'Leads' => 0, 'Testimonials' => 0, 'Client Projects' => 0, 'Media Files' => 0,
    ]);
    $colors = ['bg-yellow','bg-pink','bg-blue','bg-green','bg-purple','bg-orange'];
@endphp
<span class="eyebrow">Admin</span>
<h1>Dashboard 📊</h1>
<p class="lead">Welcome back, Boss! Everything of your portfolio from one place.</p>

<div class="grid grid-4">
    @foreach($statsList as $label => $value)
        <article class="card card-hover stat-card {{ $colors[$loop->index % 6] }}" style="color:#111">
            <div class="stat-num">{{ is_array($value) ? ($value['value'] ?? $value['count'] ?? 0) : $value }}</div>
            <div style="font-weight:800">{{ is_array($value) ? ($value['label'] ?? $label) : $label }}</div>
        </article>
    @endforeach
</div>

<h2 class="mt-3">Quick Links ⚡</h2>
<div class="grid grid-3">
    @foreach([
        ['➕ New Project','/admin/projects/create','bg-yellow'],
        ['📝 New Blog Post','/admin/posts/create','bg-pink'],
        ['📩 Read Messages','/admin/messages','bg-blue'],
        ['🎯 View Leads','/admin/leads','bg-green'],
        ['🖼 Upload Media','/admin/media','bg-purple'],
        ['⚙️ Site Settings','/admin/settings','bg-orange'],
    ] as $link)
        <a class="card card-hover {{ $link[2] }}" href="{{ $link[1] }}" style="text-decoration:none;color:#111;font-weight:900;font-size:1.1rem">{{ $link[0] }} →</a>
    @endforeach
</div>

@if(!empty($messages) && collect($messages)->isNotEmpty())
    <h2 class="mt-3">Latest Messages 📩</h2>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr></thead>
        <tbody>
        @foreach(collect($messages)->take(5) as $m)
            @php $v = fn($k,$d='')=> is_array($m) ? ($m[$k] ?? $d) : ($m->$k ?? $d); @endphp
            <tr><td><strong>{{ $v('name','—') }}</strong></td><td>{{ $v('email') }}</td>
                <td>{{ \Illuminate\Support\Str::limit((string)$v('message'), 90) }}</td>
                <td>{{ $v('created_at') ? \Illuminate\Support\Carbon::parse($v('created_at'))->format('d M Y') : '' }}</td></tr>
        @endforeach
        </tbody>
    </table></div>
    <p class="mt-2"><a class="btn btn-sm btn-yellow" href="/admin/messages">All Messages →</a></p>
@endif
@endsection
