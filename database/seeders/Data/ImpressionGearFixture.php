<?php

declare(strict_types=1);

namespace Database\Seeders\Data;

/**
 * Reference gear for the Impression page. Every item MUST carry at least one
 * written source, and every photo its own credit. Sources and photo credits
 * are not shown on the cards: the page lists them in the Reference Library.
 * Only public-domain / CC imagery (DVIDS, Wikimedia Commons, marines.mil) is
 * allowed, and only when it shows the vest clearly. A Raider/MARSOC claim must
 * be traced to a source; where none exists the item says so in its context
 * label (both locales) instead of implying Raider use.
 */
final class ImpressionGearFixture
{
    private const MMAC = 'https://www.marsoc.marines.mil/Portals/31/Documents/MMAC%20Individual%20Equipment%20List.pdf';

    private const MMAC_LABEL = 'MARSOC Marine Raider Training Center, MMAC Individual Equipment List v5, 25 Jan 2022';

    /** @return array<string, array{heading: array<string, string>, subheading: array<string, string>}> */
    public static function blocks(): array
    {
        return [
            'body-armor' => [
                'heading' => ['id' => 'Body Armor & Plate Carrier', 'en' => 'Body Armor & Plate Carrier'],
                'subheading' => [
                    'id' => 'Vest dan plate carrier referensi untuk impresi Marine Raider / MARSOC. Foto adalah real-steel — anggota M.R.T hanya memakai replika airsoft. Sumber dan kredit foto ada di Reference Library di bawah.',
                    'en' => 'Reference vests and plate carriers for a Marine Raider / MARSOC impression. Photos are real-steel; M.R.T members field airsoft replicas only. Sources and photo credits are in the Reference Library below.',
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
                'context' => ['id' => 'Pertengahan hingga akhir 2010-an', 'en' => 'Mid to late 2010s'],
                'description' => [
                    'id' => 'Crye Precision AVS: plate carrier modular dengan padded belt dan harness yang bisa dilepas-pasang. Terlihat dipakai Marine Raiders pada pertengahan hingga akhir 2010-an, sering berwarna Coyote Brown.',
                    'en' => 'Crye Precision AVS: a modular plate carrier with a padded belt and a detachable harness. Seen in Marine Raider use in the mid to late 2010s, often in Coyote Brown.',
                ],
                'sources' => [
                    ['label' => 'DVIDS, Marine Raiders integrate with AFSOC (3d Marine Raider Battalion, Eglin Range, 22 May 2018)', 'url' => 'https://www.dvidshub.net/image/4480620/marine-raiders-integrate-with-afsoc'],
                    ['label' => 'KommandoPost, Crye AVS Plate Carrier (2013) (secondary, blog)', 'url' => 'https://kommandopost.com/2022/12/27/crye-avs-plate-carrier-2013'],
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
            [
                'key' => 'jpc',
                'group' => 'body-armor',
                'name' => 'JPC',
                'context' => ['id' => 'Tercantum di daftar peralatan MMAC (2022)', 'en' => 'Listed on the MMAC equipment list (2022)'],
                'description' => [
                    'id' => 'Crye Jumpable Plate Carrier: plate carrier ringan dan minimal dengan cummerbund skeletal serta triple mag pouch dan admin pouch terintegrasi di bagian depan. Bobotnya sekitar 1,2 hingga 1,5 lb tergantung ukuran. Marine Raider Training Center meminta siswa MMAC membawanya ke kursus.',
                    'en' => 'Crye Jumpable Plate Carrier: a lightweight, minimal plate carrier with a skeletal cummerbund and an integrated triple mag pouch and admin pouch on the front. It weighs about 1.2 to 1.5 lb depending on size. The Marine Raider Training Center asks MMAC students to bring it to the course.',
                ],
                'sources' => [
                    ['label' => self::MMAC_LABEL.' (official; read via a web.archive.org copy)', 'url' => self::MMAC],
                    ['label' => 'Crye Precision, Jumpable Plate Carrier (official product page)', 'url' => 'https://www.cryeprecision.com/Jumpable-Plate-Carrier'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'jpc-2-0',
                'group' => 'body-armor',
                'name' => 'JPC 2.0',
                'context' => ['id' => 'Penerus JPC; belum ada sumber pemakaian Raider', 'en' => 'JPC successor; no source for Raider use yet'],
                'description' => [
                    'id' => 'Pembaruan JPC dengan front flap MOLLE atau mag pouch yang bisa dilepas lewat panel Velcro, resleting samping untuk panel zip-on, pelepasan darurat dua langkah, dan drag handle berkapasitas 400 lb. Cummerbund skeletal tetap dipakai.',
                    'en' => 'An update of the JPC with a detachable MOLLE or mag-pouch front flap on a Velcro panel, side zippers for zip-on panels, a two-step emergency doff and a drag handle rated to 400 lb. It keeps the skeletal cummerbund.',
                ],
                'sources' => [
                    ['label' => 'Crye Precision, JPC 2.0 (official product page)', 'url' => 'https://www.cryeprecision.com/JPC-2-0'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'fsbe',
                'group' => 'body-armor',
                'name' => 'FSBE',
                'context' => ['id' => 'Pertengahan 2000-an', 'en' => 'Mid-2000s'],
                'description' => [
                    'id' => 'Full Spectrum Battle Equipment: sistem load-bearing Marine Corps dengan pelepasan satu titik dan perlengkapan apung/pernapasan. FSBE II memakai body armor Eagle Industries CIRAS versi Land dan plate carrier. Dokumen pengadaan 2007 memuat bagian khusus MARSOC, tetapi prioritas fielding-nya belum final.',
                    'en' => 'Full Spectrum Battle Equipment: a Marine Corps load-bearing system with a single-point release and integrated flotation/breathing gear. FSBE II uses the Eagle Industries CIRAS Land-version body armor and a plate carrier. A 2007 procurement document has a MARSOC section, but its fielding priorities were not final.',
                ],
                'sources' => [
                    ['label' => 'Webbing Babel, USMC FSBE II System (secondary, blog reproducing a 2007 procurement excerpt)', 'url' => 'https://webbingbabel.blogspot.com/2019/01/usmc-fsbe-ii-system-full-spectrum.html'],
                    ['label' => 'CIE Hub, FSBE (secondary, collector site)', 'url' => 'https://ciehub.info/equipment/loadbearing/FSBE.html'],
                    ['label' => 'Wikipedia, Combat Integrated Releasable Armor System', 'url' => 'https://en.wikipedia.org/wiki/Combat_Integrated_Releasable_Armor_System'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'ciras-mar',
                'group' => 'body-armor',
                'name' => 'CIRAS MAR',
                'context' => ['id' => 'Dipakai SEAL dan Force Recon; belum ada sumber pemakaian Raider', 'en' => 'Used by SEALs and Force Recon; no source for Raider use yet'],
                'description' => [
                    'id' => 'Combat Integrated Releasable Armor System versi Maritime (MAR) buatan Eagle Industries: rompi modular untuk pasukan khusus dengan pelepasan cepat. Versi Maritime punya panel tengah solid dan dua flap samping ber-Velcro. Banyak operator SEAL memakai MAR-CIRAS khaki.',
                    'en' => 'The Maritime (MAR) version of the Combat Integrated Releasable Armor System by Eagle Industries: a modular quick-release vest for special operations forces. The Maritime version has a solid centre panel and two Velcro side flaps. Many SEAL operators use the khaki MAR-CIRAS.',
                ],
                'sources' => [
                    ['label' => 'Wikipedia, Combat Integrated Releasable Armor System', 'url' => 'https://en.wikipedia.org/wiki/Combat_Integrated_Releasable_Armor_System'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'mbav',
                'group' => 'body-armor',
                'name' => 'MBAV',
                'context' => ['id' => 'Awal 2010-an', 'en' => 'Early 2010s'],
                'description' => [
                    'id' => 'Modular Body Armor Vest buatan Eagle Industries: rompi dengan plat SAPI yang dapat dilepas, lebih ringan daripada IOTV. Varian LV (low-visibility) berupa slick plate carrier yang dipakai Marine Raiders/MARSOC, terutama berwarna khaki, sejak sekitar 2012.',
                    'en' => 'The Modular Body Armor Vest by Eagle Industries: a vest with removable SAPI plates, lighter than the IOTV. The LV (low-visibility) variant is a slick plate carrier worn by Marine Raiders/MARSOC, mostly in khaki, from about 2012.',
                ],
                'sources' => [
                    ['label' => 'KommandoPost, Crye LV MBAV plate carrier (secondary, blog; identifies the vest in the 2012 MARSOC photos)', 'url' => 'https://kommandopost.com/2020/05/03/crye-lv-mbav-plate-carrier-2010s-present'],
                    ['label' => 'Wikipedia, Modular Body Armor Vest', 'url' => 'https://en.wikipedia.org/wiki/Modular_Body_Armor_Vest'],
                ],
                'photos' => [
                    [
                        'file' => 'mbav-1st-msob-helmand-2012-shura.jpg',
                        'credit' => [
                            'creator' => 'Cpl. Kyle McNally, U.S. Marine Corps',
                            'unit' => '1st Marine Special Operations Battalion (MARSOC), Nahr-e Saraj district, Helmand Province, Afghanistan',
                            'date' => '2012-04-08',
                            'source_url' => 'https://web.archive.org/web/20130218134038/http://www.dvidshub.net/image/778659/sotf-west-returns-deployment',
                            'license' => 'Public domain (U.S. Government work, 17 U.S.C. 105; DVIDS)',
                        ],
                    ],
                    [
                        'file' => 'mbav-1st-msob-helmand-2012-overwatch.jpg',
                        'credit' => [
                            'creator' => 'Cpl. Kyle McNally, U.S. Marine Corps',
                            'unit' => '1st Marine Special Operations Battalion (MARSOC), Nahr-e Saraj district, Helmand Province, Afghanistan',
                            'date' => '2012-04-03',
                            'source_url' => 'https://web.archive.org/web/20130218122134/https://www.dvidshub.net/image/778665/sotf-west-returns-deployment',
                            'license' => 'Public domain (U.S. Government work, 17 U.S.C. 105; DVIDS)',
                        ],
                    ],
                ],
            ],
            [
                'key' => 'cpc',
                'group' => 'body-armor',
                'name' => 'CPC',
                'context' => ['id' => 'Ulasan 2013; belum ada sumber pemakaian Raider', 'en' => 'Reviewed 2013; no source for Raider use yet'],
                'description' => [
                    'id' => 'Crye Precision Cage Plate Carrier: carrier low-profile dengan kompartemen internal untuk plat serta magazen dan radio, pelepasan cepat lewat loop di bahu, cummerbund yang menghubungkan depan dan belakang, dan sistem panel zip-on. Kantong plat dijual terpisah dalam empat ukuran.',
                    'en' => 'The Crye Precision Cage Plate Carrier: a low-profile carrier with internal compartments for plates plus magazines and radio, a quick release on the shoulder loops, a cummerbund joining front and back, and a zip-on panel system. Plate bags are sold separately in four sizes.',
                ],
                'sources' => [
                    ['label' => 'Spartan AT, Review: Crye Precision CAGE Plate Carrier, 2 Oct 2013 (secondary, review)', 'url' => 'https://spartanat.com/en/review-crye-precision-cage-plate-carrier'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'lbav',
                'group' => 'body-armor',
                'name' => 'LBAV',
                'context' => ['id' => 'Pengadaan SOCOM 2010', 'en' => 'SOCOM procurement, 2010'],
                'description' => [
                    'id' => 'Low Visibility Body Armor Vest: carrier berkonsep concealment untuk SPEAR/BALCS, dengan soft inlay SPEAR standar dan saku plat SAPI depan dan belakang, sehingga bisa dipakai mandiri bersama chest rig. SOCOM mengadakan carrier-nya pada 2010; satu sumber menyebut versi BAE Systems dibuat untuk SOCOM/MARSOC.',
                    'en' => 'The Low Visibility Body Armor Vest: a concealment carrier for SPEAR/BALCS with standard SPEAR soft inlays and a SAPI plate pocket front and back, so it can run standalone with a chest rig. SOCOM procured the carrier in 2010; one source says the BAE Systems version was made for SOCOM/MARSOC.',
                ],
                'sources' => [
                    ['label' => 'SoldierSystems, SPEAR BALCS Low Visibility Body Armor Vest (LBAV) pre-solicitation, 28 Jan 2010', 'url' => 'https://soldiersystems.net/2010/01/28/spear-balcs-low-visibility-body-armor-vest-lbav-pre-solicitation/'],
                    ['label' => 'SoldierSystems, Beez Combat Systems LBAV, 27 May 2010', 'url' => 'https://soldiersystems.net/2010/05/27/beez-combat-systems-lbav/'],
                    ['label' => 'Webbing Babel, BAE Systems Low Visibility Body Armor Vest, 17 Apr 2015 (secondary, blog)', 'url' => 'https://webbingbabel.blogspot.com/2015/04/bae-systems-low-visibility-body-armor.html'],
                ],
                'photos' => [],
            ],
        ];
    }
}
