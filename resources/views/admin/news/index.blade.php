@extends('admin.layout')

@section('title', 'Kelola Berita')

@section('content')
<div class="card">
    <div class="row">
        <h1 style="margin:0">Berita ({{ $news->total() }})</h1>
        <div class="actions">
            <form method="GET" class="actions">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul…" aria-label="Cari judul berita" style="width:200px">
                <select name="status" aria-label="Filter status" style="width:auto">
                    <option value="">Semua</option>
                    <option value="imported" @selected(request('status') === 'imported')>Hasil impor</option>
                    <option value="hidden" @selected(request('status') === 'hidden')>Disembunyikan</option>
                </select>
                <button class="btn btn-light" type="submit">Cari</button>
            </form>
            <form method="POST" action="{{ route('admin.news.import') }}">
                @csrf
                <button class="btn btn-light" type="submit" title="Ambil berita terbaru dari situs sekolah &amp; Google News">↻ Impor sekarang</button>
            </form>
            <a href="{{ route('admin.news.create') }}" class="btn">+ Tambah berita</a>
        </div>
    </div>

    <table>
        <thead>
            <tr><th class="hide-sm">Gambar</th><th>Judul</th><th class="hide-sm">Kategori</th><th>Tanggal</th><th class="hide-sm">Dibaca</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($news as $item)
            <tr>
                <td class="hide-sm"><img src="{{ $item->image_url }}" alt=""></td>
                <td>
                    <a href="{{ route('berita.show', $item->slug) }}" target="_blank" rel="noopener">{{ $item->title }}</a>
                    @if($item->is_featured) <span class="tag tag-star">Utama</span>@endif
                    @if(!$item->is_published) <span class="tag" style="background:#fde8e8;color:#912018">Disembunyikan</span>@endif
                    @if($item->source_url) <span class="tag">Impor: {{ $item->author }}</span>@endif
                </td>
                <td class="hide-sm"><span class="tag">{{ $item->category }}</span></td>
                <td>{{ $item->published_at->translatedFormat('d M Y') }}</td>
                <td class="hide-sm">{{ $item->views }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-light">Ubah</a>
                        <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada berita. <a href="{{ route('admin.news.create') }}">Tambah berita pertama</a>.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top:18px">{{ $news->links() }}</div>
</div>
@endsection
