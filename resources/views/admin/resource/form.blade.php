@extends('admin.layout')
@php
    $resourceName = $resource ?? 'items';
    $itemData = $item ?? null;
    $isEdit = !empty($itemData) && (is_array($itemData) ? !empty($itemData['id']) : !empty($itemData->id ?? null));
    $itemId = is_array($itemData) ? ($itemData['id'] ?? '') : ($itemData->id ?? '');
    $title = $title ?? (($isEdit ? 'Edit ' : 'New ') . \Illuminate\Support\Str::singular(\Illuminate\Support\Str::headline((string) $resourceName)));
    $val = function ($key, $default = '') use ($itemData) {
        $v = is_array($itemData) ? ($itemData[$key] ?? $default) : (is_object($itemData) ? ($itemData->$key ?? $default) : $default);
        if (is_array($v)) return json_encode($v, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if (is_bool($v)) return $v ? '1' : '0';
        return $v ?? $default;
    };
    // $fields config: [ ['name'=>'title','label'=>'Title','type'=>'text|textarea|number|email|url|date|select|checkbox|file','options'=>[...],'required'=>true,'placeholder'=>''], ... ]
    // Also accepts associative: ['title'=>'text', 'description'=>'textarea']
    $fieldsList = collect($fields ?? [])->map(function ($f, $key) {
        if (is_string($f)) return ['name' => $key, 'label' => \Illuminate\Support\Str::headline((string) $key), 'type' => $f];
        return array_merge(['name' => $key, 'label' => \Illuminate\Support\Str::headline((string) ($f['name'] ?? $key)), 'type' => 'text'], is_array($f) ? $f : []);
    })->values();
@endphp
@section('title', $title)
@section('content')
<span class="eyebrow">Admin</span>
<h1>{{ $title }}</h1>
<p><a href="/admin/{{ $resourceName }}">← Back to list</a></p>

<div class="card" style="max-width:860px">
    <form action="{{ $action ?? ('/admin/' . $resourceName . ($isEdit ? '/' . $itemId : '')) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($isEdit) @method('PUT') @endif

        @if($fieldsList->isEmpty())
            <div class="field">
                <label for="data-json">Data (JSON)</label>
                <textarea class="input" id="data-json" name="data" rows="14" placeholder='{"title": "Example", "description": "..."}'>{{ old('data', $itemData ? json_encode(is_object($itemData) && method_exists($itemData,'toArray') ? $itemData->toArray() : $itemData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '') }}</textarea>
                <p class="small muted">No field config was passed — edit the raw JSON data.</p>
            </div>
        @else
            @foreach($fieldsList as $field)
                @php $name = $field['name']; $type = $field['type'] ?? 'text'; $current = old($name, $val($name)); @endphp
                <div class="field">
                    @if($type === 'checkbox')
                        <div class="flex items-center" style="gap:.5rem">
                            <input type="hidden" name="{{ $name }}" value="0">
                            <input type="checkbox" id="f-{{ $name }}" name="{{ $name }}" value="1" @checked($current == '1' || $current === true) style="width:22px;height:22px">
                            <label for="f-{{ $name }}" style="margin:0">{{ $field['label'] }}</label>
                        </div>
                    @elseif($type === 'textarea')
                        <label for="f-{{ $name }}">{{ $field['label'] }}{{ !empty($field['required']) ? ' *' : '' }}</label>
                        <textarea class="input" id="f-{{ $name }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 5 }}"
                            placeholder="{{ $field['placeholder'] ?? '' }}" @required(!empty($field['required']))>{{ $current }}</textarea>
                    @elseif($type === 'select')
                        <label for="f-{{ $name }}">{{ $field['label'] }}{{ !empty($field['required']) ? ' *' : '' }}</label>
                        <select class="input" id="f-{{ $name }}" name="{{ $name }}" @required(!empty($field['required']))>
                            <option value="">— Select —</option>
                            @foreach(collect($field['options'] ?? []) as $optKey => $optLabel)
                                @php $optVal = is_int($optKey) ? $optLabel : $optKey; @endphp
                                <option value="{{ $optVal }}" @selected((string)$current === (string)$optVal)>{{ $optLabel }}</option>
                            @endforeach
                        </select>
                    @elseif($type === 'file')
                        <label for="f-{{ $name }}">{{ $field['label'] }}</label>
                        @if($current)<p class="small muted">Current: {{ $current }}</p>@endif
                        <input class="input" id="f-{{ $name }}" type="file" name="{{ $name }}">
                    @else
                        <label for="f-{{ $name }}">{{ $field['label'] }}{{ !empty($field['required']) ? ' *' : '' }}</label>
                        <input class="input" id="f-{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $current }}"
                            placeholder="{{ $field['placeholder'] ?? '' }}" @required(!empty($field['required']))
                            @if($type === 'number') step="any" @endif>
                    @endif
                    @if(!empty($field['help']))<p class="small muted">{{ $field['help'] }}</p>@endif
                    @error($name)<p class="small" style="color:#d6336c;font-weight:700">{{ $message }}</p>@enderror
                </div>
            @endforeach
        @endif

        <div class="flex flex-wrap">
            <button class="btn btn-yellow" type="submit">{{ $isEdit ? '💾 Update' : '➕ Create' }}</button>
            <a class="btn" href="/admin/{{ $resourceName }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
