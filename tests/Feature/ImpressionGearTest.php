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

function gearItem(string $key): GearItem
{
    return GearItem::query()->where('key', $key)->firstOrFail();
}

beforeEach(function (): void {
    (new PageBlockSeeder)->run();
});

it('lists the requested vests in order, with LV-MBAV kept apart from MBAV', function (): void {
    (new ImpressionGearSeeder)->run();

    $props = impressionProps();
    $vests = collect($props['gear']['body-armor']);

    expect($props['blocks']['body-armor']['heading'])->not->toBeEmpty()
        ->and($vests->pluck('key')->all())->toBe(['avs', 'jpc', 'fsbe', 'ciras-mar', 'mbav', 'lv-mbav', 'cpc', 'lbav'])
        ->and($vests->pluck('name')->all())->toBe(['AVS', 'JPC / JPC 2.0', 'FSBE / FSBE II', 'CIRAS MAR', 'MBAV', 'LV-MBAV', 'CPC', 'LBAV']);

    foreach ($vests as $vest) {
        expect($vest['description']['id'])->not->toBeEmpty("{$vest['key']} id")
            ->and($vest['description']['en'])->not->toBeEmpty("{$vest['key']} en");
    }
});

it('gives every vest a maker, period, graded evidence in both locales', function (): void {
    (new ImpressionGearSeeder)->run();

    foreach (impressionProps()['gear']['body-armor'] as $vest) {
        expect($vest['maker'])->not->toBeEmpty("{$vest['key']} maker")
            ->and($vest['period']['id'])->not->toBeEmpty("{$vest['key']} period id")
            ->and($vest['period']['en'])->not->toBeEmpty("{$vest['key']} period en")
            ->and($vest['evidence']['id'])->not->toBeEmpty("{$vest['key']} evidence id")
            ->and($vest['evidence']['en'])->not->toBeEmpty("{$vest['key']} evidence en")
            ->and(['documented', 'reported'])->toContain($vest['evidenceLevel']);
    }
});

it('grades the evidence per vest as the evidence matrix does', function (): void {
    (new ImpressionGearSeeder)->run();

    $levels = collect(impressionProps()['gear']['body-armor'])->pluck('evidenceLevel', 'key')->all();

    expect($levels)->toBe([
        'avs' => 'reported',
        'jpc' => 'documented',
        'fsbe' => 'documented',
        'ciras-mar' => 'reported',
        'mbav' => 'reported',
        'lv-mbav' => 'reported',
        'cpc' => 'reported',
        'lbav' => 'reported',
    ]);
});

it('does not turn the MMAC course list into a claim that all Raiders are issued the JPC', function (): void {
    (new ImpressionGearSeeder)->run();

    $jpc = gearItem('jpc');
    $official = collect($jpc->sources)->firstWhere('kind', 'official');

    expect($jpc->getTranslation('evidence', 'en'))->toContain('MMAC equipment list')->not->toContain('standard issue')
        ->and($jpc->getTranslation('evidence', 'id'))->not->toContain('issue standar')
        ->and($official['url'])->toContain('marsoc.marines.mil');
});

it('describes FSBE as a kit and grounds MARSOC use in the 2009 Marine Corps answer to Congress', function (): void {
    (new ImpressionGearSeeder)->run();

    $fsbe = gearItem('fsbe');

    expect($fsbe->getTranslation('description', 'en'))->toContain('kit')
        ->and($fsbe->getTranslation('description', 'en'))->toContain('not a single')
        ->and(collect($fsbe->sources)->where('kind', 'official')->pluck('url')->implode(' '))->toContain('CHRG-111hhrg56260');
});

it('keeps the BAE LVBAV claim, the Crye LV-MBAV and the Eagle MBAV apart', function (): void {
    (new ImpressionGearSeeder)->run();

    $lbav = gearItem('lbav');
    $lv = gearItem('lv-mbav');
    $mbav = gearItem('mbav');

    // The maker of the LVBAV is disputed, so it is never stated as fact in the description.
    expect($lbav->getTranslation('description', 'en'))->not->toContain('BAE')
        ->and($lbav->getTranslation('evidence', 'en'))->toContain('Crye')->toContain('BAE')
        ->and(collect($lbav->sources)->pluck('url')->implode(' '))->toContain('projectusmc')
        ->and(collect($lv->sources)->pluck('url')->implode(' '))->not->toContain('projectusmc')
        ->and($mbav->getTranslation('description', 'en'))->not->toContain('Crye')
        ->and($mbav->maker)->toContain('Eagle')
        ->and($lv->maker)->toContain('Crye');
});

it('dates the MBAV and the LVBAV from the 2005 USSOCOM article, not a later year', function (): void {
    (new ImpressionGearSeeder)->run();

    foreach (['mbav', 'lbav'] as $key) {
        $item = gearItem($key);

        expect($item->getTranslation('period', 'en'))->toContain('2005')
            ->and(collect($item->sources)->pluck('url')->implode(' '))->toContain('TipOfTheSpear');
    }
});

it('shows the DVIDS operator photos behind the reference photo of the AVS and LV-MBAV', function (): void {
    config(['mrt.seed_media' => true]);
    (new ImpressionGearSeeder)->run();

    $counts = collect(impressionProps()['gear']['body-armor'])->mapWithKeys(fn ($v) => [$v['key'] => count($v['images'])])->all();

    // First photo is always the reference photo; operator photos follow it.
    expect($counts)->toBe([
        'avs' => 4, 'jpc' => 1, 'fsbe' => 1, 'ciras-mar' => 1,
        'mbav' => 1, 'lv-mbav' => 3, 'cpc' => 1, 'lbav' => 1,
    ]);
});

it('lets an admin add an operator photo behind the reference photo', function (): void {
    config(['mrt.seed_media' => true]);
    (new ImpressionGearSeeder)->run();
    $item = gearItem('jpc');
    $before = $item->getMedia('photos')->count();

    $item->addMedia(database_path('seeders/images/gear/ref-avs-product.jpg'))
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

it('lists the reference library by kind: official, maker, secondary, community and photo credits', function (): void {
    config(['mrt.seed_media' => true]);
    (new ImpressionGearSeeder)->run();

    $byKind = collect(impressionProps()['gearReferences'])->groupBy('kind');

    expect($byKind->keys()->sort()->values()->all())->toBe(['community', 'maker', 'official', 'photo', 'secondary']);

    foreach (['official', 'maker', 'secondary', 'community'] as $kind) {
        $urls = $byKind[$kind]->pluck('url');

        expect($urls->unique()->count())->toBe($urls->count());

        foreach ($urls as $url) {
            expect($url)->toStartWith('https://');
        }
    }

    expect($byKind['official']->pluck('url')->implode(' '))->toContain('TipOfTheSpear', 'marsoc.marines.mil', 'CHRG-111hhrg56260', 'dvidshub.net/image/4480620')
        ->and($byKind['maker']->pluck('url')->implode(' '))->toContain('cryeprecision.com/Jumpable-Plate-Carrier', 'cryeprecision.com/JPC-2-0', 'cryeprecision.com/CAGE-PLATE-CARRIER-SET', 'cryeprecision.com/products/vests/avs')
        ->and($byKind['secondary']->pluck('url')->implode(' '))->toContain('soldiersystems.net', 'kommandopost.com', 'webbingbabel', 'loadoutroom.com')
        ->and($byKind['community']->pluck('label')->implode(' '))->toContain('MSORT 8541')
        ->and($byKind['community']->pluck('label')->implode(' '))->toContain('not an official inventory');

    // Only credited operator photos are listed; the owner-supplied product photos carry no credit entry.
    $photos = $byKind['photo'];

    expect($photos)->toHaveCount(5)
        ->and($photos->whereNull('url'))->toHaveCount(0)
        ->and($photos->pluck('url')->implode(' '))->toContain('dvidshub.net/image/4480620', 'dvidshub.net/image/4480720', 'dvidshub.net/image/4480722', '778659', '778665');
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

    expect($first)->toBe(8)
        ->and(GearItem::query()->count())->toBe($first);
});

it('fills the gear section on a plain db:seed', function (): void {
    $this->seed(DatabaseSeeder::class);

    expect(collect(impressionProps()['gear']['body-armor'])->pluck('key')->all())->toContain('avs', 'lbav', 'lv-mbav');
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

it('calls the section Historical Equipment and explains the evidence grades in both locales', function (): void {
    (new ImpressionGearSeeder)->run();

    $block = impressionProps()['blocks']['body-armor'];

    expect($block['heading']['en'])->toContain('Historical Equipment')
        ->and($block['subheading']['en'])->toContain('Documented', 'Reported')
        ->and($block['subheading']['id'])->toContain('Terdokumentasi', 'Dilaporkan');
});

it('ships only the requested vests: no plates, accessories, belts or pouches', function (): void {
    $rows = ImpressionGearFixture::bodyArmor();

    expect(collect($rows)->pluck('key')->all())->toBe(['avs', 'jpc', 'fsbe', 'ciras-mar', 'mbav', 'lv-mbav', 'cpc', 'lbav'])
        ->and(collect($rows)->pluck('group')->unique()->all())->toBe(['body-armor'])
        ->and(method_exists(ImpressionGearFixture::class, 'beltPouches'))->toBeFalse();
});

it('has no belt or pouch section on the page', function (): void {
    (new ImpressionGearSeeder)->run();

    $props = impressionProps();

    expect(array_keys($props['gear']))->toBe(['body-armor'])
        ->and($props['blocks'])->not->toHaveKey('belt-pouches')
        ->and(PageBlock::forKey('impression.belt-pouches'))->toBeNull();
});

it('ships every fixture photo as a real JPEG of at most 300 KB and 1600 px, eight product references plus the credited DVIDS photos', function (): void {
    $files = collect(ImpressionGearFixture::bodyArmor())->pluck('photos')->flatten(1)->pluck('file');

    expect($files)->toHaveCount(13)
        ->and($files->filter(fn ($f) => str_starts_with($f, 'ref-')))->toHaveCount(8);

    foreach ($files as $file) {
        $path = database_path("seeders/images/gear/{$file}");
        [$width, , $type] = getimagesize($path);

        expect($type)->toBe(IMAGETYPE_JPEG)
            ->and($width)->toBeLessThanOrEqual(1600)
            ->and(filesize($path))->toBeLessThanOrEqual(300 * 1024);
    }
});
