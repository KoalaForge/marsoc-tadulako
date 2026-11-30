<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\MediaItem;
use App\Models\Personnel;
use Illuminate\Database\Seeder;
use Spatie\MediaLibrary\HasMedia;

/**
 * Demonstration loadouts so the profile "Loadout" board can be seen and
 * reviewed before real kits are entered. Opt-in on purpose
 * (`php artisan db:seed --class=LoadoutDemoSeeder`), not part of
 * DatabaseSeeder.
 *
 * Everything is flagged is_synthetic and typed `demo`, so
 * `content:purge-synthetic` removes it. Titles are generic descriptions:
 * no brands, models or specifications are invented. The one named platform
 * points at a weapon variant the site already documents. Replace with real
 * entries through the admin.
 *
 * Idempotent: updateOrCreate on the item key; photos attach only while a
 * collection is still empty.
 */
final class LoadoutDemoSeeder extends Seeder
{
    /** Stock sample photos reused across items (no per-item art exists yet). */
    private const PHOTOS = ['training-day-1', 'milsim-event-1', 'skirmish-1', 'joint-field-1', 'team-photo-1', 'historical-impression-1'];

    /**
     * @var array<string, list<array<string, mixed>>> callsign => items. Gear
     *                                                comes before the accessories that point at it.
     */
    private function kits(): array
    {
        return [
            'RAIDER-01' => [
                $this->gear('helmet', 'Helm', 'Helmet', 'head', 'Helm utama untuk kegiatan lapangan.', 'Main helmet for field activities.', 0),
                $this->accessory('helmet-cover', 'helmet', 'Cover helm', 'Helmet cover', 1),
                $this->accessory('helmet-mount', 'helmet', 'Dudukan perangkat helm', 'Helmet accessory mount', 2),
                $this->gear('eye-protection', 'Pelindung mata', 'Eye protection', 'face-eyes', 'Kacamata pelindung wajib di lapangan.', 'Protective eyewear required on the field.', 3),
                $this->gear('uniform', 'BDU / seragam lapangan', 'BDU / field uniform', 'torso', 'Seragam lapangan dengan pola kamuflase unit.', 'Field uniform in the unit camouflage pattern.', 4),
                $this->gear('plate-carrier', 'Rompi plate carrier', 'Plate carrier', 'carry-rig', 'Rompi pembawa perlengkapan.', 'Load-carrying vest.', 5),
                $this->accessory('magazine-pouch', 'plate-carrier', 'Pouch magazen', 'Magazine pouch', 0),
                $this->accessory('radio-pouch', 'plate-carrier', 'Pouch radio', 'Radio pouch', 1),
                $this->accessory('admin-pouch', 'plate-carrier', 'Pouch administrasi', 'Admin pouch', 2),
                $this->gear('gloves', 'Sarung tangan', 'Gloves', 'hands', 'Sarung tangan lapangan.', 'Field gloves.', 3),
                $this->gear('trousers', 'Celana lapangan', 'Field trousers', 'legs', 'Celana dari set seragam.', 'Trousers from the uniform set.', 4),
                $this->gear('boots', 'Sepatu lapangan', 'Field boots', 'feet', 'Sepatu lapangan.', 'Field boots.', 5),
                $this->gear('primary-weapon', 'Senjata utama', 'Primary weapon', null, 'Platform utama anggota.', "The member's primary platform.", 0, 'mk18-urgi'),
                $this->accessory('weapon-optic', 'primary-weapon', 'Optik', 'Optic', 1),
                $this->accessory('weapon-sling', 'primary-weapon', 'Sling', 'Sling', 2),
                $this->unit('team-radio', 'Radio tim', 'Team radio', 'Radio komunikasi bersama untuk elemen.', 'Shared communications radio for the element.', 0),
                $this->unit('team-medkit', 'Medkit tim', 'Team medkit', 'Perlengkapan medis bersama.', 'Shared medical kit.', 1),
            ],
            'SPIRITUS-02' => [
                // A thinner kit with no photos, so the "documentation pending" state is visible.
                $this->gear('helmet', 'Helm', 'Helmet', 'head', 'Helm anggota.', 'Member helmet.', 0, null, false),
                $this->gear('uniform', 'BDU / seragam lapangan', 'BDU / field uniform', 'torso', 'Seragam anggota.', 'Member uniform.', 1, null, false),
                $this->unit('team-radio', 'Radio tim', 'Team radio', 'Radio bersama elemen.', 'Radio shared by the element.', 0, false),
            ],
        ];
    }

    public function run(): void
    {
        foreach ($this->kits() as $callsign => $items) {
            if (Personnel::query()->where('callsign', $callsign)->doesntExist()) {
                continue; // The member is not in this database.
            }

            foreach ($items as $row) {
                $key = 'demo-'.strtolower($callsign).'-'.$row['slug'];

                $item = MediaItem::query()->updateOrCreate(['key' => $key], [
                    'category' => 'equipment-photography',
                    'type' => $row['photo'] ? 'demo' : 'placeholder',
                    'title' => ['id' => $row['id'], 'en' => $row['en']],
                    'caption' => ['id' => $row['captionId'], 'en' => $row['captionEn']],
                    'year_label' => 'Demo',
                    'weapon_id' => $row['weapon'],
                    'related_member_callsigns' => [$callsign],
                    'loadout_group' => $row['group'],
                    'body_zone' => $row['zone'],
                    'parent_key' => $row['parent'] === null ? null : 'demo-'.strtolower($callsign).'-'.$row['parent'],
                    'sort' => $row['sort'],
                    'is_published' => true,
                    'is_synthetic' => true,
                ]);

                if ($row['photo']) {
                    // Two items carry several photos so the viewer's photo strip can be reviewed.
                    $this->attach($item, $row['sort'], in_array($row['slug'], ['helmet', 'primary-weapon'], true) ? 3 : 1);
                }
            }
        }
    }

    /** @return array<string, mixed> */
    private function gear(string $slug, string $id, string $en, ?string $zone, string $captionId, string $captionEn, int $sort, ?string $weapon = null, bool $photo = true): array
    {
        return compact('slug', 'id', 'en', 'zone', 'captionId', 'captionEn', 'sort', 'weapon', 'photo') + ['group' => 'gear', 'parent' => null];
    }

    /** @return array<string, mixed> */
    private function accessory(string $slug, string $parent, string $id, string $en, int $sort): array
    {
        return [
            'slug' => $slug, 'id' => $id, 'en' => $en, 'zone' => null, 'captionId' => 'Aksesori contoh.', 'captionEn' => 'Sample accessory.',
            'sort' => $sort, 'weapon' => null, 'photo' => true, 'group' => 'accessories', 'parent' => $parent,
        ];
    }

    /** @return array<string, mixed> */
    private function unit(string $slug, string $id, string $en, string $captionId, string $captionEn, int $sort, bool $photo = true): array
    {
        return compact('slug', 'id', 'en', 'captionId', 'captionEn', 'sort', 'photo') + ['group' => 'unit-kit', 'zone' => null, 'weapon' => null, 'parent' => null];
    }

    /** Tops the photos collection up to `$count`, one sample photo at a time. */
    private function attach(HasMedia $model, int $seed, int $count): void
    {
        if (! config('mrt.seed_media')) {
            return;
        }

        for ($i = $model->getMedia('photos')->count(); $i < $count; $i++) {
            $image = self::PHOTOS[($seed + $i) % count(self::PHOTOS)];

            $model->addMedia(database_path("seeders/images/media-demo/{$image}.jpg"))->preservingOriginal()->toMediaCollection('photos');
        }
    }
}
