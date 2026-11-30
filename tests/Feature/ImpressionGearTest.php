<?php

declare(strict_types=1);

use App\Models\GearItem;
use App\Models\PageBlock;
use Database\Seeders\Data\ImpressionGearFixture;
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

it('lists exactly the requested vests, JPC and JPC 2.0 as one, in order, in both locales', function (): void {
    (new ImpressionGearSeeder)->run();

    $props = impressionProps();
    $vests = collect($props['gear']['body-armor']);

    expect($props['blocks']['body-armor']['heading'])->not->toBeEmpty()
        ->and($vests->pluck('key')->all())->toBe(['avs', 'jpc', 'fsbe', 'ciras-mar', 'mbav', 'cpc', 'lbav'])
        ->and($vests->pluck('name')->all())->toBe(['AVS', 'JPC / JPC 2.0', 'FSBE', 'CIRAS MAR', 'MBAV', 'CPC', 'LBAV']);

    foreach ($vests as $vest) {
        expect($vest['description']['id'])->not->toBeEmpty("{$vest['key']} id")
            ->and($vest['description']['en'])->not->toBeEmpty("{$vest['key']} en");
    }
});

it('gives every vest a reference photo first, then the real operator photos', function (): void {
    config(['mrt.seed_media' => true]);
    (new ImpressionGearSeeder)->run();

    $vests = collect(impressionProps()['gear']['body-armor'])->keyBy('key');

    foreach ($vests as $key => $vest) {
        expect($vest['images'])->not->toBeEmpty("{$key} has no photo");
    }

    expect($vests['avs']['images'])->toHaveCount(2)
        ->and($vests['mbav']['images'])->toHaveCount(4)
        ->and($vests['jpc']['images'])->toHaveCount(1)
        ->and($vests['lbav']['images'])->toHaveCount(1);
});

it('lets an admin add an operator photo behind the reference photo', function (): void {
    config(['mrt.seed_media' => true]);
    (new ImpressionGearSeeder)->run();
    $item = GearItem::query()->where('key', 'jpc')->first();
    $before = $item->getMedia('photos')->count();

    $item->addMedia(database_path('seeders/images/gear/avs-3d-mrb-eglin-2018.jpg'))
        ->preservingOriginal()
        ->withCustomProperties(['credit' => ['creator' => 'Test Creator', 'unit' => 'Test Unit', 'date' => '2024-01-01', 'source_url' => 'https://example.mil/p', 'license' => 'Public domain']])
        ->toMediaCollection('photos');

    $vest = collect(impressionProps()['gear']['body-armor'])->firstWhere('key', 'jpc');

    expect($vest['images'])->toHaveCount($before + 1);
});

it('keeps sources and photo credits off the cards', function (): void {
    config(['mrt.seed_media' => true]);
    (new ImpressionGearSeeder)->run();

    foreach (impressionProps()['gear'] as $group) {
        foreach ($group as $item) {
            expect($item)->not->toHaveKeys(['sources', 'photos', 'credit']);
        }
    }
});

it('lists every source and photo credit once, in the reference library data', function (): void {
    config(['mrt.seed_media' => true]);
    (new ImpressionGearSeeder)->run();

    $refs = collect(impressionProps()['gearReferences']);
    $credits = $refs->filter(fn (array $r): bool => str_starts_with($r['label'], 'Photo'))->values();
    $sources = $refs->reject(fn (array $r): bool => str_starts_with($r['label'], 'Photo'))->values();

    expect($sources->pluck('url')->unique()->count())->toBe($sources->count())
        ->and($sources->pluck('url')->all())->toContain(
            'https://www.dvidshub.net/image/4480620/marine-raiders-integrate-with-afsoc',
            'https://www.marsoc.marines.mil/Portals/31/Documents/MMAC%20Individual%20Equipment%20List.pdf',
            'https://soldiersystems.net/2010/01/28/spear-balcs-low-visibility-body-armor-vest-lbav-pre-solicitation/',
            'https://www.cryeprecision.com/JPC-2-0',
        );

    foreach ($sources as $ref) {
        expect($ref['label'])->not->toBeEmpty()->and($ref['url'])->toStartWith('https://');
    }

    $operator = $credits->whereNotNull('url');
    $reference = $credits->whereNull('url');

    expect($operator)->toHaveCount(3)
        ->and($operator->pluck('label')->implode(' '))->toContain('Joseph Pick', 'Kyle McNally', 'Public domain')
        ->and($reference)->toHaveCount(7)
        ->and($reference->pluck('label')->implode(' '))->toContain('belum diverifikasi');
});

it('only publishes gear that has a written source', function (): void {
    (new ImpressionGearSeeder)->run();

    foreach (GearItem::query()->get() as $item) {
        expect($item->sources)->not->toBeEmpty("{$item->key} has no source");
    }

    GearItem::query()->create(['key' => 'no-source', 'group' => 'body-armor', 'name' => 'No Source', 'sort' => 1, 'is_published' => true]);

    expect(collect(impressionProps()['gear']['body-armor'])->pluck('key')->all())->not->toContain('no-source');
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

it('fills the gear sections on a plain db:seed', function (): void {
    $this->seed(DatabaseSeeder::class);

    $props = impressionProps();

    expect(collect($props['gear']['body-armor'])->pluck('key')->all())->toContain('avs', 'lbav');
});

it('seeds through the data migration and removes only its own rows on down()', function (): void {
    GearItem::query()->create(['key' => 'admin-made', 'group' => 'body-armor', 'name' => 'Admin Made', 'sort' => 999, 'is_published' => true]);

    gearMigration()->up();

    expect(GearItem::query()->pluck('key')->all())->toContain('avs', 'admin-made');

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

it('keeps the section heading on down() while admin-added gear still uses it', function (): void {
    gearMigration()->up();
    GearItem::query()->create(['key' => 'admin-made', 'group' => 'body-armor', 'name' => 'Admin Made', 'sort' => 999, 'is_published' => true]);

    gearMigration()->down();

    expect(PageBlock::forKey('impression.body-armor'))->not->toBeNull();

    GearItem::query()->where('key', 'admin-made')->delete();
    gearMigration()->down();

    expect(PageBlock::forKey('impression.body-armor'))->toBeNull();
});

it('removes every seeded row and heading on down()', function (): void {
    gearMigration()->up();
    gearMigration()->down();

    expect(GearItem::query()->count())->toBe(0)
        ->and(PageBlock::forKey('impression.body-armor'))->toBeNull();
});

it('says in both locales when no source shows Raider use', function (): void {
    (new ImpressionGearSeeder)->run();

    $noSource = GearItem::query()->whereIn('key', ['ciras-mar', 'cpc'])->get();

    expect($noSource)->toHaveCount(2);

    foreach ($noSource as $item) {
        expect(strtolower($item->getTranslation('context', 'en')))->toContain('no source for raider')
            ->and(strtolower($item->getTranslation('context', 'id')))->toContain('belum ada sumber pemakaian raider');
    }
});

it('backs the JPC with the official MARSOC equipment list', function (): void {
    (new ImpressionGearSeeder)->run();

    $missing = collect(['jpc'])
        ->reject(fn (string $key): bool => str_contains(
            collect(GearItem::query()->where('key', $key)->first()->sources)->pluck('url')->implode(' '),
            'marsoc.marines.mil',
        ))
        ->values()
        ->all();

    expect($missing)->toBe([]);
});

it('ships only the requested vests: no plates, accessories, belts or pouches', function (): void {
    $keys = collect(ImpressionGearFixture::bodyArmor())->pluck('key');

    $groups = collect(ImpressionGearFixture::bodyArmor())->pluck('group')->unique()->all();

    expect($keys->all())->not->toContain('plate', 'soft-armor', 'cummerbund', 'molle')
        ->and($keys->all())->toBe(['avs', 'jpc', 'fsbe', 'ciras-mar', 'mbav', 'cpc', 'lbav'])
        ->and($groups)->toBe(['body-armor']);
});

it('ships every fixture photo as a real JPEG of at most 300 KB and 1600 px', function (): void {
    $rows = ImpressionGearFixture::bodyArmor();
    $files = collect($rows)->pluck('photos')->flatten(1)->pluck('file');

    expect($files->count())->toBe(11);

    foreach ($files as $file) {
        $path = database_path("seeders/images/gear/{$file}");
        [$width, , $type] = getimagesize($path);

        expect($type)->toBe(IMAGETYPE_JPEG)
            ->and($width)->toBeLessThanOrEqual(1600)
            ->and(filesize($path))->toBeLessThanOrEqual(300 * 1024);
    }
});

it('has no belt or pouch section on the page', function (): void {
    (new ImpressionGearSeeder)->run();

    $props = impressionProps();

    expect(array_keys($props['gear']))->toBe(['body-armor'])
        ->and($props['blocks'])->not->toHaveKey('belt-pouches')
        ->and(PageBlock::forKey('impression.belt-pouches'))->toBeNull();
});
