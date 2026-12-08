<?php

namespace App\Filament\Resources\SitePageResource\Pages;

use App\Filament\Resources\SitePageResource;
use App\Models\SitePage;
use App\Support\PageBlockCodec;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditSitePage extends EditRecord
{
    protected static string $resource = SitePageResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['blocks'] = PageBlockCodec::toFormBlocks((array) ($data['blocks'] ?? []));

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['blocks'] = PageBlockCodec::fromFormBlocks((array) ($data['blocks'] ?? []));
        $data['is_customized'] = true;
        $data['updated_by'] = auth()->id();

        return $data;
    }

    protected function afterSave(): void
    {
        SitePage::clearCache();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('previewPage')
                ->label('Lihat Halaman')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => url($this->record->path), shouldOpenInNewTab: true),
            Actions\Action::make('resetDefault')
                ->label('Reset ke Bawaan')
                ->icon('heroicon-o-arrow-path')
                ->color('danger')
                ->visible(fn (): bool => (bool) $this->record->is_customized)
                ->requiresConfirmation()
                ->modalHeading('Kembalikan halaman ini ke konten bawaan?')
                ->action(function (): void {
                    $this->record->resetToDefault();
                    $this->fillForm();

                    Notification::make()
                        ->title('Konten halaman dikembalikan ke bawaan')
                        ->success()
                        ->send();
                }),
        ];
    }
}
