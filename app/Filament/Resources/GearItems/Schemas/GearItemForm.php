<?php

declare(strict_types=1);

namespace App\Filament\Resources\GearItems\Schemas;

use App\Enums\GearEvidence;
use App\Enums\GearGroup;
use App\Filament\Shared\Schemas\LocaleTabs;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class GearItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->label('Key')
                    ->required(fn (string $operation): bool => $operation === 'edit')
                    ->unique(ignoreRecord: true)
                    ->maxLength(80)
                    ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? Str::slug($state) : null)
                    ->helperText('Kosongkan untuk dibuat otomatis dari nama, mis. avs.'),
                Select::make('group')
                    ->label('Bagian')
                    ->options(GearGroup::class)
                    ->required()
                    ->native(false),
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->helperText('Teks biasa, bukan terjemahan — nama/designasi gear adalah istilah teknis.'),
                TextInput::make('maker')
                    ->label('Pembuat / maker')
                    ->maxLength(160)
                    ->helperText('Teks biasa, mis. Crye Precision.'),
                Select::make('evidence_level')
                    ->label('Tingkat bukti')
                    ->options(GearEvidence::class)
                    ->required()
                    ->default(GearEvidence::Unconfirmed->value)
                    ->native(false)
                    ->helperText('Terdokumentasi hanya jika dokumen resmi menyebutnya. Pengadaan atau daftar kursus bukan bukti issue.'),
                TextInput::make('sort')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),

                LocaleTabs::make(fn (string $locale): array => [
                    TextInput::make("period.{$locale}")
                        ->label("Periode ({$locale})")
                        ->maxLength(200),
                    Textarea::make("description.{$locale}")
                        ->label("Deskripsi ({$locale})")
                        ->rows(3)
                        ->required($locale === 'id'),
                    Textarea::make("evidence.{$locale}")
                        ->label("Bukti pemakaian ({$locale})")
                        ->rows(3),
                    Textarea::make("unverified.{$locale}")
                        ->label("Yang belum terverifikasi ({$locale})")
                        ->rows(3),
                ], label: 'Konten'),

                Repeater::make('sources')
                    ->label('Sumber tertulis')
                    ->helperText('Wajib minimal satu. Gear tanpa sumber tidak tampil di halaman publik.')
                    ->schema([
                        TextInput::make('label')->label('Judul sumber')->required(),
                        TextInput::make('url')->label('URL')->url()->required(),
                        Select::make('kind')
                            ->label('Jenis sumber')
                            ->options([
                                'official' => 'Resmi (USMC/MARSOC/USSOCOM/DVIDS)',
                                'maker' => 'Dokumentasi pembuat',
                                'secondary' => 'Referensi sekunder',
                                'community' => 'Riset komunitas',
                            ])
                            ->default('secondary')
                            ->required()
                            ->native(false),
                    ])
                    ->minItems(1)
                    ->required()
                    ->reorderable()
                    ->addActionLabel('Tambah sumber')
                    // Filament keys repeater state by UUID; store a plain list.
                    ->dehydrateStateUsing(fn (?array $state): array => array_values($state ?? [])),

                SpatieMediaLibraryFileUpload::make('photos')
                    ->label('Foto')
                    ->helperText('Foto pertama tampil di kartu, seret untuk mengurutkan. Hanya foto domain publik/CC. Setelah menyimpan, isi kredit tiap foto di tab "Foto & kredit"; foto tanpa kredit tidak masuk Reference Library.')
                    ->collection('photos')
                    ->multiple()
                    ->reorderable()
                    ->appendFiles()
                    ->image()
                    ->imageEditor(),

                Toggle::make('is_published')
                    ->label('Dipublikasikan')
                    ->default(true),
            ]);
    }
}
