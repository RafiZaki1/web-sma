<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\InformationRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketLiveStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_ppid_live_status_tracks_admin_updates_without_leaking_pii(): void
    {
        $admin = User::factory()->create();

        $req = InformationRequest::create([
            'name' => 'Rahasia Pemohon',
            'nik' => '3576010101010001',
            'email' => 'rahasia@contoh.com',
            'whatsapp' => '081234567890',
            'details' => 'Permintaan salinan dokumen RKAS.',
            'purpose' => 'Kajian publik',
            'status' => 'Baru',
            'admin_note' => 'Catatan internal rahasia',
        ]);

        $this->get('/ppid?tiket='.$req->ticket)
            ->assertOk()
            ->assertSee($req->ticket)
            ->assertSee('Pembaruan status otomatis aktif')
            ->assertDontSee('3576010101010001')
            ->assertDontSee('Catatan internal rahasia');

        $this->getJson('/api/layanan/status?jenis=ppid&tiket='.$req->ticket)
            ->assertOk()
            ->assertJson([
                'found' => true,
                'ticket' => $req->ticket,
                'status' => 'Baru',
                'step' => 1,
                'done' => false,
            ])
            ->assertJsonMissing(['nik', 'email', 'whatsapp', 'details', 'admin_note']);

        // Admin mengubah status ke Diproses lalu Selesai
        $this->actingAs($admin)->put("/admin/ppid-masuk/{$req->id}", [
            'status' => 'Diproses',
            'admin_note' => 'Sedang disiapkan TU',
        ])->assertRedirect('/admin/ppid-masuk');

        $this->getJson('/api/layanan/status?jenis=ppid&tiket='.$req->ticket)
            ->assertOk()
            ->assertJson(['status' => 'Diproses', 'step' => 3, 'done' => false]);

        $this->actingAs($admin)->put("/admin/ppid-masuk/{$req->id}", [
            'status' => 'Selesai',
            'admin_note' => 'Sudah dikirim ke email',
        ])->assertRedirect('/admin/ppid-masuk');

        $this->getJson('/api/layanan/status?jenis=ppid&tiket='.$req->ticket)
            ->assertOk()
            ->assertJson(['status' => 'Selesai', 'step' => 4, 'done' => true]);
    }

    public function test_pengaduan_live_status_reflects_admin_updates(): void
    {
        $admin = User::factory()->create();

        $adu = Complaint::create([
            'category' => 'sarpras',
            'body' => 'Lampu koridor lantai dua padam sejak kemarin.',
            'is_anonymous' => true,
            'status' => 'Diterima',
        ]);

        $this->get('/pengaduan?tiket='.$adu->ticket)
            ->assertOk()
            ->assertSee($adu->ticket)
            ->assertSee('Pembaruan status otomatis aktif');

        $this->actingAs($admin)->put("/admin/pengaduan/{$adu->id}", [
            'status' => 'Ditindaklanjuti',
            'admin_note' => 'Teknisi mengganti lampu',
        ])->assertRedirect('/admin/pengaduan');

        $this->getJson('/api/layanan/status?jenis=pengaduan&tiket='.$adu->ticket)
            ->assertOk()
            ->assertJson([
                'found' => true,
                'ticket' => $adu->ticket,
                'status' => 'Ditindaklanjuti',
                'step' => 3,
                'done' => false,
            ])
            ->assertJsonMissing(['body', 'admin_note']);
    }
}
