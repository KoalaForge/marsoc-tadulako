<?php

declare(strict_types=1);

use App\Filament\Pages\Content\ImpressionContentPage;
use App\Filament\Resources\GearItems\GearPhotosRelationManager;
use App\Filament\Resources\GearItems\Pages\CreateGearItem;
use App\Filament\Resources\GearItems\Pages\EditGearItem;
use App\Models\GearItem;
use App\Models\PageBlock;
use App\Models\User;
use Database\Seeders\ImpressionGearSeeder;
use Database\Seeders\PageBlockSeeder;
use Illuminate\Support\Str;
use Livewire\Livewire;

beforeEach(function (): void {
    (new PageBlockSeeder)->run();
    $this->actingAs(User::create([
        'name' => 'Admin',
        'email' => 'gear-'.Str::random(10).'@mrt.test',
        'password' => bcrypt('password'),
        'is_admin' => true,
    ]));
});

it('lists, creates and opens gear in the admin panel', function (): void {
    (new ImpressionGearSeeder)->run();

    $this->get('/admin/gear-items')->assertSuccessful()->assertSee('AVS');
    $this->get('/admin/gear-items/create')->assertSuccessful();
    $this->get('/admin/gear-items/avs/edit')->assertSuccessful();
});

it('lets an admin add gear with a generated key and written sources', function (): void {
    Livewire::test(CreateGearItem::class)
        ->fillForm([
            'group' => 'body-armor',
            'name' => 'Test Carrier',
            'description' => ['id' => 'Deskripsi uji', 'en' => 'Test description'],
            'sources' => [['label' => 'Manual', 'url' => 'https://example.mil/manual']],
            'is_published' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $item = GearItem::query()->where('name', 'Test Carrier')->first();

    expect($item->key)->toBe('test-carrier')
        ->and(array_is_list($item->sources))->toBeTrue()
        ->and($item->sources[0]['url'])->toBe('https://example.mil/manual');
});

it('requires at least one written source', function (): void {
    Livewire::test(CreateGearItem::class)
        ->fillForm(['group' => 'body-armor', 'name' => 'No Source Carrier', 'description' => ['id' => 'x'], 'sources' => []])
        ->call('create')
        ->assertHasFormErrors(['sources']);
});

it('edits gear and the edit survives the seeder running again', function (): void {
    (new ImpressionGearSeeder)->run();

    Livewire::test(EditGearItem::class, ['record' => 'avs'])
        ->fillForm(['name' => 'AVS (admin edit)'])
        ->call('save')
        ->assertHasNoFormErrors();

    (new ImpressionGearSeeder)->run();

    expect(GearItem::query()->where('key', 'avs')->value('name'))->toBe('AVS (admin edit)');
});

it('edits a photo credit as structured fields, not a single string', function (): void {
    config(['mrt.seed_media' => true]);
    (new ImpressionGearSeeder)->run();
    $item = GearItem::query()->where('key', 'avs')->first();
    $media = $item->getFirstMedia('photos');

    Livewire::test(GearPhotosRelationManager::class, ['ownerRecord' => $item, 'pageClass' => EditGearItem::class])
        ->assertSuccessful()
        ->loadTable()
        ->assertCanSeeTableRecords($item->getMedia('photos'))
        ->callTableAction('edit', $media, data: [
            'custom_properties' => ['credit' => [
                'creator' => 'Edited Creator',
                'unit' => 'Edited Unit',
                'date' => '2018-05-22',
                'source_url' => 'https://www.dvidshub.net/image/4480620/marine-raiders-integrate-with-afsoc',
                'license' => 'Public domain (DVIDS)',
            ]],
        ])
        ->assertHasNoTableActionErrors();

    expect($media->fresh()->getCustomProperty('credit')['creator'])->toBe('Edited Creator');
});

it('edits the two gear section headings from the impression content editor', function (): void {
    (new ImpressionGearSeeder)->run();

    Livewire::test(ImpressionContentPage::class)
        ->set('data.body-armor.heading.id', 'Body Armor (edit)')
        ->set('data.belt-pouches.heading.id', 'Belt & Pouch (edit)')
        ->call('save')
        ->assertHasNoFormErrors();

    expect(PageBlock::forKey('impression.body-armor')->getTranslation('heading', 'id'))->toBe('Body Armor (edit)')
        ->and(PageBlock::forKey('impression.belt-pouches')->getTranslation('heading', 'id'))->toBe('Belt & Pouch (edit)');
});

it('sets the function of a belt or pouch item in the admin form', function (): void {
    // Group first: the function field only appears once a belt/pouch group is chosen.
    Livewire::test(CreateGearItem::class)
        ->fillForm(['group' => 'belt-pouches'])
        ->fillForm([
            'function' => 'radio',
            'name' => 'Test Radio Pouch',
            'description' => ['id' => 'Uji', 'en' => 'Test'],
            'sources' => [['label' => 'Manual', 'url' => 'https://example.mil/m']],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(GearItem::query()->where('key', 'test-radio-pouch')->first()->function->value)->toBe('radio');
});

it('requires a function for belt and pouch items but not for body armor', function (): void {
    Livewire::test(CreateGearItem::class)
        ->fillForm(['group' => 'belt-pouches'])
        ->fillForm(['name' => 'No Function', 'description' => ['id' => 'x'], 'sources' => [['label' => 'M', 'url' => 'https://example.mil/m']]])
        ->call('create')
        ->assertHasFormErrors(['function']);

    Livewire::test(CreateGearItem::class)
        ->fillForm(['group' => 'body-armor', 'name' => 'Armor No Function', 'description' => ['id' => 'x'], 'sources' => [['label' => 'M', 'url' => 'https://example.mil/m']]])
        ->call('create')
        ->assertHasNoFormErrors();
});
