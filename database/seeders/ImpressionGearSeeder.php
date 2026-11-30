<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\GearItem;
use App\Models\PageBlock;
use Database\Seeders\Data\ImpressionGearFixture;
use Illuminate\Database\Seeder;

/**
 * Reference gear for the Impression page (the body armor section).
 * Create-if-missing by key, never overwrite: an admin's edit survives a
 * re-run, and running twice never duplicates. Called by DatabaseSeeder and
 * by the data migration, so dev and production end up identical.
 */
class ImpressionGearSeeder extends Seeder
{
    /** Fixture rows grouped as written; add new groups here. */
    private static function rows(): array
    {
        return ImpressionGearFixture::bodyArmor();
    }

    /** @return list<string> keys this seeder owns, for the migration's down() */
    public static function keys(): array
    {
        return array_column(self::rows(), 'key');
    }

    /** @return list<string> block keys this seeder owns */
    public static function blockKeys(): array
    {
        return array_map(fn (string $g): string => "impression.{$g}", array_keys(ImpressionGearFixture::blocks()));
    }

    public function run(): void
    {
        // Conversions run inline: the seeder must not depend on a queue worker.
        config(['media-library.queue_conversions_by_default' => false]);

        $this->blocks();

        foreach (self::rows() as $i => $row) {
            $item = GearItem::query()->where('key', $row['key'])->first();

            if ($item === null) {
                $item = GearItem::query()->create([
                    'key' => $row['key'],
                    'group' => $row['group'],
                    'name' => $row['name'],
                    'maker' => $row['maker'],
                    'description' => $row['description'],
                    'period' => $row['period'],
                    'evidence_level' => $row['evidence_level'],
                    'evidence' => $row['evidence'],
                    'unverified' => $row['unverified'],
                    'sources' => $row['sources'],
                    'sort' => ($i + 1) * 10,
                    'is_published' => true,
                ]);
            }

            $this->attach($item, $row['photos']);
        }
    }

    private function blocks(): void
    {
        $sort = 44; // the gear sections render between weapons (40) and headgear (50)

        foreach (ImpressionGearFixture::blocks() as $group => $block) {
            if (PageBlock::forKey("impression.{$group}") === null) {
                PageBlock::query()->create([
                    'page_key' => 'impression',
                    'block_key' => "impression.{$group}",
                    'layout' => 'definition_list',
                    'sort' => $sort,
                    'heading' => $block['heading'],
                    'subheading' => $block['subheading'],
                    'is_published' => true,
                ]);
            }

            $sort++;
        }
    }

    /** @param  list<array{file: string, credit: array<string, string>}>  $photos */
    private function attach(GearItem $item, array $photos): void
    {
        if (! config('mrt.seed_media') || $item->getMedia('photos')->isNotEmpty()) {
            return;
        }

        foreach ($photos as $photo) {
            $item->addMedia(database_path('seeders/images/gear/'.$photo['file']))
                ->preservingOriginal()
                ->withCustomProperties(['credit' => $photo['credit']])
                ->toMediaCollection('photos');
        }
    }
}
