<?php

namespace App\Filament\Resources\RuangMeetings;

use App\Filament\Resources\RuangMeetings\Pages\CreateRuangMeeting;
use App\Filament\Resources\RuangMeetings\Pages\EditRuangMeeting;
use App\Filament\Resources\RuangMeetings\Pages\ListRuangMeetings;
use App\Filament\Resources\RuangMeetings\Schemas\RuangMeetingForm;
use App\Filament\Resources\RuangMeetings\Tables\RuangMeetingsTable;
use App\Models\RuangMeeting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RuangMeetingResource extends Resource
{
    protected static ?string $model = RuangMeeting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Ruang Meeting';
    protected static ?string $modelLabel = 'Ruang Meeting';
    protected static ?string $pluralModelLabel = 'Ruang Meeting';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return RuangMeetingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RuangMeetingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRuangMeetings::route('/'),
            'create' => CreateRuangMeeting::route('/create'),
            'edit' => EditRuangMeeting::route('/{record}/edit'),
        ];
    }
}
