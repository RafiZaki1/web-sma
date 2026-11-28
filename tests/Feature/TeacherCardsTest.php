<?php

namespace Tests\Feature;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherCardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_cards_show_identity_and_motto_or_school_motto(): void
    {
        Teacher::create(['name' => 'Dra. Dyah Renaningtyas', 'role' => 'Guru Sejarah', 'motto' => 'Belajar dari masa lalu.']);
        Teacher::create(['name' => 'Pujianto, S.Pd.', 'role' => 'Guru Geografi']);
        Teacher::create(['name' => 'Disembunyikan', 'role' => 'Guru X', 'is_active' => false]);

        $this->get('/guru')->assertOk()
            ->assertSee('DYAH')
            ->assertSee('Belajar dari masa lalu.')
            ->assertSee('Semboyan SMAN 1 Kota Mojokerto')
            ->assertDontSee('Disembunyikan');
    }

    public function test_admin_can_set_teacher_motto(): void
    {
        $this->actingAs(User::factory()->create());
        $t = Teacher::create(['name' => 'Pujianto, S.Pd.', 'role' => 'Guru Geografi']);

        $this->get('/admin/guru')->assertOk()->assertSee('Pujianto');
        $this->put("/admin/guru/{$t->id}", [
            'name' => 'Pujianto, S.Pd.', 'role' => 'Guru Geografi', 'motto' => 'Peta terbaik adalah rasa ingin tahu.',
            'sort_order' => 10, 'is_active' => '1',
        ])->assertRedirect('/admin/guru');

        $this->assertSame('Peta terbaik adalah rasa ingin tahu.', $t->fresh()->motto);
    }
}
