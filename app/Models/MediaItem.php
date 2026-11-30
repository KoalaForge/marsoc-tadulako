<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BodyZone;
use App\Enums\LoadoutGroup;
use App\Enums\MediaCategory;
use App\Enums\MediaType;
use App\Models\Concerns\HasPublishedFlag;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\HasSyntheticFlag;
use App\Models\Concerns\InteractsWithSiteMedia;
use App\Models\Concerns\TouchesCacheVersion;
use MongoDB\Laravel\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

/**
 * Media Archive record. Named `MediaItem` / `media_items`, never `Media`
 * — `App\Models\Media` is already taken by the Spatie override pinned to
 * the `sqlite_media` connection.
 *
 * `type` (render mode: photo/demo/placeholder) and `is_synthetic`
 * (provenance) are deliberately two different axes — see the trait/enum
 * docblocks. `weapon_id` is a soft, nullable pointer for the 7 photos
 * shared with a WeaponVariant (medialibrary attaches to one owner only,
 * so the bytes are duplicated; this field just makes the coupling
 * discoverable in the admin).
 */
final class MediaItem extends Model implements HasMedia
{
    use HasPublishedFlag;
    use HasSlug;
    use HasSyntheticFlag;
    use HasTranslations;
    use InteractsWithSiteMedia;
    use TouchesCacheVersion;

    protected $connection = 'mongodb';

    protected $collection = 'media_items';

    /** @var list<string> */
    protected $fillable = [
        'key',
        'category',
        'type',
        'title',
        'caption',
        'year_label',
        'related_activity_slug',
        'weapon_id',
        'related_member_callsigns',
        'loadout_group',
        'body_zone',
        'parent_key',
        'loadout_order',
        'sort',
        'is_published',
        'is_synthetic',
    ];

    /** @var list<string> */
    public array $translatable = [
        'title',
        'caption',
    ];

    protected static function booted(): void
    {
        self::saving(function (self $item): void {
            $item->normalizeLoadout();

            // Stored so admin tables can sort in board order (weapon, then head to feet); unit kit sorts last.
            $item->loadout_order = $item->loadout_group === null
                ? null
                : ($item->body_zone?->order() ?? count(BodyZone::cases()));
        });

        self::saved(function (self $item): void {
            $item->syncAccessories();
        });
    }

    protected function casts(): array
    {
        return [
            'category' => MediaCategory::class,
            'type' => MediaType::class,
            'loadout_group' => LoadoutGroup::class,
            'body_zone' => BodyZone::class,
            'loadout_order' => 'integer',
            'sort' => 'integer',
        ];
    }

    /**
     * Keeps loadout fields consistent regardless of how the row was saved:
     * gear with a weapon variant sits in the weapon zone, an accessory
     * inherits its parent's zone, and fields a group does not use are
     * cleared (only accessories have a parent; unit kit has no zone).
     */
    private function normalizeLoadout(): void
    {
        // An item with no members is not part of any loadout, so every
        // loadout field goes. `weapon_id` stays: plain equipment photos
        // use it as their own soft pointer to a WeaponVariant.
        if (blank($this->related_member_callsigns)) {
            $this->loadout_group = null;
            $this->body_zone = null;
            $this->parent_key = null;

            return;
        }

        $group = $this->loadout_group;

        if ($group !== LoadoutGroup::Accessories) {
            $this->parent_key = null;
        }

        // Only an item already classified as non-gear drops its weapon link;
        // one with no group yet may be a plain equipment photo that uses it.
        if ($group !== null && $group !== LoadoutGroup::Gear) {
            $this->weapon_id = null;
        }

        if ($group === LoadoutGroup::UnitKit || $group === null) {
            $this->body_zone = null;

            return;
        }

        if ($group === LoadoutGroup::Gear) {
            if (filled($this->weapon_id)) {
                $this->body_zone = BodyZone::Weapon;
            } elseif ($this->body_zone === BodyZone::Weapon) {
                // The weapon variant was removed: make the editor pick a zone.
                $this->body_zone = null;
            }

            return;
        }

        $parent = filled($this->parent_key)
            ? self::query()->where('key', $this->parent_key)->first()
            : null;

        if ($parent?->loadout_group !== LoadoutGroup::Gear) {
            $this->parent_key = null;
            $this->body_zone = null;

            return;
        }

        $this->body_zone = $parent->body_zone;
    }

    /** Re-saves a gear item's accessories so they follow its zone. */
    private function syncAccessories(): void
    {
        if (! $this->wasChanged(['body_zone', 'weapon_id', 'loadout_group', 'key'])) {
            return;
        }

        // Accessories still point at the key this item had before the save.
        $previousKey = $this->getOriginal('key') ?? $this->key;

        self::query()->where('parent_key', $previousKey)->get()->each(function (self $child): void {
            $child->parent_key = $this->key;
            $child->save();
        });
    }

    /**
     * Gear items a given set of members can parent an accessory under:
     * gear that references at least one of the same callsigns.
     *
     * @param  list<string>  $callsigns
     * @return array<string, string> key => Indonesian title
     */
    public static function loadoutParentOptions(array $callsigns, ?string $exceptKey = null): array
    {
        if ($callsigns === []) {
            return [];
        }

        return self::query()
            ->where('loadout_group', LoadoutGroup::Gear->value)
            ->whereIn('related_member_callsigns', $callsigns)
            ->when($exceptKey !== null, fn ($query) => $query->where('key', '!=', $exceptKey))
            ->get()
            ->mapWithKeys(fn (self $item): array => [
                $item->key => (string) $item->getTranslation('title', 'id', useFallbackLocale: true),
            ])
            ->all();
    }

    /** The URL key is generated from the title/name when left empty. */
    protected function slugAttribute(): string
    {
        return 'key';
    }

    public function getRouteKeyName(): string
    {
        return 'key';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photos');
    }
}
