<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\BodyZone;
use App\Enums\LoadoutGroup;
use App\Models\Activity;
use App\Models\MediaItem;
use App\Models\Personnel;
use App\Models\WeaponVariant;
use Illuminate\Support\Collection;

/**
 * Shapes a member's loadout for the public profile page: published media
 * items linked to the member, grouped by zone (weapon first, then head to feet) with accessories nested
 * under their gear, and unit kit kept apart.
 *
 * Loads in a constant number of queries (items, weapons, activities, media)
 * however many items the member has.
 */
final class LoadoutPresenter
{
    private const OTHER_ZONE = 'other';

    /**
     * @return array{
     *     counts: array{total: int, gear: int, accessories: int, unitKit: int},
     *     zones: list<array{zone: string, gear: list<array<string, mixed>>}>,
     *     unitKit: list<array<string, mixed>>
     * }|null Null when the member has nothing to show.
     */
    public static function for(Personnel $member): ?array
    {
        $items = MediaItem::query()
            ->where('is_published', true)
            ->where('related_member_callsigns', $member->callsign)
            ->whereNotNull('loadout_group')
            ->get();

        if ($items->isEmpty()) {
            return null;
        }

        $items->loadMissing('media');

        $weapons = WeaponVariant::query()
            ->whereIn('key', $items->pluck('weapon_id')->filter()->unique()->values()->all())
            ->get()
            ->keyBy('key');

        $activities = Activity::query()
            ->whereIn('slug', $items->pluck('related_activity_slug')->filter()->unique()->values()->all())
            ->get()
            ->keyBy('slug');

        $shape = fn (MediaItem $item): array => self::item($item, $weapons, $activities);

        $gear = $items->filter(fn (MediaItem $i): bool => $i->loadout_group === LoadoutGroup::Gear);
        $accessories = $items
            ->filter(fn (MediaItem $i): bool => $i->loadout_group === LoadoutGroup::Accessories)
            ->filter(fn (MediaItem $i): bool => $gear->contains('key', $i->parent_key))
            ->groupBy('parent_key');

        $zones = $gear
            // Gear saved without a zone is still shown, in a trailing "other" zone.
            ->groupBy(fn (MediaItem $i): string => $i->body_zone instanceof BodyZone ? $i->body_zone->value : self::OTHER_ZONE)
            ->sortBy(fn (Collection $group, string $zone): int => $zone === self::OTHER_ZONE ? count(BodyZone::cases()) : BodyZone::from($zone)->order())
            ->map(fn (Collection $group, string $zone): array => [
                'zone' => $zone,
                'gear' => $group->map(fn (MediaItem $i): array => $shape($i) + [
                    'accessories' => ($accessories->get($i->key) ?? collect())->map($shape)->values()->all(),
                ])->values()->all(),
            ])
            ->values()
            ->all();

        $unitKit = $items
            ->filter(fn (MediaItem $i): bool => $i->loadout_group === LoadoutGroup::UnitKit)
            ->map($shape)
            ->values()
            ->all();

        $gearShown = array_sum(array_map(fn (array $zone): int => count($zone['gear']), $zones));
        $accessoriesShown = $accessories->flatten(1)->count();

        if ($gearShown + $accessoriesShown + count($unitKit) === 0) {
            return null;
        }

        return [
            'counts' => [
                'total' => $gearShown + $accessoriesShown + count($unitKit),
                'gear' => $gearShown,
                'accessories' => $accessoriesShown,
                'unitKit' => count($unitKit),
            ],
            'zones' => $zones,
            'unitKit' => $unitKit,
        ];
    }

    /**
     * @param  Collection<string, WeaponVariant>  $weapons
     * @param  Collection<string, Activity>  $activities
     * @return array<string, mixed>
     */
    private static function item(MediaItem $item, Collection $weapons, Collection $activities): array
    {
        $weapon = $weapons->get($item->weapon_id);
        $activity = $activities->get($item->related_activity_slug);
        // Every uploaded photo, in upload order. `thumb` / `image` stay as the
        // first photo so the board card needs nothing more than the cover.
        $photos = $item->getMedia('photos')
            ->map(fn ($media): array => [
                'thumb' => self::photo($media, 'tile'),
                'image' => self::photo($media, 'zoom'),
            ])
            ->values()
            ->all();

        return [
            'key' => $item->key,
            'type' => $item->type instanceof \BackedEnum ? $item->type->value : $item->type,
            'title' => $item->getTranslations('title'),
            'caption' => $item->getTranslations('caption'),
            'year' => $item->year_label,
            'photos' => $photos,
            'thumb' => $photos[0]['thumb'] ?? null,
            'image' => $photos[0]['image'] ?? null,
            'weapon' => $weapon === null ? null : [
                'name' => $weapon->name,
                'category' => $weapon->category instanceof \BackedEnum ? $weapon->category->value : $weapon->category,
            ],
            'activity' => $activity === null ? null : [
                'slug' => $activity->slug,
                'title' => $activity->getTranslations('title'),
            ],
        ];
    }

    private static function photo(mixed $media, string $conversion): ?string
    {
        if ($media === null) {
            return null;
        }

        return Presenter::relativeUrl($media->hasGeneratedConversion($conversion) ? $media->getUrl($conversion) : $media->getUrl());
    }
}
