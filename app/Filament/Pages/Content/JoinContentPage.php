<?php

declare(strict_types=1);

namespace App\Filament\Pages\Content;

use App\Filament\Pages\Content\Schemas\Blocks;
use BackedEnum;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

final class JoinContentPage extends AbstractContentPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static ?string $navigationLabel = 'Halaman Join';

    protected static ?string $title = 'Halaman Join';

    protected static ?string $slug = 'content/join';

    protected static ?int $navigationSort = 80;

    public static function pageKey(): string
    {
        return 'join';
    }

    protected function sections(): array
    {
        return [
            Blocks::section('Hero', 'hero', [
                'eyebrow' => 'Eyebrow',
                'heading' => 'Judul',
                'subheading' => ['Sub-judul', 'area'],
            ]),
            Blocks::section('Tentang Keanggotaan', 'about', [
                'heading' => 'Judul',
                'body' => ['Isi', 'area'],
            ]),
            $this->readinessSection(),
            $this->readinessTiersSection(),
            Blocks::section('Syarat Keanggotaan', 'eligibility', [
                'heading' => 'Judul',
            ], [
                Blocks::items('eligibility', 'Syarat', [
                    Blocks::localized('body', 'Isi', area: true),
                ], 'body'),
            ]),
            Blocks::section('Impression Expectations', 'expectations', [
                'heading' => 'Judul',
                'body' => ['Isi', 'area'],
            ]),
            Blocks::section('Peraturan Komunitas', 'rules', [
                'heading' => 'Judul',
            ], [
                Blocks::items('rules', 'Peraturan', [
                    Blocks::localized('body', 'Isi', area: true),
                ], 'body'),
            ]),
            Blocks::section('Proses Keanggotaan', 'steps', [
                'heading' => 'Judul',
            ], [
                Blocks::items('steps', 'Langkah', [
                    Blocks::plain('value', 'Nomor'),
                    Blocks::localized('title', 'Judul langkah'),
                    Blocks::localized('body', 'Isi', area: true),
                ], 'title'),
            ]),
        ];
    }

    /** Components of the gear-readiness rule: weights, core flag, per-state explanations. */
    private function readinessSection(): Section
    {
        return Blocks::section('Kesiapan Gear — komponen', 'readiness', [
            'heading' => 'Judul',
            'subheading' => ['Petunjuk interaksi', 'area'],
            'body' => ['Pengantar', 'area'],
        ], [
            TextInput::make('readiness.settings.plain_factor')
                ->label('Nilai Polosan (0–1)')
                ->helperText('Bagian dari bobot yang didapat komponen berstatus Polosan. 0,7 = 70%.')
                ->numeric()->minValue(0)->maxValue(1)->step(0.05)->required()
                ->dehydrateStateUsing(fn (mixed $state): float => (float) $state),
            TextInput::make('readiness.settings.provisional_months')
                ->label('Durasi masa uji coba Provisional (bulan)')
                ->numeric()->integer()->minValue(1)->required()
                ->dehydrateStateUsing(fn (mixed $state): int => (int) $state),
            Blocks::items('readiness', 'Komponen', [
                Blocks::plain('name', 'Nama komponen (istilah Inggris)'),
                Toggle::make('core')->label('Komponen inti (menjadi syarat Accepted)'),
                TextInput::make('weight')
                    ->label('Bobot')
                    ->numeric()->minValue(0)->required()
                    ->dehydrateStateUsing(fn (mixed $state): int|float => $state + 0),
                Blocks::localized('empty', 'Penjelasan Kosong', area: true),
                Blocks::localized('plain', 'Penjelasan Polosan', area: true),
                Blocks::localized('match', 'Penjelasan Sesuai referensi', area: true),
                Blocks::plain('link', 'Tautan referensi (mis. /impression)', required: false),
            ], 'name')->rules([
                fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                    $total = collect($value)->sum(fn (array $row): float => (float) ($row['weight'] ?? 0));

                    if (abs($total - 100) > 0.0001) {
                        $fail("Total bobot harus 100 (sekarang {$total}).");
                    }

                    $keys = collect($value)->map(fn (array $row): string => (string) ($row['key'] ?? ''));

                    if ($keys->contains(fn (string $key): bool => preg_match('/^[a-z0-9_]+$/', $key) !== 1)) {
                        $fail('Kunci komponen hanya boleh huruf kecil, angka, dan garis bawah.');
                    }

                    if ($keys->count() !== $keys->unique()->count()) {
                        $fail('Kunci komponen harus unik.');
                    }
                },
            ]),
        ], 'Aturan toleransi gear. Total bobot semua komponen harus 100.');
    }

    /** Tiers of the rule, listed from the lowest up. */
    private function readinessTiersSection(): Section
    {
        return Blocks::section('Kesiapan Gear — tingkat', 'readiness_tiers', [
            'heading' => 'Judul',
        ], [
            Blocks::items('readiness_tiers', 'Tingkat (urut dari terendah)', [
                TextInput::make('min')
                    ->label('Skor minimum')
                    ->numeric()->minValue(0)->maxValue(100)->required()
                    ->dehydrateStateUsing(fn (mixed $state): int|float => $state + 0),
                Select::make('rights')
                    ->label('Hak')
                    ->options(['none' => 'Belum ada', 'trial' => 'Masa uji coba', 'member' => 'Member'])
                    ->required(),
                Toggle::make('requires_core')->label('Semua komponen inti minimal Polosan'),
                Blocks::plain('requires_match', 'Komponen yang wajib Sesuai referensi (kunci, opsional)', required: false),
                Blocks::localized('title', 'Nama tingkat'),
                Blocks::localized('body', 'Deskripsi ({months} diganti durasi Provisional)', area: true),
            ], 'title')->rules([
                fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                    $mins = collect($value)->map(fn (array $row): float => (float) ($row['min'] ?? 0))->values();

                    $ascending = $mins->isNotEmpty() && $mins->first() === 0.0
                        && $mins->every(fn (float $min, int $i): bool => $i === 0 || $min > $mins[$i - 1]);

                    if (! $ascending) {
                        $fail('Urutkan tingkat dari terendah: skor minimum harus dimulai dari 0 dan naik tanpa angka sama.');
                    }

                    $tierKeys = collect($value)->map(fn (array $row): string => (string) ($row['key'] ?? ''));

                    if ($tierKeys->count() !== $tierKeys->unique()->count()) {
                        $fail('Kunci tingkat harus unik.');
                    }

                    $componentKeys = collect($this->data['readiness']['items'] ?? [])->pluck('key');
                    $unknown = collect($value)->pluck('requires_match')->filter()->reject(fn ($key) => $componentKeys->contains($key));

                    if ($unknown->isNotEmpty()) {
                        $fail('Komponen wajib Sesuai tidak dikenal: '.$unknown->implode(', ').'.');
                    }
                },
            ]),
        ]);
    }
}
