<?php

namespace App\Filament\Resources\PresentationScheduleResource\Pages;

use App\Filament\Resources\PresentationScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPresentationSchedule extends EditRecord
{
    protected static string $resource = PresentationScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
