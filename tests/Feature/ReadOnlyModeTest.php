<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReadOnlyModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_read_only_site_disables_admin_login_and_inquiries(): void
    {
        config(['app.read_only' => true, 'app.site_mode' => 'official']);
        User::factory()->create(['email' => 'a@b.c', 'password' => Hash::make('rahasia12345')]);

        $this->get('/admin/login')->assertOk()->assertSee('versi online (baca saja)');
        $this->post('/admin/login', ['email' => 'a@b.c', 'password' => 'rahasia12345'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->postJson('/api/portal/spmb-inquiry', ['name' => 'A', 'school_origin' => 'B', 'whatsapp' => '08', 'track_interest' => 'x', 'question' => 'Q'])
            ->assertStatus(503)->assertJsonPath('message', fn ($m) => str_contains($m, 'WhatsApp'));
    }

    public function test_snapshot_exports_content_without_accounts(): void
    {
        $file = database_path('vercel-demo.sqlite');
        $backup = $file.'.testbackup';
        if (is_file($file)) {
            copy($file, $backup);
        }

        try {
            User::factory()->create();
            $this->seed();

            $this->artisan('portal:snapshot')->assertSuccessful();

            $pdo = new \PDO('sqlite:'.$file);
            $this->assertSame(0, (int) $pdo->query('select count(*) from users')->fetchColumn());
            $this->assertGreaterThan(0, (int) $pdo->query('select count(*) from news')->fetchColumn());
            $this->assertGreaterThan(0, (int) $pdo->query('select count(*) from teachers')->fetchColumn());
            $this->assertSame(0, (int) $pdo->query('select count(*) from spmb_inquiries')->fetchColumn());
            $pdo = null;
        } finally {
            if (is_file($backup)) {
                rename($backup, $file);
            }
        }
    }
}
