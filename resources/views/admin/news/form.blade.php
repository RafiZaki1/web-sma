@extends('admin.layout')

@php($editing = $news->exists)
@section('title', $editing ? 'Ubah Berita' : 'Tambah Berita')

@section('content')
<div class="stack">
<div class="pagetitle">
    <div>
        <a href="{{ route('admin.news.index') }}" class="pagetitle__crumb"><x-admin.icon name="back" :size="16" />Berita</a>
        <h1 class="pagetitle__title">{{ $editing ? 'Ubah berita' : 'Tambah berita' }}</h1>
    </div>
    @if($editing)
        <div class="pagetitle__action"><a href="{{ route('berita.show', $news->slug) }}" target="_blank" rel="noopener" class="adm-btn adm-btn--ghost"><x-admin.icon name="eye" :size="18" />Lihat di situs</a></div>
    @endif
</div>
<div class="app-card form-card">

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.news.update', $news) : route('admin.news.store') }}">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="card-pad">

        <div class="field">
            <label for="title">Judul</label>
            <input type="text" id="title" name="title" value="{{ old('title', $news->title) }}" required maxlength="255">
            @error('title')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="grid2">
            <div class="field">
                <label for="category">Kategori</label>
                <select id="category" name="category" required>
                    @foreach(\App\Http\Controllers\Admin\NewsController::categories($news->category) as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $news->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <div class="hint">Menentukan halaman Program tempat berita ikut tampil: Akademik → Kurikulum; Kesiswaan; Humas, Sekolah, Adiwiyata → Humas; Administrasi.</div>
            </div>
            <div class="field">
                <label for="source">Sumber</label>
                <select id="source" name="source" required>
                    @foreach(\App\Http\Controllers\Admin\NewsController::SOURCES as $val => $label)
                        <option value="{{ $val }}" @selected(old('source', $news->source) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="author">Penulis</label>
                <input type="text" id="author" name="author" value="{{ old('author', $news->author) }}" required maxlength="120">
                @error('author')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="published_at">Tanggal terbit</label>
                <input type="date" id="published_at" name="published_at" value="{{ old('published_at', optional($news->published_at)->format('Y-m-d')) }}" required>
                @error('published_at')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="field">
            <label for="excerpt">Ringkasan</label>
            <textarea id="excerpt" name="excerpt" maxlength="500" required>{{ old('excerpt', $news->excerpt) }}</textarea>
            <div class="hint">Tampil di kartu berita dan deskripsi mesin pencari. Maks. 500 karakter.</div>
            @error('excerpt')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="content">Isi berita</label>
            <textarea id="content" name="content" style="min-height:260px" required>{{ old('content', $news->content) }}</textarea>
            <div class="hint">Boleh HTML sederhana: &lt;p&gt;, &lt;b&gt;, &lt;a&gt;, &lt;ul&gt;. Tag lain dibuang saat disimpan.</div>
            @error('content')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="grid2">
            <div class="field">
                <label for="image">Upload gambar</label>
                @if(\App\Support\Uploads::enabled())
                    <input type="file" id="image" name="image" accept="image/*">
                    <div class="hint">JPG/PNG/WebP, maks. 8 MB.{{ $editing ? ' Kosongkan jika tidak diganti.' : '' }}</div>
                @else
                    <div class="hint">Upload belum aktif. Bila ada tombol "Perbarui database" di atas, klik dulu. Tempel URL gambar di kolom sebelah.</div>
                @endif
                @error('image')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="image_url">…atau URL gambar</label>
                <input type="text" id="image_url" name="image_url" value="{{ old('image_url', $news->image_url) }}" placeholder="https://… atau /images/…">
                @error('image_url')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="field">
            <label for="image_credit">Keterangan &amp; sumber foto</label>
            <input type="text" id="image_credit" name="image_credit" value="{{ old('image_credit', $news->image_credit) }}" maxlength="255" placeholder="Contoh: Tim voli putri dengan trofi juara. Foto: Radar Mojokerto">
            <div class="hint">Tampil di bawah foto. Cantumkan sumber jika foto diambil dari media lain.</div>
            @error('image_credit')<div class="err">{{ $message }}</div>@enderror
        </div>
        @if($editing && $news->image_url)
            <p class="hint">Gambar saat ini:</p>
            <img src="{{ $news->image_url }}" alt="" class="preview-img" style="margin:0 0 18px">
        @endif

        <div class="field">
            <label for="source_url">URL sumber asli (opsional)</label>
            <input type="url" id="source_url" name="source_url" value="{{ old('source_url', $news->source_url) }}" placeholder="https://">
            <div class="hint">Terisi otomatis untuk berita hasil impor. Dipakai agar berita yang sama tidak diimpor dua kali.</div>
            @error('source_url')<div class="err">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label class="check">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $news->is_published ?? true))>
                Tampilkan di situs (hilangkan centang untuk menyembunyikan)
            </label>
        </div>

        <div class="field">
            <label class="check">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $news->is_featured))>
                Jadikan berita utama di beranda (menggantikan berita utama sebelumnya)
            </label>
        </div>

        </div>
        <div class="form-footer">
            <a href="{{ route('admin.news.index') }}" class="adm-btn adm-btn--ghost">Batal</a>
            <button type="submit" class="adm-btn adm-btn--normal">Simpan berita</button>
        </div>
    </form>
</div>
</div>
@endsection
