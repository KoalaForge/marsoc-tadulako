<?php

declare(strict_types=1);

use App\Filament\Pages\Content\JoinContentPage;
use App\Models\PageBlock;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\JoinReadinessSeeder;
use Database\Seeders\PageBlockSeeder;
use Illuminate\Support\Str;
use Livewire\Livewire;

function joinProps(string $locale = 'id'): array
{
    $html = test()->get("/{$locale}/join")->assertSuccessful()->getContent();
    preg_match('/<script data-page="app" type="application\/json">(.*?)<\/script>/s', $html, $m);

    return json_decode($m[1], true)['props'];
}

function readinessMigration(): object
{
    return require database_path('migrations/2026_12_08_100000_seed_join_readiness.php');
}

beforeEach(function (): void {
    (new PageBlockSeeder)->run();
    (new JoinReadinessSeeder)->run();
    $this->actingAs(User::create([
        'name' => 'Admin',
        'email' => 'jr-'.Str::random(10).'@mrt.test',
        'password' => bcrypt('password'),
        'is_admin' => true,
    ]));
});

it('delivers the agreed readiness rule to the Join page', function (): void {
    $blocks = joinProps()['blocks'];
    $items = collect($blocks['readiness']['items']);
    $tiers = collect($blocks['readiness_tiers']['items']);

    expect($items->pluck('weight', 'key')->all())->toBe([
        'weapon' => 25, 'uniform' => 20, 'plate' => 20, 'headgear' => 15,
        'pouches' => 10, 'accessories' => 5, 'footwear' => 3, 'belt' => 2,
    ])
        ->and($items->where('core', true)->pluck('key')->all())->toBe(['weapon', 'uniform', 'plate', 'headgear'])
        ->and($blocks['readiness']['settings']['plain_factor'])->toBe(0.7)
        ->and($blocks['readiness']['settings']['provisional_months'])->toBe(6)
        ->and($tiers->pluck('min', 'key')->all())->toBe(['not_eligible' => 0, 'provisional' => 50, 'accepted' => 70, 'fully_qualified' => 85])
        ->and($tiers->firstWhere('key', 'fully_qualified')['requires_match'])->toBe('weapon')
        ->and($tiers->firstWhere('key', 'accepted')['requires_core'])->toBeTrue()
        ->and($tiers->firstWhere('key', 'provisional')['rights'])->toBe('trial');
});

it('ships every label in both locales', function (): void {
    $blocks = joinProps()['blocks'];

    expect($blocks['readiness']['heading']['id'])->not->toBe('')
        ->and($blocks['readiness']['heading']['en'])->not->toBe('');

    foreach ($blocks['readiness_tiers']['items'] as $tier) {
        expect($tier['title']['id'])->not->toBe('')->and($tier['title']['en'])->not->toBe('')
            ->and($tier['body']['id'])->not->toBe('')->and($tier['body']['en'])->not->toBe('');
    }
});

it('changes what the page delivers when an admin edits the rule', function (): void {
    $component = Livewire::test(JoinContentPage::class);
    $items = $component->get('data.readiness.items');
    $weapon = array_key_first(array_filter($items, fn (array $i): bool => $i['key'] === 'weapon'));
    $pouches = array_key_first(array_filter($items, fn (array $i): bool => $i['key'] === 'pouches'));

    $component
        ->set("data.readiness.items.{$weapon}.weight", 20)
        ->set("data.readiness.items.{$pouches}.weight", 15)
        ->set('data.readiness.settings.plain_factor', 0.6)
        ->set('data.readiness.settings.provisional_months', 3)
        ->call('save')
        ->assertHasNoFormErrors();

    $block = joinProps()['blocks']['readiness'];

    expect(collect($block['items'])->pluck('weight', 'key')->only(['weapon', 'pouches'])->all())->toBe(['weapon' => 20, 'pouches' => 15])
        ->and($block['settings']['plain_factor'])->toEqual(0.6)
        ->and($block['settings']['provisional_months'])->toEqual(3);
});

it('keeps the other locale when only one locale of a tier is edited', function (): void {
    $component = Livewire::test(JoinContentPage::class);
    $items = $component->get('data.readiness_tiers.items');
    $accepted = array_key_first(array_filter($items, fn (array $i): bool => $i['key'] === 'accepted'));
    $idTitle = $items[$accepted]['title']['id'];

    $component
        ->set("data.readiness_tiers.items.{$accepted}.title.en", 'Accepted (edited)')
        ->call('save')
        ->assertHasNoFormErrors();

    $tier = collect(joinProps('en')['blocks']['readiness_tiers']['items'])->firstWhere('key', 'accepted');

    expect($tier['title']['en'])->toBe('Accepted (edited)')->and($tier['title']['id'])->toBe($idTitle);
});

it('rejects weights that do not total 100', function (): void {
    $component = Livewire::test(JoinContentPage::class);
    $items = $component->get('data.readiness.items');
    $weapon = array_key_first(array_filter($items, fn (array $i): bool => $i['key'] === 'weapon'));

    $component
        ->set("data.readiness.items.{$weapon}.weight", 30)
        ->call('save')
        ->assertHasErrors(['data.readiness.items']);

    expect(collect(PageBlock::forKey('join.readiness')->items)->firstWhere('key', 'weapon')['weight'])->toBe(25);
});

it('rejects tier thresholds that do not ascend from zero', function (): void {
    $component = Livewire::test(JoinContentPage::class);
    $items = $component->get('data.readiness_tiers.items');
    $accepted = array_key_first(array_filter($items, fn (array $i): bool => $i['key'] === 'accepted'));

    $component
        ->set("data.readiness_tiers.items.{$accepted}.min", 40)
        ->call('save')
        ->assertHasErrors(['data.readiness_tiers.items']);

    expect(collect(PageBlock::forKey('join.readiness_tiers')->items)->firstWhere('key', 'accepted')['min'])->toBe(70);
});

it('seeds through the data migration once and keeps an admin edit on a re-run', function (): void {
    PageBlock::query()->whereIn('block_key', JoinReadinessSeeder::blockKeys())->delete();

    readinessMigration()->up();
    PageBlock::query()->where('block_key', 'join.readiness')->update(['settings' => ['plain_factor' => 0.5, 'provisional_months' => 9]]);

    readinessMigration()->up();
    (new JoinReadinessSeeder)->run();

    expect(PageBlock::query()->whereIn('block_key', JoinReadinessSeeder::blockKeys())->count())->toBe(2)
        ->and(PageBlock::forKey('join.readiness')->settings['provisional_months'])->toBe(9);
});

it('removes only its own blocks on down()', function (): void {
    PageBlock::query()->create(['page_key' => 'join', 'block_key' => 'join.admin-made', 'layout' => 'prose', 'sort' => 99, 'is_published' => true]);

    readinessMigration()->down();

    expect(PageBlock::query()->whereIn('block_key', JoinReadinessSeeder::blockKeys())->count())->toBe(0)
        ->and(PageBlock::forKey('join.admin-made'))->not->toBeNull()
        ->and(PageBlock::forKey('join.eligibility'))->not->toBeNull();
});

it('fills the readiness blocks on a plain db:seed', function (): void {
    PageBlock::query()->whereIn('block_key', JoinReadinessSeeder::blockKeys())->delete();

    $this->seed(DatabaseSeeder::class);

    expect(joinProps()['blocks'])->toHaveKeys(['readiness', 'readiness_tiers']);
});

it('explains every state of every component in both locales and links to a reference', function (): void {
    foreach (joinProps()['blocks']['readiness']['items'] as $item) {
        foreach (['empty', 'plain', 'match'] as $state) {
            expect($item[$state]['id'])->not->toBe('')->and($item[$state]['en'])->not->toBe('');
        }

        expect($item['link'])->toStartWith('/');
    }
});

it('names the provisional trial length through the months placeholder in both locales', function (): void {
    $tier = collect(joinProps()['blocks']['readiness_tiers']['items'])->firstWhere('key', 'provisional');

    expect($tier['body']['id'])->toContain('{months}')->and($tier['body']['en'])->toContain('{months}');
});

it('ships the estimated tier wording for the form and the WhatsApp message in both locales', function (): void {
    foreach (['id', 'en'] as $locale) {
        $join = joinProps($locale)['translations']['join'];

        expect($join['form']['estimatedTier'])->not->toBe('')
            ->and($join['form']['tierOptions'])->toHaveKeys(['provisional', 'accepted', 'fully_qualified', 'unsure'])
            ->and($join['form']['tierApply'])->not->toBe('')
            ->and($join['form']['tierReferences'])->not->toBe('')
            ->and($join['waMessage']['estimatedTier'])->not->toBe('');
    }
});
