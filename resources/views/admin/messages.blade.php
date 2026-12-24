@extends('admin.layout')
@section('title', 'Messages')
@section('content')
@php $messagesList = collect($messages ?? $items ?? []); @endphp
<span class="eyebrow">Admin</span>
<h1>Messages 📩</h1>
<p class="muted">{{ $messagesList->count() }} message(s) from the contact form &amp; call bookings.</p>

@if($messagesList->isEmpty())
    <div class="card text-center mt-3"><p style="font-size:2.5rem;margin:0">📭</p><p class="lead">No messages yet.</p></div>
@else
    <div class="grid grid-2 mt-2" style="align-items:start">
        @foreach($messagesList as $m)
            @php $v = fn($k,$d='')=> is_array($m) ? ($m[$k] ?? $d) : ($m->$k ?? $d); $id = $v('id'); @endphp
            <article class="card card-hover">
                <div class="flex items-center justify-between flex-wrap">
                    <h3 style="margin:0">{{ $v('name','Visitor') }}</h3>
                    @if($v('is_read') || $v('read_at'))<span class="badge badge-green">Read</span>@else<span class="badge badge-pink">New</span>@endif
                </div>
                <p class="small muted">
                    @if($v('email'))✉️ <a href="mailto:{{ $v('email') }}">{{ $v('email') }}</a><br>@endif
                    @if($v('phone'))📱 {{ $v('phone') }}<br>@endif
                    @if($v('service'))🛠 {{ $v('service') }}@if($v('budget')) · 💰 {{ $v('budget') }}@endif<br>@endif
                    @if($v('created_at'))🕒 {{ \Illuminate\Support\Carbon::parse($v('created_at'))->format('d M Y, h:i A') }}@endif
                </p>
                <p>{{ $v('message') }}</p>
                <div class="flex flex-wrap">
                    @if($v('phone'))<a class="btn btn-sm btn-green" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D+/','',(string)$v('phone')) }}">💬 WhatsApp Reply</a>@endif
                    @if($v('email'))<a class="btn btn-sm btn-blue" href="mailto:{{ $v('email') }}">✉️ Email Reply</a>@endif
                    @if($id)
                        <form action="/admin/messages/{{ $id }}" method="POST" onsubmit="return confirm('Delete this message?')">
                            @csrf @method('DELETE')<button class="btn btn-sm btn-pink" type="submit">🗑 Delete</button>
                        </form>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    @if(isset($messages) && method_exists($messages,'links'))<div class="pagination">{{ $messages->links() }}</div>@endif
@endif
@endsection
