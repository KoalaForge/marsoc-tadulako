<?php

declare(strict_types=1);

namespace App\Filament\Resources\Personnels\RelationManagers;

use App\Enums\BodyZone;
use App\Enums\LoadoutGroup;
use App\Enums\MediaType;
use App\Filament\Resources\MediaItems\MediaItemResource;
use App\Filament\Shared\Schemas\LocaleTabs;
use App\Models\MediaItem;
use App\Models\Personnel;
use App\Models\WeaponVariant;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * The member's whole kit in one place, grouped by body zone in board order
 * (weapon first, then head to feet). Gear and accessories can be started
 * here as drafts; photos, captions and publishing happen on the item's own
 * edit page, which every row links to.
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
            ->emptyStateHeading('Belum ada loadout')
            ->emptyStateDescription('Mulai dengan "Tambah gear" (unit, helm, rompi, dan seterusnya). Setelah ada gear, tiap baris punya tombol "Tambah accessory".')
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
            ->headerActions([
                Action::make('addGear')
                    ->label('Tambah gear')
                    ->icon('heroicon-o-plus')
                    ->modalHeading('Tambah gear')
                    ->modalDescription('Dibuat sebagai draf (belum terbit). Tambahkan foto dan caption lewat Edit, lalu terbitkan.')
                    ->schema([
                        LocaleTabs::make(fn (string $locale): array => [
                            TextInput::make("title.{$locale}")
                                ->label("Judul ({$locale})")
                                ->required($locale === 'id'),
                        ], label: 'Judul'),
                        Select::make('weapon_id')
                            ->label('Varian unit')
                            ->options(fn (): array => WeaponVariant::query()->orderBy('sort')->pluck('name', 'key')->all())
                            ->searchable()
                            ->live()
                            ->helperText('Isi jika gear ini sebuah unit (senjata) — otomatis masuk zona Unit.'),
                        Select::make('body_zone')
                            ->label('Zona tubuh')
                            ->options(BodyZone::class)
                            ->native(false)
                            ->visible(fn (Get $get): bool => blank($get('weapon_id')))
                            ->required(fn (Get $get): bool => blank($get('weapon_id'))),
                    ])
                    ->action(function (array $data): void {
                        /** @var Personnel $member */
                        $member = $this->getOwnerRecord();

                        MediaItem::create([
                            'category' => 'equipment-photography',
                            'type' => MediaType::Placeholder,
                            'title' => $data['title'],
                            'related_member_callsigns' => [$member->callsign],
                            'loadout_group' => LoadoutGroup::Gear,
                            'body_zone' => filled($data['weapon_id'] ?? null) ? null : ($data['body_zone'] ?? null),
                            'weapon_id' => $data['weapon_id'] ?? null,
                            'is_published' => false,
                        ]);

                        Notification::make()
                            ->title('Gear ditambahkan sebagai draf')
                            ->body('Klik Edit untuk menambahkan foto dan menerbitkannya.')
                            ->success()
                            ->send();
                    }),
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

                        Notification::make()
                            ->title('Accessory ditambahkan sebagai draf')
                            ->body('Klik Edit untuk menambahkan foto dan menerbitkannya.')
                            ->success()
                            ->send();
                    }),
                Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (MediaItem $record): string => MediaItemResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}
