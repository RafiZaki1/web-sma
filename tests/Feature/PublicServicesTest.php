<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\InformationRequest;
use App\Models\TracerResponse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicServicesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.site_mode' => 'official']);
        $this->seed();
    }

    public function test_new_pages_render(): void
    {
        $this->get('/ppid')->assertOk()
            ->assertSee('UU No. 14 Tahun 2008')
            ->assertSee('Informasi Berkala')->assertSee('Informasi Serta Merta')->assertSee('Informasi Tersedia Setiap Saat')
            ->assertSee('Dalam proses unggah')
            ->assertSee('10 hari kerja')
            ->assertSee('tidak dipungut biaya');
        $this->get('/pengaduan')->assertOk()->assertSee('Perundungan');
        $this->get('/layanan-alumni')->assertOk()->assertSee('langsung menerima ijazah')->assertDontSee('Hasil tracer study');
        $this->get('/sarana-prasarana')->assertOk()->assertSee('12.100 m²')->assertSee('Data menyusul');
        $this->get('/profil')->assertOk()->assertSee('id="struktur"', false)->assertSee('Subandi, S.Pd., M.Pd.')->assertSee('Waka Kurikulum');
        $this->get('/kontak')->assertOk()->assertSee(route('ppid'))->assertSee(route('pengaduan'))->assertSee(route('alumni'))
            ->assertDontSee('form SPMB');
    }

    public function test_ppid_request_is_saved_with_ticket(): void
    {
        $this->post('/ppid', ['name' => 'Siti', 'email' => 'siti@contoh.id', 'details' => 'Laporan BOS 2025', 'purpose' => 'Penelitian'])
            ->assertRedirect(route('layanan.terkirim'));

        $item = InformationRequest::first();
        $this->assertStringStartsWith('PPID-', $item->ticket);
        $this->followingRedirects()->post('/ppid', ['name' => 'Siti', 'whatsapp' => '081234567890', 'details' => 'x', 'purpose' => 'y'])
            ->assertSee('Nomor referensi');
    }

    public function test_ppid_validation_and_honeypot(): void
    {
        $this->post('/ppid', ['name' => '', 'details' => '', 'purpose' => ''])
            ->assertSessionHasErrors(['name', 'details', 'purpose', 'email', 'whatsapp']);
        $this->post('/ppid', ['name' => 'Bot', 'email' => 'a@b.co', 'details' => 'x', 'purpose' => 'y', 'website' => 'spam'])
            ->assertSessionHasErrors('website');
        $this->assertSame(0, InformationRequest::count());
    }

    public function test_anonymous_complaint_with_private_attachment_and_status_lookup(): void
    {
        Storage::fake('local');

        $this->post('/pengaduan', [
            'category' => 'sarpras',
            'body' => 'Atap kelas X-3 bocor saat hujan.',
            'is_anonymous' => '1',
            'name' => 'Tidak disimpan',
            'attachment' => UploadedFile::fake()->image('bocor.jpg'),
        ])->assertRedirect(route('layanan.terkirim'));

        $item = Complaint::first();
        $this->assertNull($item->name);
        Storage::disk('local')->assertExists($item->attachment_path);

        $this->get('/pengaduan?tiket='.$item->ticket)->assertSee('Diterima')->assertSee('Sarana prasarana')->assertDontSee('Atap kelas');
        $this->get('/pengaduan?tiket=ADU-0000-TIDAK')->assertSee('tidak ditemukan');

        $this->get(route('admin.complaint.attachment', $item->id))->assertRedirect('/admin/login');
        $this->actingAs(User::first())->get(route('admin.complaint.attachment', $item->id))->assertOk();
    }

    public function test_tracer_summary_appears_only_after_minimum_responses(): void
    {
        $this->post('/layanan-alumni/tracer-study', ['name' => 'Andi', 'graduation_year' => 2024, 'status' => 'Kuliah', 'contactable' => '1'])
            ->assertSessionHasErrors('contact');

        $this->post('/layanan-alumni/tracer-study', ['name' => 'Andi', 'graduation_year' => 2024, 'status' => 'Kuliah'])
            ->assertRedirect(route('layanan.terkirim'));

        foreach (range(1, 9) as $i) {
            TracerResponse::create(['name' => "A{$i}", 'graduation_year' => 2023, 'status' => $i % 2 ? 'Bekerja' : 'Kuliah']);
        }
        $this->get('/layanan-alumni')->assertSee('Hasil tracer study')->assertSee('Ringkasan dari 10 responden');
    }

    public function test_forms_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/ppid', ['name' => 'A', 'email' => 'a@b.co', 'details' => 'x', 'purpose' => 'y']);
        }
        $this->post('/ppid', ['name' => 'A', 'email' => 'a@b.co', 'details' => 'x', 'purpose' => 'y'])->assertStatus(429);
    }

    public function test_read_only_mode_does_not_store(): void
    {
        config(['app.read_only' => true]);

        $this->get('/pengaduan')->assertSee('Formulir online sedang tidak aktif');
        $this->post('/pengaduan', ['category' => 'lainnya', 'body' => 'Uji mode baca saja.'])->assertSessionHasErrors('form');
        $this->assertSame(0, Complaint::count());
    }
}
