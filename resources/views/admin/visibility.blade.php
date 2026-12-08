@extends('admin.layout')

@section('title', 'Tampil / Sembunyikan')

@section('content')
<div class="stack">
<div class="pagetitle">
    <div>
        <h1 class="pagetitle__title">Tampil / Sembunyikan</h1>
        <p class="pagetitle__subtitle">Centang berarti tampil di website. Hilangkan centang untuk menyembunyikan, tata letak menyesuaikan sendiri.</p>
    </div>
</div>
<div class="app-card form-card">
    <form method="POST" action="{{ route('admin.visibility.update') }}">
        @csrf @method('PUT')
        <div class="card-pad stack">
            @foreach($groups as $group => $items)
                <fieldset style="border:0;padding:0;margin:0">
                    <legend style="font-weight:700;margin-bottom:10px">{{ $group }}</legend>
                    <div style="display:grid;gap:10px">
                        @foreach($items as $key => $description)
                            <label class="check">
                                <input type="hidden" name="{{ $key }}" value="0">
                                <input type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $values[$key]) !== '0')>
                                <span><strong>{{ $fields[$key][0] }}</strong><span class="hint" style="display:block;margin-top:2px">{{ $description }}</span></span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>
        <div class="form-footer">
            <button type="submit" class="adm-btn adm-btn--normal">Simpan tampilan</button>
        </div>
    </form>
</div>
</div>
@endsection
