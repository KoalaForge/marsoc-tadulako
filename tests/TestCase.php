<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    private static bool $migrated = false;

    protected function setUp(): void
    {
        parent::setUp();

        // Media ids restart per test database; never let tests read or delete the dev disk.
        Storage::fake('public');

        if (! self::$migrated) {
            $this->artisan('migrate', ['--force' => true])->run();
            $this->artisan('migrate', [
                '--database' => 'sqlite_media',
                '--path' => 'database/migrations/media',
                '--force' => true,
            ])->run();

            self::$migrated = true;
        }
    }
}
