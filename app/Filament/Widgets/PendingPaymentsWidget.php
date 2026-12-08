<?php

namespace App\Filament\Widgets;

use App\Models\PaymentInvoice;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PendingPaymentsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Antrean Verifikasi Pembayaran (Kode Unik)';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isFilamentUser();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PaymentInvoice::query()
                    ->whereIn('status', [
                        PaymentInvoice::STATUS_PENDING_VERIFICATION,
                        PaymentInvoice::STATUS_UNPAID,
                    ])
                    ->orderByRaw("CASE WHEN status = 'pending_verification' THEN 0 ELSE 1 END")
                    ->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('No. Tagihan')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('payer_name')
                    ->label('Pembayar')
                    ->description(fn (PaymentInvoice $record): string => (string) ($record->affiliation ?: $record->payer_email)),
                Tables\Columns\TextColumn::make('unique_code')
                    ->label('Kode Unik')
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn ($state): string => str_pad((string) $state, 3, '0', STR_PAD_LEFT)),
                Tables\Columns\TextColumn::make('total_amount_idr')
                    ->label('Total Transfer')
                    ->formatStateUsing(fn (PaymentInvoice $record): string => $record->formattedTotalIdr()),
                Tables\Columns\TextColumn::make('transfer_reference')
                    ->label('Ref. Transfer')
                    ->placeholder('Belum dikirim'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (PaymentInvoice $record): string => $record->statusLabel())
                    ->color(fn (string $state): string => $state === PaymentInvoice::STATUS_PENDING_VERIFICATION ? 'warning' : 'gray'),
            ])
            ->actions([
                Tables\Actions\Action::make('quickVerify')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (PaymentInvoice $record): bool => $record->status === PaymentInvoice::STATUS_PENDING_VERIFICATION)
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Pembayaran')
                    ->modalDescription(fn (PaymentInvoice $record): string => "Konfirmasi mutasi masuk sebesar {$record->formattedTotalIdr()} (kode unik {$record->formattedUniqueCode()}) untuk {$record->payer_name}?")
                    ->action(function (PaymentInvoice $record): void {
                        $record->update([
                            'status' => PaymentInvoice::STATUS_VERIFIED,
                            'verified_by' => auth()->id(),
                            'verified_at' => now(),
                            'finance_notes' => "Terverifikasi melalui mutasi kode unik {$record->formattedUniqueCode()}.",
                        ]);

                        Notification::make()
                            ->title("Tagihan {$record->invoice_number} berhasil diverifikasi")
                            ->success()
                            ->send();
                    }),
            ])
            ->paginated([5, 10]);
    }
}
