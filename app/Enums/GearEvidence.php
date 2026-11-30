<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * How well a source ties an item to MARSOC / Marine Raider use.
 * Procurement alone never proves use; a course equipment list is not proof of
 * general issue; community "issued" lists are never promoted to official status.
 */
enum GearEvidence: string implements HasLabel
{
    /** A primary-official source (USSOCOM, USMC, MARSOC, Congress) names the item in that context. */
    case Documented = 'documented';

    /** Only secondary or community sources make the claim. */
    case Reported = 'reported';

    /** No source read ties the item to MARSOC / Marine Raiders. */
    case Unconfirmed = 'unconfirmed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Documented => 'Terdokumentasi / Documented',
            self::Reported => 'Dilaporkan / Reported',
            self::Unconfirmed => 'Belum terbukti / Unconfirmed',
        };
    }
}
