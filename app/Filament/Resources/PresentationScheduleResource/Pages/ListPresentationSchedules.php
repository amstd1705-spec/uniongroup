<?php

namespace App\Filament\Resources\PresentationScheduleResource\Pages;

use App\Filament\Resources\PresentationScheduleResource;
use App\Models\AbstractSubmission;
use App\Models\ConferenceRoom;
use App\Models\PaymentInvoice;
use App\Models\PresentationSchedule;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListPresentationSchedules extends ListRecords
{
    protected static string $resource = PresentationScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('exportProgramPdf')
                ->label('Buku Program (PDF)')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->url(fn (): string => route('admin.exports.schedules.pdf'), shouldOpenInNewTab: true),
            Actions\Action::make('exportSchedulesExcel')
                ->label('Export Excel (.xlsx)')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->url(fn (): string => route('admin.exports.schedules.excel'), shouldOpenInNewTab: true),
            Actions\Action::make('autoScheduleRoom')
                ->label('Auto-Jadwalkan Slot Ruangan')
                ->icon('heroicon-o-sparkles')
                ->color('warning')
                ->modalHeading('Auto-Jadwalkan Slot Presenter Paralel')
                ->modalDescription('Sistem akan menyusun slot waktu berurutan (misal 08.00–08.10, 08.11–08.20, dst.) untuk semua presenter yang sudah Diterima (OK) dan belum terjadwal pada track ruangan terpilih.')
                ->form([
                    Forms\Components\Select::make('conference_room_id')
                        ->label('Pilih Ruangan & Track')
                        ->options(fn () => ConferenceRoom::where('is_active', true)
                            ->orderBy('code')
                            ->get()
                            ->mapWithKeys(fn (ConferenceRoom $room) => [$room->id => $room->displayLabel()]))
                        ->required(),
                    Forms\Components\DatePicker::make('presentation_date')
                        ->label('Tanggal Presentasi')
                        ->default('2027-08-19')
                        ->required(),
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TimePicker::make('start_time')
                            ->label('Jam Mulai')
                            ->seconds(false)
                            ->default('08:00')
                            ->required(),
                        Forms\Components\TextInput::make('slot_duration_minutes')
                            ->label('Durasi (menit)')
                            ->numeric()
                            ->default(10)
                            ->minValue(5)
                            ->maxValue(60)
                            ->required(),
                        Forms\Components\TextInput::make('break_between_slots_minutes')
                            ->label('Jeda (menit)')
                            ->numeric()
                            ->default(1)
                            ->minValue(0)
                            ->maxValue(30)
                            ->required(),
                    ]),
                    Forms\Components\TextInput::make('session_label')
                        ->label('Label Sesi')
                        ->default('Sesi 1 · Pagi')
                        ->maxLength(120),
                    Forms\Components\Toggle::make('only_verified_payment')
                        ->label('Hanya presenter dengan pembayaran sudah Terverifikasi')
                        ->default(false),
                ])
                ->action(function (array $data): void {
                    $room = ConferenceRoom::findOrFail($data['conference_room_id']);
                    $duration = max(5, (int) $data['slot_duration_minutes']);
                    $break = max(0, (int) $data['break_between_slots_minutes']);

                    $query = AbstractSubmission::query()
                        ->where('status', AbstractSubmission::STATUS_ACCEPTED)
                        ->where('track', $room->track)
                        ->whereDoesntHave('presentationSchedule')
                        ->orderBy('approved_at')
                        ->orderBy('id');

                    if (! empty($data['only_verified_payment'])) {
                        $verifiedUserIds = PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)
                            ->whereNotNull('user_id')
                            ->pluck('user_id');
                        $verifiedEmails = PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)
                            ->pluck('payer_email');

                        $query->where(function ($sub) use ($verifiedUserIds, $verifiedEmails) {
                            $sub->whereIn('user_id', $verifiedUserIds)
                                ->orWhereIn('author_email', $verifiedEmails);
                        });
                    }

                    $submissions = $query->get();

                    if ($submissions->isEmpty()) {
                        Notification::make()
                            ->title('Tidak ada presenter baru untuk dijadwalkan')
                            ->body("Semua presenter yang berstatus Diterima (OK) pada {$room->track} sudah memiliki jadwal, atau belum ada yang disetujui.")
                            ->warning()
                            ->send();

                        return;
                    }

                    $lastInRoom = PresentationSchedule::where('conference_room_id', $room->id)
                        ->whereDate('presentation_date', $data['presentation_date'])
                        ->orderByDesc('end_time')
                        ->first();

                    $cursor = $lastInRoom
                        ? Carbon::parse($lastInRoom->end_time)->addMinutes($break)
                        : Carbon::parse($data['start_time']);

                    $order = $lastInRoom ? ((int) $lastInRoom->slot_order + 1) : 1;

                    foreach ($submissions as $submission) {
                        $slotStart = $cursor->copy();
                        $slotEnd = $slotStart->copy()->addMinutes($duration);

                        PresentationSchedule::create([
                            'conference_room_id' => $room->id,
                            'abstract_submission_id' => $submission->id,
                            'presentation_date' => $data['presentation_date'],
                            'start_time' => $slotStart->format('H:i:s'),
                            'end_time' => $slotEnd->format('H:i:s'),
                            'slot_order' => $order++,
                            'session_label' => $data['session_label'] ?? null,
                            'scheduled_by' => auth()->id(),
                        ]);

                        $cursor = $slotEnd->copy()->addMinutes($break);
                    }

                    Notification::make()
                        ->title("{$submissions->count()} presenter berhasil dijadwalkan di {$room->name}")
                        ->body("Slot otomatis dibuat berurutan ({$duration} menit + jeda {$break} menit) pada {$data['presentation_date']}.")
                        ->success()
                        ->send();
                }),

            Actions\CreateAction::make()->label('Tambah Jadwal Manual'),
        ];
    }
}
