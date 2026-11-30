<?php

declare(strict_types=1);

use App\Models\GearItem;
use App\Models\PageBlock;
use Database\Seeders\ImpressionGearSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Data migration: puts the reference gear on a live database by calling the
 * same seeder `db:seed` uses (single source of truth). Idempotent — see the
 * seeder. down() removes only the rows this seeder owns, so gear an admin
 * added by hand survives a rollback.
 */
return new class extends Migration
{
    public function up(): void
    {
        (new ImpressionGearSeeder)->run();
    }

    public function down(): void
    {
        // Model delete (not a bulk query) so attached media is removed too.
        GearItem::query()->whereIn('key', ImpressionGearSeeder::keys())->get()->each->delete();

        // A heading stays while any gear (e.g. added by an admin) still uses its group.
        foreach (ImpressionGearSeeder::blockKeys() as $blockKey) {
            $group = substr($blockKey, strlen('impression.'));

            if (! GearItem::query()->where('group', $group)->exists()) {
                PageBlock::query()->where('block_key', $blockKey)->delete();
            }
        }
    }
};
