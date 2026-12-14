<?php

namespace App\Http\Controllers\Admin;

use App\Admin\AdminResources;
use App\Http\Controllers\Controller;
use App\Support\Search;
use App\Support\Uploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(Request $request, string $resource): View|RedirectResponse
    {
        $def = AdminResources::get($resource);
        $table = (new $def['model'])->getTable();
        if (! Schema::hasTable($table)) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Tabel "'.$def['label'].'" belum dibuat. Klik tombol "Perbarui database" di bawah untuk mengaktifkannya.');
        }

        $query = $def['model']::query();

        if ($term = $request->query('q')) {
            Search::any($query, $def['search'], $term);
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

    public function updateStatus(Request $request, string $resource, int $id): RedirectResponse
    {
        $def = AdminResources::get($resource);
        $column = $request->has('is_active') ? 'is_active' : 'status';
        $field = $def['fields'][$column] ?? null;
        abort_unless($field && ($field['type'] ?? null) === 'select', 404);

        $item = $def['model']::findOrFail($id);
        $rules = $column === 'is_active' ? 'required|boolean' : $field['rules'];
        $data = $request->validate([$column => $rules]);
        $item->update([$column => $column === 'is_active' ? (bool) $data[$column] : $data[$column]]);

        $label = $column === 'is_active'
            ? ((bool) $data[$column] ? 'Aktif' : 'Nonaktif')
            : $data[$column];

        return back()->with('status', 'Status berhasil diubah menjadi '.$label.'.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $def = AdminResources::get($resource);
        $item = $def['model']::findOrFail($id);

        foreach ($def['fields'] as $name => $field) {
            if (in_array($field['type'], ['image', 'file'], true)) {
                Uploads::delete($item->{$name});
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
            if (in_array($field['type'], ['image', 'file'], true)) {
                $required = str_contains($field['rules'], 'required') && ! ($item && $item->{$name});
                $rules["{$name}_file"] = $field['type'] === 'image'
                    ? ['nullable', 'image', 'max:8192']
                    : ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png', 'max:10240'];
                $rules[$name] = [$required ? "required_without:{$name}_file" : 'nullable', 'nullable', 'string', 'max:500', 'starts_with:/,https://'];
                continue;
            }
            $rules[$name] = is_string($field['rules'])
                ? str_replace('{id}', (string) ($item?->getKey() ?? 'NULL'), $field['rules'])
                : $field['rules'];
        }

        $data = $request->validate($rules);

        foreach ($def['fields'] as $name => $field) {
            if (in_array($field['type'], ['image', 'file'], true)) {
                unset($data["{$name}_file"]);
                if ($request->hasFile("{$name}_file")) {
                    Uploads::delete($item?->{$name});
                    // Dokumen disimpan utuh; hanya kolom gambar yang dikecilkan.
                    $data[$name] = $field['type'] === 'image'
                        ? Uploads::storeImage($request->file("{$name}_file"), $field['dir'])
                        : Uploads::store($request->file("{$name}_file"), $field['dir']);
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
}
