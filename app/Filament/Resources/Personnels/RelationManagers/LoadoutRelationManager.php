<?php

declare(strict_types=1);

namespace App\Filament\Resources\Personnels\RelationManagers;

use App\Enums\LoadoutGroup;
use App\Enums\MediaType;
use App\Filament\Resources\MediaItems\MediaItemResource;
use App\Filament\Shared\Schemas\LocaleTabs;
use App\Models\MediaItem;
use App\Models\Personnel;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * The member's whole kit in one place, grouped by body zone from head to
 * feet. Items are ordinary Media Archive records linked through their
 * callsign array; this view only lists them and shortcuts adding an
 * accessory to a gear row (everything else is edited on the item itself).
 */
class LoadoutRelationManager extends RelationManager
{
    protected static string $relationship = 'loadoutItems';

    protected static ?string $title = 'Loadout';

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('loadout_group'))
            ->defaultSort('loadout_order')
            ->groups([
                Group::make('body_zone')
                    ->label('Zona tubuh')
                    ->getTitleFromRecordUsing(fn (MediaItem $record): string => $record->loadout_group === LoadoutGroup::UnitKit
                        ? 'Unit kit'
                        : ($record->body_zone?->getLabel() ?? 'Tanpa zona'))
                    ->orderQueryUsing(fn (Builder $query, string $direction) => $query->orderBy('loadout_order', $direction))
                    ->collapsible(),
            ])
            ->defaultGroup('body_zone')
            ->columns([
                SpatieMediaLibraryImageColumn::make('photos')
                    ->label('')
                    ->collection('photos')
                    ->conversion('thumb')
                    ->limit(1),
                TextColumn::make('title')
                    ->label('Judul')
                    ->getStateUsing(fn (MediaItem $record): string => $record->getTranslation('title', 'id', useFallbackLocale: true)),
                TextColumn::make('loadout_group')
                    ->label('Kelompok')
                    ->badge(),
                TextColumn::make('parent_key')
                    ->label('Gear induk')
                    ->placeholder('—'),
                IconColumn::make('is_published')
                    ->label('Terbit')
                    ->boolean(),
            ])
            ->recordActions([
                Action::make('addAccessory')
                    ->label('Tambah accessory')
                    ->icon('heroicon-o-plus')
                    ->visible(fn (MediaItem $record): bool => $record->loadout_group === LoadoutGroup::Gear)
                    ->modalHeading(fn (MediaItem $record): string => 'Accessory untuk '.$record->getTranslation('title', 'id', useFallbackLocale: true))
                    ->modalDescription('Dibuat sebagai draf (belum terbit). Tambahkan foto dan caption lewat Edit, lalu terbitkan.')
                    ->schema([
                        LocaleTabs::make(fn (string $locale): array => [
                            TextInput::make("title.{$locale}")
                                ->label("Judul ({$locale})")
                                ->required($locale === 'id'),
                        ], label: 'Judul'),
                    ])
                    ->action(function (MediaItem $record, array $data): void {
                        /** @var Personnel $member */
                        $member = $this->getOwnerRecord();

                        MediaItem::create([
                            'category' => 'equipment-photography',
                            'type' => MediaType::Placeholder,
                            'title' => $data['title'],
                            'related_member_callsigns' => [$member->callsign],
                            'loadout_group' => LoadoutGroup::Accessories,
                            'parent_key' => $record->key,
                            'is_published' => false,
                        ]);
                    }),
                Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (MediaItem $record): string => MediaItemResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}
