<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Where a gear item sits. The weapon is the member's primary system and
 * leads the board; the body zones then run head to feet. Case order is part
 * of the contract: the public loadout board reads zones top to bottom in
 * this order (see `order()`).
 */
enum BodyZone: string implements HasLabel
{
    case Weapon = 'weapon';
    case Head = 'head';
    case FaceEyes = 'face-eyes';
    case Torso = 'torso';
    case CarryRig = 'carry-rig';
    case Hands = 'hands';
    case Legs = 'legs';
    case Feet = 'feet';

    public function getLabel(): string
    {
        return match ($this) {
            self::Head => 'Kepala (helm, topi)',
            self::FaceEyes => 'Wajah & mata (goggle, masker)',
            self::Torso => 'Badan (BDU, rompi pelindung)',
            self::CarryRig => 'Carry rig (rompi, sabuk, ransel)',
            self::Hands => 'Tangan (sarung tangan)',
            self::Legs => 'Kaki bagian atas (celana, kneepad)',
            self::Feet => 'Kaki bawah (sepatu, kaos kaki)',
            self::Weapon => 'Unit (senjata airsoft)',
        };
    }

    /** Position in the board's reading order (weapon first, then head to feet), starting at 0. */
    public function order(): int
    {
        return array_search($this, self::cases(), true);
    }
}
