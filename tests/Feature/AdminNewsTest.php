<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminNewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/berita')->assertRedirect('/admin/login');
    }

    public function test_admin_can_create_update_and_delete_news(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/admin/berita', [
            'title' => 'Berita Uji Coba',
            'category' => 'Sekolah',
            'source' => 'manual',
            'excerpt' => 'Ringkasan',
            'content' => '<p onclick="x()">Isi <script>alert(1)</script></p>',
            'author' => 'Humas',
            'published_at' => '2026-11-28',
            'image' => UploadedFile::fake()->image('a.jpg'),
            'is_featured' => '1',
            'is_published' => '1',
        ])->assertRedirect('/admin/berita');

        $news = News::firstOrFail();
        $this->assertSame('berita-uji-coba', $news->slug);
        $this->assertStringNotContainsString('<script', $news->content);
        $this->assertStringNotContainsString('onclick', $news->content);
        $this->assertTrue($news->is_featured);
        $this->get('/berita/berita-uji-coba')->assertOk()->assertSee('Berita Uji Coba');

        $this->actingAs($admin)->put("/admin/berita/{$news->id}", [
            'title' => 'Judul Baru', 'category' => 'Prestasi', 'source' => 'media',
            'excerpt' => 'R', 'content' => 'Paragraf biasa', 'author' => 'Humas', 'published_at' => '2026-11-28',
        ])->assertRedirect('/admin/berita');
        $this->assertSame('Judul Baru', $news->fresh()->title);

        $this->actingAs($admin)->delete("/admin/berita/{$news->id}")->assertRedirect('/admin/berita');
        $this->assertSame(0, News::count());
    }

    public function test_short_login_address_leads_to_the_admin_login(): void
    {
        $this->get('/login')->assertRedirect('/admin/login');
    }
}
