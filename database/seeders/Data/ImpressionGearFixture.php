<?php

declare(strict_types=1);

namespace Database\Seeders\Data;

/**
 * Historical equipment reference for the Impression page. The content follows
 * docs/research/gear-evidence-matrix.md and uses only what the research agents
 * actually read.
 *
 * Rules: procurement never proves operational use; a course equipment list is
 * not proof of general issue; community lists are quoted as written and never
 * promoted to official status; no vest is identified from colour or
 * silhouette, so cards carry only unverified product reference photos;
 * BAE LVBAV, Crye LV-MBAV and Eagle MBAV stay separate; FSBE II is a kit.
 * Every item carries at least one written source; sources and photo credits
 * are listed in the Reference Library, not on the cards.
 */
final class ImpressionGearFixture
{
    private const MMAC = 'https://www.marsoc.marines.mil/Portals/31/Documents/MMAC%20Individual%20Equipment%20List.pdf';

    private const MMAC_LABEL = 'MARSOC Marine Raider Training Center, MMAC Individual Equipment List v5, 25 Jan 2022 (official; the live site blocks bots, read via a web.archive.org copy)';

    private const TIP_OF_THE_SPEAR = 'https://webarchive.library.unt.edu/web/20170118235938/https:/www.socom.mil/TipOfTheSpear/January%202005%20Tip%20of%20the%20Spear.pdf';

    private const TIP_OF_THE_SPEAR_LABEL = 'USSOCOM, Tip of the Spear, January 2005, "SOF-specific body armor: Are you covered?", pp. 24-25 (UNT web archive copy)';

    private const MSORT = 'https://web.archive.org/web/20201112035457/https://docs.google.com/document/d/1I8q7SLFYV4LgSWwCrslbVHqI9vKDSKGgP8I18dSWej8/pub';

    private const MSORT_LABEL = 'MSORT 8541, MARSOC Kit Guide (community research, not an official inventory; no author or date; Wayback copy of 12 Nov 2020, the original document was deleted)';

    private const WIKI_CIRAS = 'https://en.wikipedia.org/wiki/Combat_Integrated_Releasable_Armor_System';

    private const SSD_CRYE_WINS = 'https://soldiersystems.net/2010/10/21/crye-wins-lvbav-contract/';

    /** @return array<string, array{heading: array<string, string>, subheading: array<string, string>}> */
    public static function blocks(): array
    {
        return [
            'body-armor' => [
                'heading' => [
                    'id' => 'Historical Equipment: Body Armor & Plate Carrier',
                    'en' => 'Historical Equipment: Body Armor & Plate Carrier',
                ],
                'subheading' => [
                    'id' => 'Referensi sejarah peralatan Marine Raider / MARSOC, bukan daftar belanja. Tiap vest memuat pembuat, periode, dan tingkat bukti pemakaian: Terdokumentasi (ada dokumen resmi yang menyebutnya), Dilaporkan (hanya sumber sekunder atau komunitas), Belum terbukti (belum ada sumber). Pengadaan atau daftar kursus tidak otomatis berarti issue. Anggota M.R.T hanya memakai replika airsoft. Sumber dan kredit foto ada di Reference Library di bawah.',
                    'en' => 'A historical reference to Marine Raider / MARSOC equipment, not a shopping list. Each vest gives its maker, period and level of evidence for MARSOC use: Documented (a primary-official source names it), Reported (only secondary or community sources), Unconfirmed (no source). Procurement or a course list does not automatically mean issue. M.R.T members field airsoft replicas only. Sources and photo credits are in the Reference Library below.',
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
                'maker' => 'Crye Precision',
                'period' => [
                    'id' => 'SHOT Show 2012; versi yang disempurnakan dilaporkan dikeluarkan ke USSOCOM pada 2013',
                    'en' => 'Unveiled at SHOT Show 2012; a refined version reported issued to USSOCOM by 2013',
                ],
                'description' => [
                    'id' => 'Adaptive Vest System buatan Crye Precision: sistem modular dengan harness sebagai platform dasar, plate bag standar atau berpotongan MBAV, cummerbund Skeletal dua atau tiga band, padded yoke, flap depan lepasan, dan padded belt. USSOCOM dilaporkan memilih AVS bersama Eagle SOFBAV sebagai pengganti MBAV pada 2013. Bukan Assault Vest System milik USMC era CQBE, yang digantikan FSBE.',
                    'en' => 'The Adaptive Vest System by Crye Precision: a modular system built on a harness, with standard or MBAV-cut plate bags, two- or three-band Skeletal cummerbunds, a padded yoke, detachable front flaps and a padded belt. USSOCOM is reported to have chosen the AVS, with the Eagle SOFBAV, to replace the MBAV in 2013. Not the USMC Assault Vest System of the CQBE era, which FSBE replaced.',
                ],
                'evidence_level' => 'reported',
                'evidence' => [
                    'id' => 'KommandoPost menyebut Marine Raiders memakai AVS pada pertengahan hingga akhir 2010-an, tanpa menyebut sumbernya. MSORT (komunitas) mencantumkannya di kategori issued, 2013 hingga sekarang. Tidak ada dokumen resmi yang menyebut AVS untuk MARSOC.',
                    'en' => 'KommandoPost says Marine Raiders used the AVS in the mid to late 2010s, without naming a source. MSORT (community) lists it as issued, 2013 to present. No official document names the AVS for MARSOC.',
                ],
                'unverified' => [
                    'id' => 'Caption DVIDS 4480620 (3d MRB, Eglin, 22 Mei 2018) tidak menyebut vest apa pun, dan KommandoPost memakai foto yang sama sebagai contoh AVS di satu halaman dan LV-MBAV di halaman lain. Tahun 2013 hanya berasal dari tanda pada gesper belt.',
                    'en' => 'The DVIDS caption of 4480620 (3d MRB, Eglin, 22 May 2018) names no vest, and KommandoPost uses that same photo as an AVS example on one page and as an LV-MBAV example on another. The 2013 date rests only on a mark on the belt buckle.',
                ],
                'sources' => [
                    ['kind' => 'official', 'label' => 'DVIDS, Marine Raiders integrate with AFSOC, image 4480620 (3d Marine Raider Battalion, Eglin Range, 22 May 2018; the caption names no vest)', 'url' => 'https://www.dvidshub.net/image/4480620/marine-raiders-integrate-with-afsoc'],
                    ['kind' => 'maker', 'label' => 'Crye Precision, AVS system (official product pages)', 'url' => 'https://www.cryeprecision.com/products/vests/avs'],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, Crye Precision Adaptive Vest System now available for order, 9 Apr 2013', 'url' => 'https://soldiersystems.net/2013/04/09/crye-precision-adaptive-vest-system-now-available-for-order/'],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, Eagle Industries Aero SOFBAV, 9 Apr 2013', 'url' => 'https://soldiersystems.net/2013/04/09/eagle-industries-aero-sofbav/'],
                    ['kind' => 'secondary', 'label' => 'KommandoPost, Crye AVS Plate Carrier (2013), 27 Dec 2022', 'url' => 'https://kommandopost.com/2022/12/27/crye-avs-plate-carrier-2013/'],
                    ['kind' => 'community', 'label' => self::MSORT_LABEL, 'url' => self::MSORT],
                ],
                'photos' => [self::reference('ref-avs-product.jpg')],
            ],
            [
                'key' => 'jpc',
                'group' => 'body-armor',
                'name' => 'JPC / JPC 2.0',
                'maker' => 'Crye Precision',
                'period' => [
                    'id' => 'JPC 2.0 diluncurkan 2015; tahun JPC 1.0 belum terverifikasi',
                    'en' => 'JPC 2.0 launched 2015; the JPC 1.0 year is unverified',
                ],
                'description' => [
                    'id' => 'Crye Jumpable Plate Carrier: vest ringan dan minimal dengan cummerbund Skeletal. JPC (BLC042) punya triple mag pouch dan admin pouch terintegrasi, sekitar 1,2 hingga 1,5 lb. JPC 2.0 (BLC066) menambah front flap lepasan di panel Velcro yang cocok dengan flap AVS, resleting samping untuk panel zip-on, pelepasan darurat dua langkah, dan drag handle 400 lb.',
                    'en' => 'The Crye Jumpable Plate Carrier: a lightweight, minimal vest with a Skeletal cummerbund. The JPC (BLC042) has an integrated triple mag pouch and admin pouch, about 1.2 to 1.5 lb. The JPC 2.0 (BLC066) adds a detachable front flap on a Velcro panel that fits AVS flaps, side zippers for zip-on panels, a two-step emergency doff and a 400 lb drag handle.',
                ],
                'evidence_level' => 'documented',
                'evidence' => [
                    'id' => 'Daftar peralatan MMAC Marine Raider Training Center (v5, 25 Jan 2022) meminta siswa membawa Crye JPC lengkap ke kursus. Itu bukan bukti bahwa JPC adalah issue standar semua Raider, dan daftarnya tidak menyebut generasinya. MSORT (komunitas) menaruh JPC di non-issued but common dan JPC 2.0 di non-issued but rare.',
                    'en' => 'The Marine Raider Training Center MMAC equipment list (v5, 25 Jan 2022) asks students to bring a complete Crye JPC to the course. That is not proof that the JPC is standard issue for all Raiders, and the list does not name the generation. MSORT (community) places the JPC under non-issued but common and the JPC 2.0 under non-issued but rare.',
                ],
                'unverified' => [
                    'id' => 'Apakah Raiders menerima JPC sebagai issue, pemakaian JPC 2.0 oleh Raiders, dan tahun JPC 1.0 (KommandoPost menandainya dengan tanda tanya). Belum ada foto Raider yang bersumber.',
                    'en' => 'Whether Raiders are issued the JPC, Raider use of the JPC 2.0, and the JPC 1.0 year (KommandoPost marks it with a question mark). No sourced Raider photo yet.',
                ],
                'sources' => [
                    ['kind' => 'official', 'label' => self::MMAC_LABEL, 'url' => self::MMAC],
                    ['kind' => 'maker', 'label' => 'Crye Precision, Jumpable Plate Carrier (official product page)', 'url' => 'https://www.cryeprecision.com/Jumpable-Plate-Carrier'],
                    ['kind' => 'maker', 'label' => 'Crye Precision, JPC 2.0 (official product page)', 'url' => 'https://www.cryeprecision.com/JPC-2-0'],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, Crye Precision three new products (JPC 2.0), 7 May 2015', 'url' => 'https://soldiersystems.net/2015/05/07/crye-precision-three-new-products/'],
                    ['kind' => 'secondary', 'label' => 'KommandoPost, Crye Jumpable Plate Carrier (JPC) 1.0, 15 Jul 2022 (the page marks its own dates with a question mark)', 'url' => 'https://kommandopost.com/2022/07/15/crye-jumpable-plate-carrier-jpc-1-0-late-2000s-2010s/'],
                    ['kind' => 'secondary', 'label' => 'Loadout Room, Crye Precision Jumpable Plate Carrier versus the JPC 2.0, 4 Mar 2019', 'url' => 'https://loadoutroom.com/crye-precision-jumpable-plate-carrier-versus-the-crye-jumpable-plate-carrier-2-0/'],
                    ['kind' => 'community', 'label' => self::MSORT_LABEL, 'url' => self::MSORT],
                ],
                'photos' => [self::reference('ref-jpc-product.jpg')],
            ],
            [
                'key' => 'fsbe',
                'group' => 'body-armor',
                'name' => 'FSBE / FSBE II',
                'maker' => 'Program USMC; FSBE II memakai Eagle Industries CIRAS',
                'period' => [
                    'id' => 'FSBE sekitar 2001; FSBE II sekitar 2004 hingga 2012 (menurut Webbing Babel)',
                    'en' => 'FSBE about 2001; FSBE II about 2004 to 2012 (according to Webbing Babel)',
                ],
                'description' => [
                    'id' => 'Full Spectrum Battle Equipment adalah kit load-bearing Marine Corps, bukan satu model vest. Ia menggantikan Assault Vest System era CQBE, dengan pelepasan satu titik serta perlengkapan apung dan pernapasan terintegrasi. FSBE II mengadopsi Eagle CIRAS dan bukan program general issue (sekitar 7.500 kit). Konfigurasi A untuk Force Recon, Recon Battalion, SOTG, dan Radio Battalion; B untuk FAST; C untuk MEU; D untuk EOD.',
                    'en' => 'Full Spectrum Battle Equipment is a Marine Corps load-bearing kit, not a single vest model. It replaced the CQBE-era Assault Vest System, with a single-point release and integrated flotation and breathing gear. FSBE II adopted the Eagle CIRAS and is not a general-issue program (about 7,500 kits). Configuration A goes to Force Recon, Recon Battalions, SOTG and Radio Battalions; B to FAST; C to MEUs; D to EOD.',
                ],
                'evidence_level' => 'documented',
                'evidence' => [
                    'id' => 'Jawaban Marine Corps kepada Kongres AS (2009): "FSBE is a specialized body armor variant used by ... MARSOC". Itu mendokumentasikan pemakaian oleh MARSOC pada 2009, bukan oleh Raiders era 2014 ke atas. MSORT (komunitas) mencatat FSBE II "seen only with enablers (primarily K9 handlers)".',
                    'en' => 'The Marine Corps answer to the U.S. Congress (2009): "FSBE is a specialized body armor variant used by ... MARSOC". That documents MARSOC use in 2009, not use by the Raiders of 2014 onward. MSORT (community) records FSBE II as "seen only with enablers (primarily K9 handlers)".',
                ],
                'unverified' => [
                    'id' => 'Tahun FSBE I dan II dari sumber resmi, komponen mana yang diterima MARSOC, dan pemakaian era Raider. Dokumen pengadaan 2007 yang dikutip Webbing Babel menyebut daftar MARSOC masih "TBD".',
                    'en' => 'The FSBE I and II years from an official source, which components MARSOC received, and use in the Raider era. A 2007 procurement document quoted by Webbing Babel lists the MARSOC allocation as still "TBD".',
                ],
                'sources' => [
                    ['kind' => 'official', 'label' => 'U.S. House of Representatives, Department of Defense Appropriations for 2010, hearing, Marine Corps answer p. 115 (govinfo CHRG-111hhrg56260)', 'url' => 'https://www.govinfo.gov/content/pkg/CHRG-111hhrg56260/pdf/CHRG-111hhrg56260.pdf'],
                    ['kind' => 'secondary', 'label' => 'CIE Hub, Full Spectrum Battle Equipment (archive of USMC PM ICE info papers, 2006 to 2008)', 'url' => 'https://ciehub.info/equipment/loadbearing/FSBE.html'],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, USMC FSBE II (CIRAS adopted as FSBE II)', 'url' => 'https://soldiersystems.net/?p=17835'],
                    ['kind' => 'secondary', 'label' => 'Webbing Babel, USMC FSBE II System, 25 Jan 2019 (reproduces a 2007 procurement excerpt)', 'url' => 'https://webbingbabel.blogspot.com/2019/01/usmc-fsbe-ii-system-full-spectrum.html'],
                    ['kind' => 'community', 'label' => self::MSORT_LABEL, 'url' => self::MSORT],
                ],
                'photos' => [self::reference('ref-fsbe-product.jpg')],
            ],
            [
                'key' => 'ciras-mar',
                'group' => 'body-armor',
                'name' => 'CIRAS MAR',
                'maker' => 'Eagle Industries',
                'period' => [
                    'id' => '2000-an (tahun pasti belum terverifikasi); MSORT: SFLCS MAR-CIRAS 200X hingga 2011',
                    'en' => '2000s (exact year unverified); MSORT: SFLCS MAR-CIRAS 200X to 2011',
                ],
                'description' => [
                    'id' => 'Combat Integrated Releasable Armor System versi Maritime (MAR) buatan Eagle Industries: rompi modular dengan pelepasan cepat. Versi Maritime punya panel tengah solid dan dua flap samping ber-Velcro; versi Land memakai cummerbund di bawah satu flap tengah. Pengguna yang tercatat: SEAL (MAR-CIRAS khaki), Army Rangers (CIRAS Ranger Green), dan USMC Force Recon.',
                    'en' => 'The Maritime (MAR) version of the Combat Integrated Releasable Armor System by Eagle Industries: a modular quick-release vest. The Maritime version has a solid centre panel and two Velcro side flaps; the Land version has its cummerbund under a single centre flap. Recorded users: SEALs (khaki MAR-CIRAS), Army Rangers (Ranger Green CIRAS) and USMC Force Recon.',
                ],
                'evidence_level' => 'reported',
                'evidence' => [
                    'id' => 'Hanya MSORT (komunitas) yang mencantumkan "SFLCS MAR-CIRAS (200X-2011)" di kategori issued. Wikipedia tidak menyebut MARSOC, dan tidak ada dokumen resmi yang menyebutnya.',
                    'en' => 'Only MSORT (community) lists "SFLCS MAR-CIRAS (200X-2011)" under issued. Wikipedia does not mention MARSOC, and no official document names it.',
                ],
                'unverified' => [
                    'id' => 'Pemakaian resmi oleh MARSOC, tahun pengenalan yang pasti, dan deskripsi resmi dari Eagle (situs Eagle yang sekarang tidak memuatnya).',
                    'en' => 'Official MARSOC use, the exact introduction year, and an official description from Eagle (its current site no longer lists it).',
                ],
                'sources' => [
                    ['kind' => 'secondary', 'label' => 'Wikipedia, Combat Integrated Releasable Armor System', 'url' => self::WIKI_CIRAS],
                    ['kind' => 'community', 'label' => self::MSORT_LABEL, 'url' => self::MSORT],
                ],
                'photos' => [self::reference('ref-ciras-mar-product.jpg')],
            ],
            [
                'key' => 'mbav',
                'group' => 'body-armor',
                'name' => 'MBAV',
                'maker' => 'Eagle Industries',
                'period' => [
                    'id' => 'Sudah ada pada Januari 2005; MSORT: SFLCS MBAV 2009 hingga sekarang',
                    'en' => 'Existed by January 2005; MSORT: SFLCS MBAV 2009 to present',
                ],
                'description' => [
                    'id' => 'Modular Body Armor Vest buatan Eagle Industries: melengkapi vest BALCS atau RBAV dan memakai plat upgrade BALCS. Varian maritim awal harus dipakai dengan LVBAV di bawahnya; varian Ranger yang lebih baru punya soft armor seukuran plat yang dijahit di carrier. USSOCOM memilih AVS dan Eagle SOFBAV sebagai pengganti MBAV pada 2013.',
                    'en' => 'The Modular Body Armor Vest by Eagle Industries: it complements the BALCS vest or RBAV and uses the BALCS upgrade plate. The original maritime variant must be worn with the LVBAV underneath; the newer Ranger variant has a plate-sized soft insert sewn into the carrier. USSOCOM chose the AVS and the Eagle SOFBAV to replace the MBAV in 2013.',
                ],
                'evidence_level' => 'reported',
                'evidence' => [
                    'id' => 'MSORT (komunitas): "SFLCS MBAV (2009-present)", "currently being phased out but still in use by multiple MSOTs". Artikel USSOCOM 2005 tidak menyebut MARSOC.',
                    'en' => 'MSORT (community): "SFLCS MBAV (2009-present)", "currently being phased out but still in use by multiple MSOTs". The 2005 USSOCOM article does not mention MARSOC.',
                ],
                'unverified' => [
                    'id' => 'Pemakaian resmi oleh MARSOC dan jumlah yang dikeluarkan. Klaim "10.000 unit sementara untuk Marine Corps" tidak lolos verifikasi ulang dan tidak dipakai.',
                    'en' => 'Official MARSOC use and the numbers issued. The claim of "10,000 interim vests for the Marine Corps" did not survive a second check and is not used.',
                ],
                'sources' => [
                    ['kind' => 'official', 'label' => self::TIP_OF_THE_SPEAR_LABEL, 'url' => self::TIP_OF_THE_SPEAR],
                    ['kind' => 'secondary', 'label' => 'Wikipedia, Modular Body Armor Vest', 'url' => 'https://en.wikipedia.org/wiki/Modular_Body_Armor_Vest'],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, Eagle Industries Aero SOFBAV, 9 Apr 2013', 'url' => 'https://soldiersystems.net/2013/04/09/eagle-industries-aero-sofbav/'],
                    ['kind' => 'community', 'label' => self::MSORT_LABEL, 'url' => self::MSORT],
                ],
                'photos' => [self::reference('ref-mbav-eagle-product.jpg')],
            ],
            [
                'key' => 'lv-mbav',
                'group' => 'body-armor',
                'name' => 'LV-MBAV',
                'maker' => 'Crye Precision',
                'period' => [
                    'id' => 'Ada sejak Januari 2011 (dua varian low-viz Crye); khaki Raiders sejak 2012 (KommandoPost) atau 2013 (MSORT)',
                    'en' => 'Existed by January 2011 (two Crye low-viz variants); khaki Raiders from 2012 (KommandoPost) or 2013 (MSORT)',
                ],
                'description' => [
                    'id' => 'Vest low-visibility buatan Crye Precision berupa slick plate carrier dengan plate cover Tweave 520E Durastretch, Cordura 500D, tali bahu Hypalon, kompartemen soft armor internal, dan pilihan cummerbund tiga band, single-point, internal, atau radio. Crye membuat dua varian low-viz untuk armor potongan RBAV dan MBAV (SoldierSystems, 2011). Berbeda dari LVBAV SOCOM dan dari Eagle MBAV.',
                    'en' => 'A low-visibility slick plate carrier by Crye Precision with Tweave 520E Durastretch plate covers, 500D Cordura, Hypalon shoulder straps, an internal soft armor compartment, and three-band, single-point, internal or radio cummerbund options. Crye made two low-viz variants, for RBAV-cut and MBAV-cut armor (SoldierSystems, 2011). Not the SOCOM LVBAV and not the Eagle MBAV.',
                ],
                'evidence_level' => 'reported',
                'evidence' => [
                    'id' => 'KommandoPost, Loadout Room, dan MSORT (komunitas) melaporkan pemakaian oleh Marine Raiders, terutama berwarna khaki. Caption DVIDS pada foto Helmand April 2012 yang dirujuk KommandoPost hanya menyebut unitnya, bukan nama vest.',
                    'en' => 'KommandoPost, Loadout Room and MSORT (community) report use by Marine Raiders, mostly in khaki. The DVIDS captions of the April 2012 Helmand photos that KommandoPost cites name only the unit, not a vest.',
                ],
                'unverified' => [
                    'id' => 'Bahwa "LV-MBAV" adalah nama resmi varian berpotongan MBAV dari kontrak LVBAV 2010 (masuk akal, tetapi tidak ada sumber yang menyatakannya, dan katalog Crye tidak punya produk bernama itu), pembagian Gen 1 dan Gen 2 (KommandoPost menyebutnya belum terkonfirmasi), dan tahun awal pemakaian Raider (2012 atau 2013).',
                    'en' => 'That "LV-MBAV" is the official name of the MBAV-cut variant from the 2010 LVBAV contract (plausible, but no source states it, and the Crye catalogue has no product by that name), the Gen 1 and Gen 2 split (KommandoPost calls it unconfirmed), and the start year of Raider use (2012 or 2013).',
                ],
                'sources' => [
                    ['kind' => 'official', 'label' => 'DVIDS, SOTF-West returns from deployment, image 778659 (1st Marine Special Operations Battalion, Helmand, 8 Apr 2012; the caption names no vest; archive copy)', 'url' => 'https://web.archive.org/web/20130218134038/http://www.dvidshub.net/image/778659/sotf-west-returns-deployment'],
                    ['kind' => 'official', 'label' => 'DVIDS, SOTF-West returns from deployment, image 778665 (1st Marine Special Operations Battalion, Helmand, 3 Apr 2012; the caption names no vest; archive copy)', 'url' => 'https://web.archive.org/web/20130218122134/https://www.dvidshub.net/image/778665/sotf-west-returns-deployment'],
                    ['kind' => 'secondary', 'label' => 'KommandoPost, Crye LV MBAV Plate Carrier (2010s-present), 3 May 2020', 'url' => 'https://kommandopost.com/2020/05/03/crye-lv-mbav-plate-carrier-2010s-present/'],
                    ['kind' => 'secondary', 'label' => 'Loadout Room, Crye Precision LV-MBAV lightweight plate carrier, 11 Feb 2018', 'url' => 'https://loadoutroom.com/crye-precision-lv-mbav-lightweight-plate-carrier-army-ranger-approved/'],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, Crye wins LVBAV contract, 21 Oct 2010', 'url' => self::SSD_CRYE_WINS],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, Crye changes everything again (RBAV and MBAV low-viz variants), 19 Jan 2011', 'url' => 'https://soldiersystems.net/2011/01/19/crye-changes-everything-again/'],
                    ['kind' => 'community', 'label' => self::MSORT_LABEL, 'url' => self::MSORT],
                ],
                'photos' => [self::reference('ref-mbav-lv-product.jpg')],
            ],
            [
                'key' => 'cpc',
                'group' => 'body-armor',
                'name' => 'CPC',
                'maker' => 'Crye Precision',
                'period' => [
                    'id' => 'Review pertama bertanggal 2 Oktober 2013; tahun rilis belum terverifikasi',
                    'en' => 'First dated review 2 October 2013; the release year is unverified',
                ],
                'description' => [
                    'id' => 'Crye CAGE Plate Carrier (CPC001): releasable plate carrier untuk soft dan hard armor, dengan cummerbund terpasang untuk plat samping 6x6, plate bag dengan mag pouch dan admin pouch terintegrasi, panel zip-on belakang, serta struktur belt (CPC Extendable StKSS). Bisa dibuka kiri atau kanan.',
                    'en' => 'The Crye CAGE Plate Carrier (CPC001): a releasable plate carrier for soft and hard armor, with a built-in cummerbund for 6x6 side plates, plate bags with integrated mag and admin pouches, a zip-on rear panel and a structural belt (CPC Extendable StKSS). Left- or right-opening.',
                ],
                'evidence_level' => 'reported',
                'evidence' => [
                    'id' => 'Tier Three Tactical menulis bahwa plate carrier yang paling sering terlihat pada Marine Raiders adalah Crye CAGE, tanpa menyebut dasarnya. MSORT (komunitas): non-issued but common, 201X hingga sekarang. Tidak ada dokumen resmi.',
                    'en' => 'Tier Three Tactical writes that the plate carrier most often seen on Marine Raiders is the Crye CAGE, without naming a basis. MSORT (community): non-issued but common, 201X to present. No official document.',
                ],
                'unverified' => [
                    'id' => 'Tahun rilis, klaim frekuensi "paling sering terlihat", dan status issue. Belum ada foto Raider yang bersumber.',
                    'en' => 'The release year, the "most often seen" frequency claim, and any issue status. No sourced Raider photo yet.',
                ],
                'sources' => [
                    ['kind' => 'maker', 'label' => 'Crye Precision, CAGE Plate Carrier (CPC) set (official product page)', 'url' => 'https://www.cryeprecision.com/CAGE-PLATE-CARRIER-SET'],
                    ['kind' => 'secondary', 'label' => 'Spartan AT, Review: Crye Precision CAGE Plate Carrier, 2 Oct 2013', 'url' => 'https://spartanat.com/en/review-crye-precision-cage-plate-carrier'],
                    ['kind' => 'secondary', 'label' => 'Tier Three Tactical, Marine Raider Loadout: gear list and total costs', 'url' => 'https://www.tierthreetactical.com/marine-raider-loadout-gear-list-and-total-costs/'],
                    ['kind' => 'community', 'label' => self::MSORT_LABEL, 'url' => self::MSORT],
                ],
                'photos' => [self::reference('ref-cpc-product.jpg')],
            ],
            [
                'key' => 'lbav',
                'group' => 'body-armor',
                'name' => 'LBAV',
                'maker' => 'Disputed / diperdebatkan: Crye Precision or BAE Systems',
                'period' => [
                    'id' => 'Konsep LVBAV sudah ada Januari 2005; pengadaan carrier SOCOM 2010',
                    'en' => 'The LVBAV concept existed by January 2005; SOCOM carrier procurement in 2010',
                ],
                'description' => [
                    'id' => 'Low Visibility Body Armor Vest (LVBAV, ditulis juga LBAV): rompi balistik concealable item SPEAR BALCS USSOCOM, dipakai di bawah pakaian luar terhadap ancaman 9mm dan fragmen. Varian maritim awal MBAV harus dipakai dengan LVBAV di bawahnya. SOCOM mengumumkan pengadaan carrier yang kompatibel dengan armor RBAV dan MBAV pada Januari dan Maret 2010; carrier PACA dipakai lebih dulu. Berbeda dari Crye LV-MBAV.',
                    'en' => 'The Low Visibility Body Armor Vest (LVBAV, also written LBAV): a concealable SPEAR BALCS ballistic vest of USSOCOM, worn under outer garments against 9mm and fragmentation threats. The original maritime MBAV variant must be worn with the LVBAV underneath. SOCOM announced procurement of a carrier compatible with RBAV and MBAV armor in January and March 2010; the PACA carrier was used before it. Not the Crye LV-MBAV.',
                ],
                'evidence_level' => 'reported',
                'evidence' => [
                    'id' => 'Hanya satu blog (Project USMC, 2011, diterjemahkan oleh Webbing Babel pada 2015: satu sumber, bukan dua) dan daftar MSORT (komunitas) yang mengaitkan LVBAV dengan MARSOC. Tidak ada dokumen resmi yang menyebut MARSOC untuk LVBAV.',
                    'en' => 'Only one blog (Project USMC, 2011, translated by Webbing Babel in 2015: one source, not two) and the MSORT list (community) tie the LVBAV to MARSOC. No official document names MARSOC for the LVBAV.',
                ],
                'unverified' => [
                    'id' => 'Siapa pembuatnya. SoldierSystems (21 Okt 2010) melaporkan Crye Precision menang kontrak carrier LVBAV berdasarkan pertanyaan ke Contracting Office; blog Jerman menyebut BAE Systems tanpa nomor kontrak. Tidak ada dokumen penghargaan primer yang terbaca. NSN pada Webbing Babel juga belum terverifikasi.',
                    'en' => 'The maker. SoldierSystems (21 Oct 2010) reports Crye Precision won the LVBAV carrier contract, based on a query to the Contracting Office; the German blog names BAE Systems with no contract reference. No primary award document was read. The NSN on Webbing Babel is also unverified.',
                ],
                'sources' => [
                    ['kind' => 'official', 'label' => self::TIP_OF_THE_SPEAR_LABEL, 'url' => self::TIP_OF_THE_SPEAR],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, SPEAR BALCS Low Visibility Body Armor Vest (LBAV) pre-solicitation, 28 Jan 2010', 'url' => 'https://soldiersystems.net/2010/01/28/spear-balcs-low-visibility-body-armor-vest-lbav-pre-solicitation/'],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, SPEAR BALCS Low Visibility Body Armor Vest (LVBAV) solicitation, 23 Mar 2010', 'url' => 'https://soldiersystems.net/2010/03/23/spear-balcs-low-visibility-body-armor-vest-lbav/'],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, Crye wins LVBAV contract, 21 Oct 2010', 'url' => self::SSD_CRYE_WINS],
                    ['kind' => 'secondary', 'label' => 'SoldierSystems, Beez Combat Systems LBAV, 27 May 2010', 'url' => 'https://soldiersystems.net/2010/05/27/beez-combat-systems-lbav/'],
                    ['kind' => 'secondary', 'label' => 'Project USMC, BAE Systems Low Vis Body Armor Vest, 29 Nov 2011 (German; the only source naming BAE and MARSOC)', 'url' => 'https://projectusmc.wordpress.com/2011/11/29/bae-systems-low-vis-body-armor-vest/'],
                    ['kind' => 'secondary', 'label' => 'Webbing Babel, BAE Systems Low Visibility Body Armor Vest, 17 Apr 2015 (English translation of the Project USMC post)', 'url' => 'https://webbingbabel.blogspot.com/2015/04/bae-systems-low-visibility-body-armor.html'],
                    ['kind' => 'community', 'label' => self::MSORT_LABEL, 'url' => self::MSORT],
                ],
                'photos' => [self::reference('ref-lbav-product.jpg')],
            ],
        ];
    }

    /**
     * A product reference photo shown first on a card. Its provenance is not
     * recorded, so the credit says so and the page lists it as unverified until
     * an admin replaces it with a properly credited photo.
     *
     * @return array{file: string, credit: array<string, string>}
     */
    private static function reference(string $file): array
    {
        return [
            'file' => $file,
            'credit' => [
                'creator' => 'Foto produk referensi',
                'unit' => 'Disediakan pengelola M.R.T',
                'date' => '',
                'source_url' => '',
                'license' => 'Sumber dan lisensi belum diverifikasi',
            ],
        ];
    }
}
