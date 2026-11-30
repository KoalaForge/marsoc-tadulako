<?php

declare(strict_types=1);

namespace App\Filament\Resources\GearItems;

use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Per-photo credit for gear. Unlike the shared PhotosRelationManager (one
 * free-text credit string), gear photos carry a structured credit that the
 * public page prints per photo, so it is edited field by field. See that
 * class for the cross-connection caveat on `media()`.
 */
class GearPhotosRelationManager extends RelationManager
{
    protected static string $relationship = 'media';

    protected static ?string $title = 'Foto & kredit';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('custom_properties.credit.creator')->label('Fotografer (pangkat + nama + dinas)')->required(),
            TextInput::make('custom_properties.credit.unit')->label('Unit / lokasi')->required(),
            TextInput::make('custom_properties.credit.date')->label('Tanggal (YYYY-MM-DD)')->required(),
            TextInput::make('custom_properties.credit.source_url')->label('URL sumber')->url()->required(),
            TextInput::make('custom_properties.credit.license')->label('Lisensi (mis. Public domain (DVIDS))')->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->where('collection_name', 'photos'))
            ->defaultSort('order_column')
            ->columns([
                ImageColumn::make('preview')
                    ->label('')
                    ->state(fn (Media $record): string => $record->hasGeneratedConversion('thumb')
                        ? $record->getUrl('thumb')
                        : $record->getUrl()),
                TextColumn::make('custom_properties.credit.creator')->label('Fotografer')->placeholder('— belum ada kredit'),
                TextColumn::make('custom_properties.credit.license')->label('Lisensi')->placeholder('—'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
