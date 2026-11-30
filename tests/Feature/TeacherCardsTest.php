<?php

namespace Tests\Feature;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherCardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_cards_show_identity_and_partial_notice_without_flip_or_uniform_motto(): void
    {
        Teacher::create(['name' => 'Dra. Dyah Renaningtyas', 'role' => 'Guru Sejarah', 'motto' => 'Belajar dari masa lalu.']);
        Teacher::create(['name' => 'Pujianto, S.Pd.', 'role' => 'Guru Geografi']);
        Teacher::create(['name' => 'Disembunyikan', 'role' => 'Guru X', 'is_active' => false]);

        $this->get('/guru')->assertOk()
            ->assertSee('DYAH')
            ->assertSee('Daftar sebagian, menunggu data lengkap dari sekolah')
            ->assertDontSee('Semboyan SMAN 1 Kota Mojokerto')
            ->assertDontSee('KATA MOTIVASI')
            ->assertDontSee('aria-pressed="false"', false)
            ->assertDontSee('Disembunyikan');
    }

    public function test_admin_can_update_teacher_record(): void
    {
        $this->actingAs(User::factory()->create());
        $t = Teacher::create(['name' => 'Pujianto, S.Pd.', 'role' => 'Guru Geografi']);

        $this->get('/admin/guru')->assertOk()->assertSee('Pujianto');
        $this->put("/admin/guru/{$t->id}", [
            'name' => 'Pujianto, S.Pd.', 'role' => 'Guru Geografi', 'motto' => 'Catatan internal.',
            'sort_order' => 10, 'is_active' => '1',
        ])->assertRedirect('/admin/guru');

        $this->assertSame('Catatan internal.', $t->fresh()->motto);
    }
}
