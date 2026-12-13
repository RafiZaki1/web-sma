<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\MenuItem;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MenuHeaderTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    private function form(array $override = []): array
    {
        return $override + ['label' => 'Menu Uji', 'parent_id' => '', 'page' => '', 'news_category' => '', 'url' => '', 'sort_order' => 90, 'visibility' => 'semua'];
    }

    public function test_header_shows_default_menu_in_order(): void
    {
        $this->get('/')->assertOk()->assertSeeInOrder(['aria-label="Menu utama"', '>Beranda<', '>Profil<', '>Prestasi<', '>Pengumuman<', '>Berita<', '>Program<', '>Ekstrakurikuler<', '>Informasi<'], false);
    }

    public function test_admin_can_open_menu_pages_and_rename_a_menu(): void
    {
        $this->actingAs($this->admin());
        $berita = MenuItem::where('label', 'Berita')->firstOrFail();

        $this->get('/admin/menu')->assertOk()->assertSee('Menu Header');
        $this->get('/admin/menu/tambah')->assertOk()->assertSee('Submenu di bawah Profil');
        $this->get("/admin/menu/{$berita->id}/ubah")->assertOk();

        $this->put("/admin/menu/{$berita->id}", $this->form(['label' => 'Kabar Smansa', 'page' => 'berita.index', 'sort_order' => 50]))
            ->assertRedirect('/admin/menu');

        $this->get('/')->assertSee('>Kabar Smansa<', false);
    }

    public function test_news_category_submenu_filters_news_and_is_selectable(): void
    {
        $this->actingAs($this->admin());
        $berita = MenuItem::where('label', 'Berita')->firstOrFail();

        $this->post('/admin/menu', $this->form(['label' => 'Berita Non Akademik', 'parent_id' => $berita->id, 'news_category' => 'Non Akademik']))
            ->assertRedirect('/admin/menu');

        $this->get('/')->assertSee('Berita Non Akademik')->assertSee('/berita?kategori=Non%20Akademik', false);
        $this->get('/admin/berita/create')->assertSee('<option value="Non Akademik"', false);

        $this->post('/admin/berita', [
            'title' => 'Tim futsal juara', 'category' => 'Non Akademik', 'source' => 'manual', 'excerpt' => 'Ringkas', 'content' => 'Isi',
            'author' => 'Humas', 'published_at' => now()->toDateString(), 'image_url' => '/images/logo-smansa.png', 'is_published' => '1',
        ])->assertSessionHasNoErrors();

        $this->get('/berita?kategori=Non%20Akademik')->assertOk()->assertSee('data-prop-initial-category="Non Akademik"', false)->assertSee('Tim futsal juara');
        $this->assertSame(1, News::where('category', 'Non Akademik')->count());
    }

    public function test_menu_rejects_missing_or_unsafe_target_and_deeper_nesting(): void
    {
        $this->actingAs($this->admin());
        $profil = MenuItem::where('label', 'Profil')->firstOrFail();
        $child = MenuItem::where('parent_id', $profil->id)->firstOrFail();

        $this->post('/admin/menu', $this->form())->assertSessionHasErrors('url');
        $this->post('/admin/menu', $this->form(['url' => 'javascript:alert(1)']))->assertSessionHasErrors('url');
        $this->post('/admin/menu', $this->form(['page' => 'home', 'parent_id' => $child->id]))->assertSessionHasErrors('parent_id');
        $this->put("/admin/menu/{$profil->id}", $this->form(['page' => 'profil', 'parent_id' => MenuItem::where('label', 'Berita')->value('id')]))
            ->assertSessionHasErrors('parent_id');
    }

    public function test_deleting_a_main_menu_removes_its_submenu(): void
    {
        $this->actingAs($this->admin());
        $prestasi = MenuItem::where('label', 'Prestasi')->firstOrFail();

        $this->delete("/admin/menu/{$prestasi->id}")->assertRedirect('/admin/menu');

        $this->assertSame(0, MenuItem::where('parent_id', $prestasi->id)->count());
    }

    public function test_header_still_renders_without_the_menu_table(): void
    {
        Schema::drop('menu_items');

        $this->get('/')->assertOk()->assertSee('>Pengumuman<', false);
    }

    public function test_prestasi_page_splits_academic_and_non_academic(): void
    {
        $base = ['student_name' => 'Siswa', 'rank' => 1, 'medal_label' => 'Juara 1', 'year' => 2026];
        Achievement::create($base + ['title' => 'Olimpiade Fisika', 'category' => 'Akademik']);
        Achievement::create($base + ['title' => 'Turnamen Futsal', 'category' => 'Olahraga', 'image_url' => '/images/logo-smansa.png']);

        $this->get('/prestasi')->assertOk()
            ->assertSeeInOrder(['id="akademik"', 'Olimpiade Fisika', 'id="non-akademik"', 'Turnamen Futsal'], false)
            ->assertSee('class="ach-photo"', false);
    }

    public function test_pengumuman_page_lists_announcements_and_calendar(): void
    {
        News::create([
            'title' => 'Libur semester ganjil', 'slug' => 'libur-semester-ganjil', 'category' => 'Pengumuman', 'source' => 'manual',
            'excerpt' => 'Ringkas', 'content' => 'Isi', 'image_url' => '/images/logo-smansa.png', 'author' => 'Humas',
            'is_published' => true, 'published_at' => now(),
        ]);

        $this->get('/pengumuman')->assertOk()->assertSee('Libur semester ganjil')
            ->assertSee('data-filter="kalender"', false)->assertSee('id="kalender"', false)
            ->assertDontSee('Buka submenu Pengumuman');
    }

    public function test_program_menu_has_its_own_page_for_every_title(): void
    {
        $program = MenuItem::where('label', 'Program')->firstOrFail();
        $children = MenuItem::where('parent_id', $program->id)->orderBy('sort_order')->get();

        $this->assertSame(['Kurikulum', 'Kesiswaan', 'Humas', 'Administrasi'], $children->pluck('label')->all());
        $this->assertSame($children->count(), $children->map->href()->unique()->count());
        foreach ($children as $child) {
            $this->get($child->href())->assertOk();
        }
    }

    public function test_migration_moves_ekskul_from_submenu_to_main_menu(): void
    {
        $program = MenuItem::where('label', 'Program')->firstOrFail();
        $ekskul = MenuItem::where('page', 'ekskul')->firstOrFail();
        $ekskul->update(['parent_id' => $program->id, 'sort_order' => 70]);

        (require database_path('migrations/2026_12_09_000000_move_ekskul_to_main_menu.php'))->up();

        $this->assertNull($ekskul->fresh()->parent_id);
        $this->assertSame(1, MenuItem::where('page', 'ekskul')->count());
        $this->get('/')->assertSeeInOrder(['aria-label="Menu utama"', '>Program<', '>Ekstrakurikuler<', '>Informasi<'], false);
    }

    public function test_news_appears_on_the_page_matching_its_category(): void
    {
        $base = ['source' => 'manual', 'excerpt' => 'x', 'content' => 'x', 'author' => 'x', 'image_url' => '/images/logo-smansa.png', 'is_published' => true, 'published_at' => now()];
        News::create($base + ['title' => 'Rilis dari Humas', 'slug' => 'rilis', 'category' => 'Humas']);
        News::create($base + ['title' => 'Latihan kepemimpinan siswa', 'slug' => 'ldks', 'category' => 'Kesiswaan']);

        $body = fn (string $url) => explode('<main id="main">', $this->get($url)->assertOk()->getContent())[1];

        $this->assertStringContainsString('Rilis dari Humas', $body('/humas'));
        $this->assertStringNotContainsString('Latihan kepemimpinan siswa', $body('/humas'));
        $this->assertStringContainsString('Latihan kepemimpinan siswa', $body('/kesiswaan'));
        $this->assertStringNotContainsString('Rilis dari Humas', $body('/administrasi'));
    }
}
