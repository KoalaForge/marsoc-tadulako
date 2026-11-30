<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

/**
 * How a media item sits in a member's loadout. The descriptions are the
 * admin-facing definition of each group (shown on the dropdown options and
 * in the field helper text) so editors know where an item belongs.
 */
enum LoadoutGroup: string implements HasDescription, HasLabel
{
    case Gear = 'gear';
    case Accessories = 'accessories';
    case UnitKit = 'unit-kit';

    public function getLabel(): string
    {
        return match ($this) {
            self::Gear => 'Gear',
            self::Accessories => 'Accessories',
            self::UnitKit => 'Unit kit',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::Gear => 'Perlengkapan utama yang dipakai atau dibawa anggota: BDU/seragam, helm, rompi/plate carrier, sabuk, ransel, sepatu, unit (senjata). (Primary equipment worn or carried.)',
            self::Accessories => 'Benda tambahan yang menempel atau terpasang pada satu gear: helmet cover, NVG mount, goggle, pouch magazen di rompi, sling, optik di unit, patch. Wajib dipilihkan gear induknya. (Add-ons attached to one gear item.)',
            self::UnitKit => 'Perlengkapan bersama atau satu set yang dikeluarkan unit, bukan milik satu orang: radio, medkit tim, set kamuflase unit, bendera/penanda unit. (Shared, unit-issued equipment.)',
        };
    }
}
