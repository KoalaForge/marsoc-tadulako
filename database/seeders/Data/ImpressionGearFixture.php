<?php

declare(strict_types=1);

namespace Database\Seeders\Data;

/**
 * Reference gear for the Impression page. Every item MUST carry at least one
 * written source, and every photo its own credit. Only public-domain / CC
 * imagery (DVIDS, Wikimedia Commons, marines.mil) is allowed. A Raider/MARSOC
 * claim must be traced to a source. Gear whose sources do not show Raider use
 * may stay only as a generic USMC or general reference entry, and its own text
 * (both locales) must say so. Anything else stays out.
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
            'belt-pouches' => [
                'heading' => ['id' => 'Belt & Pouch', 'en' => 'Belt & Pouches'],
                'subheading' => [
                    'id' => 'Belt, leg panel, dan pouch yang dipasang di vest atau belt, dikelompokkan menurut fungsi. Item yang tidak terbukti khusus Raider ditandai generik. Setiap item mencantumkan sumbernya.',
                    'en' => 'Belts, leg panels and pouches carried on the vest or belt, grouped by function. Items not shown to be Raider-specific are marked generic. Every item lists its sources.',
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
                    'id' => 'Crye Precision AVS: plate carrier modular dengan MOLLE di panel depan, padded belt, dan harness yang bisa dilepas-pasang. Terdokumentasi dipakai Marine Raiders pada pertengahan hingga akhir 2010-an, sering berwarna Coyote Brown.',
                    'en' => 'Crye Precision AVS: a modular plate carrier with MOLLE on the front panel, a padded belt and a detachable harness. Documented in Marine Raider use in the mid to late 2010s, often in Coyote Brown.',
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
            [
                'key' => 'fsbe',
                'group' => 'body-armor',
                'name' => 'FSBE',
                'context' => [
                    'id' => 'Pertengahan 2000-an',
                    'en' => 'Mid-2000s',
                ],
                'description' => [
                    'id' => 'FSBE (Full Spectrum Battle Equipment) adalah sistem load-bearing Marine Corps yang menggantikan CQBE Assault Vest System sebelumnya, dengan mekanisme pelepasan satu titik dan perlengkapan apung/pernapasan. Daftar isi FSBE II mencakup body armor Eagle Industries CIRAS versi Land dan plate carrier. Sebuah kutipan dokumen pengadaan 2007 memuat bagian khusus untuk MARSOC, tetapi menyebut prioritas fielding MARSOC belum difinalisasi, jadi pemakaiannya oleh Raiders sebaiknya dipandang terbatas dan belum terdokumentasi rinci.',
                    'en' => 'FSBE (Full Spectrum Battle Equipment) is a Marine Corps load-bearing system that replaced the earlier CQBE Assault Vest System, with a single-point release and integrated flotation/breathing gear. The FSBE II contents list includes the Eagle Industries CIRAS Land-version body armor and a plate carrier. A 2007 procurement-document excerpt has a dedicated MARSOC section but states MARSOC fielding priorities were not yet finalized, so actual Raider use should be treated as limited and not documented in detail.',
                ],
                'sources' => [
                    ['label' => 'Webbing Babel, USMC FSBE II System (secondary, blog reproducing 2007 procurement excerpt)', 'url' => 'https://webbingbabel.blogspot.com/2019/01/usmc-fsbe-ii-system-full-spectrum.html'],
                    ['label' => 'CIE Hub, FSBE (secondary, collector site)', 'url' => 'https://ciehub.info/equipment/loadbearing/FSBE.html'],
                    ['label' => 'Wikipedia, Combat Integrated Releasable Armor System (CIRAS = FSBE II)', 'url' => 'https://en.wikipedia.org/wiki/Combat_Integrated_Releasable_Armor_System'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'mbav',
                'group' => 'body-armor',
                'name' => 'MBAV (LV MBAV)',
                'context' => [
                    'id' => 'Awal 2010-an',
                    'en' => 'Early 2010s',
                ],
                'description' => [
                    'id' => 'MBAV (Modular Body Armor Vest) awalnya dibuat Eagle Industries sebagai rompi dengan plat SAPI yang dapat dilepas, lebih ringan daripada IOTV; 10.000 unit dipakai sementara oleh Marine Corps. Varian LV (low-visibility) berupa slick plate carrier yang, menurut Kommandopost, dipakai Marine Raiders/MARSOC terutama berwarna khaki sejak sekitar 2012 hingga 2021, sering dengan cummerbund radio. Identifikasi pembuat LV MBAV (Crye Precision) berasal dari sumber sekunder.',
                    'en' => 'The MBAV (Modular Body Armor Vest) was originally made by Eagle Industries as a vest with removable SAPI plates, lighter than the IOTV; 10,000 were fielded on an interim basis with the Marine Corps. The LV (low-visibility) variant is a slick plate carrier which, according to Kommandopost, Marine Raiders/MARSOC wore mostly in khaki from about 2012 to as late as 2021, often with the radio cummerbund. The identification of the LV MBAV maker (Crye Precision) comes from a secondary source.',
                ],
                'sources' => [
                    ['label' => 'Kommandopost, Crye LV MBAV plate carrier (secondary, blog)', 'url' => 'https://kommandopost.com/2020/05/03/crye-lv-mbav-plate-carrier-2010s-present'],
                    ['label' => 'Wikipedia, Modular Body Armor Vest', 'url' => 'https://en.wikipedia.org/wiki/Modular_Body_Armor_Vest'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'plate',
                'group' => 'body-armor',
                'name' => 'Hard armor plate (ESAPI/XSAPI)',
                'context' => [
                    'id' => '2000-an hingga sekarang',
                    'en' => '2000s to present',
                ],
                'description' => [
                    'id' => 'ESAPI (Enhanced Small Arms Protective Insert) adalah plat keramik NIJ Level IV yang mulai menggantikan SAPI pada Mei 2005; XSAPI adalah plat generasi berikutnya (permintaan Army 2008) untuk ancaman M993 AP, lebih berat dan tebal. Plat dimasukkan ke kantong depan dan belakang plate carrier. Sumber yang dirujuk tidak menyebut MARSOC secara khusus, jadi ini entri referensi umum untuk impression.',
                    'en' => 'ESAPI (Enhanced Small Arms Protective Insert) is a ceramic NIJ Level IV plate that began replacing SAPI in May 2005; XSAPI is the next-generation plate (Army call, 2008) aimed at the M993 AP threat, heavier and thicker. Plates sit in the front and rear plate bags of a plate carrier. The sources consulted do not mention MARSOC specifically, so this is a general reference entry for the impression.',
                ],
                'sources' => [
                    ['label' => 'Wikipedia, Small Arms Protective Insert (ESAPI, XSAPI)', 'url' => 'https://en.wikipedia.org/wiki/Small_Arms_Protective_Insert'],
                    ['label' => 'Kommandopost, Crye LV MBAV (front and rear plate bags; secondary)', 'url' => 'https://kommandopost.com/2020/05/03/crye-lv-mbav-plate-carrier-2010s-present'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'soft-armor',
                'group' => 'body-armor',
                'name' => 'Soft armor',
                'context' => [
                    'id' => '2010-an',
                    'en' => '2010s',
                ],
                'description' => [
                    'id' => 'Soft armor adalah panel balistik fleksibel yang dipasang di kompartemen terpisah di bawah plat, lebih dekat ke tubuh. Pada LV MBAV, kompartemen soft armor ini terpisah dari kantong plat. Menurut Kommandopost, LV MBAV dipakai Marine Raiders sejak sekitar 2012.',
                    'en' => 'Soft armor is the flexible ballistic panel carried in a separate compartment under the plates, closest to the body. On the LV MBAV this compartment is separate from the plate bag. According to Kommandopost, the LV MBAV was worn by Marine Raiders from about 2012.',
                ],
                'sources' => [
                    ['label' => 'Kommandopost, Crye LV MBAV (secondary, blog)', 'url' => 'https://kommandopost.com/2020/05/03/crye-lv-mbav-plate-carrier-2010s-present'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'cummerbund',
                'group' => 'body-armor',
                'name' => 'Cummerbund',
                'context' => [
                    'id' => '2010-an',
                    'en' => '2010s',
                ],
                'description' => [
                    'id' => 'Cummerbund adalah pita samping yang mengunci bagian depan dan belakang plate carrier dan dapat disesuaikan ukurannya dengan velcro. Pada LV MBAV ada varian three-band, single point, internal, dan radio; varian radio (terbuka untuk side armor dan memiliki kantong radio) paling sering terlihat pada foto pemakaian. Dipakai pada rompi yang menurut Kommandopost dikenakan Marine Raiders.',
                    'en' => 'The cummerbund is the side band that joins the front and rear of a plate carrier and is size-adjustable with velcro. The LV MBAV came in three-band, single-point, internal and radio versions; the radio version (opens for side armor and has a radio pocket) is the one most often seen in use photos. Used on a vest that Kommandopost says Marine Raiders wore.',
                ],
                'sources' => [
                    ['label' => 'Kommandopost, Crye LV MBAV (secondary, blog)', 'url' => 'https://kommandopost.com/2020/05/03/crye-lv-mbav-plate-carrier-2010s-present'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'molle',
                'group' => 'body-armor',
                'name' => 'MOLLE / PALS webbing',
                'context' => [
                    'id' => 'Akhir 1990-an hingga sekarang',
                    'en' => 'Late 1990s to present',
                ],
                'description' => [
                    'id' => 'MOLLE (Modular Lightweight Load-carrying Equipment) adalah sistem load-bearing yang dikembangkan di Natick Labs pertengahan 1990-an; PALS adalah grid webbing-nya: baris webbing 1 inci berjarak 1 inci, dengan bukaan 1,5 inci untuk tali pouch. Marine Corps Systems Command ikut dalam analisis awal pengembangannya. Sumber yang dirujuk tidak menyebut Raiders secara khusus, jadi ini entri referensi umum.',
                    'en' => 'MOLLE (Modular Lightweight Load-carrying Equipment) is a load-bearing system developed at Natick Labs in the mid-1990s; PALS is its webbing grid: 1-inch rows spaced 1 inch apart with 1.5-inch openings for pouch straps. Marine Corps Systems Command joined the initial analysis call. The sources consulted do not mention Raiders specifically, so this is a general reference entry.',
                ],
                'sources' => [
                    ['label' => 'Wikipedia, MOLLE', 'url' => 'https://en.wikipedia.org/wiki/Modular_Lightweight_Load-carrying_Equipment'],
                ],
                'photos' => [],
            ],
        ];
    }

    /** @return list<array<string, mixed>> */
    public static function beltPouches(): array
    {
        return [
            [
                'key' => 'padded-war-belt-fsbe',
                'group' => 'belt-pouches',
                'function' => 'belt',
                'name' => 'Padded War Belt (FSBE / MARSOC-LCS)',
                'context' => [
                    'id' => 'Era FSBE II, sekitar 2009-2012',
                    'en' => 'FSBE II era, c. 2009-2012',
                ],
                'description' => [
                    'id' => 'Padded war belt adalah sabuk lebar berpadding dengan suspenders (waist belt with suspenders) yang menjadi platform untuk pouch dan leg panel dalam kit Full Spectrum Battle Equipment (FSBE) II milik USMC. Daftar kit hobi \'Marsoc-LCS\' mencantumkannya, bersama drop leg panel dan suspenders, sebagai bagian perlengkapan yang disuplai ke MARSOC sejak sekitar 2009. Catatan: bukti pemakaian oleh Raider hanya dari sumber sekunder, bukan dokumen resmi.',
                    'en' => 'The padded war belt is a wide padded waist belt with suspenders that serves as the platform for pouches and the leg panel in the USMC Full Spectrum Battle Equipment (FSBE) II kit. A hobbyist \'Marsoc-LCS\' kit list names it, together with a drop leg panel and suspenders, as part of the kit supplied to MARSOC from about 2009. Note: evidence of Raider use comes from secondary sources only, not an official document.',
                ],
                'sources' => [
                    ['label' => 'Webbingbabel, USMC FSBE II System / Full Spectrum Battle Equipment Items, 2019-01-25 (secondary blog; lists \'waist belt with suspender (War belt)\' in FSBE II)', 'url' => 'https://webbingbabel.blogspot.com/2019/01/usmc-fsbe-ii-system-full-spectrum.html'],
                    ['label' => 'R.A.I.D. Airsoft MARSOC guide (secondary, hobbyist; Marsoc-LCS kit list incl. \'FB Padded War Belt\')', 'url' => 'https://www.tumblr.com/raidairsoft/109803557650/a-complete-guide-about-marsocs-world-marsoc'],
                    ['label' => 'CIE Hub, Full Spectrum Battle Equipment (archive of USMC PM ICE infopapers 2006-2008; FSBE fielding to Force Recon, FAST, MEU)', 'url' => 'https://ciehub.info/equipment/loadbearing/FSBE.html'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'drop-leg-panel-fsbe',
                'group' => 'belt-pouches',
                'function' => 'belt',
                'name' => 'Drop Leg Panel (FSBE / MARSOC-LCS)',
                'context' => [
                    'id' => 'Era FSBE II, sekitar 2009-2012',
                    'en' => 'FSBE II era, c. 2009-2012',
                ],
                'description' => [
                    'id' => 'Drop leg panel adalah panel MOLLE/pouch yang digantung dari war belt dan diikat ke paha, sehingga pouch atau holster tidak mengganggu body armor. Komponen leg panel tercantum di kit FSBE USMC (NSN 8465-01-516-8368), dan daftar kit hobi \'Marsoc-LCS\' memuat \'Drop Leg Panel\' dan \'Leg Panel w/hip Ext.\'. Bukti pemakaian Raider hanya dari sumber sekunder.',
                    'en' => 'The drop leg panel is a pouch/MOLLE panel hung from the war belt and strapped to the thigh, keeping pouches or a holster clear of body armor. A leg panel is listed in the USMC FSBE kit (NSN 8465-01-516-8368), and the hobbyist \'Marsoc-LCS\' kit list includes \'Drop Leg Panel\' and \'Leg Panel w/hip Ext.\'. Evidence of Raider use comes from secondary sources only.',
                ],
                'sources' => [
                    ['label' => 'CIE Hub, Full Spectrum Battle Equipment (archive of USMC PM ICE infopapers; lists leg panel 8465-01-516-8368)', 'url' => 'https://ciehub.info/equipment/loadbearing/FSBE.html'],
                    ['label' => 'R.A.I.D. Airsoft MARSOC guide (secondary, hobbyist; Marsoc-LCS kit list)', 'url' => 'https://www.tumblr.com/raidairsoft/109803557650/a-complete-guide-about-marsocs-world-marsoc'],
                    ['label' => 'Webbingbabel, USMC FSBE II items, 2019-01-25 (secondary blog; \'FSBE 1 style leg panel\', \'drop leg hanger\')', 'url' => 'https://webbingbabel.blogspot.com/2019/01/usmc-fsbe-ii-system-full-spectrum.html'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'mag-rifle-30rd-double',
                'group' => 'belt-pouches',
                'function' => 'magazine',
                'name' => 'Double 30-round rifle magazine pouch (HSGI X2R TACO MOLLE)',
                'context' => [
                    'id' => 'Standar USMC umum, bukan khusus Raider',
                    'en' => 'Generic USMC issue, not Raider-specific',
                ],
                'description' => [
                    'id' => 'Pouch MOLLE untuk dua magazen 30 round M4/M16 yang dibeli Marine Corps (HSGI X2R TACO, kontrak MCSC 2019), juga muat magazen Magpul PMAG 30 round. Biasanya dipasang di sisi depan plate carrier atau vest, di kiri dan kanan tengah dada, dengan bukaan menghadap ke atas.',
                    'en' => 'A MOLLE pouch holding two 30-round M4/M16 magazines, bought by the Marine Corps (HSGI X2R TACO, MCSC contract 2019); it also fits the Magpul PMAG 30-round magazine. Typically mounted on the front of the plate carrier or vest, left and right of the chest centre, opening upward.',
                ],
                'sources' => [
                    ['label' => 'Military.com: Marine Corps inks contract for new rifle magazine pouches that will fit PMAG (secondary news report)', 'url' => 'https://www.military.com/daily-news/2019/07/23/marine-corps-inks-contract-new-rifle-magazine-pouches-will-fit-pmag.html'],
                    ['label' => 'USMC Field Medical Training Battalion, FMSO 105 Individual Combat Equipment (primary; read via web.archive.org copy)', 'url' => 'https://web.archive.org/web/2019/https://www.trngcmd.marines.mil/Portals/207/Docs/FMTBE/Student%20Materials/FMSO%20Manual/105.pdf'],
                    ['label' => 'Wikipedia: Modular Lightweight Load-carrying Equipment (secondary)', 'url' => 'https://en.wikipedia.org/wiki/Modular_Lightweight_Load-carrying_Equipment'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'grenade-frag-m67',
                'group' => 'belt-pouches',
                'function' => 'grenade',
                'name' => 'M67 fragmentation grenade pouch',
                'context' => [
                    'id' => 'Pouch granat MOLLE USMC umum; bukan khusus Raider',
                    'en' => 'Generic USMC MOLLE grenade pouch; not Raider-specific',
                ],
                'description' => [
                    'id' => 'Pouch MOLLE untuk granat pecah M67 (14 oz, isi Composition B). Manual pelatihan USMC menyebut vest MOLLE Marine memakai grenade pouch; biasanya dipasang di sisi vest atau bagian bawah depan.',
                    'en' => 'A MOLLE pouch for the M67 fragmentation grenade (14 oz, Composition B fill). The USMC training manual lists grenade pouches on the MOLLE vest; usually mounted on the side or lower front of the vest.',
                ],
                'sources' => [
                    ['label' => 'Wikipedia: M67 grenade (secondary)', 'url' => 'https://en.wikipedia.org/wiki/M67_grenade'],
                    ['label' => 'USMC Field Medical Training Battalion, FMSO 105 Individual Combat Equipment (primary; read via web.archive.org copy)', 'url' => 'https://web.archive.org/web/2019/https://www.trngcmd.marines.mil/Portals/207/Docs/FMTBE/Student%20Materials/FMSO%20Manual/105.pdf'],
                    ['label' => 'Wikipedia: Modular Lightweight Load-carrying Equipment (secondary)', 'url' => 'https://en.wikipedia.org/wiki/Modular_Lightweight_Load-carrying_Equipment'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'grenade-40mm',
                'group' => 'belt-pouches',
                'function' => 'grenade',
                'name' => '40mm grenade pouch',
                'context' => [
                    'id' => 'Pouch 40mm MOLLE umum; bukan khusus Raider',
                    'en' => 'Generic MOLLE 40mm pouch; not Raider-specific',
                ],
                'description' => [
                    'id' => 'Pouch MOLLE untuk granat 40mm penembak M203; Marine Corps tetap memakai M203 sampai mulai menerbitkan M320 pada Juni 2017. Biasanya dipasang di bagian depan bawah vest, dekat perut.',
                    'en' => 'A MOLLE pouch for 40mm rounds used with the M203; the Marine Corps kept the M203 until it began issuing the M320 in June 2017. Typically mounted low on the front of the vest, near the stomach.',
                ],
                'sources' => [
                    ['label' => 'Wikipedia: M203 grenade launcher (secondary)', 'url' => 'https://en.wikipedia.org/wiki/M203_grenade_launcher'],
                    ['label' => 'Wikipedia: Modular Lightweight Load-carrying Equipment (secondary)', 'url' => 'https://en.wikipedia.org/wiki/Modular_Lightweight_Load-carrying_Equipment'],
                    ['label' => 'USMC Field Medical Training Battalion, FMSO 105 Individual Combat Equipment (primary; read via web.archive.org copy)', 'url' => 'https://web.archive.org/web/2019/https://www.trngcmd.marines.mil/Portals/207/Docs/FMTBE/Student%20Materials/FMSO%20Manual/105.pdf'],
                ],
                'photos' => [],
            ],
            [
                'key' => 'medical-ifak',
                'group' => 'belt-pouches',
                'function' => 'medical',
                'name' => 'IFAK (Individual First Aid Kit) pouch',
                'context' => [
                    'id' => 'USMC umum (MOLLE); bukan klaim Raider',
                    'en' => 'Generic USMC (MOLLE); not a Raider claim',
                ],
                'description' => [
                    'id' => 'Pouch IFAK berisi komponen minor injury dan trauma kit (Combat Gauze, chest seal, pressure bandage) untuk self-aid/buddy-aid; tourniquet termasuk isi IFAK menurut daftar perlengkapan USMC. Dipasang di MOLLE vest atau belt agar terjangkau kedua tangan, sering di pinggang belakang atau dada bawah.',
                    'en' => 'The IFAK pouch carries minor-injury and trauma kit components (Combat Gauze, chest seal, pressure bandage) for self-aid/buddy-aid; a tourniquet is listed as part of the USMC IFAK. Mounted on the MOLLE vest or belt where either hand can reach it, often at the lower back or lower chest.',
                ],
                'sources' => [
                    ['label' => 'USMC Field Medical Training Battalion, FMSO 105 Individual Combat Equipment (primary; read via web.archive.org copy)', 'url' => 'https://web.archive.org/web/2019/https://www.trngcmd.marines.mil/Portals/207/Docs/FMTBE/Student%20Materials/FMSO%20Manual/105.pdf'],
                    ['label' => 'Wikipedia: List of United States Marine Corps individual equipment (secondary)', 'url' => 'https://en.wikipedia.org/wiki/List_of_United_States_Marine_Corps_individual_equipment'],
                ],
                'photos' => [],
            ],
        ];
    }
}
