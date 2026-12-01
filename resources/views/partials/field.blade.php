{{--
    Kolom formulir dengan label terhubung, pesan error, dan autocomplete.
    Parameter: name, label, type (text|email|tel|number|textarea|select), required, max, autocomplete,
               inputmode, hint, options (untuk select: value => label), rows, value,
               minlength, pattern + patternMessage, requiredIf (nama checkbox yang membuat kolom ini wajib),
               placeholder. Atribut ini juga dipakai validasi formulir demo di browser (resources/js/forms.js).
--}}
@php
    $type = $type ?? 'text';
    $id = 'f-'.$name;
    $describedBy = trim((!empty($hint) ? $id.'-hint ' : '').($errors->has($name) ? $id.'-err' : ''));
    $current = old($name, $value ?? '');
    $extra = trim(
        (!empty($minlength) ? ' minlength="'.(int) $minlength.'"' : '')
        .(!empty($pattern) ? ' pattern="'.e($pattern).'"' : '')
        .(!empty($patternMessage) ? ' data-pattern-msg="'.e($patternMessage).'"' : '')
        .(!empty($requiredIf) ? ' data-required-if="'.e($requiredIf).'"' : '')
        .(!empty($placeholder) ? ' placeholder="'.e($placeholder).'"' : '')
    );
@endphp
<div class="form-group">
    <label for="{{ $id }}">{{ $label }}</label>
    @if($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" class="form-input" rows="{{ $rows ?? 5 }}"
            @if(!empty($required)) required @endif @if(!empty($max)) maxlength="{{ $max }}" @endif {!! $extra !!}
            @if($errors->has($name)) aria-invalid="true" @endif @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>{{ $current }}</textarea>
    @elseif($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" class="form-input" @if(!empty($required)) required @endif
            @if($errors->has($name)) aria-invalid="true" @endif @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
            <option value="">Pilih…</option>
            @foreach($options as $optValue => $optLabel)
                <option value="{{ $optValue }}" @selected((string) $current === (string) $optValue)>{{ $optLabel }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" class="form-input" value="{{ $current }}"
            @if(!empty($required)) required @endif @if(!empty($max)) maxlength="{{ $max }}" @endif
            @if(!empty($autocomplete)) autocomplete="{{ $autocomplete }}" @endif @if(!empty($inputmode)) inputmode="{{ $inputmode }}" @endif
            @if(isset($min)) min="{{ $min }}" @endif @if(isset($maxValue)) max="{{ $maxValue }}" @endif {!! $extra !!}
            @if($errors->has($name)) aria-invalid="true" @endif @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
    @endif
    @if(!empty($hint))<small id="{{ $id }}-hint" class="field-hint">{{ $hint }}</small>@endif
    @error($name)<small id="{{ $id }}-err" class="field-error">{{ $message }}</small>@enderror
</div>
