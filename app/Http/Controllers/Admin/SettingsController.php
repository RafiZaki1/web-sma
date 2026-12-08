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

    /** Isian halaman Pengaturan Sekolah. Switch tampil/sembunyi punya halaman sendiri. */
    private function formFields(): array
    {
        return array_filter(Setting::FIELDS, fn ($field) => $field[2] !== 'switch');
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
