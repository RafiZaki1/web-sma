<?php

namespace Tests\Unit;

use App\Support\VercelRuntime;
use PHPUnit\Framework\TestCase;

class VercelRuntimeTest extends TestCase
{
    private array $saved = [];

    protected function setUp(): void
    {
        foreach (['DB_HOST', 'APP_KEY'] as $key) {
            $this->saved[$key] = getenv($key);
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->saved as $key => $value) {
            putenv($value === false ? $key : "{$key}={$value}");
        }
    }

    public function test_live_mode_needs_online_database_and_real_key(): void
    {
        putenv('DB_HOST');
        putenv('APP_KEY=base64:abc');
        $this->assertFalse(VercelRuntime::isLive(), 'no database: stay read-only');

        putenv('DB_HOST=127.0.0.1');
        $this->assertFalse(VercelRuntime::isLive(), 'local host is not an online database');

        putenv('DB_HOST=gateway01.ap-southeast-1.prod.aws.tidbcloud.com');
        putenv('APP_KEY');
        $this->assertFalse(VercelRuntime::isLive(), 'no APP_KEY: never sign admin sessions with the derived key');

        putenv('APP_KEY=base64:abc');
        $this->assertTrue(VercelRuntime::isLive());
    }
}
