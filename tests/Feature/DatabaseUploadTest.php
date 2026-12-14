<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Document;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['filesystems.uploads' => 'database']);
        $this->actingAs(User::factory()->create());
    }

    private function achievement(array $extra): array
    {
        return $extra + ['title' => 'Lomba Uji', 'student_name' => 'Tim Uji', 'rank' => 1, 'medal_label' => 'Juara 1', 'category' => 'Akademik', 'year' => 2026];
    }

    public function test_photo_is_stored_in_the_database_and_served_cacheable_without_cookies(): void
    {
        $this->post('/admin/prestasi', $this->achievement(['image_url_file' => UploadedFile::fake()->image('a.jpg', 2400, 1600)]))
            ->assertSessionHasNoErrors();

        $url = Achievement::firstOrFail()->image_url;
        $this->assertStringStartsWith('/media/achievements/', $url);

        $response = $this->get($url)->assertOk();
        $this->assertStringStartsWith('image/', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('immutable', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('s-maxage=3600', $response->headers->get('Cache-Control'));
        $this->assertSame([], $response->headers->getCookies());
        $this->assertSame(Media::firstOrFail()->size, strlen($response->getContent()));
        $this->get($url, ['If-None-Match' => $response->headers->get('ETag')])->assertStatus(304);
    }

    public function test_replacing_and_deleting_remove_the_old_file(): void
    {
        $this->post('/admin/prestasi', $this->achievement(['image_url_file' => UploadedFile::fake()->image('a.jpg')]));
        $item = Achievement::firstOrFail();
        $first = $item->image_url;

        $this->put("/admin/prestasi/{$item->id}", $this->achievement(['image_url_file' => UploadedFile::fake()->image('b.png')]))
            ->assertSessionHasNoErrors();
        $this->get($first)->assertNotFound();
        $second = $item->refresh()->image_url;
        $this->get($second)->assertOk();

        $this->delete("/admin/prestasi/{$item->id}");
        $this->get($second)->assertNotFound();
        $this->assertSame(0, Media::count());
    }

    public function test_uploaded_document_is_listed_with_its_size(): void
    {
        $this->post('/admin/dokumen', [
            'title' => 'Jadwal Uji', 'section' => 'unduhan', 'category' => 'Tata Usaha', 'year' => '2026', 'sort_order' => 1, 'is_sample' => 0,
            'file_path_file' => UploadedFile::fake()->createWithContent('jadwal.pdf', '%PDF-1.4'.str_repeat(' ', 120 * 1024 - 8)),
        ])->assertSessionHasNoErrors();

        $document = Document::where('title', 'Jadwal Uji')->firstOrFail();
        $this->assertTrue($document->isAvailable());
        $this->assertSame('120 KB', $document->sizeLabel());
        $this->get('/akademik')->assertSee($document->file_path, false);
    }

    public function test_admin_can_apply_pending_database_changes(): void
    {
        $this->get('/admin')->assertDontSee('Perbarui database');

        Schema::drop('media');
        DB::table('migrations')->where('migration', '2026_12_08_130000_create_media_table')->delete();

        $this->get('/admin')->assertOk()->assertSee('Perbarui database');
        $this->get('/admin/prestasi/tambah')->assertOk()->assertDontSee('type="file"', false);

        $this->post('/admin/perbarui-database')->assertSessionHas('status');

        $this->assertTrue(Schema::hasTable('media'));
        $this->get('/admin/prestasi/tambah')->assertSee('type="file"', false)->assertDontSee('Perbarui database');
    }

    public function test_guests_cannot_update_the_database_and_private_attachments_stay_off(): void
    {
        auth()->logout();

        $this->post('/admin/perbarui-database')->assertRedirect('/admin/login');
        $this->get('/pengaduan')->assertOk()->assertDontSee('name="attachment"', false);
    }

    /** Data lama memakai foto dari komputer lokal, folder public, atau situs lain. */
    public function test_old_photos_from_elsewhere_can_be_replaced_and_deleted(): void
    {
        foreach (['/storage/news/lama.jpg', '/images/logo-smansa.webp', 'https://contoh.test/foto.jpg'] as $old) {
            $item = Achievement::create($this->achievement(['image_url' => $old]));

            $this->put("/admin/prestasi/{$item->id}", $this->achievement(['image_url_file' => UploadedFile::fake()->image('baru.jpg')]))
                ->assertRedirect()->assertSessionHasNoErrors();
            $this->assertStringStartsWith('/media/', $item->refresh()->image_url);

            $item->update(['image_url' => $old]);
            $this->delete("/admin/prestasi/{$item->id}")->assertRedirect();
            $this->assertNull(Achievement::find($item->id));
        }
    }

    public function test_ppid_documents_start_inactive_and_can_be_toggled_by_admin(): void
    {
        $this->get('/ppid')->assertNotFound();
        $this->get('/')->assertOk()->assertDontSee(route('ppid'));

        $this->patch('/admin/ppid-visibilitas', ['show_ppid' => 1])
            ->assertRedirect()->assertSessionHas('status');
        $this->get('/')->assertOk()->assertSee(route('ppid'));

        $ppidDoc = Document::where('section', 'ppid_berkala')->firstOrFail();
        $this->assertFalse($ppidDoc->is_active);
        $this->get('/ppid')->assertOk()->assertDontSee($ppidDoc->title);

        $this->patch("/admin/dokumen/{$ppidDoc->id}/status", ['is_active' => 1])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertTrue($ppidDoc->refresh()->is_active);
        $this->get('/ppid')->assertOk()->assertSee($ppidDoc->title);

        $this->patch("/admin/dokumen/{$ppidDoc->id}/status", ['is_active' => 0])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertFalse($ppidDoc->refresh()->is_active);
        $this->get('/ppid')->assertOk()->assertDontSee($ppidDoc->title);

        $this->patch('/admin/ppid-visibilitas', ['show_ppid' => 0])
            ->assertRedirect()->assertSessionHas('status');
        $this->get('/ppid')->assertNotFound();
        $this->get('/')->assertOk()->assertDontSee(route('ppid'));
    }
}
