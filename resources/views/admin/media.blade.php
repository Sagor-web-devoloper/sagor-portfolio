@extends('admin.layout')
@section('title', 'Media Library')
@section('content')
@php
    $mediaList = collect($media ?? $items ?? []);
    $url = function ($m) {
        $p = is_array($m) ? ($m['url'] ?? $m['path'] ?? $m['file'] ?? '') : ($m->url ?? $m->path ?? $m->file ?? '');
        if (!$p) return '';
        return str_starts_with((string)$p,'http')||str_starts_with((string)$p,'/') ? $p : '/storage/'.ltrim((string)$p,'/');
    };
@endphp
<span class="eyebrow">Admin</span>
<h1>Media Library 🖼</h1>
<p class="muted">{{ $mediaList->count() }} file(s). Upload images for projects, blog posts and pages.</p>

<div class="card mb-2" style="background:var(--yellow);color:#111;max-width:760px">
    <h3>⬆ Upload Media</h3>
    <form action="/admin/media" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="field"><label for="media-file">Choose file *</label>
            <input class="input" id="media-file" type="file" name="file" required accept="image/*,.pdf,.svg"></div>
        <div class="field"><label for="media-alt">Alt Text (SEO)</label>
            <input class="input" id="media-alt" name="alt_text" placeholder="Describe the image for Google"></div>
        <button class="btn btn-dark" type="submit">Upload →</button>
    </form>
</div>

@if($mediaList->isEmpty())
    <div class="card text-center"><p style="font-size:2.5rem;margin:0">🖼</p><p class="lead">No media uploaded yet.</p></div>
@else
    <div class="grid grid-4">
        @foreach($mediaList as $m)
            @php $v = fn($k,$d='')=> is_array($m) ? ($m[$k] ?? $d) : ($m->$k ?? $d); $id = $v('id'); $u = $url($m); @endphp
            <article class="card card-hover" style="padding:1rem">
                @if($u)<img src="{{ $u }}" alt="{{ $v('alt_text', $v('name','Media')) }}" style="border:3px solid var(--border);border-radius:.9rem;aspect-ratio:4/3;object-fit:cover;width:100%">@endif
                <p class="small mt-1" style="word-break:break-all"><strong>{{ $v('name', basename((string)$u)) }}</strong><br>
                <span class="muted">{{ $u }}</span></p>
                <div class="flex flex-wrap" style="gap:.4rem">
                    @if($u)<button type="button" class="btn btn-sm btn-blue" onclick="navigator.clipboard&&navigator.clipboard.writeText('{{ $u }}');this.textContent='✓ Copied'">Copy URL</button>@endif
                    @if($id)
                        <form action="/admin/media/{{ $id }}" method="POST" onsubmit="return confirm('Delete this media file?')">
                            @csrf @method('DELETE')<button class="btn btn-sm btn-pink" type="submit">🗑 Delete</button>
                        </form>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    @if(isset($media) && method_exists($media,'links'))<div class="pagination">{{ $media->links() }}</div>@endif
@endif
@endsection
