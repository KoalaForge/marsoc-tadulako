<?php

declare(strict_types=1);

use App\Models\PageBlock;
use Database\Seeders\JoinReadinessSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Data migration: puts the Join page gear-readiness rule on a live database by
 * calling the same seeder `db:seed` uses. Idempotent — see the seeder. down()
 * removes only the blocks this seeder owns.
 */
return new class extends Migration
{
    public function up(): void
    {
        (new JoinReadinessSeeder)->run();
    }

    public function down(): void
    {
        PageBlock::query()->whereIn('block_key', JoinReadinessSeeder::blockKeys())->get()->each->delete();
    }
};
