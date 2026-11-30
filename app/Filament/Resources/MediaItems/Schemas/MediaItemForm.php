<?php

declare(strict_types=1);

namespace App\Filament\Resources\MediaItems\Schemas;

use App\Enums\BodyZone;
use App\Enums\LoadoutGroup;
use App\Enums\MediaCategory;
use App\Enums\MediaType;
use App\Filament\Resources\Activities\Schemas\ActivityForm;
use App\Filament\Shared\Schemas\LocaleTabs;
use App\Models\MediaItem;
use App\Models\Personnel;
use App\Models\WeaponVariant;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class MediaItemForm
{
    /** The group radio may hold the raw string or the enum depending on the lifecycle phase. */
    private static function isGroup(Get $get, LoadoutGroup $group): bool
    {
        $state = $get('loadout_group');

        return ($state instanceof LoadoutGroup ? $state : LoadoutGroup::tryFrom((string) $state)) === $group;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Record')
                    ->schema([
                        TextInput::make('key')
                            ->label('Key')
                            ->required(fn (string $operation): bool => $operation === 'edit')
                            ->unique(ignoreRecord: true)
                            ->maxLength(80)
                            ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? Str::slug($state) : null)
                            ->helperText('Kosongkan untuk dibuat otomatis dari judul (ID), mis. foto-latihan-dasar. Jadi bagian URL /media/{key}.'),
                        Select::make('category')
                            ->label('Kategori')
                            ->options(MediaCategory::class)
                            ->required()
                            ->native(false),
                        Select::make('type')
                            ->label('Jenis')
                            ->options(MediaType::class)
                            ->required()
                            ->default(MediaType::Photo->value)
                            ->native(false)
                            ->helperText('photo = referensi asli · demo = stock preview · placeholder = belum ada foto'),
                        TextInput::make('year_label')
                            ->label('Tahun (label)')
                            ->helperText('String bebas — boleh "Reference" untuk equipment plate tanpa tanggal.'),
                        Select::make('related_activity_slug')
                            ->label('Kegiatan Terkait')
                            ->options(fn (): array => ActivityForm::slugOptions())
                            ->searchable()
                            ->helperText('Opsional — pilih kegiatan jika foto ini mendokumentasikannya.'),
                    ])
                    ->columns(2),

                Section::make('Loadout Personel')
                    ->description('Opsional — tautkan item ini ke anggota agar tampil di halaman detail personel sebagai gear, accessories, atau unit kit.')
                    ->schema([
                        Select::make('related_member_callsigns')
                            ->label('Anggota')
                            ->multiple()
                            ->options(fn (): array => Personnel::query()->orderBy('sort')->pluck('callsign', 'callsign')->all())
                            ->searchable()
                            ->live()
                            ->helperText('Boleh lebih dari satu anggota (mis. foto tim). Kosongkan jika bukan bagian dari loadout.')
                            ->columnSpanFull(),
                        Radio::make('loadout_group')
                            ->label('Kelompok loadout')
                            ->options(LoadoutGroup::class)
                            ->live()
                            ->visible(fn (Get $get): bool => filled($get('related_member_callsigns')))
                            ->required(fn (Get $get): bool => filled($get('related_member_callsigns')))
                            ->columnSpanFull(),
                        Select::make('weapon_id')
                            ->label('Varian senjata')
                            ->options(fn (): array => WeaponVariant::query()->orderBy('sort')->pluck('name', 'key')->all())
                            ->searchable()
                            ->live()
                            ->visible(fn (Get $get): bool => self::isGroup($get, LoadoutGroup::Gear))
                            ->helperText('Isi jika gear ini sebuah senjata — otomatis masuk zona Senjata.'),
                        Select::make('body_zone')
                            ->label('Zona tubuh')
                            ->options(BodyZone::class)
                            ->native(false)
                            ->visible(fn (Get $get): bool => self::isGroup($get, LoadoutGroup::Gear) && blank($get('weapon_id')))
                            ->required(fn (Get $get): bool => self::isGroup($get, LoadoutGroup::Gear) && blank($get('weapon_id')))
                            ->helperText('Urutan tampil: senjata paling atas, lalu kepala sampai kaki.'),
                        Select::make('parent_key')
                            ->label('Gear induk')
                            ->options(fn (Get $get, ?MediaItem $record): array => MediaItem::loadoutParentOptions(
                                array_values((array) $get('related_member_callsigns')),
                                $record?->key,
                            ))
                            ->searchable()
                            ->visible(fn (Get $get): bool => self::isGroup($get, LoadoutGroup::Accessories))
                            ->required(fn (Get $get): bool => self::isGroup($get, LoadoutGroup::Accessories))
                            ->helperText('Hanya gear milik anggota yang sama. Accessories mewarisi zona tubuh gear induknya.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                SpatieMediaLibraryFileUpload::make('photos')
                    ->label('Foto')
                    ->collection('photos')
                    ->multiple()
                    ->reorderable()
                    ->appendFiles()
                    ->image()
                    ->imageEditor(),

                LocaleTabs::make(fn (string $locale): array => [
                    TextInput::make("title.{$locale}")
                        ->label("Judul ({$locale})")
                        ->required($locale === 'id'),
                    Textarea::make("caption.{$locale}")
                        ->label("Caption ({$locale})")
                        ->rows(2),
                ], label: 'Konten'),

                Toggle::make('is_published')
                    ->label('Dipublikasikan')
                    ->default(true),
            ]);
    }
}
