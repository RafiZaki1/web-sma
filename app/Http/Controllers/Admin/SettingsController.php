<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Support\Uploads;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['values' => Setting::values(), 'fields' => $this->formFields()]);
    }

    public function editVisibility(): View
    {
        return view('admin.visibility', ['values' => Setting::values(), 'groups' => Setting::VISIBILITY, 'fields' => Setting::FIELDS]);
    }

    public function updateVisibility(Request $request): RedirectResponse
    {
        $keys = array_keys(array_merge(...array_values(Setting::VISIBILITY)));

        Setting::saveMany($request->validate(array_fill_keys($keys, 'nullable|in:0,1')));

        return back()->with('status', 'Tampilan situs disimpan.');
    }

    public function togglePpid(Request $request): RedirectResponse
    {
        $enabled = $request->boolean('show_ppid');
        Setting::saveMany(['show_ppid' => $enabled ? '1' : '0']);

        return back()->with('status', $enabled
            ? 'Halaman PPID & Informasi Publik diaktifkan dan tampil di website.'
            : 'Halaman PPID & Informasi Publik dinonaktifkan dan disembunyikan dari website.');
    }

    public function toggleGuruZoom(Request $request): RedirectResponse
    {
        $enabled = $request->boolean('guru_zoom_enabled');
        Setting::saveMany(['guru_zoom_enabled' => $enabled ? '1' : '0']);

        return back()->with('status', $enabled
            ? 'Kaca pembesar pada kartu Guru & Tendik diaktifkan.'
            : 'Kaca pembesar pada kartu Guru & Tendik dinonaktifkan.');
    }

    public function editSpmbLinks(): View
    {
        $spmb = \App\Support\Sekolah::spmbConfig();
        $vals = Setting::values();

        $jadwalDefault = collect($spmb['jadwal_tahun_lalu'] ?? [])
            ->map(fn ($r) => ($r['tanggal'] ?? '').' | '.($r['tahap'] ?? ''))
            ->implode("\n");

        $alurDefault = collect($spmb['alur'] ?? [])
            ->map(fn ($s) => ($s['judul'] ?? '').' | '.($s['isi'] ?? ''))
            ->implode("\n");

        return view('admin.spmb-links', [
            'values' => $vals,
            'spmb' => $spmb,
            'jadwalText' => trim((string) ($vals['spmb_jadwal_lines'] ?? '')) ?: $jadwalDefault,
            'alurText' => trim((string) ($vals['spmb_alur_lines'] ?? '')) ?: $alurDefault,
            'linkFields' => $this->spmbLinkFields(),
        ]);
    }

    public function updateSpmbLinks(Request $request): RedirectResponse
    {
        $rules = [
            'spmb_tahun' => 'required|string|max:20',
            'spmb_tahun_ajaran' => 'required|string|max:30',
            'spmb_daya_tampung' => 'required|string|max:20',
            'spmb_rombel' => 'required|string|max:20',
            'spmb_daya_tampung_tahun' => 'required|string|max:40',
            'spmb_status_jadwal' => 'required|string|max:120',
            'spmb_catatan_kuota' => 'nullable|string|max:500',
            'spmb_jadwal_lines' => 'nullable|string|max:4000',
            'spmb_alur_lines' => 'nullable|string|max:5000',
        ];
        foreach ($this->spmbLinkFields() as $key => $_) {
            $rules[$key] = 'nullable|url|max:500';
        }

        $data = $request->validate($rules);
        Setting::saveMany(array_map(fn ($v) => trim((string) ($v ?? '')), $data));

        return back()->with('status', 'Info, Jadwal, Alur, dan Link SPMB berhasil disimpan.');
    }

    /** Isian halaman Pengaturan Sekolah. Switch, beranda, profil, kelulusan & SPMB punya halaman sendiri. */
    private function formFields(): array
    {
        $dedicatedPrefixes = ['spmb_', 'hero_', 'home_', 'profil_', 'kelulusan_', 'alumni_', 'elearning_', 'cbt_', 'ppid_'];

        return array_filter(
            Setting::FIELDS,
            function ($field, $key) use ($dedicatedPrefixes) {
                if ($field[2] === 'switch' || $key === 'principal_verified') {
                    return false;
                }
                foreach ($dedicatedPrefixes as $prefix) {
                    if (str_starts_with($key, $prefix)) {
                        return false;
                    }
                }

                return true;
            },
            ARRAY_FILTER_USE_BOTH
        );
    }

    private function spmbLinkFields(): array
    {
        return array_filter(
            Setting::FIELDS,
            fn ($field, $key) => str_starts_with($key, 'spmb_') && $field[2] === 'url',
            ARRAY_FILTER_USE_BOTH
        );
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach ($this->formFields() as $key => [, , $type]) {
            $rules[$key] = match ($type) {
                'url' => 'nullable|url|max:500',
                'image' => 'nullable|string|max:500|starts_with:/,https://',
                'textarea' => 'nullable|string|max:5000',
                default => 'nullable|string|max:1000',
            };
            if ($type === 'image') {
                $rules["{$key}_file"] = 'nullable|image|max:8192';
            }
        }

        $data = $request->validate($rules);

        foreach (Setting::FIELDS as $key => [, , $type]) {
            if ($type !== 'image') {
                continue;
            }
            if ($request->hasFile("{$key}_file")) {
                $data[$key] = Uploads::storeImage($request->file("{$key}_file"), 'settings');
            }
            unset($data["{$key}_file"]);
        }

        Setting::saveMany($data);

        return back()->with('status', 'Pengaturan sekolah disimpan.');
    }

    public function importNews(): RedirectResponse
    {
        Artisan::call('news:import');

        return back()->with('status', trim(Artisan::output()) ?: 'Impor berita selesai.');
    }
}
