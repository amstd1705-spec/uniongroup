<?php

namespace App\Filament\Resources\SitePageResource\Pages;

use App\Filament\Resources\SitePageResource;
use App\Models\SitePage;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListSitePages extends ListRecords
{
    protected static string $resource = SitePageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('syncPages')
                ->label('Sinkronkan Daftar Halaman')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(function (): void {
                    $count = SitePage::syncFromContentFiles(false);

                    Notification::make()
                        ->title("Sinkronisasi selesai ({$count} halaman bawaan diperbarui)")
                        ->body('Halaman yang sudah diedit Admin tetap aman dan tidak ditimpa.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
