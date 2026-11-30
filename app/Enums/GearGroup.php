<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Which Impression section a GearItem belongs to. The value doubles as the
 * PageBlock suffix (`impression.<value>`) that holds the section heading.
 */
enum GearGroup: string implements HasLabel
{
    case BodyArmor = 'body-armor';
    case BeltPouches = 'belt-pouches';

    public function getLabel(): string
    {
        return match ($this) {
            self::BodyArmor => 'Body Armor',
            self::BeltPouches => 'Belt & Pouches',
        };
    }
}
