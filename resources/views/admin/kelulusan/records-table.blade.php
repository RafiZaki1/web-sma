    <!-- Tabel Data Tersimpan (Mengikuti pola standar .tablelist panel admin) -->
    <section class="app-card tablelist">
        <div class="tablelist__toolbar">
            <form method="GET" action="{{ route('admin.kelulusan.index') }}" class="tablelist__filters">
                <div class="search-wrap">
                    <x-admin.icon name="search" :size="18" />
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, NIS, atau status…" aria-label="Cari data kelulusan">
                </div>
                @if(!empty($statusOptions))
                    <select name="status" aria-label="Filter status kelulusan" onchange="this.form.submit()">
                        <option value="">Semua status</option>
                        @foreach($statusOptions as $stOpt)
                            <option value="{{ $stOpt }}" @selected($statusFilter === $stOpt)>{{ $stOpt }}</option>
                        @endforeach
                    </select>
                @endif
                @if(!empty($classOptions))
                    <select name="kelas" aria-label="Filter kelas" onchange="this.form.submit()">
                        <option value="">Semua kelas</option>
                        @foreach($classOptions as $clsOpt)
                            <option value="{{ $clsOpt }}" @selected($classFilter === $clsOpt)>Kelas {{ $clsOpt }}</option>
                        @endforeach
                    </select>
                @endif
                <button type="submit" class="adm-btn adm-btn--ghost">Cari</button>
                @if($q !== '' || $statusFilter !== '' || $classFilter !== '')
                    <a href="{{ route('admin.kelulusan.index') }}" class="adm-btn adm-btn--ghost">Reset</a>
                @endif
            </form>

            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                <span class="tablelist__count">
                    @if($records && $records->total() !== $totalCount)
                        {{ number_format($records->total()) }} dari {{ number_format($totalCount) }} siswa
                    @else
                        {{ number_format($totalCount) }} siswa
                    @endif
                </span>
                @if($totalCount > 0)
                    <form method="POST" action="{{ route('admin.kelulusan.clear') }}" onsubmit="return confirm('Kosongkan seluruh data kelulusan siswa? Tindakan ini tidak bisa dibatalkan.')" style="margin:0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="adm-btn adm-btn--danger" style="min-height:40px;padding:0 14px;font-size:13.5px">Kosongkan semua</button>
                    </form>
                @endif
            </div>
        </div>

        @if($columns)
            <div style="padding:10px 18px;border-bottom:1px solid var(--app-border);background:#FAFCFF;font-size:13px;color:var(--app-muted)">
                Kolom aktif dari file:
                @foreach($columns as $col)
                    <span class="badge badge--blue" style="margin-left:4px">{{ $col }}</span>
                @endforeach
            </div>
        @endif

        <div class="tablelist__scroll">
            <table>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Status</th>
                        <th>Detail Data dari File</th>
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                @if(! $tableReady)
                    <tr><td colspan="5" class="tablelist__empty">Database perlu diperbarui. Klik tombol <strong>Perbarui database</strong> di bagian atas.</td></tr>
                @elseif($records && $records->count() > 0)
                    @foreach($records as $rec)
                        @php
                            $upper = mb_strtoupper(trim($rec->status));
                            $badgeClass = (str_contains($upper, 'TIDAK') || str_contains($upper, 'BELUM') || str_contains($upper, 'GAGAL'))
                                ? 'badge--red'
                                : (str_contains($upper, 'LULUS') ? 'badge--green' : 'badge--blue');
                        @endphp
                        <tr>
                            <td class="num" style="font-weight:700;white-space:nowrap">{{ $rec->nis }}</td>
                            <td><span class="tablelist__title">{{ $rec->name }}</span></td>
                            <td><span class="badge {{ $badgeClass }}">{{ $rec->status }}</span></td>
                            <td>
                                <div class="tablelist__tags" style="margin-top:0">
                                    @foreach(($rec->attributes_json ?? []) as $k => $v)
                                        @if(! in_array(mb_strtolower($k), ['nis', 'nama', 'status'], true))
                                            <span class="badge badge--gray"><strong style="color:var(--app-text)">{{ $k }}:</strong> {{ \Illuminate\Support\Str::limit((string) $v, 48) }}</span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <form method="POST" action="{{ route('admin.kelulusan.destroy', $rec) }}" onsubmit="return confirm('Hapus data {{ $rec->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-icon-btn adm-icon-btn--danger" aria-label="Hapus {{ $rec->name }}" title="Hapus">
                                            <x-admin.icon name="trash" :size="18" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr><td colspan="5" class="tablelist__empty">Belum ada data kelulusan yang diunggah. Unggah file Excel (.xlsx), CSV, atau PDF di atas.</td></tr>
                @endif
                </tbody>
            </table>
        </div>

        @if($records && $records->hasPages())
            <div class="tablelist__foot">{{ $records->links('admin.partials.pagination') }}</div>
        @endif
    </section>
