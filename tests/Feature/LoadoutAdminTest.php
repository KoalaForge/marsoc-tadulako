<?php

declare(strict_types=1);

use App\Enums\BodyZone;
use App\Filament\Resources\MediaItems\Pages\CreateMediaItem;
use App\Filament\Resources\Personnels\Pages\EditPersonnel;
use App\Filament\Resources\Personnels\RelationManagers\LoadoutRelationManager;
use App\Models\MediaItem;
use App\Models\Personnel;
use App\Models\User;
use App\Models\WeaponVariant;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Str;
use Livewire\Livewire;

function loadoutAdmin(): User
{
    return User::create([
        'name' => 'Loadout Admin',
        'email' => 'loadout-admin-'.Str::random(12).'@mrt.test',
        'password' => bcrypt('password'),
        'is_admin' => true,
    ]);
}

function loadoutMember(string $callsign): Personnel
{
    return Personnel::create(['callsign' => $callsign, 'role' => ['en' => 'x', 'id' => 'x'], 'bio' => ['en' => 'x', 'id' => 'x']]);
}

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function loadoutForm(array $overrides = []): array
{
    return array_merge([
        'key' => 'lo-'.Str::random(8),
        'category' => 'equipment-photography',
        'type' => 'photo',
        'title' => ['id' => 'Helm', 'en' => 'Helmet'],
        'related_member_callsigns' => ['ALPHA'],
        'loadout_group' => 'gear',
        'body_zone' => 'head',
    ], $overrides);
}

it('saves a gear item linked to a member with its group and body zone', function (): void {
    $this->actingAs(loadoutAdmin());
    loadoutMember('ALPHA');

    Livewire::test(CreateMediaItem::class)
        ->fillForm(loadoutForm(['key' => 'helm-alpha']))
        ->call('create')
        ->assertHasNoFormErrors();

    $item = MediaItem::query()->where('key', 'helm-alpha')->first();

    expect($item->related_member_callsigns)->toBe(['ALPHA'])
        ->and($item->loadout_group->value)->toBe('gear')
        ->and($item->body_zone->value)->toBe('head');
});

it('rejects an accessory saved without a parent gear', function (): void {
    $this->actingAs(loadoutAdmin());
    loadoutMember('ALPHA');

    Livewire::test(CreateMediaItem::class)
        ->fillForm(loadoutForm(['loadout_group' => 'accessories', 'body_zone' => null]))
        ->call('create')
        ->assertHasFormErrors(['parent_key' => 'required']);
});

it('rejects a parent gear that belongs to a different member', function (): void {
    $this->actingAs(loadoutAdmin());
    loadoutMember('ALPHA');
    loadoutMember('BRAVO');
    MediaItem::create(['key' => 'helm-bravo', 'category' => 'equipment-photography', 'type' => 'photo', 'title' => ['id' => 'Helm', 'en' => 'Helmet'], 'related_member_callsigns' => ['BRAVO'], 'loadout_group' => 'gear', 'body_zone' => 'head']);

    Livewire::test(CreateMediaItem::class)
        ->fillForm(loadoutForm(['loadout_group' => 'accessories', 'body_zone' => null, 'parent_key' => 'helm-bravo']))
        ->call('create')
        ->assertHasFormErrors(['parent_key']);
});

it('rejects an accessory used as the parent of another accessory', function (): void {
    $this->actingAs(loadoutAdmin());
    loadoutMember('ALPHA');
    MediaItem::create(['key' => 'cover-alpha', 'category' => 'equipment-photography', 'type' => 'photo', 'title' => ['id' => 'Cover', 'en' => 'Cover'], 'related_member_callsigns' => ['ALPHA'], 'loadout_group' => 'accessories']);

    Livewire::test(CreateMediaItem::class)
        ->fillForm(loadoutForm(['loadout_group' => 'accessories', 'body_zone' => null, 'parent_key' => 'cover-alpha']))
        ->call('create')
        ->assertHasFormErrors(['parent_key']);
});

it('lets an accessory inherit the body zone of its parent gear', function (): void {
    $this->actingAs(loadoutAdmin());
    loadoutMember('ALPHA');
    MediaItem::create(['key' => 'helm-alpha', 'category' => 'equipment-photography', 'type' => 'photo', 'title' => ['id' => 'Helm', 'en' => 'Helmet'], 'related_member_callsigns' => ['ALPHA'], 'loadout_group' => 'gear', 'body_zone' => 'head']);

    Livewire::test(CreateMediaItem::class)
        ->fillForm(loadoutForm(['key' => 'cover-alpha', 'loadout_group' => 'accessories', 'body_zone' => null, 'parent_key' => 'helm-alpha']))
        ->call('create')
        ->assertHasNoFormErrors();

    $accessory = MediaItem::query()->where('key', 'cover-alpha')->first();

    expect($accessory->parent_key)->toBe('helm-alpha')
        ->and($accessory->body_zone->value)->toBe('head');
});

it('places gear that has a weapon variant in the weapon zone automatically', function (): void {
    $this->actingAs(loadoutAdmin());
    loadoutMember('ALPHA');
    WeaponVariant::create(['key' => 'm4-test', 'category' => 'rifle', 'name' => 'M4 Test']);

    Livewire::test(CreateMediaItem::class)
        ->fillForm(loadoutForm(['key' => 'm4-alpha', 'weapon_id' => 'm4-test', 'body_zone' => null]))
        ->call('create')
        ->assertHasNoFormErrors();

    expect(MediaItem::query()->where('key', 'm4-alpha')->first()->body_zone->value)->toBe('weapon');
});

it('stores unit kit without a body zone or parent', function (): void {
    $this->actingAs(loadoutAdmin());
    loadoutMember('ALPHA');

    Livewire::test(CreateMediaItem::class)
        ->fillForm(loadoutForm(['key' => 'radio-alpha', 'loadout_group' => 'unit-kit', 'body_zone' => null]))
        ->call('create')
        ->assertHasNoFormErrors();

    $item = MediaItem::query()->where('key', 'radio-alpha')->first();

    expect($item->loadout_group->value)->toBe('unit-kit')
        ->and($item->body_zone)->toBeNull()
        ->and($item->parent_key)->toBeNull();
});

it('describes every loadout group with examples so editors know where an item belongs', function (): void {
    $this->actingAs(loadoutAdmin());
    loadoutMember('ALPHA');

    Livewire::test(CreateMediaItem::class)
        ->fillForm(['related_member_callsigns' => ['ALPHA']])
        ->assertSee('BDU')
        ->assertSee('helmet cover')
        ->assertSee('medkit tim');
});

it('still saves a media item that has no loadout fields', function (): void {
    $this->actingAs(loadoutAdmin());

    Livewire::test(CreateMediaItem::class)
        ->fillForm(['key' => 'plain-photo', 'category' => 'field-activities', 'type' => 'photo', 'title' => ['id' => 'Foto', 'en' => 'Photo']])
        ->call('create')
        ->assertHasNoFormErrors();

    $item = MediaItem::query()->where('key', 'plain-photo')->first();

    expect($item->loadout_group)->toBeNull()
        ->and($item->related_member_callsigns)->toBeEmpty();
});

function loadoutItem(array $attributes): MediaItem
{
    return MediaItem::create(array_merge([
        'category' => 'equipment-photography',
        'type' => 'photo',
        'title' => ['id' => 'Item', 'en' => 'Item'],
        'related_member_callsigns' => ['ALPHA'],
    ], $attributes));
}

it('moves an accessory with its parent gear when the parent changes zone', function (): void {
    $helmet = loadoutItem(['key' => 'helm-alpha', 'loadout_group' => 'gear', 'body_zone' => 'head']);
    loadoutItem(['key' => 'cover-alpha', 'loadout_group' => 'accessories', 'parent_key' => 'helm-alpha']);

    $helmet->update(['body_zone' => 'face-eyes']);

    expect(MediaItem::query()->where('key', 'cover-alpha')->first()->body_zone->value)->toBe('face-eyes');
});

it('asks for a zone again once a weapon variant is removed from gear', function (): void {
    $rifle = loadoutItem(['key' => 'rifle-alpha', 'loadout_group' => 'gear', 'weapon_id' => 'm4-test']);

    expect($rifle->body_zone->value)->toBe('weapon');

    $rifle->update(['weapon_id' => null]);

    expect($rifle->fresh()->body_zone)->toBeNull();
});

it('clears stale loadout fields when a gear item becomes an accessory', function (): void {
    loadoutItem(['key' => 'helm-alpha', 'loadout_group' => 'gear', 'body_zone' => 'head']);
    $item = loadoutItem(['key' => 'rifle-alpha', 'loadout_group' => 'gear', 'weapon_id' => 'm4-test']);

    $item->update(['loadout_group' => 'accessories', 'parent_key' => 'helm-alpha']);

    $item = $item->fresh();

    expect($item->weapon_id)->toBeNull()
        ->and($item->body_zone->value)->toBe('head');
});

it('drops loadout classification when every member is removed', function (): void {
    $item = loadoutItem(['key' => 'helm-alpha', 'loadout_group' => 'gear', 'body_zone' => 'head']);

    $item->update(['related_member_callsigns' => []]);

    $item = $item->fresh();

    expect($item->loadout_group)->toBeNull()
        ->and($item->body_zone)->toBeNull();
});

it('keeps the weapon link of a plain archive photo that is not in any loadout', function (): void {
    $photo = MediaItem::create(['key' => 'plate-m4', 'category' => 'equipment-photography', 'type' => 'photo', 'title' => ['id' => 'Plate', 'en' => 'Plate'], 'weapon_id' => 'm4-test']);

    expect($photo->fresh()->weapon_id)->toBe('m4-test');
});

it('detaches an accessory whose parent is not a gear item', function (): void {
    $item = loadoutItem(['key' => 'cover-alpha', 'loadout_group' => 'accessories', 'parent_key' => 'missing-key']);

    expect($item->fresh()->parent_key)->toBeNull();
});

it('lists a member\'s loadout head to feet in the personnel relation manager', function (): void {
    $this->actingAs(loadoutAdmin());
    $member = loadoutMember('ALPHA');
    $boots = loadoutItem(['key' => 'boots', 'loadout_group' => 'gear', 'body_zone' => 'feet']);
    $helmet = loadoutItem(['key' => 'helm', 'loadout_group' => 'gear', 'body_zone' => 'head']);
    $other = loadoutItem(['key' => 'bravo-vest', 'loadout_group' => 'gear', 'body_zone' => 'carry-rig', 'related_member_callsigns' => ['BRAVO']]);

    Livewire::test(LoadoutRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditPersonnel::class])
        ->loadTable()
        ->assertCanSeeTableRecords([$helmet, $boots], inOrder: true)
        ->assertCanNotSeeTableRecords([$other]);
});

it('adds an accessory to a gear row with parent, member and zone filled in', function (): void {
    $this->actingAs(loadoutAdmin());
    $member = loadoutMember('ALPHA');
    $helmet = loadoutItem(['key' => 'helm', 'loadout_group' => 'gear', 'body_zone' => 'head']);

    Livewire::test(LoadoutRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditPersonnel::class])
        ->callAction(TestAction::make('addAccessory')->table($helmet), ['title' => ['id' => 'Cover helm', 'en' => 'Helmet cover']])
        ->assertHasNoFormErrors();

    $accessory = MediaItem::query()->where('parent_key', 'helm')->first();

    expect($accessory)->not->toBeNull()
        ->and($accessory->loadout_group->value)->toBe('accessories')
        ->and($accessory->related_member_callsigns)->toBe(['ALPHA'])
        ->and($accessory->body_zone->value)->toBe('head')
        ->and($accessory->getTranslation('title', 'en'))->toBe('Helmet cover');
});

it('offers add-accessory only on gear rows', function (): void {
    $this->actingAs(loadoutAdmin());
    $member = loadoutMember('ALPHA');
    loadoutItem(['key' => 'helm', 'loadout_group' => 'gear', 'body_zone' => 'head']);
    $cover = loadoutItem(['key' => 'cover', 'loadout_group' => 'accessories', 'parent_key' => 'helm']);
    $radio = loadoutItem(['key' => 'radio', 'loadout_group' => 'unit-kit']);

    Livewire::test(LoadoutRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditPersonnel::class])
        ->assertActionHidden(TestAction::make('addAccessory')->table($cover))
        ->assertActionHidden(TestAction::make('addAccessory')->table($radio));
});

it('keeps the weapon link of an item that has members but no loadout group yet', function (): void {
    $item = loadoutItem(['key' => 'plate-m4', 'weapon_id' => 'm4-test']);

    expect($item->fresh()->weapon_id)->toBe('m4-test');
});

it('keeps accessories attached when the gear key is changed', function (): void {
    $helmet = loadoutItem(['key' => 'helm-alpha', 'loadout_group' => 'gear', 'body_zone' => 'head']);
    loadoutItem(['key' => 'cover-alpha', 'loadout_group' => 'accessories', 'parent_key' => 'helm-alpha']);

    $helmet->update(['key' => 'helm-alpha-2']);

    $cover = MediaItem::query()->where('key', 'cover-alpha')->first();

    expect($cover->parent_key)->toBe('helm-alpha-2')
        ->and($cover->body_zone->value)->toBe('head');
});

it('creates an accessory from the relation manager as an unpublished draft', function (): void {
    $this->actingAs(loadoutAdmin());
    $member = loadoutMember('ALPHA');
    $helmet = loadoutItem(['key' => 'helm', 'loadout_group' => 'gear', 'body_zone' => 'head']);

    Livewire::test(LoadoutRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditPersonnel::class])
        ->callAction(TestAction::make('addAccessory')->table($helmet), ['title' => ['id' => 'Cover helm', 'en' => 'Helmet cover']]);

    expect(MediaItem::query()->where('parent_key', 'helm')->first()->is_published)->toBeFalse();
});

it('adds a gear item from the relation manager header with member and zone set, as a draft', function (): void {
    $this->actingAs(loadoutAdmin());
    $member = loadoutMember('ALPHA');

    Livewire::test(LoadoutRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditPersonnel::class])
        ->callAction(TestAction::make('addGear')->table(), ['title' => ['id' => 'Helm', 'en' => 'Helmet'], 'body_zone' => 'head'])
        ->assertHasNoFormErrors()
        ->assertNotified();

    $gear = MediaItem::query()->where('loadout_group', 'gear')->first();

    expect($gear)->not->toBeNull()
        ->and($gear->related_member_callsigns)->toBe(['ALPHA'])
        ->and($gear->body_zone->value)->toBe('head')
        ->and($gear->is_published)->toBeFalse();
});

it('adds weapon gear from the header and places it in the weapon zone', function (): void {
    $this->actingAs(loadoutAdmin());
    $member = loadoutMember('ALPHA');
    WeaponVariant::create(['key' => 'm4-header', 'category' => 'rifle', 'name' => 'M4 Header']);

    Livewire::test(LoadoutRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditPersonnel::class])
        ->callAction(TestAction::make('addGear')->table(), ['title' => ['id' => 'Senjata', 'en' => 'Rifle'], 'weapon_id' => 'm4-header'])
        ->assertHasNoFormErrors();

    expect(MediaItem::query()->where('loadout_group', 'gear')->first()->body_zone->value)->toBe('weapon');
});

it('requires a body zone for gear that is not a weapon', function (): void {
    $this->actingAs(loadoutAdmin());
    $member = loadoutMember('ALPHA');

    Livewire::test(LoadoutRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditPersonnel::class])
        ->callAction(TestAction::make('addGear')->table(), ['title' => ['id' => 'Helm', 'en' => 'Helmet']])
        ->assertHasFormErrors(['body_zone' => 'required']);
});

it('tells the editor an accessory was added', function (): void {
    $this->actingAs(loadoutAdmin());
    $member = loadoutMember('ALPHA');
    $helmet = loadoutItem(['key' => 'helm', 'loadout_group' => 'gear', 'body_zone' => 'head']);

    Livewire::test(LoadoutRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditPersonnel::class])
        ->callAction(TestAction::make('addAccessory')->table($helmet), ['title' => ['id' => 'Cover', 'en' => 'Cover']])
        ->assertNotified();
});

it('calls the weapon zone a unit, as airsoft players do, in the admin and on the public board', function (): void {
    foreach (['id', 'en'] as $locale) {
        $copy = json_decode((string) file_get_contents(base_path("lang/{$locale}.json")), true);

        expect($copy['loadout']['zones']['weapon'])->toBe('Unit');
    }

    expect(BodyZone::Weapon->getLabel())->toContain('Unit')->not->toBe('Senjata');
});

it('explains on the board that accessories are worn on their gear', function (): void {
    foreach (['id', 'en'] as $locale) {
        $copy = json_decode((string) file_get_contents(base_path("lang/{$locale}.json")), true);

        expect($copy['loadout'])->toHaveKeys(['accessoriesOn', 'accessoriesNote'])
            ->and($copy['loadout']['accessoriesOn'])->toContain('{gear}');
    }
});
