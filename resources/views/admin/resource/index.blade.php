@extends('admin.layout')
@php
    $resourceName = $resource ?? 'items';
    $title = $title ?? \Illuminate\Support\Str::headline((string) $resourceName);
    $itemsList = collect($items ?? []);
    $first = $itemsList->first();
    $rowArray = function ($row) {
        if (is_array($row)) return $row;
        if (is_object($row) && method_exists($row, 'toArray')) return $row->toArray();
        if (is_object($row)) return get_object_vars($row);
        return ['value' => $row];
    };
    $columns = $columns ?? null;
    if (!$columns) {
        $all = $first ? array_keys($rowArray($first)) : ['id','title','created_at'];
        $preferred = ['id','title','name','slug','category','email','status','is_concept','price_bdt','price_usd','rating','created_at'];
        $columns = array_values(array_intersect($preferred, $all));
        if (count($columns) < 3) $columns = array_slice($all, 0, 6);
    }
@endphp
@section('title', $title)
@section('content')
<span class="eyebrow">Admin</span>
<div class="flex items-center justify-between flex-wrap">
    <h1 style="margin:0">{{ $title }}</h1>
    <a class="btn btn-yellow" href="/admin/{{ $resourceName }}/create">➕ New {{ \Illuminate\Support\Str::singular($title) }}</a>
</div>
<p class="muted mt-1">{{ $itemsList->count() }} item(s)</p>

@if($itemsList->isEmpty())
    <div class="card text-center mt-3">
        <p style="font-size:2.5rem;margin:0">📭</p>
        <p class="lead">Nothing here yet.</p>
        <a class="btn btn-green" href="/admin/{{ $resourceName }}/create">Create the first one →</a>
    </div>
@else
    <div class="table-wrap mt-2"><table class="table">
        <thead><tr>
            @foreach($columns as $col)<th>{{ \Illuminate\Support\Str::headline($col) }}</th>@endforeach
            <th>Actions</th>
        </tr></thead>
        <tbody>
        @foreach($itemsList as $row)
            @php $arr = $rowArray($row); $id = $arr['id'] ?? ''; @endphp
            <tr>
                @foreach($columns as $col)
                    @php $val = $arr[$col] ?? ''; @endphp
                    <td>
                        @if(is_bool($val))<span class="badge {{ $val ? 'badge-green' : '' }}">{{ $val ? 'Yes' : 'No' }}</span>
                        @elseif(is_array($val)){{ \Illuminate\Support\Str::limit(implode(', ', array_map(fn($x)=> is_array($x) ? json_encode($x) : (string)$x, $val)), 60) }}
                        @else{{ \Illuminate\Support\Str::limit((string) $val, 70) }}@endif
                    </td>
                @endforeach
                <td>
                    <div class="flex" style="gap:.4rem;flex-wrap:wrap">
                        <a class="btn btn-sm btn-blue" href="/admin/{{ $resourceName }}/{{ $id }}/edit">✏️ Edit</a>
                        <form action="/admin/{{ $resourceName }}/{{ $id }}" method="POST" onsubmit="return confirm('Delete this item? This cannot be undone.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-pink" type="submit">🗑 Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    @if(isset($items) && method_exists($items,'links'))<div class="pagination">{{ $items->links() }}</div>@endif
@endif
@endsection
