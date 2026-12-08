<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\PageBlock;
use Database\Seeders\Data\JoinReadinessFixture;
use Illuminate\Database\Seeder;

/**
 * The gear-readiness rule on the Join page. Create-if-missing by block key,
 * never overwrite: an admin's edit survives a re-run. Called by DatabaseSeeder
 * and by the data migration, so dev and production end up identical.
 */
class JoinReadinessSeeder extends Seeder
{
    /** @return list<string> block keys this seeder owns, for the migration's down() */
    public static function blockKeys(): array
    {
        return array_keys(JoinReadinessFixture::blocks());
    }

    public function run(): void
    {
        foreach (JoinReadinessFixture::blocks() as $blockKey => $block) {
            if (PageBlock::forKey($blockKey) === null) {
                PageBlock::query()->create([...$block, 'block_key' => $blockKey, 'is_published' => true]);
            }
        }
    }
}
