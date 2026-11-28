@extends('admin.layout')

@php($editing = $item->exists)
@section('title', ($editing ? 'Ubah ' : 'Tambah ').$def['singular'])

@section('content')
<div class="card">
    <h1>{{ $editing ? ($def['creatable'] ? 'Ubah ' : 'Detail ') : 'Tambah ' }}{{ $def['singular'] }}</h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.resource.update', [$def['key'], $item->id]) : route('admin.resource.store', $def['key']) }}">
        @csrf
        @if($editing) @method('PUT') @endif

        @foreach($def['fields'] as $name => $field)
            @php($value = old($name, $item->{$name}))
            <div class="field">
                @switch($field['type'])
                    @case('readonly')
                        <label>{{ $field['label'] }}</label>
                        <div style="white-space:pre-wrap;background:#f4f6f8;border-radius:6px;padding:9px 11px">@if(!empty($field['whatsapp']))<a href="https://wa.me/{{ preg_replace('/\D/', '', preg_replace('/^0/', '62', (string) $value)) }}" target="_blank" rel="noopener">{{ $value }}</a>@else{{ $value }}@endif</div>
                        @break

                    @case('textarea')
                        <label for="{{ $name }}">{{ $field['label'] }}</label>
                        <textarea id="{{ $name }}" name="{{ $name }}">{{ $value }}</textarea>
                        @break

                    @case('lines')
                        <label for="{{ $name }}">{{ $field['label'] }}</label>
                        <textarea id="{{ $name }}" name="{{ $name }}" style="min-height:140px">{{ is_array($value) ? implode("\n", $value) : $value }}</textarea>
                        @break

                    @case('select')
                        <label for="{{ $name }}">{{ $field['label'] }}</label>
                        <select id="{{ $name }}" name="{{ $name }}">
                            @foreach($field['options'] as $optVal => $optLabel)
                                <option value="{{ $optVal }}" @selected((string) $value === (string) $optVal)>{{ $optLabel }}</option>
                            @endforeach
                        </select>
                        @break

                    @case('image')
                        <label for="{{ $name }}_file">{{ $field['label'] }}</label>
                        <div class="grid2">
                            <div>
                                @if(\App\Support\Uploads::enabled())
                                    <input type="file" id="{{ $name }}_file" name="{{ $name }}_file" accept="image/*">
                                    <div class="hint">Upload JPG/PNG/WebP, maks. 3 MB.</div>
                                @else
                                    <div class="hint">Upload belum aktif di server ini (UPLOAD_DISK belum diatur). Tempel URL gambar di kolom sebelah.</div>
                                @endif
                            </div>
                            <div>
                                <input type="text" name="{{ $name }}" aria-label="URL {{ $field['label'] }}" placeholder="…atau tempel URL gambar"
                                       value="{{ $value }}">
                            </div>
                        </div>
                        @if($item->{$name})<img src="{{ $item->{$name} }}" alt="" style="max-width:220px;border-radius:8px;margin-top:10px">@endif
                        @error($name.'_file')<div class="err">{{ $message }}</div>@enderror
                        @break

                    @default
                        <label for="{{ $name }}">{{ $field['label'] }}</label>
                        <input type="{{ $field['type'] }}" id="{{ $name }}" name="{{ $name }}"
                               value="{{ $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value }}">
                @endswitch
                @if(!empty($field['hint']))<div class="hint">{{ $field['hint'] }}</div>@endif
                @error($name)<div class="err">{{ $message }}</div>@enderror
            </div>
        @endforeach

        <div class="actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.resource.index', $def['key']) }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection
