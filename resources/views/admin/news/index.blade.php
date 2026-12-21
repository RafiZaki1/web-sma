@extends('admin.layout')

@section('title', 'Kelola Berita')

@section('content')
<div class="stack">
    <div class="pagetitle">
        <div>
            <h1 class="pagetitle__title">Berita</h1>
            <p class="pagetitle__subtitle">Tulis berita sekolah atau impor otomatis dari situs sekolah &amp; Google News.</p>
        </div>
        <div class="pagetitle__action">
            <form method="POST" action="{{ route('admin.news.import') }}">
                @csrf
                <button class="adm-btn adm-btn--ghost" type="submit" title="Ambil berita terbaru dari situs sekolah &amp; Google News"><x-admin.icon name="refresh" :size="18" />Impor sekarang</button>
            </form>
            <a href="{{ route('admin.news.create') }}" class="adm-btn adm-btn--normal"><x-admin.icon name="plus" :size="18" />Tambah berita</a>
        </div>
    </div>

    <section class="app-card tablelist">
        <form method="GET" class="tablelist__toolbar">
            <div class="tablelist__filters">
                <div class="search-wrap">
                    <x-admin.icon name="search" :size="18" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul berita…" aria-label="Cari judul berita">
                </div>
                <select name="status" aria-label="Filter status" onchange="this.form.submit()">
                    <option value="">Semua berita</option>
                    <option value="imported" @selected(request('status') === 'imported')>Hasil impor</option>
                    <option value="hidden" @selected(request('status') === 'hidden')>Disembunyikan</option>
                </select>
                <button class="adm-btn adm-btn--ghost" type="submit">Cari</button>
            </div>
            <span class="tablelist__count">{{ $news->total() }} berita</span>
        </form>

        <div class="tablelist__scroll">
            <table>
                <thead>
                    <tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Dibaca</th><th><span class="sr-only">Aksi</span></th></tr>
                </thead>
                <tbody>
                @forelse($news as $item)
                    <tr>
                        <td><img class="thumb" src="{{ $item->image_url }}" alt="" loading="lazy"></td>
                        <td>
                            <a class="tablelist__title" href="{{ route('berita.show', $item->slug) }}" target="_blank" rel="noopener">{{ $item->title }}</a>
                            @if($item->is_featured || !$item->is_published || ($item->source_url && !$item->isLegacySiteSource()))
                                <div class="tablelist__tags">
                                    @if($item->is_featured)<span class="badge badge--amber">Berita utama</span>@endif
                                    @if(!$item->is_published)<span class="badge badge--red">Disembunyikan</span>@endif
                                    @if($item->source_url && !$item->isLegacySiteSource())<span class="badge badge--gray">Impor: {{ $item->author }}</span>@endif
                                </div>
                            @endif
                        </td>
                        <td><span class="badge badge--blue">{{ $item->category }}</span></td>
                        <td class="num" style="white-space:nowrap">{{ $item->published_at->translatedFormat('d M Y') }}</td>
                        <td class="num">{{ number_format($item->views, 0, ',', '.') }}</td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.news.edit', $item) }}" class="adm-icon-btn" aria-label="Ubah {{ $item->title }}" title="Ubah"><x-admin.icon name="pencil" :size="18" /></a>
                                <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button class="adm-icon-btn adm-icon-btn--danger" type="submit" aria-label="Hapus {{ $item->title }}" title="Hapus"><x-admin.icon name="trash" :size="18" /></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="tablelist__empty">Belum ada berita. <a href="{{ route('admin.news.create') }}">Tambah berita pertama</a>.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($news->hasPages())<div class="tablelist__foot">{{ $news->links('admin.partials.pagination') }}</div>@endif
    </section>
</div>
@endsection
