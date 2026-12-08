<?php

namespace App\Filament\Resources\AbstractSubmissionResource\Pages;

use App\Filament\Resources\AbstractSubmissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAbstractSubmissions extends ListRecords
{
    protected static string $resource = AbstractSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('exportBookPdf')
                ->label('Buku Abstrak (PDF)')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->url(fn (): string => route('admin.exports.abstracts.pdf', ['scope' => 'accepted']), shouldOpenInNewTab: true),
            Actions\Action::make('exportExcel')
                ->label('Export Excel (.xlsx)')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->url(fn (): string => route('admin.exports.abstracts.excel', ['scope' => 'all']), shouldOpenInNewTab: true),
            Actions\CreateAction::make()->label('Tambah Abstrak'),
        ];
    }
}
