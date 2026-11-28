<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['values' => Setting::values(), 'fields' => Setting::FIELDS]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (Setting::FIELDS as $key => [, , $type]) {
            $rules[$key] = match ($type) {
                'url' => 'nullable|url|max:500',
                'image' => 'nullable|string|max:500',
                'textarea' => 'nullable|string|max:5000',
                default => 'nullable|string|max:1000',
            };
            if ($type === 'image') {
                $rules["{$key}_file"] = 'nullable|image|max:3072';
            }
        }

        $data = $request->validate($rules);

        foreach (Setting::FIELDS as $key => [, , $type]) {
            if ($type !== 'image') {
                continue;
            }
            if ($request->hasFile("{$key}_file")) {
                $data[$key] = Storage::url($request->file("{$key}_file")->store('settings', 'public'));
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
