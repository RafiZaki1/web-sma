<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DeploymentReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_cron_endpoint_requires_secret(): void
    {
        config(['services.cron.secret' => 'rahasia-cron']);
        Http::fake(['*' => Http::response('<?xml version="1.0"?><rss><channel></channel></rss>')]);

        $this->get('/cron/import-news')->assertUnauthorized();
        $this->get('/cron/import-news', ['Authorization' => 'Bearer salah'])->assertUnauthorized();
        $this->get('/cron/import-news', ['Authorization' => 'Bearer rahasia-cron'])->assertOk()->assertJson(['ok' => true]);
    }

    public function test_setup_endpoint_migrates_and_seeds_only_with_secret(): void
    {
        config(['services.cron.secret' => 'rahasia-cron']);

        $this->postJson('/cron/setup')->assertUnauthorized();
        $this->postJson('/cron/setup', [], ['Authorization' => 'Bearer rahasia-cron'])
            ->assertOk()->assertJsonPath('ok', true);

        $this->assertTrue(User::where('email', 'admin@sman1mojokerto.sch.id')->exists());
        $this->assertGreaterThan(0, News::count());
    }

    public function test_cron_endpoint_is_closed_when_no_secret_configured(): void
    {
        config(['services.cron.secret' => null]);
        $this->get('/cron/import-news', ['Authorization' => 'Bearer '])->assertUnauthorized();
    }

    public function test_admin_can_change_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('lama-12345')]);
        $this->actingAs($user);

        $this->put('/admin/akun', ['current_password' => 'salah', 'password' => 'baruSekali123', 'password_confirmation' => 'baruSekali123'])
            ->assertSessionHasErrors('current_password');

        $this->put('/admin/akun', ['current_password' => 'lama-12345', 'password' => 'baruSekali123', 'password_confirmation' => 'baruSekali123'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('baruSekali123', $user->fresh()->password));
    }

    public function test_seeder_never_uses_a_known_default_password(): void
    {
        putenv('ADMIN_PASSWORD');
        $this->seed();

        $admin = User::where('email', 'admin@sman1mojokerto.sch.id')->firstOrFail();
        $this->assertFalse(Hash::check('ganti-password-ini', $admin->password));
    }

    public function test_search_is_case_insensitive(): void
    {
        News::create(['title' => 'Juara Voli Putri', 'slug' => 'voli', 'excerpt' => 'x', 'content' => 'x', 'image_url' => 'x', 'published_at' => now()->subDay()]);

        $this->getJson('/api/portal/search?q=VOLI')->assertOk()->assertJsonPath('news.0.slug', 'voli');
    }

    public function test_spmb_inquiry_is_rate_limited(): void
    {
        config(['app.site_mode' => 'official']);
        $payload = ['name' => 'A', 'school_origin' => 'B', 'whatsapp' => '081234567890', 'track_interest' => 'domisili', 'question' => 'Q'];

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/portal/spmb-inquiry', $payload)->assertCreated();
        }
        $this->postJson('/api/portal/spmb-inquiry', $payload)->assertStatus(429);
    }
}
