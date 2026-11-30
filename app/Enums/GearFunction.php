<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * What a belt/pouch item is for. Used to group the Belt & Pouches section.
 * Declaration order is display order (Presenter::gear sorts by it). EN-only
 * labels: technical vocabulary.
 */
enum GearFunction: string implements HasLabel
{
    case Belt = 'belt';
    case Magazine = 'magazine';
    case Pistol = 'pistol';
    case Saw = 'saw';
    case Grenade = 'grenade';
    case Radio = 'radio';
    case Medical = 'medical';
    case Utility = 'utility';
    case Holster = 'holster';

    public function getLabel(): string
    {
        return match ($this) {
            self::Belt => 'Belt & Platform',
            self::Magazine => 'Rifle Magazine',
            self::Pistol => 'Pistol Magazine',
            self::Saw => 'SAW / M249',
            self::Grenade => 'Grenade',
            self::Radio => 'Radio',
            self::Medical => 'Medical',
            self::Utility => 'Utility',
            self::Holster => 'Holster',
        };
    }
}
