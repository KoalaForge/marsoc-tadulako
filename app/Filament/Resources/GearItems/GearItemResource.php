<?php

declare(strict_types=1);

namespace App\Filament\Resources\GearItems;

use App\Enums\NavigationGroup;
use App\Filament\Resources\GearItems\Pages\CreateGearItem;
use App\Filament\Resources\GearItems\Pages\EditGearItem;
use App\Filament\Resources\GearItems\Pages\ListGearItems;
use App\Filament\Resources\GearItems\Schemas\GearItemForm;
use App\Filament\Resources\GearItems\Tables\GearItemsTable;
use App\Models\GearItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GearItemResource extends Resource
{
    protected static ?string $model = GearItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::ReferensiImpresi;

    protected static ?int $navigationSort = 25;

    protected static ?string $modelLabel = 'Gear';

    protected static ?string $pluralModelLabel = 'Gear (Body Armor & Belt)';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return GearItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GearItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            GearPhotosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGearItems::route('/'),
            'create' => CreateGearItem::route('/create'),
            'edit' => EditGearItem::route('/{record}/edit'),
        ];
    }
}
