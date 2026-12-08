<?php

namespace App\Filament\Widgets;

use App\Models\PaymentInvoice;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinanceStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isKeuangan();
    }

    protected function getStats(): array
    {
        $verifiedSum = (int) PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)->sum('total_amount_idr');
        $verifiedCount = PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)->count();
        $pendingCount = PaymentInvoice::where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)->count();
        $pendingSum = (int) PaymentInvoice::where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)->sum('total_amount_idr');
        $unpaidCount = PaymentInvoice::where('status', PaymentInvoice::STATUS_UNPAID)->count();
        $totalCount = PaymentInvoice::count();

        return [
            Stat::make('Dana Terverifikasi', 'Rp ' . number_format($verifiedSum, 0, ',', '.'))
                ->description("{$verifiedCount} tagihan lunas")
                ->color('success'),
            Stat::make('Menunggu Verifikasi', (string) $pendingCount)
                ->description('Senilai Rp ' . number_format($pendingSum, 0, ',', '.'))
                ->color($pendingCount > 0 ? 'warning' : 'success'),
            Stat::make('Belum Dibayar', (string) $unpaidCount)
                ->description('Tagihan aktif dengan kode unik')
                ->color('gray'),
            Stat::make('Total Tagihan', (string) $totalCount)
                ->description('Registrasi, Co-Host, dan Sponsor')
                ->color('primary'),
        ];
    }
}
