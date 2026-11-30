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

it('lists exactly the eight requested vests, in order, in both locales', function (): void {
    (new ImpressionGearSeeder)->run();

    $props = impressionProps();
    $vests = collect($props['gear']['body-armor']);

    expect($props['blocks']['body-armor']['heading'])->not->toBeEmpty()
        ->and($vests->pluck('key')->all())->toBe(['avs', 'jpc', 'jpc-2-0', 'fsbe', 'ciras-mar', 'mbav', 'cpc', 'lbav'])
        ->and($vests->pluck('name')->all())->toBe(['AVS', 'JPC', 'JPC 2.0', 'FSBE', 'CIRAS MAR', 'MBAV', 'CPC', 'LBAV']);

    foreach ($vests as $vest) {
        expect($vest['description']['id'])->not->toBeEmpty("{$vest['key']} id")
            ->and($vest['description']['en'])->not->toBeEmpty("{$vest['key']} en");
    }
});

it('puts photos only on vests where the vest is clearly shown', function (): void {
    config(['mrt.seed_media' => true]);
    (new ImpressionGearSeeder)->run();

    $vests = collect(impressionProps()['gear']['body-armor'])->keyBy('key');

    expect($vests['avs']['images'])->toHaveCount(1)
        ->and($vests['mbav']['images'])->toHaveCount(2)
        ->and($vests['jpc']['images'])->toBe([])
        ->and($vests['lbav']['images'])->toBe([]);

    foreach ([...$vests['avs']['images'], ...$vests['mbav']['images']] as $url) {
        expect($url)->not->toBeEmpty();
    }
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
        ->and($credits->pluck('url')->unique()->count())->toBe($credits->count())
        ->and($sources->pluck('url')->all())->toContain(
            'https://www.dvidshub.net/image/4480620/marine-raiders-integrate-with-afsoc',
            'https://www.marsoc.marines.mil/Portals/31/Documents/MMAC%20Individual%20Equipment%20List.pdf',
            'https://soldiersystems.net/2010/01/28/spear-balcs-low-visibility-body-armor-vest-lbav-pre-solicitation/',
            'https://www.cryeprecision.com/JPC-2-0',
        );

    foreach ($refs as $ref) {
        expect($ref['label'])->not->toBeEmpty()->and($ref['url'])->toStartWith('https://');
    }

    expect($credits)->toHaveCount(3)
        ->and($credits->pluck('label')->implode(' '))->toContain('Joseph Pick', 'Kyle McNally', 'Public domain');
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

    expect(collect($props['gear']['body-armor'])->pluck('key')->all())->toContain('avs', 'lbav')
        ->and($props['gear']['belt-pouches'])->not->toBeEmpty();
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
        ->and(PageBlock::forKey('impression.belt-pouches'))->toBeNull()
        ->and(PageBlock::forKey('impression.body-armor'))->toBeNull();
});

it('shows belt & pouches with every item grouped by a function', function (): void {
    (new ImpressionGearSeeder)->run();

    $props = impressionProps();
    $items = collect($props['gear']['belt-pouches']);

    expect($props['blocks']['belt-pouches']['heading'])->not->toBeEmpty()
        ->and($items->pluck('function')->filter()->count())->toBe($items->count())
        ->and($items->pluck('function')->unique()->values()->all())->toBe(['belt', 'magazine', 'grenade', 'medical', 'utility', 'holster']);
});

it('orders belt and pouch groups by function, whatever the sort values', function (): void {
    (new ImpressionGearSeeder)->run();
    GearItem::query()->create(['key' => 'radio-test', 'group' => 'belt-pouches', 'function' => 'radio', 'name' => 'Radio Test', 'sort' => 1, 'is_published' => true, 'sources' => [['label' => 'M', 'url' => 'https://example.mil/m']]]);

    $functions = collect(impressionProps()['gear']['belt-pouches'])->pluck('function')->unique()->values()->all();

    expect($functions)->toBe(['belt', 'magazine', 'grenade', 'radio', 'medical', 'utility', 'holster']);
});

it('says in both locales when no source shows Raider use', function (): void {
    (new ImpressionGearSeeder)->run();

    $noSource = GearItem::query()->whereIn('key', ['jpc-2-0', 'ciras-mar', 'cpc'])->get();

    expect($noSource)->toHaveCount(3);

    foreach ($noSource as $item) {
        expect(strtolower($item->getTranslation('context', 'en')))->toContain('no source for raider')
            ->and(strtolower($item->getTranslation('context', 'id')))->toContain('belum ada sumber pemakaian raider');
    }

    $generic = GearItem::query()->whereIn('key', ['mag-rifle-30rd-double', 'grenade-frag-m67', 'grenade-40mm', 'medical-ifak'])->get();

    expect($generic)->toHaveCount(4);

    foreach ($generic as $item) {
        expect(strtolower($item->getTranslation('context', 'en')))->toMatch('/not raider-specific|not a raider claim/')
            ->and(strtolower($item->getTranslation('context', 'id')))->toMatch('/bukan khusus raider|bukan klaim raider/');
    }
});

it('backs the Raider-course gear with the official MARSOC equipment list', function (): void {
    (new ImpressionGearSeeder)->run();

    $missing = collect(['jpc', 'flashbang-pouch', 'holster-glock19-level2'])
        ->reject(fn (string $key): bool => str_contains(
            collect(GearItem::query()->where('key', $key)->first()->sources)->pluck('url')->implode(' '),
            'marsoc.marines.mil',
        ))
        ->values()
        ->all();

    expect($missing)->toBe([]);
});

it('does not ship vests, plates or accessories nobody asked for', function (): void {
    $keys = collect([...ImpressionGearFixture::bodyArmor(), ...ImpressionGearFixture::beltPouches()])->pluck('key');

    expect($keys->all())->not->toContain('plate', 'soft-armor', 'cummerbund', 'molle');
});

it('ships every fixture photo as a real JPEG of at most 300 KB and 1600 px', function (): void {
    $rows = [...ImpressionGearFixture::bodyArmor(), ...ImpressionGearFixture::beltPouches()];
    $files = collect($rows)->pluck('photos')->flatten(1)->pluck('file');

    expect($files->count())->toBe(3);

    foreach ($files as $file) {
        $path = database_path("seeders/images/gear/{$file}");
        [$width, , $type] = getimagesize($path);

        expect($type)->toBe(IMAGETYPE_JPEG)
            ->and($width)->toBeLessThanOrEqual(1600)
            ->and(filesize($path))->toBeLessThanOrEqual(300 * 1024);
    }
});
