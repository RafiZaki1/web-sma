<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NewsController extends Controller
{
    public const CATEGORIES = ['Sekolah', 'Akademik', 'Kesiswaan', 'Prestasi', 'Adiwiyata', 'Pengumuman'];
    public const SOURCES = ['manual' => 'Redaksi Humas', 'instagram' => 'Instagram', 'media' => 'Liputan Media'];

    public function index(Request $request): View
    {
        $news = News::query()
            ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->when($request->query('status') === 'hidden', fn ($q) => $q->where('is_published', false))
            ->when($request->query('status') === 'imported', fn ($q) => $q->whereNotNull('source_url'))
            ->orderByDesc('published_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.news.index', compact('news'));
    }

    public function create(): View
    {
        return view('admin.news.form', ['news' => new News(['published_at' => now(), 'source' => 'manual', 'author' => 'Tim Humas Smansa', 'is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title']);

        $news = News::create($data);
        $this->syncFeatured($news);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', compact('news'));
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $data = $this->validated($request, $news);
        $news->update($data);
        $this->syncFeatured($news);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deleteLocalImage($news->image_url);
        $news->delete();

        return redirect()->route('admin.news.index')->with('status', 'Berita dihapus.');
    }

    private function validated(Request $request, ?News $news = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'source' => ['required', Rule::in(array_keys(self::SOURCES))],
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'author' => 'required|string|max:120',
            'published_at' => 'required|date',
            'image' => [$news ? 'nullable' : 'required_without:image_url', 'nullable', 'image', 'max:3072'],
            'image_url' => 'nullable|url|max:500',
            'source_url' => 'nullable|url|max:1000',
            'image_credit' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            if ($news) {
                $this->deleteLocalImage($news->image_url);
            }
            $data['image_url'] = Storage::url($request->file('image')->store('news', 'public'));
        } elseif (empty($data['image_url'])) {
            unset($data['image_url']);
        }

        unset($data['image']);
        $data['content'] = HtmlSanitizer::clean($data['content']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    private function syncFeatured(News $news): void
    {
        if ($news->is_featured) {
            News::where('id', '!=', $news->id)->update(['is_featured' => false]);
        }
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $i = 2;
        while (News::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    private function deleteLocalImage(?string $url): void
    {
        if ($url && str_starts_with($url, '/storage/')) {
            Storage::disk('public')->delete(Str::after($url, '/storage/'));
        }
    }
}
