<!-- 1b. Stempel Bulat Hero & Daftar Link Tujuan -->
<section class="app-card">
    <div class="card-pad grid2">
        <h2 class="form-section span-all">Stempel Bulat Hero &amp; Link Tujuan</h2>

        <div class="field span-all">
            <label class="check">
                <input type="hidden" name="hero_stamp_show" value="0">
                <input type="checkbox" name="hero_stamp_show" value="1" @checked(old('hero_stamp_show', $values['hero_stamp_show']) !== '0')>
                <span>
                    <strong>Tampilkan stempel kuning bulat di pojok kanan atas Hero</strong>
                    <span class="hint" style="display:block;margin-top:2px">Hilangkan centang jika stempel ingin disembunyikan sementara dari beranda.</span>
                </span>
            </label>
        </div>

        <div class="field">
            <label for="hero_stamp_top">Baris atas stempel</label>
            <input id="hero_stamp_top" type="text" name="hero_stamp_top" value="{{ old('hero_stamp_top', $values['hero_stamp_top']) }}" maxlength="40" placeholder="Pendaftaran">
        </div>
        <div class="field">
            <label for="hero_stamp_main">Baris tengah stempel (opsional)</label>
            <input id="hero_stamp_main" type="text" name="hero_stamp_main" value="{{ old('hero_stamp_main', $values['hero_stamp_main']) }}" maxlength="40" placeholder="Kosong = otomatis ikut Tahun SPMB (SPMB {{ \App\Support\Sekolah::spmbConfig()['tahun'] }})">
        </div>
        <div class="field span-all">
            <label for="hero_stamp_bottom">Baris bawah stempel</label>
            <input id="hero_stamp_bottom" type="text" name="hero_stamp_bottom" value="{{ old('hero_stamp_bottom', $values['hero_stamp_bottom']) }}" maxlength="40" placeholder="segera dibuka">
        </div>

        <div class="field span-all" style="margin-bottom:0">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:8px">
                <div>
                    <label style="margin:0">Daftar Link Tujuan Stempel</label>
                    <div class="hint" style="margin-top:2px">Tambahkan link baru (misal Portal SPMB Jatim) lalu aktifkan link yang dipakai dan nonaktifkan link lama. Jika semua link nonaktif, stempel tampil tanpa mengarah ke link mana pun.</div>
                </div>
                <button type="button" class="adm-btn adm-btn--ghost" id="btn-add-stamp-link">
                    <x-admin.icon name="plus" :size="16" />Tambah Link Baru
                </button>
            </div>
            @error('stamp_links.*.url')<div class="err" style="margin-bottom:8px">URL harus diawali dengan <code>/</code> atau <code>https://</code>.</div>@enderror

            <div class="tablelist__scroll" style="border:1px solid var(--border,#e2e8f0);border-radius:12px">
                <table>
                    <thead>
                        <tr>
                            <th>Nama / Label Link</th>
                            <th>URL Tujuan (/spmb atau https://...)</th>
                            <th style="width:140px">Status</th>
                            <th style="width:60px"><span class="sr-only">Hapus</span></th>
                        </tr>
                    </thead>
                    <tbody id="stamp-links-body">
                        @foreach($stampLinks as $idx => $link)
                            <tr data-stamp-row>
                                <td><input type="text" name="stamp_links[{{ $idx }}][label]" value="{{ $link['label'] }}" placeholder="Mis. Portal SPMB Jatim" maxlength="100"></td>
                                <td><input type="text" name="stamp_links[{{ $idx }}][url]" value="{{ $link['url'] }}" placeholder="https://spmbjatim.net/ atau /spmb" maxlength="500"></td>
                                <td>
                                    <select name="stamp_links[{{ $idx }}][active]" class="status-select status-select--{{ $link['active'] ? 'green' : 'gray' }}" data-stamp-status>
                                        <option value="1" @selected($link['active'])>Aktif</option>
                                        <option value="0" @selected(! $link['active'])>Nonaktif</option>
                                    </select>
                                </td>
                                <td style="text-align:center">
                                    <button type="button" class="adm-icon-btn adm-icon-btn--danger" data-remove-stamp-row aria-label="Hapus link" title="Hapus link">
                                        <x-admin.icon name="trash" :size="16" />
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script>
(() => {
    const tbody = document.getElementById('stamp-links-body');
    const addBtn = document.getElementById('btn-add-stamp-link');
    if (!tbody || !addBtn) return;
    let nextIdx = tbody.querySelectorAll('[data-stamp-row]').length;

    const syncSelectStyle = (sel) => {
        sel.classList.toggle('status-select--green', sel.value === '1');
        sel.classList.toggle('status-select--gray', sel.value !== '1');
    };

    tbody.addEventListener('change', (e) => {
        const sel = e.target.closest('[data-stamp-status]');
        if (!sel) return;
        if (sel.value === '1') {
            tbody.querySelectorAll('[data-stamp-status]').forEach((other) => {
                if (other !== sel) { other.value = '0'; syncSelectStyle(other); }
            });
        }
        syncSelectStyle(sel);
    });

    tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-remove-stamp-row]');
        if (btn) btn.closest('[data-stamp-row]')?.remove();
    });

    addBtn.addEventListener('click', () => {
        const i = nextIdx++;
        const tr = document.createElement('tr');
        tr.setAttribute('data-stamp-row', '');
        tr.innerHTML = `
            <td><input type="text" name="stamp_links[${i}][label]" placeholder="Mis. Portal SPMB Jatim" maxlength="100"></td>
            <td><input type="text" name="stamp_links[${i}][url]" placeholder="https://spmbjatim.net/ atau /spmb" maxlength="500"></td>
            <td>
                <select name="stamp_links[${i}][active]" class="status-select status-select--gray" data-stamp-status>
                    <option value="1">Aktif</option>
                    <option value="0" selected>Nonaktif</option>
                </select>
            </td>
            <td style="text-align:center">
                <button type="button" class="adm-icon-btn adm-icon-btn--danger" data-remove-stamp-row aria-label="Hapus link" title="Hapus link">&times;</button>
            </td>`;
        tbody.appendChild(tr);
        tr.querySelector('input')?.focus();
    });
})();
</script>
