<?php

namespace Tests\Feature;

use App\Enums\FactCheckSource;
use App\Enums\FactCheckStatus;
use App\Mail\AdminFactCheckNotificationMail;
use App\Models\BlockedWord;
use App\Models\FactCheck;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class FactCheckReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'app.site_mode' => 'official',
            'app.read_only' => false,
            'moderation.safe_browsing.key' => null,
            'factcheck.notify_email' => 'humas@sekolah.example.com',
        ]);
        Mail::fake();
        Http::preventStrayRequests();
        Http::fake();
        BlockedWord::create(['word' => 'anjing', 'type' => 'PROFANITY']);
    }

    private function report(array $override = [])
    {
        return $this->postJson('/api/fact-checks/report', $override + [
            'link' => 'https://berita.contoh.com/kabar-libur?utm_source=wa',
            'kategori' => 'hoaks_sekolah',
            'catatan' => 'Katanya sekolah libur sebulan.',
        ]);
    }

    public function test_report_is_stored_unpublished_and_admin_is_emailed(): void
    {
        $response = $this->report()->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Laporan diterima dan menunggu verifikasi admin.');

        $record = FactCheck::sole();
        $this->assertSame(['id' => $record->id], $response->json('data'));
        $this->assertSame(FactCheckSource::REPORT, $record->source);
        $this->assertSame(FactCheckStatus::UNCONFIRMED, $record->status);
        $this->assertNull($record->published_at);
        $this->assertNull($record->verdict_explanation);
        $this->assertSame('Laporan: berita.contoh.com', $record->title);
        $this->assertSame('https://berita.contoh.com/kabar-libur', $record->source_url);
        $this->assertSame('Katanya sekolah libur sebulan.', $record->reporter_note);

        Mail::assertQueued(AdminFactCheckNotificationMail::class, fn ($mail) => $mail->hasTo('humas@sekolah.example.com'));
        Http::assertNothingSent();

        // Belum terbit: tidak ada di daftar maupun detail publik.
        $this->getJson('/api/fact-checks')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson("/api/fact-checks/{$record->id}")->assertNotFound()->assertJsonPath('message', 'Data tidak ditemukan.');
    }

    public function test_report_without_note_uses_the_link_as_claim(): void
    {
        $this->report(['catatan' => null])->assertCreated();

        $this->assertSame('Laporan link: https://berita.contoh.com/kabar-libur', FactCheck::sole()->claim);
    }

    public function test_sensitive_fields_from_the_public_are_ignored(): void
    {
        $this->report([
            'status' => 'VERIFIED',
            'source' => 'ADMIN',
            'published_at' => now()->toIso8601String(),
            'reviewed_at' => now()->toIso8601String(),
            'report_count' => 999,
            'link_risk' => 'CLEAN',
        ])->assertCreated();

        $record = FactCheck::sole();
        $this->assertSame(FactCheckStatus::UNCONFIRMED, $record->status);
        $this->assertSame(FactCheckSource::REPORT, $record->source);
        $this->assertNull($record->published_at);
        $this->assertNull($record->reviewed_at);
        $this->assertSame(1, $record->report_count);
        $this->assertSame('UNVERIFIED', $record->link_risk->value);
    }

    public function test_same_link_with_tracking_parameters_is_deduplicated(): void
    {
        $first = $this->report()->assertCreated()->json('data.id');
        $second = $this->report(['link' => 'https://Berita.contoh.com/kabar-libur/?utm_campaign=x&fbclid=y#atas'])
            ->assertOk()->json('data.id');

        $this->assertSame($first, $second);
        $this->assertSame(2, FactCheck::sole()->report_count);
        Mail::assertQueuedCount(1);
    }

    public function test_published_or_deleted_records_do_not_absorb_new_reports(): void
    {
        $this->report()->assertCreated();
        FactCheck::sole()->update(['published_at' => now()]);
        $this->report()->assertCreated();

        FactCheck::pending()->sole()->delete();
        $this->report()->assertCreated();

        $this->assertSame(3, FactCheck::withTrashed()->count());
    }

    public function test_blocked_content_returns_laravel_style_validation_errors(): void
    {
        $this->report(['catatan' => 'dasar 4nj1ng', 'link' => 'http://192.168.0.1'])
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['catatan', 'link']]);

        $this->assertDatabaseCount('fact_checks', 0);
        Mail::assertNothingQueued();
    }

    public function test_validation_messages_are_indonesian(): void
    {
        $this->postJson('/api/fact-checks/report', ['kategori' => 'bohong'])
            ->assertStatus(422)
            ->assertJsonPath('errors.kategori.0', 'Pilihan Kategori tidak valid.')
            ->assertJsonPath('errors.catatan.0', 'Isi link atau tulis catatan, salah satu sudah cukup.');
    }

    public function test_link_is_optional_and_reports_without_one_are_not_merged(): void
    {
        $this->report(['link' => null])->assertCreated();
        $this->report(['link' => ''])->assertCreated();

        $this->assertDatabaseCount('fact_checks', 2);
        $record = FactCheck::first();
        $this->assertNull($record->source_url);
        $this->assertSame('Laporan tanpa link', $record->title);
        $this->assertSame('Katanya sekolah libur sebulan.', $record->claim);
        Mail::assertQueuedCount(2);
    }

    public function test_long_notes_are_stored_whole_and_still_moderated(): void
    {
        $long = trim(str_repeat('kabar ini perlu dicek ', 3000));

        $this->report(['catatan' => $long.' anjing'])->assertStatus(422);
        $this->report(['catatan' => $long])->assertCreated();

        $this->assertSame($long, FactCheck::sole()->reporter_note);
    }

    public function test_one_ip_may_send_three_reports_a_day(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            $this->report(['link' => "https://contoh.com/{$i}"])->assertCreated();
        }

        $response = $this->report(['link' => 'https://contoh.com/4'])->assertStatus(429);
        $this->assertGreaterThan(80000, (int) $response->headers->get('Retry-After'));
        $this->assertDatabaseCount('fact_checks', 3);

        $this->travel(25)->hours();
        $this->report(['link' => 'https://contoh.com/4'])->assertCreated();
    }

    public function test_rejection_by_local_rules_does_not_use_up_the_daily_limit(): void
    {
        $this->report(['catatan' => 'anjing'])->assertStatus(422);

        for ($i = 1; $i <= 3; $i++) {
            $this->report(['link' => "https://contoh.com/{$i}"])->assertCreated();
        }
    }

    public function test_only_the_final_submit_calls_ai_and_an_ai_rejection_counts(): void
    {
        config(['moderation.ai.driver' => 'gemini', 'moderation.ai.gemini.key' => 'kunci-uji', 'factcheck.reports_per_day' => 1]);
        $verdict = json_encode(['abusive' => true, 'harassment' => false, 'doxxing' => false, 'confidence' => 1]);
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::preventStrayRequests();
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => $verdict]]]]]])]);

        $this->postJson('/api/fact-checks/precheck', ['catatan' => 'hinaan terselubung'])->assertOk()->assertJsonPath('data.ok', true);
        Http::assertNothingSent();

        $this->report(['catatan' => 'hinaan terselubung'])->assertStatus(422);
        $this->report(['catatan' => 'kalimat lain'])->assertStatus(429);
        Http::assertSentCount(1);
    }

    public function test_read_only_demo_without_the_tables_still_answers(): void
    {
        config(['app.read_only' => true]);
        foreach (['fact_checks', 'blocked_words', 'blocked_domains', 'moderation_logs'] as $table) {
            Schema::drop($table);
        }

        $this->getJson('/api/fact-checks')->assertOk()->assertJsonPath('data', []);
        $this->getJson('/api/fact-checks/'.Str::uuid())->assertNotFound();
        $this->postJson('/api/fact-checks/precheck', ['catatan' => 'halo', 'link' => 'https://contoh.com'])
            ->assertOk()->assertJsonPath('data.ok', true);
        // Without the tables the rules must still reject, not wave everything through.
        $this->postJson('/api/fact-checks/precheck', ['catatan' => 'anjing, kontol', 'link' => 'https:://'])
            ->assertOk()->assertJsonPath('data.ok', false)
            ->assertJsonPath('data.issues.0.code', 'PROFANITY')
            ->assertJsonPath('data.issues.1.code', 'LINK_SCHEME');
    }

    public function test_honeypot_rejects_bots(): void
    {
        $this->report(['website' => 'http://spam.example.com'])->assertStatus(422);
        $this->assertDatabaseCount('fact_checks', 0);
    }

    public function test_prototype_mode_does_not_store_reports(): void
    {
        config(['app.site_mode' => 'prototype']);

        $this->report()->assertStatus(422)->assertJsonStructure(['errors' => ['form']]);
        $this->assertDatabaseCount('fact_checks', 0);
    }

    public function test_five_blocked_reports_pause_the_sender_for_ten_minutes(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->report(['catatan' => 'anjing'])->assertStatus(422);
        }
        $this->travel(61)->seconds(); // lewati throttle per menit

        $this->report()->assertStatus(429)
            ->assertHeader('Retry-After')
            ->assertJsonPath('message', fn ($m) => str_contains($m, 'bukan pemblokiran permanen'));
        $this->assertDatabaseCount('fact_checks', 0);

        $this->travel(10)->minutes();
        $this->report()->assertCreated();
    }

    public function test_cooldown_is_per_ip(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->report(['catatan' => 'anjing'])->assertStatus(422);
        }

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])->report()->assertCreated();
    }

    public function test_precheck_reports_issues_without_writing_anything(): void
    {
        $this->postJson('/api/fact-checks/precheck', ['link' => 'https://slot88.com', 'catatan' => 'anjing 081234567890'])
            ->assertOk()
            ->assertJsonPath('data.ok', false)
            ->assertJsonCount(3, 'data.issues');

        $this->postJson('/api/fact-checks/precheck', ['link' => 'https://contoh.com', 'catatan' => 'aman'])
            ->assertOk()->assertJsonPath('data.ok', true)->assertJsonPath('data.issues', []);

        $this->assertDatabaseCount('fact_checks', 0);
        $this->assertDatabaseCount('moderation_logs', 0);
        $this->assertDatabaseCount('blocked_domains', 0);
    }

    public function test_issue_messages_do_not_reveal_the_blocked_word(): void
    {
        $message = $this->postJson('/api/fact-checks/precheck', ['catatan' => '4nj1ng'])->json('data.issues.0.message');

        $this->assertStringNotContainsStringIgnoringCase('anjing', $message);
    }

    public function test_precheck_does_not_use_up_the_report_quota(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/api/fact-checks/precheck', ['catatan' => 'aman'])->assertOk();
        }

        $this->report()->assertCreated();
    }

    public function test_report_is_throttled_to_five_per_minute(): void
    {
        config(['factcheck.reports_per_day' => 100]);

        for ($i = 0; $i < 5; $i++) {
            $this->report(['link' => "https://contoh.com/{$i}"])->assertCreated();
        }

        $this->report()->assertStatus(429)->assertHeader('Retry-After')->assertJsonPath('success', false);
    }

    public function test_mail_failure_does_not_fail_the_report(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP mati'));

        $this->report()->assertCreated();
        $this->assertDatabaseCount('fact_checks', 1);
    }

    public function test_email_escapes_reporter_text_and_defangs_links(): void
    {
        $record = FactCheck::create([
            'title' => 'Laporan: contoh.com',
            'claim' => 'x',
            'source' => FactCheckSource::REPORT,
            'source_url' => 'https://contoh.com/a',
            'reporter_note' => '<script>alert(1)</script> lihat https://jahat.example.com',
            'kategori' => 'hoaks_guru',
        ])->refresh();

        $html = (new AdminFactCheckNotificationMail($record))->render();

        $this->assertStringContainsString('hxxps://contoh[.]com/a', $html);
        $this->assertStringContainsString('hxxps://jahat[.]example[.]com', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('href="https://contoh.com', $html);
        $this->assertStringContainsString('/admin/cek-fakta?laporan='.$record->id, $html);
        $this->assertStringContainsString('UNVERIFIED', $html);
    }

    public function test_public_list_filters_and_hides_internal_fields(): void
    {
        $make = fn (array $data) => FactCheck::create($data + ['claim' => 'klaim', 'status' => 'FALSE', 'published_at' => now()]);
        $make(['title' => 'Libur 100% sebulan', 'reporter_note' => 'rahasia', 'link_risk_note' => 'internal']);
        $make(['title' => 'Seragam baru', 'status' => 'VERIFIED', 'published_at' => now()->subDay()]);
        $make(['title' => 'Belum terbit', 'published_at' => null]);

        $list = $this->getJson('/api/fact-checks')->assertOk()->assertJsonPath('meta.total', 2)->assertJsonPath('meta.per_page', 10);
        $this->assertSame('Libur 100% sebulan', $list->json('data.0.title'));
        foreach (['reporter_note', 'report_count', 'link_risk', 'link_risk_note', 'reviewed_at', 'source_url_hash'] as $hidden) {
            $this->assertArrayNotHasKey($hidden, $list->json('data.0'));
        }

        $this->getJson('/api/fact-checks?status=VERIFIED')->assertJsonPath('meta.total', 1);
        $this->getJson('/api/fact-checks?search=SERAGAM')->assertJsonPath('meta.total', 1);
        // % dan _ dibaca sebagai huruf biasa, bukan wildcard.
        $this->getJson('/api/fact-checks?search='.urlencode('100%'))->assertJsonPath('meta.total', 1);
        $this->getJson('/api/fact-checks?search=_')->assertJsonPath('meta.total', 0);
        $this->getJson('/api/fact-checks?search='.str_repeat('a', 101))->assertStatus(422);
        $this->getJson('/api/fact-checks?status=PALSU')->assertStatus(422);
    }

    public function test_public_pages_render(): void
    {
        $this->get('/cek-fakta')->assertOk()->assertSee('id="vue-cek-fakta"', false);
        $this->get('/peta-situs')->assertOk()->assertSee('Cek Fakta');
        $this->get('/sitemap.xml')->assertSee('/cek-fakta');
    }

    public function test_snapshot_exports_only_published_records_without_reporter_data(): void
    {
        FactCheck::create(['title' => 'Terbit', 'claim' => 'a', 'published_at' => now(), 'reporter_note' => 'rahasia']);
        FactCheck::create(['title' => 'Antrean', 'claim' => 'b', 'reporter_note' => 'rahasia juga']);

        $file = database_path('vercel-demo.sqlite');
        $backup = $file.'.testbackup';
        if (is_file($file)) {
            copy($file, $backup);
        }

        try {
            $this->artisan('portal:snapshot')->assertSuccessful();

            $pdo = new \PDO('sqlite:'.$file);
            $rows = $pdo->query('select title, reporter_note from fact_checks')->fetchAll(\PDO::FETCH_ASSOC);
            $this->assertSame([['title' => 'Terbit', 'reporter_note' => null]], $rows);
            $pdo = null;
        } finally {
            if (is_file($backup)) {
                rename($backup, $file);
            }
        }
    }
}
