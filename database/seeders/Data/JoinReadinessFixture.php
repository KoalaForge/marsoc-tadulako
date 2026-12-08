<?php

declare(strict_types=1);

namespace Database\Seeders\Data;

/**
 * The gear tolerance the unit agreed for new members: weighted components,
 * three states per component, four tiers. Numbers live in the page blocks so
 * the unit lead can change them in the admin panel without a deploy.
 */
final class JoinReadinessFixture
{
    /** @return array{id: string, en: string} */
    private static function t(string $id, string $en): array
    {
        return ['id' => $id, 'en' => $en];
    }

    /** @return array<string, array<string, mixed>> keyed by block_key */
    public static function blocks(): array
    {
        return [
            'join.readiness' => [
                'page_key' => 'join',
                'layout' => 'gear_readiness',
                'sort' => 31,
                'heading' => self::t('Seberapa siap gear-mu?', 'How ready is your gear?'),
                'subheading' => self::t('Sentuh sebuah zona untuk mengganti statusnya: Kosong, Polosan (gear yang dipakai MARSOC, belum lengkap), lalu Sesuai referensi.', 'Touch a zone to change its state: Empty, Plain (the right MARSOC gear, not yet fully built), then Matches reference.'),
                'body' => self::t(
                    'Kamu tidak perlu kit lengkap untuk mulai. Empat zona inti sudah cukup untuk diterima; sisanya bisa dilengkapi pelan-pelan. Polosan berarti gear yang dipakai MARSOC sudah tepat, hanya belum dilengkapi. Hitungan ini hanya di layarmu dan tidak disimpan.',
                    'You do not need a full kit to start. The four core zones are enough to be accepted; the rest can follow gradually. Plain means you already have the right gear MARSOC uses, just not fully built out. This calculation stays on your screen and is not stored.',
                ),
                'settings' => ['plain_factor' => 0.7, 'provisional_months' => 6],
                'items' => self::components(),
            ],
            'join.readiness_tiers' => [
                'page_key' => 'join',
                'layout' => 'gear_readiness',
                'sort' => 32,
                'heading' => self::t('Tingkat keanggotaan', 'Membership tiers'),
                'items' => self::tiers(),
            ],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function components(): array
    {
        $rows = [
            ['weapon', true, 25, 'Weapon Platform',
                self::t('Belum punya replika, atau yang ada bukan platform yang dipakai MARSOC.', 'No replica yet, or what you have is not a platform MARSOC uses.'),
                self::t('Platform yang dipakai MARSOC sudah ada (misalnya M4 Daniel Defense), tapi belum dilengkapi, misalnya belum ada optik holo.', 'You own a platform MARSOC uses (for example an M4 Daniel Defense), but it is not built out yet, for example no holo optic.'),
                self::t('Platform dan konfigurasinya mengikuti referensi impression yang dipilih.', 'Platform and configuration follow the chosen impression reference.')],
            ['uniform', true, 20, 'Uniform / Combat Clothing',
                self::t('Belum punya uniform, atau yang ada bukan model yang dipakai MARSOC.', 'No uniform yet, or it is not a model MARSOC uses.'),
                self::t('Uniform model yang dipakai MARSOC sudah ada, tapi detail dan kelengkapannya belum penuh.', 'You own the uniform model MARSOC uses, but details and completeness are not there yet.'),
                self::t('Pola, potongan, dan detailnya mengikuti referensi.', 'Pattern, cut and details follow the reference.')],
            ['plate', true, 20, 'Plate Carrier / Chest Rig',
                self::t('Belum punya plate carrier atau chest rig, atau yang ada bukan model yang dipakai MARSOC.', 'No plate carrier or chest rig yet, or it is not a model MARSOC uses.'),
                self::t('Carrier model yang dipakai MARSOC sudah ada, tapi pouch dan susunannya belum lengkap.', 'You own the carrier model MARSOC uses, but pouches and layout are not complete yet.'),
                self::t('Model dan susunannya mengikuti referensi.', 'Model and layout follow the reference.')],
            ['headgear', true, 15, 'Helmet / Headgear',
                self::t('Belum punya helm atau topi.', 'No helmet or cap yet.'),
                self::t('Helm model yang dipakai MARSOC tanpa aksesori, atau topi untuk sementara.', 'The helmet model MARSOC uses without accessories, or a cap for now.'),
                self::t('Helm dan konfigurasinya mengikuti referensi.', 'Helmet and configuration follow the reference.')],
            ['pouches', false, 10, 'Pouches & Loadout Configuration',
                self::t('Belum ada pouch.', 'No pouches yet.'),
                self::t('Pouch yang dipakai MARSOC untuk kebutuhan dasar, belum lengkap.', 'Pouches MARSOC uses for essential needs, not complete yet.'),
                self::t('Pouch dan susunan loadout mengikuti referensi.', 'Pouches and loadout layout follow the reference.')],
            ['accessories', false, 5, 'Accessories & Communication',
                self::t('Belum ada aksesori atau komunikasi.', 'No accessories or communications yet.'),
                self::t('Aksesori dasar yang dipakai MARSOC dan berfungsi, belum lengkap.', 'Basic working accessories MARSOC uses, not complete yet.'),
                self::t('Aksesori dan komunikasi mengikuti referensi.', 'Accessories and communications follow the reference.')],
            ['footwear', false, 3, 'Footwear & Gloves',
                self::t('Belum ada sepatu atau sarung tangan khusus.', 'No dedicated boots or gloves yet.'),
                self::t('Sepatu dan sarung tangan layak pakai yang modelnya dipakai MARSOC, belum persis referensi.', 'Serviceable boots and gloves of a model MARSOC uses, not exactly the reference yet.'),
                self::t('Sepatu dan sarung tangan mengikuti referensi.', 'Boots and gloves follow the reference.')],
            ['belt', false, 2, 'First Line / Belt Setup',
                self::t('Belum ada belt atau first line.', 'No belt or first line yet.'),
                self::t('Belt model yang dipakai MARSOC untuk perlengkapan dasar, belum lengkap.', 'A belt model MARSOC uses for basic equipment, not complete yet.'),
                self::t('Susunan belt dan first line mengikuti referensi.', 'Belt and first line layout follow the reference.')],
        ];

        $items = [];

        foreach ($rows as $i => [$key, $core, $weight, $name, $empty, $plain, $match]) {
            $items[] = [
                'key' => $key,
                'core' => $core,
                'weight' => $weight,
                'name' => $name,
                'empty' => $empty,
                'plain' => $plain,
                'match' => $match,
                'link' => '/impression',
                'sort' => ($i + 1) * 10,
            ];
        }

        return $items;
    }

    /** Listed lowest tier first: the editor requires ascending thresholds from 0. @return list<array<string, mixed>> */
    private static function tiers(): array
    {
        return [
            [
                'key' => 'not_eligible', 'min' => 0, 'rights' => 'none', 'requires_core' => false, 'requires_match' => '', 'sort' => 10,
                'title' => self::t('Belum memenuhi syarat', 'Not Yet Eligible'),
                'body' => self::t('Lengkapi gear inti dulu. Lihat referensi gear untuk menentukan langkah pertamamu.', 'Complete your core gear first. See the gear references to plan your first steps.'),
            ],
            [
                'key' => 'provisional', 'min' => 50, 'rights' => 'trial', 'requires_core' => false, 'requires_match' => '', 'sort' => 20,
                'title' => self::t('Provisional', 'Provisional'),
                'body' => self::t('Diterima untuk masa uji coba {months} bulan, dinilai dari progres dan konsistensi. Belum member: belum ada ID, callsign, atau tampil di web.', 'Accepted for a {months}-month trial, judged on progress and consistency. Not a member yet: no ID, callsign or web listing.'),
            ],
            [
                'key' => 'accepted', 'min' => 70, 'rights' => 'member', 'requires_core' => true, 'requires_match' => '', 'sort' => 30,
                'title' => self::t('Accepted', 'Accepted'),
                'body' => self::t('Diterima sebagai member: dapat ID dan callsign, dan tampil di web.', 'Accepted as a member: you get an ID and callsign, and appear on the web.'),
            ],
            [
                'key' => 'fully_qualified', 'min' => 85, 'rights' => 'member', 'requires_core' => true, 'requires_match' => 'weapon', 'sort' => 40,
                'title' => self::t('Fully Qualified', 'Fully Qualified'),
                'body' => self::t('Lencana status untuk impression yang sangat lengkap. Hak keanggotaannya sama dengan Accepted.', 'A status badge for a very complete impression. Membership rights are the same as Accepted.'),
            ],
        ];
    }
}
