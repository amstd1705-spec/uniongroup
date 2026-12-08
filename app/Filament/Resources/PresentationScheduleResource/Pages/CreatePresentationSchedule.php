<?php

namespace App\Filament\Resources\PresentationScheduleResource\Pages;

use App\Filament\Resources\PresentationScheduleResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePresentationSchedule extends CreateRecord
{
    protected static string $resource = PresentationScheduleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['scheduled_by'] = auth()->id();

        return $data;
    }
}
