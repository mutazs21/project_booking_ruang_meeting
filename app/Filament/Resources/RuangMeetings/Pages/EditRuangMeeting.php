<?php

namespace App\Filament\Resources\RuangMeetings\Pages;

use App\Filament\Resources\RuangMeetings\RuangMeetingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRuangMeeting extends EditRecord
{
    protected static string $resource = RuangMeetingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
