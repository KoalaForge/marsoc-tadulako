<?php

declare(strict_types=1);

use App\Models\GearItem;
use App\Models\PageBlock;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ImpressionGearSeeder;
use Database\Seeders\PageBlockSeeder;

/** @return array<string, mixed> */
function impressionProps(string $locale = 'id'): array
{
    $html = test()->get("/{$locale}/impression")->assertSuccessful()->getContent();
    preg_match('/<script data-page="app" type="application\/json">(.*?)<\/script>/s', $html, $m);

    return json_decode($m[1], true)['props'];
}

function gearMigration(): object
{
    return require database_path('migrations/2026_11_30_000000_seed_impression_gear.php');
}

beforeEach(function (): void {
    (new PageBlockSeeder)->run();
});

it('shows the body armor section with AVS, its written source and a credited photo', function (): void {
    config(['mrt.seed_media' => true]);
    (new ImpressionGearSeeder)->run();

    $props = impressionProps();
    $avs = collect($props['gear']['body-armor'])->firstWhere('key', 'avs');

    expect($props['blocks']['body-armor']['heading'])->not->toBeEmpty()
        ->and($avs)->not->toBeNull()
        ->and($avs['name'])->toBe('AVS')
        ->and($avs['description']['en'])->not->toBeEmpty()
        ->and($avs['description']['id'])->not->toBeEmpty()
        ->and($avs['sources'])->not->toBeEmpty()
        ->and($avs['sources'][0]['url'])->toStartWith('https://')
        ->and($avs['photos'])->not->toBeEmpty()
        ->and($avs['photos'][0]['url'])->not->toBeEmpty()
        ->and($avs['photos'][0]['credit'])->toHaveKeys(['creator', 'unit', 'date', 'source_url', 'license'])
        ->and($avs['photos'][0]['credit']['source_url'])->toStartWith('https://')
        ->and($avs['photos'][0]['credit']['license'])->not->toBeEmpty();
});

it('only publishes gear that has a written source', function (): void {
    (new ImpressionGearSeeder)->run();

    foreach (GearItem::query()->get() as $item) {
        expect($item->sources)->not->toBeEmpty("{$item->key} has no source");
    }
});

it('keeps unpublished gear off the page', function (): void {
    (new ImpressionGearSeeder)->run();
    GearItem::query()->where('key', 'avs')->update(['is_published' => false]);

    expect(collect(impressionProps()['gear']['body-armor'])->pluck('key')->all())->not->toContain('avs');
});

it('does not duplicate gear when the seeder runs twice', function (): void {
    (new ImpressionGearSeeder)->run();
    $first = GearItem::query()->count();
    (new ImpressionGearSeeder)->run();

    expect($first)->toBeGreaterThan(0)
        ->and(GearItem::query()->count())->toBe($first);
});

it('fills the body armor block on a plain db:seed', function (): void {
    $this->seed(DatabaseSeeder::class);

    expect(collect(impressionProps()['gear']['body-armor'])->pluck('key')->all())->toContain('avs');
});

it('seeds through the data migration and removes only its own rows on down()', function (): void {
    GearItem::query()->create(['key' => 'admin-made', 'group' => 'body-armor', 'name' => 'Admin Made', 'sort' => 999, 'is_published' => true]);

    gearMigration()->up();
    $afterUp = GearItem::query()->pluck('key')->all();

    expect($afterUp)->toContain('avs', 'admin-made');

    gearMigration()->down();

    expect(GearItem::query()->pluck('key')->all())->toBe(['admin-made']);
});

it('keeps an admin edit when the migration or seeder runs again', function (): void {
    (new ImpressionGearSeeder)->run();
    GearItem::query()->where('key', 'avs')->update(['name' => 'AVS (edited)']);

    (new ImpressionGearSeeder)->run();
    gearMigration()->up();

    expect(GearItem::query()->where('key', 'avs')->value('name'))->toBe('AVS (edited)');
});

it('keeps published gear without a written source off the page', function (): void {
    GearItem::query()->create(['key' => 'no-source', 'group' => 'body-armor', 'name' => 'No Source', 'sort' => 1, 'is_published' => true]);
    GearItem::query()->create(['key' => 'with-source', 'group' => 'body-armor', 'name' => 'With Source', 'sort' => 2, 'is_published' => true, 'sources' => [['label' => 'Manual', 'url' => 'https://example.mil/m']]]);

    expect(collect(impressionProps()['gear']['body-armor'])->pluck('key')->all())->toBe(['with-source']);
});

it('keeps the section heading on down() while admin-added gear still uses it', function (): void {
    gearMigration()->up();
    GearItem::query()->create(['key' => 'admin-made', 'group' => 'body-armor', 'name' => 'Admin Made', 'sort' => 999, 'is_published' => true]);

    gearMigration()->down();

    expect(PageBlock::forKey('impression.body-armor'))->not->toBeNull();

    GearItem::query()->where('key', 'admin-made')->delete();
    gearMigration()->down();

    expect(PageBlock::forKey('impression.body-armor'))->toBeNull();
});
