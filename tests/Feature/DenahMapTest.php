<?php

namespace Tests\Feature;

use App\Support\CampusMap\DenahData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DenahMapTest extends TestCase
{
    use RefreshDatabase;
    public function test_denah_page_renders_with_interactive_map(): void
    {
        $this->get('/denah')
            ->assertOk()
            ->assertSee('Denah Interaktif 2D SMAN 1 Mojokerto')
            ->assertSee('vue-campus-map')
            ->assertSee('denah-sman1-mojokerto.jpg');
    }

    public function test_route_from_pos_penjagaan_to_ruang_guru(): void
    {
        $response = $this->getJson('/api/denah/rute?from=pos-penjagaan&to=ruang-guru');

        $response->assertOk()
            ->assertJsonPath('data.origin.slug', 'pos-penjagaan')
            ->assertJsonPath('data.destination.slug', 'ruang-guru')
            ->assertJsonStructure([
                'data' => [
                    'origin' => ['slug', 'name', 'short', 'point' => ['x', 'y']],
                    'destination' => ['slug', 'name', 'short', 'point' => ['x', 'y']],
                    'distance',
                    'estimated_minutes',
                    'path',
                    'via',
                    'steps' => [
                        '*' => ['index', 'type', 'title', 'description', 'distance', 'point'],
                    ],
                ],
            ]);

        $this->assertGreaterThan(0, $response->json('data.distance'));
        $this->assertGreaterThanOrEqual(2, count($response->json('data.steps')));
    }

    public function test_all_rooms_are_reachable_from_pos_penjagaan(): void
    {
        foreach (DenahData::rooms() as $room) {
            if ($room['slug'] === 'pos-penjagaan') {
                continue;
            }

            $res = $this->getJson('/api/denah/rute?from=pos-penjagaan&to='.$room['slug']);
            $res->assertOk();
            $this->assertGreaterThan(0, $res->json('data.distance'));
        }
    }

    public function test_same_origin_and_destination_returns_422(): void
    {
        $this->getJson('/api/denah/rute?from=pos-penjagaan&to=pos-penjagaan')
            ->assertStatus(422);
    }

    public function test_kontak_page_shows_interactive_denah_and_home_and_berita_show_gallery(): void
    {
        $this->get('/kontak')
            ->assertOk()
            ->assertSee('vue-campus-map')
            ->assertSee('Denah interaktif sekolah');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('vue-campus-map')
            ->assertSee('vue-gallery-lightbox')
            ->assertSee('Galeri kegiatan');

        $this->get('/berita')
            ->assertOk()
            ->assertSee('vue-news-explorer')
            ->assertSee('vue-gallery-lightbox')
            ->assertSee('Galeri kegiatan');
    }
}
