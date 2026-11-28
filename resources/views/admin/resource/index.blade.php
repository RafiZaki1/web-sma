@extends('admin.layout')

@section('title', $def['label'])

@section('content')
<div class="card">
    <div class="row">
        <h1 style="margin:0">{{ $def['label'] }} ({{ $items->total() }})</h1>
        <div class="actions">
            <form method="GET" class="actions">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari…" aria-label="Cari {{ $def['label'] }}" style="width:220px">
                <button class="btn btn-light" type="submit">Cari</button>
            </form>
            @if($def['creatable'])
                <a href="{{ route('admin.resource.create', $def['key']) }}" class="btn">+ Tambah {{ $def['singular'] }}</a>
            @endif
        </div>
    </div>

    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                @foreach($def['columns'] as $col => $heading)<th>{{ $heading }}</th>@endforeach
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
            <tr>
                @foreach($def['columns'] as $col => $heading)
                    @php($val = $item->{$col})
                    <td>
                        @if(($def['fields'][$col]['type'] ?? null) === 'image')
                            <img src="{{ $val }}" alt="">
                        @elseif($val instanceof \DateTimeInterface)
                            {{ $val->translatedFormat('d M Y') }}
                        @elseif($col === 'status')
                            <span class="tag {{ $val === 'Baru' ? 'tag-star' : '' }}">{{ $val }}</span>
                        @else
                            {{ \Illuminate\Support\Str::limit((string) $val, 70) }}
                        @endif
                    </td>
                @endforeach
                <td>
                    <div class="actions">
                        <a href="{{ route('admin.resource.edit', [$def['key'], $item->id]) }}" class="btn btn-light">{{ $def['creatable'] ? 'Ubah' : 'Buka' }}</a>
                        <form method="POST" action="{{ route('admin.resource.destroy', [$def['key'], $item->id]) }}" onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($def['columns']) + 1 }}">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>

    <div style="margin-top:18px">{{ $items->links() }}</div>
</div>
@endsection
