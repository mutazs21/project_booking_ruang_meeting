<?php

namespace App\Filament\Resources\RuangMeetings\Pages;

use App\Filament\Resources\RuangMeetings\RuangMeetingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRuangMeetings extends ListRecords
{
    protected static string $resource = RuangMeetingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
