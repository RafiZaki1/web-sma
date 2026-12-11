@extends('admin.layout')

@php
    $editing = $item->exists;
@endphp
@section('title', ($editing ? 'Ubah ' : 'Tambah ').$def['singular'])

@section('content')
<div class="stack">
<div class="pagetitle">
    <div>
        <a href="{{ route('admin.resource.index', $def['key']) }}" class="pagetitle__crumb"><x-admin.icon name="back" :size="16" />{{ $def['label'] }}</a>
        <h1 class="pagetitle__title">{{ $editing ? ($def['creatable'] ? 'Ubah ' : 'Detail ') : 'Tambah ' }}{{ $def['singular'] }}</h1>
    </div>
</div>
<div class="app-card form-card">

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.resource.update', [$def['key'], $item->id]) : route('admin.resource.store', $def['key']) }}">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="card-pad grid2">

        @foreach($def['fields'] as $name => $field)
            @php
                $value = old($name, $item->{$name});
                $rules = $field['rules'] ?? '';
                $ruleList = is_array($rules) ? $rules : explode('|', (string) $rules);
                $isRequired = in_array('required', $ruleList, true);
                $needsFileOrUrl = $isRequired && in_array($field['type'], ['image', 'file'], true) && ! ($editing && $item->{$name});
                $isHalf = ! empty($field['half']);
            @endphp
            @if(! empty($field['section']))
                <h2 class="form-section span-all">{{ $field['section'] }}</h2>
            @endif
            <div class="field{{ $isHalf ? '' : ' span-all' }}">
                @switch($field['type'])
                    @case('readonly')
                        <label>{{ $field['label'] }}</label>
                        <div class="readonly">@if(!empty($field['download']))@if($value)<a href="{{ route($field['download'], $item->getKey()) }}" target="_blank" rel="noopener">Buka lampiran</a>@else — @endif @elseif(!empty($field['whatsapp']))<a href="https://wa.me/{{ preg_replace('/\D/', '', preg_replace('/^0/', '62', (string) $value)) }}" target="_blank" rel="noopener">{{ $value }}</a>@else{{ $value }}@endif</div>
                        @break

                    @case('textarea')
                        <label for="{{ $name }}">{{ $field['label'] }}@if($isRequired) <span style="color:#dc2626" aria-hidden="true">*</span>@endif</label>
                        <textarea id="{{ $name }}" name="{{ $name }}" @if(!empty($field['tall'])) style="min-height:175px" @endif @required($isRequired)>{{ $value }}</textarea>
                        @break

                    @case('lines')
                        <label for="{{ $name }}">{{ $field['label'] }}@if($isRequired) <span style="color:#dc2626" aria-hidden="true">*</span>@endif</label>
                        <textarea id="{{ $name }}" name="{{ $name }}" style="min-height:140px" @required($isRequired)>{{ is_array($value) ? implode("\n", $value) : $value }}</textarea>
                        @break

                    @case('select')
                        <label for="{{ $name }}">{{ $field['label'] }}@if($isRequired) <span style="color:#dc2626" aria-hidden="true">*</span>@endif</label>
                        <select id="{{ $name }}" name="{{ $name }}" @required($isRequired)>
                            @foreach($field['options'] instanceof \Closure ? $field['options']() : $field['options'] as $optVal => $optLabel)
                                <option value="{{ $optVal }}" @selected((string) $value === (string) $optVal)>{{ $optLabel }}</option>
                            @endforeach
                        </select>
                        @break

                    @case('image')
                        <label for="{{ $name }}_file">{{ $field['label'] }}@if($isRequired) <span style="color:#dc2626" aria-hidden="true">*</span>@endif</label>
                        <div class="grid2" @if($needsFileOrUrl) data-require-either="{{ $name }}" @endif>
                            <div>
                                @if(\App\Support\Uploads::enabled())
                                    <input type="file" id="{{ $name }}_file" name="{{ $name }}_file" accept="image/*" data-upload-file @required($needsFileOrUrl && blank($value))>
                                    <div class="hint">Upload JPG/PNG/WebP, maks. 8 MB.</div>
                                @else
                                    <div class="hint">Upload belum aktif. Bila ada tombol "Perbarui database" di atas, klik dulu. Tempel URL gambar di kolom sebelah.</div>
                                @endif
                            </div>
                            <div>
                                <input type="text" name="{{ $name }}" aria-label="URL {{ $field['label'] }}" placeholder="…atau tempel URL gambar"
                                       value="{{ $value }}" data-upload-url @required($needsFileOrUrl && ! \App\Support\Uploads::enabled())>
                            </div>
                        </div>
                        @if($item->{$name})<img src="{{ $item->{$name} }}" alt="" class="preview-img">@endif
                        @error($name.'_file')<div class="err">{{ $message }}</div>@enderror
                        @break

                    @case('file')
                        <label for="{{ $name }}_file">{{ $field['label'] }}@if($isRequired) <span style="color:#dc2626" aria-hidden="true">*</span>@endif</label>
                        <div class="grid2" @if($needsFileOrUrl) data-require-either="{{ $name }}" @endif>
                            <div>
                                @if(\App\Support\Uploads::enabled())
                                    <input type="file" id="{{ $name }}_file" name="{{ $name }}_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png" data-upload-file @required($needsFileOrUrl && blank($value))>
                                    <div class="hint">PDF/Office/gambar, maks. 10 MB.</div>
                                @else
                                    <div class="hint">Upload belum aktif di server ini. Isi path file di kolom sebelah.</div>
                                @endif
                            </div>
                            <div>
                                <input type="text" name="{{ $name }}" aria-label="Path atau URL {{ $field['label'] }}" placeholder="/dokumen/nama-file.pdf atau URL"
                                       value="{{ $value }}" data-upload-url @required($needsFileOrUrl && ! \App\Support\Uploads::enabled())>
                            </div>
                        </div>
                        @error($name.'_file')<div class="err">{{ $message }}</div>@enderror
                        @break

                    @default
                        <label for="{{ $name }}">{{ $field['label'] }}@if($isRequired) <span style="color:#dc2626" aria-hidden="true">*</span>@endif</label>
                        <input type="{{ $field['type'] }}" id="{{ $name }}" name="{{ $name }}"
                               value="{{ $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value }}"
                               @required($isRequired)>
                @endswitch
                @if(!empty($field['hint']))<div class="hint">{{ $field['hint'] }}</div>@endif
                @error($name)<div class="err">{{ $message }}</div>@enderror
            </div>
        @endforeach

        </div>
        <div class="form-footer">
            <a href="{{ route('admin.resource.index', $def['key']) }}" class="adm-btn adm-btn--ghost">Kembali</a>
            <button type="submit" class="adm-btn adm-btn--normal">Simpan</button>
        </div>
    </form>
</div>
</div>
@push('scripts')
<script>
document.querySelectorAll('[data-require-either]').forEach((group) => {
    const fileInput = group.querySelector('[data-upload-file]');
    const textInput = group.querySelector('[data-upload-url]');
    if (!fileInput || !textInput) return;
    const sync = () => {
        const hasUrl = textInput.value.trim() !== '';
        fileInput.required = !hasUrl;
    };
    textInput.addEventListener('input', sync);
    fileInput.addEventListener('change', sync);
    sync();
});
</script>
@endpush
@endsection
