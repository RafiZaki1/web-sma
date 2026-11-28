<?php

namespace App\Http\Controllers\Admin;

use App\Admin\AdminResources;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(Request $request, string $resource): View
    {
        $def = AdminResources::get($resource);
        $query = $def['model']::query();

        if ($term = $request->query('q')) {
            $query->where(function ($w) use ($def, $term) {
                foreach ($def['search'] as $col) {
                    $w->orWhere($col, 'like', "%{$term}%");
                }
            });
        }
        foreach ($def['order'] as [$col, $dir]) {
            $query->orderBy($col, $dir);
        }

        return view('admin.resource.index', [
            'def' => $def,
            'items' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function create(string $resource): View
    {
        $def = AdminResources::get($resource);
        abort_unless($def['creatable'], 404);

        $item = new $def['model'];
        foreach ($def['fields'] as $name => $field) {
            if (isset($field['default'])) {
                $item->{$name} = $field['default'];
            }
        }

        return view('admin.resource.form', compact('def', 'item'));
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $def = AdminResources::get($resource);
        abort_unless($def['creatable'], 404);

        $def['model']::create($this->validated($request, $def));

        return redirect()->route('admin.resource.index', $resource)->with('status', ucfirst($def['singular']).' berhasil ditambahkan.');
    }

    public function edit(string $resource, int $id): View
    {
        $def = AdminResources::get($resource);

        return view('admin.resource.form', ['def' => $def, 'item' => $def['model']::findOrFail($id)]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $def = AdminResources::get($resource);
        $item = $def['model']::findOrFail($id);
        $item->update($this->validated($request, $def, $item));

        return redirect()->route('admin.resource.index', $resource)->with('status', ucfirst($def['singular']).' berhasil diperbarui.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $def = AdminResources::get($resource);
        $item = $def['model']::findOrFail($id);

        foreach ($def['fields'] as $name => $field) {
            if ($field['type'] === 'image') {
                $this->deleteLocalImage($item->{$name});
            }
        }
        $item->delete();

        return redirect()->route('admin.resource.index', $resource)->with('status', ucfirst($def['singular']).' dihapus.');
    }

    private function validated(Request $request, array $def, ?Model $item = null): array
    {
        $rules = [];
        foreach ($def['fields'] as $name => $field) {
            if ($field['type'] === 'readonly') {
                continue;
            }
            if ($field['type'] === 'image') {
                $required = str_contains($field['rules'], 'required') && ! ($item && $item->{$name});
                $rules["{$name}_file"] = ['nullable', 'image', 'max:3072'];
                $rules[$name] = [$required ? "required_without:{$name}_file" : 'nullable', 'nullable', 'url', 'max:500'];
                continue;
            }
            $rules[$name] = str_replace('{id}', (string) ($item?->getKey() ?? 'NULL'), $field['rules']);
        }

        $data = $request->validate($rules);

        foreach ($def['fields'] as $name => $field) {
            if ($field['type'] === 'image') {
                unset($data["{$name}_file"]);
                if ($request->hasFile("{$name}_file")) {
                    $this->deleteLocalImage($item?->{$name});
                    $data[$name] = Storage::url($request->file("{$name}_file")->store($field['dir'], 'public'));
                } elseif (empty($data[$name])) {
                    unset($data[$name]);
                }
            }
            if ($field['type'] === 'lines' && isset($data[$name])) {
                $data[$name] = array_values(array_filter(array_map('trim', preg_split('/\R/', $data[$name]))));
            }
            if ($field['type'] === 'select' && array_key_exists($name, $data) && $data[$name] === null) {
                $data[$name] = '';
            }
        }

        return $data;
    }

    private function deleteLocalImage(?string $url): void
    {
        if ($url && str_starts_with($url, '/storage/')) {
            Storage::disk('public')->delete(Str::after($url, '/storage/'));
        }
    }
}
