@extends('layouts.app')
@section('title', 'My Projects — Client Portal | Md Sagor Hossain')
@section('meta_description', 'Track your project progress, milestones, files and messages.')
@section('content')
@php
    $v = fn($o,$k,$d=null)=> is_array($o) ? ($o[$k] ?? $d) : (is_object($o) ? ($o->$k ?? $d) : $d);
    $clientProjectsList = collect($clientProjects ?? $projects ?? []);
    $userName = auth()->user()->name ?? 'Client';
@endphp
<section class="page-hero container">
    <div class="flex items-center justify-between flex-wrap">
        <div>
            <span class="eyebrow" data-en="Client Portal" data-bn="ক্লায়েন্ট পোর্টাল">Client Portal</span>
            <h1><span data-en="Hello," data-bn="হ্যালো,">Hello,</span> {{ $userName }} 👋</h1>
            <p class="lead" data-en="Your project progress, files and messages — all in one place." data-bn="আপনার প্রজেক্টের অগ্রগতি, ফাইল ও মেসেজ — সব এক জায়গায়।">Your project progress, files and messages — all in one place.</p>
        </div>
        <form action="/portal/logout" method="POST">@csrf
            <button class="btn btn-pink" type="submit" data-en="Logout" data-bn="লগআউট">Logout</button>
        </form>
    </div>
</section>

<section class="section-sm container">
    @forelse($clientProjectsList as $cp)
        @php
            $progress = max(0, min(100, (int)($v($cp,'progress') ?? $v($cp,'progress_percent') ?? 0)));
            $milestones = $v($cp,'milestones',[]); if (is_string($milestones)) $milestones = json_decode($milestones,true) ?: [];
            $files = $v($cp,'files',[]); if (is_string($files)) $files = json_decode($files,true) ?: [];
            $messages = $v($cp,'messages',[]); if (is_string($messages)) $messages = json_decode($messages,true) ?: [];
            $cpId = $v($cp,'id','');
        @endphp
        <article class="card mb-2">
            <div class="flex items-center justify-between flex-wrap">
                <h2 style="margin:0">{{ $v($cp,'title',$v($cp,'name','My Project')) }}</h2>
                <span class="badge badge-yellow">{{ $v($cp,'status','In Progress') }}</span>
            </div>
            @if($v($cp,'description'))<p class="muted mt-1">{{ $v($cp,'description') }}</p>@endif
            <p class="mt-2"><strong data-en="Progress:" data-bn="অগ্রগতি:">Progress:</strong> {{ $progress }}%
                @if($v($cp,'deadline') || $v($cp,'due_date')) · <span data-en="Deadline:" data-bn="ডেডলাইন:">Deadline:</span> {{ $v($cp,'deadline') ?? $v($cp,'due_date') }}@endif</p>
            <div class="progress"><div class="progress-bar" style="width:{{ $progress }}%"></div></div>

            <div class="grid grid-3 mt-3" style="align-items:start">
                <div>
                    <h3 data-en="🏁 Milestones" data-bn="🏁 মাইলস্টোন">🏁 Milestones</h3>
                    @forelse(collect($milestones) as $m)
                        @php $done = is_array($m) ? ($m['done'] ?? $m['completed'] ?? $m['is_done'] ?? false) : ($m->done ?? $m->completed ?? false);
                             $mTitle = is_array($m) ? ($m['title'] ?? $m['name'] ?? 'Milestone') : ($m->title ?? $m->name ?? 'Milestone'); @endphp
                        <p><span class="{{ $done ? 'check-ok' : 'muted' }}">{{ $done ? '✓' : '○' }}</span> {{ $mTitle }}</p>
                    @empty<p class="muted" data-en="Milestones will appear here." data-bn="মাইলস্টোন এখানে আসবে।">Milestones will appear here.</p>@endforelse
                </div>
                <div>
                    <h3 data-en="📁 Files" data-bn="📁 ফাইল">📁 Files</h3>
                    @forelse(collect($files) as $f)
                        @php $fName = is_array($f) ? ($f['name'] ?? $f['title'] ?? 'File') : ($f->name ?? 'File');
                             $fUrl = is_array($f) ? ($f['url'] ?? $f['path'] ?? '#') : ($f->url ?? $f->path ?? '#');
                             if ($fUrl !== '#' && !str_starts_with((string)$fUrl,'http') && !str_starts_with((string)$fUrl,'/')) $fUrl = '/storage/'.ltrim((string)$fUrl,'/'); @endphp
                        <p>📄 <a href="{{ $fUrl }}" target="_blank" rel="noopener">{{ $fName }}</a></p>
                    @empty<p class="muted" data-en="No files shared yet." data-bn="এখনো কোনো ফাইল শেয়ার হয়নি।">No files shared yet.</p>@endforelse
                </div>
                <div>
                    <h3 data-en="💬 Messages" data-bn="💬 মেসেজ">💬 Messages</h3>
                    <div style="max-height:260px;overflow-y:auto;display:grid;gap:.6rem;margin-bottom:1rem">
                        @forelse(collect($messages) as $msg)
                            @php $sender = is_array($msg) ? ($msg['sender'] ?? $msg['from'] ?? '') : ($msg->sender ?? '');
                                 $text = is_array($msg) ? ($msg['message'] ?? $msg['body'] ?? $msg['text'] ?? '') : ($msg->message ?? $msg->body ?? ''); @endphp
                            <div class="chat-msg {{ in_array(strtolower((string)$sender),['client','me','you']) ? 'me' : 'bot' }}" style="max-width:100%">
                                @if($sender)<strong>{{ $sender }}:</strong> @endif{{ $text }}
                            </div>
                        @empty<p class="muted" data-en="No messages yet. Say hello below!" data-bn="এখনো মেসেজ নেই। নিচে হ্যালো বলুন!">No messages yet. Say hello below!</p>@endforelse
                    </div>
                    <form action="/portal/message" method="POST">
                        @csrf
                        <input type="hidden" name="client_project_id" value="{{ $cpId }}">
                        <div class="field"><textarea class="input" name="body" rows="3" required placeholder="Write a message to Sagor…"></textarea></div>
                        <button class="btn btn-yellow btn-sm" type="submit" data-en="Send Message →" data-bn="মেসেজ পাঠান →">Send Message →</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="card text-center" style="background:var(--blue);color:#111">
            <p style="font-size:3rem;margin:0">📂</p>
            <h2 data-en="No projects yet" data-bn="এখনো কোনো প্রজেক্ট নেই">No projects yet</h2>
            <p data-en="When your project starts, progress, files and messages will appear here." data-bn="প্রজেক্ট শুরু হলে অগ্রগতি, ফাইল ও মেসেজ এখানে আসবে।">When your project starts, progress, files and messages will appear here.</p>
            <a class="btn btn-dark" href="/contact" data-en="Start a Project →" data-bn="প্রজেক্ট শুরু করুন →">Start a Project →</a>
        </div>
    @endforelse
</section>
@endsection
