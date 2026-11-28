<?php

namespace App\Filament\Resources\SiteVisits;

use App\Filament\Resources\SiteVisits\Pages\ListSiteVisits;
use App\Filament\Resources\SiteVisits\Tables\SiteVisitsTable;
use App\Models\SiteVisit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SiteVisitResource extends Resource
{
    protected static ?string $model = SiteVisit::class;

    protected static ?string $navigationLabel = 'Visitors';

    protected static ?string $modelLabel = 'visit';

    protected static ?string $pluralModelLabel = 'visits';

    protected static string|UnitEnum|null $navigationGroup = 'Analytics';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEye;

    public static function table(Table $table): Table
    {
        return SiteVisitsTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSiteVisits::route('/'),
        ];
    }
}
