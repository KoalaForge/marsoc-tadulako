<?php

declare(strict_types=1);

namespace Database\Seeders\Data;

/**
 * Reference gear for the Impression page. Every item MUST carry at least one
 * written source, and every photo its own credit. Only public-domain / CC
 * imagery (DVIDS, Wikimedia Commons, marines.mil) is allowed. Anything whose
 * use by Marine Raiders / MARSOC cannot be traced to a source stays out.
 */
final class ImpressionGearFixture
{
    /** @return array<string, array{heading: array<string, string>, subheading: array<string, string>}> */
    public static function blocks(): array
    {
        return [
            'body-armor' => [
                'heading' => ['id' => 'Body Armor & Plate Carrier', 'en' => 'Body Armor & Plate Carrier'],
                'subheading' => [
                    'id' => 'Vest dan plate carrier yang terdokumentasi dipakai Marine Raiders. Setiap item mencantumkan sumber dan kredit foto — foto adalah real-steel, anggota M.R.T hanya memakai replika airsoft.',
                    'en' => 'Vests and plate carriers documented in Marine Raider use. Every item lists its source and photo credit — photos are real-steel; M.R.T members field airsoft replicas only.',
                ],
            ],
        ];
    }

    /** @return list<array<string, mixed>> */
    public static function bodyArmor(): array
    {
        return [
            [
                'key' => 'avs',
                'group' => 'body-armor',
                'name' => 'AVS',
                'context' => [
                    'id' => 'Pertengahan hingga akhir 2010-an',
                    'en' => 'Mid to late 2010s',
                ],
                'description' => [
                    'id' => 'Crye Precision Adaptive Vest System: plate carrier modular dengan MOLLE di panel depan, padded belt, dan harness yang bisa dilepas-pasang. Terdokumentasi dipakai Marine Raiders pada pertengahan hingga akhir 2010-an, sering berwarna Coyote Brown.',
                    'en' => 'Crye Precision Adaptive Vest System: a modular plate carrier with MOLLE on the front panel, a padded belt and a detachable harness. Documented in Marine Raider use in the mid to late 2010s, often in Coyote Brown.',
                ],
                'sources' => [
                    ['label' => 'DVIDS — Marine Raiders integrate with AFSOC (3d Marine Raider Battalion, Eglin Range, 22 May 2018)', 'url' => 'https://www.dvidshub.net/image/4480620/marine-raiders-integrate-with-afsoc'],
                    ['label' => 'KommandoPost — Crye AVS Plate Carrier (2013)', 'url' => 'https://kommandopost.com/2022/12/27/crye-avs-plate-carrier-2013'],
                ],
                'photos' => [
                    [
                        'file' => 'avs-3d-mrb-eglin-2018.jpg',
                        'credit' => [
                            'creator' => 'Senior Airman Joseph Pick, U.S. Air Force',
                            'unit' => '3d Marine Raider Battalion, Eglin Range, Fla.',
                            'date' => '2018-05-22',
                            'source_url' => 'https://www.dvidshub.net/image/4480620/marine-raiders-integrate-with-afsoc',
                            'license' => 'Public domain (DVIDS)',
                        ],
                    ],
                ],
            ],
        ];
    }
}
