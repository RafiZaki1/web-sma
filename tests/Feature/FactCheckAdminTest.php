<?php

namespace Tests\Feature;

use App\Models\BlockedDomain;
use App\Models\BlockedWord;
use App\Models\FactCheck;
use App\Models\ModerationLog;
use App\Models\User;
use Database\Seeders\BlockedDomainSeeder;
use Database\Seeders\BlockedWordSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class FactCheckAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): self
    {
        return $this->actingAs(User::factory()->create());
    }

    private function pending(array $data = []): FactCheck
    {
        return FactCheck::create($data + [
            'title' => 'Laporan: contoh.com',
            'claim' => 'klaim',
            'source' => 'REPORT',
            'source_url' => 'https://contoh.com',
            'reporter_note' => 'catatan pelapor',
        ])->refresh();
    }

    public function test_guests_cannot_use_admin_endpoints(): void
    {
        $record = $this->pending();
        $id = $record->id;

        $calls = [
            ['getJson', '/api/admin/fact-checks'],
            ['getJson', "/api/admin/fact-checks/{$id}"],
            ['postJson', '/api/admin/fact-checks'],
            ['putJson', "/api/admin/fact-checks/{$id}"],
            ['postJson', "/api/admin/fact-checks/{$id}/publish"],
            ['postJson', "/api/admin/fact-checks/{$id}/unpublish"],
            ['deleteJson', "/api/admin/fact-checks/{$id}"],
            ['getJson', '/api/admin/blocked-words'],
            ['postJson', '/api/admin/blocked-words'],
            ['getJson', '/api/admin/blocked-domains'],
            ['postJson', '/api/admin/blocked-domains'],
            ['getJson', '/api/admin/moderation-logs'],
        ];
        foreach ($calls as [$method, $url]) {
            $this->{$method}($url)->assertUnauthorized()->assertJsonPath('success', false);
        }

        $this->get('/admin/cek-fakta')->assertRedirect('/admin/login');
        $this->assertNull($record->fresh()->published_at);
    }

    public function test_admin_page_renders_with_pending_badge(): void
    {
        $this->pending();

        $this->admin()->get('/admin/cek-fakta')->assertOk()
            ->assertSee('id="vue-cek-fakta-admin"', false)
            ->assertSee('1 antre');
    }

    public function test_queue_lists_pending_first_by_report_count_with_reporter_note(): void
    {
        $low = $this->pending(['title' => 'sedikit']);
        $high = $this->pending(['title' => 'banyak', 'report_count' => 5]);
        $published = $this->pending(['title' => 'tayang', 'report_count' => 50, 'published_at' => now()]);

        $response = $this->admin()->getJson('/api/admin/fact-checks')->assertOk()
            ->assertJsonPath('meta.per_page', 15)
            ->assertJsonPath('meta.pending_count', 2)
            ->assertJsonPath('data.0.reporter_note', 'catatan pelapor');

        $this->assertSame([$high->id, $low->id, $published->id], array_column($response->json('data'), 'id'));
        $this->getJson('/api/admin/fact-checks?state=published')->assertJsonPath('meta.total', 1);
        $this->getJson('/api/admin/fact-checks?state=pending&source=REPORT')->assertJsonPath('meta.total', 2);
        $this->getJson('/api/admin/fact-checks?search=banyak')->assertJsonPath('meta.total', 1);
        $this->getJson('/api/admin/fact-checks?state=ngawur')->assertStatus(422);
    }

    public function test_publish_requires_explanation_then_unpublish_hides_again(): void
    {
        $record = $this->pending();
        $this->admin();

        $this->postJson("/api/admin/fact-checks/{$record->id}/publish")->assertStatus(422)
            ->assertJsonStructure(['errors' => ['verdict_explanation']]);

        $this->putJson("/api/admin/fact-checks/{$record->id}", ['status' => 'FALSE', 'verdict_explanation' => 'Tidak benar.'])
            ->assertOk();
        $this->assertNotNull($record->fresh()->reviewed_at);
        $this->assertNull($record->fresh()->published_at);

        $this->postJson("/api/admin/fact-checks/{$record->id}/publish")->assertOk();
        $this->getJson("/api/fact-checks/{$record->id}")->assertOk()
            ->assertJsonPath('data.verdict_explanation', 'Tidak benar.')
            ->assertJsonPath('data.source_url', 'https://contoh.com')
            ->assertJsonMissingPath('data.reporter_note');

        $this->postJson("/api/admin/fact-checks/{$record->id}/unpublish")->assertOk();
        $this->getJson("/api/fact-checks/{$record->id}")->assertNotFound();
    }

    public function test_update_keeps_publication_date_and_protects_published_explanation(): void
    {
        $record = $this->pending(['verdict_explanation' => 'Awal.', 'published_at' => now()->subWeek()]);
        $publishedAt = $record->published_at->toDateTimeString();
        $this->admin();

        $this->putJson("/api/admin/fact-checks/{$record->id}", ['title' => 'Judul baru', 'published_at' => null, 'source' => 'ADMIN', 'report_count' => 900])
            ->assertOk();
        $fresh = $record->fresh();
        $this->assertSame($publishedAt, $fresh->published_at->toDateTimeString());
        $this->assertSame('REPORT', $fresh->source->value);
        $this->assertSame(1, $fresh->report_count);

        $this->putJson("/api/admin/fact-checks/{$record->id}", ['verdict_explanation' => ''])->assertStatus(422);
    }

    public function test_admin_entry_is_published_immediately_and_rejects_unsafe_source_url(): void
    {
        $payload = ['title' => 'Klarifikasi', 'claim' => 'klaim', 'status' => 'VERIFIED', 'verdict_explanation' => 'Benar.'];
        $this->admin();

        $this->postJson('/api/admin/fact-checks', $payload + ['source_url' => 'javascript:alert(1)'])->assertStatus(422);
        $this->postJson('/api/admin/fact-checks', $payload + ['source_url' => 'https://contoh.com/?utm_source=x'])
            ->assertCreated()
            ->assertJsonPath('data.source', 'ADMIN')
            ->assertJsonPath('data.source_url', 'https://contoh.com');

        $record = FactCheck::sole();
        $this->assertNotNull($record->published_at);
        $this->assertNotNull($record->reviewed_at);
    }

    public function test_delete_is_soft(): void
    {
        $record = $this->pending();

        $this->admin()->deleteJson("/api/admin/fact-checks/{$record->id}")->assertOk();

        $this->assertSoftDeleted($record);
        $this->getJson("/api/admin/fact-checks/{$record->id}")->assertNotFound();
        $this->getJson('/api/admin/fact-checks/'.Str::uuid())->assertNotFound();
    }

    public function test_blocked_words_and_domains_crud_takes_effect_immediately(): void
    {
        $precheck = fn (array $data) => $this->postJson('/api/fact-checks/precheck', $data)->json('data.ok');
        $this->assertTrue($precheck(['catatan' => 'contohkata', 'link' => 'https://toko.contoh.com']));
        $this->admin();

        $wordId = $this->postJson('/api/admin/blocked-words', ['word' => ' ContohKata ', 'type' => 'OTHER'])
            ->assertCreated()->assertJsonPath('data.word', 'contohkata')->assertJsonPath('data.is_active', true)->json('data.id');
        $this->postJson('/api/admin/blocked-words', ['word' => 'contohkata', 'type' => 'OTHER'])->assertStatus(422);
        $this->assertFalse($precheck(['catatan' => 'contohkata']));

        $this->putJson("/api/admin/blocked-words/{$wordId}", ['is_active' => false])->assertOk();
        $this->assertTrue($precheck(['catatan' => 'contohkata']));
        $this->deleteJson("/api/admin/blocked-words/{$wordId}")->assertOk();
        $this->assertSame(0, BlockedWord::count());

        $domainId = $this->postJson('/api/admin/blocked-domains', ['domain' => 'https://www.Toko.contoh.com/produk', 'type' => 'PHISHING'])
            ->assertCreated()->assertJsonPath('data.domain', 'toko.contoh.com')->assertJsonPath('data.source', 'MANUAL')->json('data.id');
        $this->assertFalse($precheck(['link' => 'https://toko.contoh.com']));
        $this->postJson('/api/admin/blocked-domains', ['domain' => 'com', 'type' => 'OTHER'])->assertStatus(422);
        $this->putJson("/api/admin/blocked-domains/{$domainId}", ['note' => 'penipuan'])->assertOk();
        $this->deleteJson("/api/admin/blocked-domains/{$domainId}")->assertOk();
        $this->assertSame(0, BlockedDomain::count());
    }

    public function test_moderation_logs_are_paginated_and_filtered(): void
    {
        foreach (range(1, 21) as $i) {
            ModerationLog::create(['context' => 'fact_check_report', 'field' => 'link', 'verdict' => 'BLOCKED', 'reason_code' => 'LINK_IP', 'ip_hash' => 'abc']);
        }
        ModerationLog::create(['context' => 'fact_check_report', 'field' => 'catatan', 'verdict' => 'BLOCKED', 'reason_code' => 'PROFANITY']);
        $this->admin();

        $this->getJson('/api/admin/moderation-logs')->assertOk()
            ->assertJsonPath('meta.per_page', 20)
            ->assertJsonPath('meta.total', 22)
            ->assertJsonPath('meta.reason_codes', ['LINK_IP', 'PROFANITY'])
            ->assertJsonMissingPath('data.0.ip_hash');
        $this->getJson('/api/admin/moderation-logs?reason_code=PROFANITY')->assertJsonPath('meta.total', 1);
        $this->postJson('/api/admin/moderation-logs')->assertStatus(405);
    }

    public function test_seeders_are_idempotent_and_keep_admin_choices(): void
    {
        $this->seed([BlockedWordSeeder::class, BlockedDomainSeeder::class]);
        $words = BlockedWord::count();
        BlockedWord::where('word', 'anjing')->first()->update(['is_active' => false]);

        $this->seed([BlockedWordSeeder::class, BlockedDomainSeeder::class]);

        $this->assertSame($words, BlockedWord::count());
        $this->assertSame(2, BlockedDomain::count());
        $this->assertFalse(BlockedWord::where('word', 'anjing')->value('is_active') ? true : false);
    }
}
