<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use App\Support\Uploads;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_urls_do_not_depend_on_the_host(): void
    {
        $this->assertSame('/storage/news/a.png', Storage::disk('public')->url('news/a.png'));
    }

    public function test_uploaded_news_photo_is_saved_as_relative_url_and_deleted_with_the_news(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post('/admin/berita', [
            'title' => 'Foto uji', 'category' => 'Sekolah', 'source' => 'manual', 'excerpt' => 'Ringkas', 'content' => 'Isi',
            'author' => 'Humas', 'published_at' => now()->toDateString(), 'image' => UploadedFile::fake()->image('a.png'), 'is_published' => '1',
        ])->assertSessionHasNoErrors();

        $news = News::where('title', 'Foto uji')->firstOrFail();
        $this->assertStringStartsWith('/storage/news/', $news->image_url);
        $file = substr($news->image_url, strlen('/storage/'));
        Storage::disk('public')->assertExists($file);

        $this->delete("/admin/berita/{$news->id}");

        Storage::disk('public')->assertMissing($file);
    }

    public function test_migration_rewrites_old_localhost_urls_only(): void
    {
        $base = ['category' => 'Sekolah', 'source' => 'manual', 'excerpt' => 'x', 'content' => 'x', 'author' => 'x', 'is_published' => true, 'published_at' => now()];
        $local = News::create($base + ['title' => 'a', 'slug' => 'a', 'image_url' => 'http://127.0.0.1:8000/storage/news/a.png']);
        $remote = News::create($base + ['title' => 'b', 'slug' => 'b', 'image_url' => 'https://cdn.example.com/storage/news/b.png']);

        (require database_path('migrations/2026_12_08_110000_make_upload_urls_relative.php'))->up();

        $this->assertSame('/storage/news/a.png', $local->refresh()->image_url);
        $this->assertSame('https://cdn.example.com/storage/news/b.png', $remote->refresh()->image_url);
    }

    public function test_large_photo_is_resized_to_webp(): void
    {
        Storage::fake('public');

        $url = Uploads::storeImage(UploadedFile::fake()->image('besar.jpg', 4000, 3000), 'news');

        $this->assertStringEndsWith('.webp', $url);
        [$width, $height] = getimagesizefromstring(Storage::disk('public')->get(substr($url, strlen('/storage/'))));
        $this->assertSame([1600, 1200], [$width, $height]);
    }

    public function test_image_url_that_browsers_would_block_is_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/galeri', ['title' => 'x', 'category' => 'Kegiatan', 'image_url' => 'http://contoh.test/a.jpg'])
            ->assertSessionHasErrors('image_url');
    }
}
