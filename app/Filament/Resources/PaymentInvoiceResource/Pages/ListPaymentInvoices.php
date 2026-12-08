<?php

namespace App\Filament\Resources\PaymentInvoiceResource\Pages;

use App\Filament\Resources\PaymentInvoiceResource;
use App\Models\PaymentInvoice;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListPaymentInvoices extends ListRecords
{
    protected static string $resource = PaymentInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Buat Tagihan'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua'),
            'pending' => Tab::make('Menunggu Verifikasi')
                ->badge(PaymentInvoice::where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)),
            'verified' => Tab::make('Terverifikasi')
                ->badge(PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', PaymentInvoice::STATUS_VERIFIED)),
            'unpaid' => Tab::make('Belum Dibayar')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', PaymentInvoice::STATUS_UNPAID)),
            'rejected' => Tab::make('Ditolak')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', PaymentInvoice::STATUS_REJECTED)),
        ];
    }
}
