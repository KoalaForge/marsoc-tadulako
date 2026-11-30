<?php

declare(strict_types=1);

namespace App\Filament\Resources\GearItems\Schemas;

use App\Enums\GearFunction;
use App\Enums\GearGroup;
use App\Filament\Shared\Schemas\LocaleTabs;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class GearItemForm
{
    /** The group select state is an enum instance on a live form, a string on a fresh one. */
    private static function isBeltPouches(mixed $group): bool
    {
        return $group === GearGroup::BeltPouches || $group === GearGroup::BeltPouches->value;
    }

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
                    ->live()
                    ->native(false),
                Select::make('function')
                    ->label('Fungsi (belt & pouch)')
                    ->options(GearFunction::class)
                    ->native(false)
                    ->visible(fn (Get $get): bool => self::isBeltPouches($get('group')))
                    ->required(fn (Get $get): bool => self::isBeltPouches($get('group')))
                    ->dehydratedWhenHidden(false)
                    ->helperText('Dipakai untuk mengelompokkan item di bagian Belt & Pouch.'),
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->helperText('Teks biasa, bukan terjemahan — nama/designasi gear adalah istilah teknis.'),
                TextInput::make('sort')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),

                LocaleTabs::make(fn (string $locale): array => [
                    TextInput::make("context.{$locale}")
                        ->label("Era / konteks ({$locale})")
                        ->maxLength(120),
                    Textarea::make("description.{$locale}")
                        ->label("Deskripsi ({$locale})")
                        ->rows(3)
                        ->required($locale === 'id'),
                ], label: 'Konten'),

                Repeater::make('sources')
                    ->label('Sumber tertulis')
                    ->helperText('Wajib minimal satu. Gear tanpa sumber tidak tampil di halaman publik.')
                    ->schema([
                        TextInput::make('label')->label('Judul sumber')->required(),
                        TextInput::make('url')->label('URL')->url()->required(),
                    ])
                    ->minItems(1)
                    ->required()
                    ->reorderable()
                    ->addActionLabel('Tambah sumber')
                    // Filament keys repeater state by UUID; store a plain list.
                    ->dehydrateStateUsing(fn (?array $state): array => array_values($state ?? [])),

                SpatieMediaLibraryFileUpload::make('photos')
                    ->label('Foto')
                    ->helperText('Hanya foto domain publik/CC. Isi kredit tiap foto di tab Foto setelah menyimpan.')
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
