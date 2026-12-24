@extends('admin.layout')
@section('title', 'Leads')
@section('content')
@php $leadsList = collect($leads ?? $items ?? []); @endphp
<span class="eyebrow">Admin</span>
<h1>Leads 🎯</h1>
<p class="muted">{{ $leadsList->count() }} lead(s) — newsletter, lead magnet, audit &amp; quote requests.</p>

@if($leadsList->isEmpty())
    <div class="card text-center mt-3"><p style="font-size:2.5rem;margin:0">🎯</p><p class="lead">No leads yet. Share your site to get some!</p></div>
@else
    <div class="table-wrap mt-2"><table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Source / Type</th><th>Details</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach($leadsList as $lead)
            @php $v = fn($k,$d='')=> is_array($lead) ? ($lead[$k] ?? $d) : ($lead->$k ?? $d); $id = $v('id'); @endphp
            <tr>
                <td><strong>{{ $v('name','—') }}</strong></td>
                <td>@if($v('email'))<a href="mailto:{{ $v('email') }}">{{ $v('email') }}</a>@endif</td>
                <td>{{ $v('phone') }}</td>
                <td><span class="badge badge-yellow">{{ $v('source', $v('type','Lead')) }}</span></td>
                <td>{{ \Illuminate\Support\Str::limit((string)($v('message') ?: $v('details') ?: $v('url')), 80) }}</td>
                <td>{{ $v('created_at') ? \Illuminate\Support\Carbon::parse($v('created_at'))->format('d M Y') : '' }}</td>
                <td><div class="flex" style="gap:.4rem;flex-wrap:wrap">
                    @if($v('phone'))<a class="btn btn-sm btn-green" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D+/','',(string)$v('phone')) }}">💬</a>@endif
                    @if($id)
                        <form action="/admin/leads/{{ $id }}" method="POST" onsubmit="return confirm('Delete this lead?')">
                            @csrf @method('DELETE')<button class="btn btn-sm btn-pink" type="submit">🗑</button>
                        </form>
                    @endif
                </div></td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    @if(isset($leads) && method_exists($leads,'links'))<div class="pagination">{{ $leads->links() }}</div>@endif
@endif
@endsection
