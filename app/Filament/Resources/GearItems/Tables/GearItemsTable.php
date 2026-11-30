<?php

declare(strict_types=1);

namespace App\Filament\Resources\GearItems\Tables;

use App\Enums\GearGroup;
use App\Models\GearItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GearItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->columns([
                SpatieMediaLibraryImageColumn::make('photos')
                    ->label('')
                    ->collection('photos')
                    ->conversion('thumb')
                    ->limit(1),
                TextColumn::make('key')
                    ->label('Key'),
                TextColumn::make('group')
                    ->label('Bagian')
                    ->badge(),
                TextColumn::make('name')
                    ->label('Nama')
                    ->wrap(),
                // A photo needs a credit until it has a creator and a source URL
                // (the seeded product reference photos have neither).
                TextColumn::make('photo_status')
                    ->label('Foto')
                    ->state(function (GearItem $record): string {
                        $photos = $record->getMedia('photos');
                        $needs = $photos->filter(function ($media): bool {
                            $credit = $media->getCustomProperty('credit', []);

                            return ! is_array($credit) || blank($credit['creator'] ?? null) || blank($credit['source_url'] ?? null);
                        })->count();

                        return $needs > 0
                            ? "{$photos->count()} foto, {$needs} perlu kredit"
                            : "{$photos->count()} foto, lengkap";
                    })
                    ->badge()
                    ->color(fn (string $state): string => str_contains($state, 'perlu kredit') ? 'warning' : 'success'),
                TextColumn::make('sort')
                    ->label('Urutan')
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label('Terbit')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->label('Bagian')
                    ->options(GearGroup::class),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
