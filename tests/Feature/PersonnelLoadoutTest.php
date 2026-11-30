<?php

declare(strict_types=1);

use App\Models\MediaItem;
use App\Models\WeaponVariant;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LoadoutDemoSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

/** @return array<string, mixed> */
function loadoutPageProps(string $locale = 'id', string $callsign = 'raider-01'): array
{
    $html = test()->get("/{$locale}/personnel/{$callsign}")->assertSuccessful()->getContent();
    preg_match('/<script data-page="app" type="application\/json">(.*?)<\/script>/s', $html, $m);

    return json_decode($m[1], true)['props'];
}

/** @param array<string, mixed> $attributes */
function kit(string $key, string $group, array $attributes = []): MediaItem
{
    return MediaItem::create(array_merge([
        'key' => $key,
        'category' => 'equipment-photography',
        'type' => 'photo',
        'title' => ['id' => "Judul {$key}", 'en' => "Title {$key}"],
        'related_member_callsigns' => ['RAIDER-01'],
        'loadout_group' => $group,
    ], $attributes));
}

it('sends no loadout for a member with no linked items', function (): void {
    expect(loadoutPageProps()['loadout'])->toBeNull();
});

it('lists only published items linked to this member', function (): void {
    kit('helm', 'gear', ['body_zone' => 'head']);
    kit('hidden-helm', 'gear', ['body_zone' => 'head', 'is_published' => false]);
    kit('someone-elses', 'gear', ['body_zone' => 'head', 'related_member_callsigns' => ['RAIDER-02']]);
    MediaItem::create(['key' => 'plain', 'category' => 'field-activities', 'type' => 'photo', 'title' => ['id' => 'x', 'en' => 'x']]);

    $zones = loadoutPageProps()['loadout']['zones'];

    expect($zones)->toHaveCount(1)
        ->and(array_column($zones[0]['gear'], 'key'))->toBe(['helm']);
});

it('orders zones head to feet and nests accessories under their gear', function (): void {
    kit('boots', 'gear', ['body_zone' => 'feet']);
    kit('helm', 'gear', ['body_zone' => 'head']);
    kit('vest', 'gear', ['body_zone' => 'carry-rig']);
    kit('cover', 'accessories', ['parent_key' => 'helm']);
    kit('nvg', 'accessories', ['parent_key' => 'helm']);

    $zones = loadoutPageProps()['loadout']['zones'];

    expect(array_column($zones, 'zone'))->toBe(['head', 'carry-rig', 'feet'])
        ->and(array_column($zones[0]['gear'][0]['accessories'], 'key'))->toEqualCanonicalizing(['cover', 'nvg'])
        ->and($zones[1]['gear'][0]['accessories'])->toBe([]);
});

it('keeps unit kit separate from the body zones', function (): void {
    kit('helm', 'gear', ['body_zone' => 'head']);
    kit('radio', 'unit-kit');

    $loadout = loadoutPageProps()['loadout'];

    expect(array_column($loadout['unitKit'], 'key'))->toBe(['radio'])
        ->and(array_column($loadout['zones'], 'zone'))->toBe(['head']);
});

it('summarises the loadout with a count per group', function (): void {
    kit('helm', 'gear', ['body_zone' => 'head']);
    kit('vest', 'gear', ['body_zone' => 'carry-rig']);
    kit('cover', 'accessories', ['parent_key' => 'helm']);
    kit('radio', 'unit-kit');

    expect(loadoutPageProps()['loadout']['counts'])->toBe(['total' => 4, 'gear' => 2, 'accessories' => 1, 'unitKit' => 1]);
});

it('drops an accessory whose parent gear is not published', function (): void {
    kit('helm', 'gear', ['body_zone' => 'head', 'is_published' => false]);
    kit('cover', 'accessories', ['parent_key' => 'helm']);
    kit('vest', 'gear', ['body_zone' => 'carry-rig']);

    $loadout = loadoutPageProps()['loadout'];

    expect($loadout['counts']['accessories'])->toBe(0)
        ->and(array_column($loadout['zones'], 'zone'))->toBe(['carry-rig']);
});

it('shows weapon-linked gear in the weapon zone with its designation and category', function (): void {
    WeaponVariant::create(['key' => 'mk18-test', 'category' => 'rifle', 'name' => 'Mk18 Mod 1']);
    kit('rifle', 'gear', ['weapon_id' => 'mk18-test']);

    $gear = loadoutPageProps()['loadout']['zones'][0]['gear'][0];

    expect(loadoutPageProps()['loadout']['zones'][0]['zone'])->toBe('weapon')
        ->and($gear['weapon'])->toBe(['name' => 'Mk18 Mod 1', 'category' => 'rifle']);
});

it('ships both translations of every title and caption', function (): void {
    kit('helm', 'gear', ['body_zone' => 'head', 'caption' => ['id' => 'Helm utama', 'en' => 'Main helmet'], 'year_label' => '2024']);

    foreach (['id', 'en'] as $locale) {
        $gear = loadoutPageProps($locale)['loadout']['zones'][0]['gear'][0];

        expect($gear['title'])->toBe(['id' => 'Judul helm', 'en' => 'Title helm'])
            ->and($gear['caption']['en'])->toBe('Main helmet')
            ->and($gear['year'])->toBe('2024');
    }
});

it('links an item to its related activity for the viewer', function (): void {
    kit('helm', 'gear', ['body_zone' => 'head', 'related_activity_slug' => 'grid-zero-training-day']);
    kit('vest', 'gear', ['body_zone' => 'carry-rig', 'related_activity_slug' => 'no-such-activity']);

    $zones = loadoutPageProps()['loadout']['zones'];

    expect($zones[0]['gear'][0]['activity']['slug'])->toBe('grid-zero-training-day')
        ->and($zones[0]['gear'][0]['activity']['title'])->toHaveKeys(['id', 'en'])
        ->and($zones[1]['gear'][0]['activity'])->toBeNull();
});

it('loads the loadout in a constant number of queries however many items there are', function (): void {
    $count = function (): int {
        $connection = DB::connection('mongodb');
        $connection->flushQueryLog();
        $connection->enableQueryLog();
        loadoutPageProps();

        return count($connection->getQueryLog());
    };

    kit('helm', 'gear', ['body_zone' => 'head']);
    kit('cover', 'accessories', ['parent_key' => 'helm']);
    $count(); // warm-up: first request pays one-off cache and settings queries
    $few = $count();

    foreach (range(1, 12) as $i) {
        kit("extra-{$i}", 'gear', ['body_zone' => 'torso', 'related_activity_slug' => 'grid-zero-training-day']);
        kit("extra-acc-{$i}", 'accessories', ['parent_key' => "extra-{$i}"]);
    }

    expect($count())->toBe($few);
});

it('seeds demo loadouts that are flagged synthetic and removed by the purge command', function (): void {
    $this->seed(LoadoutDemoSeeder::class);

    $loadout = loadoutPageProps()['loadout'];

    expect($loadout['counts']['total'])->toBeGreaterThan(8)
        ->and(array_column($loadout['zones'], 'zone'))->toContain('head', 'torso', 'feet', 'weapon')
        ->and($loadout['unitKit'])->not->toBeEmpty();

    $demo = MediaItem::query()->whereNotNull('loadout_group')->get();

    expect($demo)->not->toBeEmpty()
        ->and($demo->every(fn (MediaItem $item): bool => $item->is_synthetic === true))->toBeTrue();

    Artisan::call('content:purge-synthetic', ['--force' => true]);

    expect(MediaItem::query()->whereNotNull('loadout_group')->count())->toBe(0);
});

it('keeps seeding the demo loadouts idempotent', function (): void {
    $this->seed(LoadoutDemoSeeder::class);
    $first = MediaItem::query()->whereNotNull('loadout_group')->count();

    $this->seed(LoadoutDemoSeeder::class);

    expect(MediaItem::query()->whereNotNull('loadout_group')->count())->toBe($first);
});

it('still shows gear that has no body zone, in a trailing Other zone, with its accessories', function (): void {
    kit('helm', 'gear', ['body_zone' => 'head']);
    MediaItem::query()->where('key', 'helm')->first(); // zoned gear for ordering
    kit('mystery', 'gear'); // saved without a zone or weapon
    kit('mystery-acc', 'accessories', ['parent_key' => 'mystery']);

    $zones = loadoutPageProps()['loadout']['zones'];

    expect(array_column($zones, 'zone'))->toBe(['head', 'other'])
        ->and(array_column($zones[1]['gear'], 'key'))->toBe(['mystery']);
});

it('puts the weapon zone first, then the body zones head to feet', function (): void {
    WeaponVariant::create(['key' => 'mk18-order', 'category' => 'rifle', 'name' => 'Mk18']);
    kit('boots', 'gear', ['body_zone' => 'feet']);
    kit('helm', 'gear', ['body_zone' => 'head']);
    kit('rifle', 'gear', ['weapon_id' => 'mk18-order']);

    $loadout = loadoutPageProps()['loadout'];

    expect(array_column($loadout['zones'], 'zone'))->toBe(['weapon', 'head', 'feet']);
});

it('ships every uploaded photo of an item, in upload order, not just the first', function (): void {
    Storage::fake('public');
    $helm = kit('helm', 'gear', ['body_zone' => 'head']);

    foreach (['training-day-1', 'skirmish-1', 'milsim-event-1'] as $name) {
        $helm->addMedia(database_path("seeders/images/media-demo/{$name}.jpg"))->preservingOriginal()->toMediaCollection('photos');
    }

    $gear = loadoutPageProps()['loadout']['zones'][0]['gear'][0];

    expect($gear['photos'])->toHaveCount(3)
        ->and($gear['photos'][0])->toHaveKeys(['thumb', 'image'])
        ->and($gear['photos'][0]['image'])->toContain('/storage/')
        ->and($gear['photos'][0]['image'])->not->toBe($gear['photos'][1]['image'])
        ->and($gear['thumb'])->toBe($gear['photos'][0]['thumb']);
});

it('sends an empty photo list for an item with no photo', function (): void {
    kit('helm', 'gear', ['body_zone' => 'head']);

    $gear = loadoutPageProps()['loadout']['zones'][0]['gear'][0];

    expect($gear['photos'])->toBe([])->and($gear['thumb'])->toBeNull();
});

it('does not add queries for extra photos', function (): void {
    Storage::fake('public');
    $count = function (): int {
        $connection = DB::connection('mongodb');
        $connection->flushQueryLog();
        $connection->enableQueryLog();
        loadoutPageProps();

        return count($connection->getQueryLog());
    };

    $helm = kit('helm', 'gear', ['body_zone' => 'head']);
    $count();
    $few = $count();

    foreach (['training-day-1', 'skirmish-1', 'milsim-event-1'] as $name) {
        $helm->addMedia(database_path("seeders/images/media-demo/{$name}.jpg"))->preservingOriginal()->toMediaCollection('photos');
    }

    expect($count())->toBe($few);
});
