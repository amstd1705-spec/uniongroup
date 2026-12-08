<?php

namespace App\Filament\Widgets;

use App\Models\AbstractSubmission;
use App\Models\PaymentInvoice;
use App\Models\PresentationSchedule;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ConferenceStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isSuperAdmin();
    }

    protected function getStats(): array
    {
        $totalAbstracts = AbstractSubmission::count();
        $awaitingApproval = AbstractSubmission::where('status', AbstractSubmission::STATUS_REVIEWED)->count();
        $awaitingAssign = AbstractSubmission::where('status', AbstractSubmission::STATUS_SUBMITTED)->count();
        $scheduledCount = PresentationSchedule::count();
        $verifiedRevenue = (int) PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)->sum('total_amount_idr');
        $pendingInvoices = PaymentInvoice::where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)->count();

        return [
            Stat::make('Abstrak Masuk', (string) $totalAbstracts)
                ->description("{$awaitingAssign} tunggu penugasan · {$awaitingApproval} tunggu OK Super Admin")
                ->color($awaitingApproval > 0 ? 'warning' : 'info'),
            Stat::make('Speaker Terjadwal', (string) $scheduledCount)
                ->description('Slot paralel di Ruangan Presentasi')
                ->color('primary'),
            Stat::make('Verifikasi Pembayaran', (string) $pendingInvoices)
                ->description('Konfirmasi transfer menunggu cek')
                ->color($pendingInvoices > 0 ? 'warning' : 'success'),
            Stat::make('Dana Terverifikasi', 'Rp ' . number_format($verifiedRevenue, 0, ',', '.'))
                ->description('Termasuk kode unik 3 digit')
                ->color('success'),
        ];
    }
}
