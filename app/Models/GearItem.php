<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\GearEvidence;
use App\Enums\GearGroup;
use App\Models\Concerns\HasPublishedFlag;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\InteractsWithSiteMedia;
use App\Models\Concerns\TouchesCacheVersion;
use MongoDB\Laravel\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

/**
 * One piece of body armor, belt or pouch on the Impression page. `name` is a
 * plain technical designation (never translated). `sources` is a list of
 * `{label, url}` written references; each photo carries its own credit in the
 * media `credit` custom property (creator, unit, date, source_url, license).
 */
final class GearItem extends Model implements HasMedia
{
    use HasPublishedFlag;
    use HasSlug;
    use HasTranslations;
    use InteractsWithSiteMedia;
    use TouchesCacheVersion;

    protected $connection = 'mongodb';

    protected $collection = 'gear_items';

    /** @var list<string> */
    protected $fillable = [
        'key',
        'group',
        'name',
        'maker',
        'description',
        'period',
        'evidence_level',
        'evidence',
        'unverified',
        'sources',
        'sort',
        'is_published',
    ];

    /** @var list<string> */
    public array $translatable = [
        'description',
        'period',
        'evidence',
        'unverified',
    ];

    protected function casts(): array
    {
        return [
            'group' => GearGroup::class,
            'evidence_level' => GearEvidence::class,
            // 'sources' deliberately uncast — see PageBlock: the 'array' cast
            // would store a JSON string instead of a native BSON array.
            'sort' => 'integer',
        ];
    }

    /** The URL key is generated from the name when left empty. */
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
