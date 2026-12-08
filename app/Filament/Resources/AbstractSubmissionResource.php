<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AbstractSubmissionResource\Pages;
use App\Models\AbstractReview;
use App\Models\AbstractSubmission;
use App\Models\ConferenceRoom;
use App\Models\PresentationSchedule;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AbstractSubmissionResource extends Resource
{
    protected static ?string $model = AbstractSubmission::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Akademik & Review';

    protected static ?string $navigationLabel = 'Abstrak Masuk';

    protected static ?string $modelLabel = 'Abstrak';

    protected static ?string $pluralModelLabel = 'Abstrak Masuk';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isSuperAdmin();
    }

    public static function getNavigationBadge(): ?string
    {
        $needsAction = AbstractSubmission::whereIn('status', [
            AbstractSubmission::STATUS_SUBMITTED,
            AbstractSubmission::STATUS_REVIEWED,
        ])->count();

        return $needsAction > 0 ? (string) $needsAction : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Penulis & Penugasan')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label('Kode Naskah')
                            ->placeholder('Otomatis (ABS-2027-XXX)')
                            ->unique(ignoreRecord: true)
                            ->maxLength(32),
                        Forms\Components\Select::make('status')
                            ->label('Status Naskah')
                            ->options(AbstractSubmission::STATUSES)
                            ->default(AbstractSubmission::STATUS_SUBMITTED)
                            ->required(),
                        Forms\Components\Select::make('user_id')
                            ->label('Akun Peserta')
                            ->relationship('author', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('reviewer_id')
                            ->label('Reviewer Ditugaskan')
                            ->options(fn () => User::where('role', User::ROLE_REVIEWER)->pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->placeholder('Pilih reviewer'),
                        Forms\Components\TextInput::make('author_name')
                            ->label('Nama Penulis Utama')
                            ->required(),
                        Forms\Components\TextInput::make('author_email')
                            ->label('Email Penulis')
                            ->email()
                            ->required(),
                        Forms\Components\TextInput::make('phone_whatsapp')
                            ->label('Nomor HP / WhatsApp')
                            ->tel()
                            ->required(),
                        Forms\Components\TextInput::make('affiliation')
                            ->label('Institusi / Afiliasi')
                            ->required(),
                        Forms\Components\TextInput::make('co_authors')
                            ->label('Rekan Penulis (Opsional)')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Detail Abstrak')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('track')
                            ->label('Jalur Riset (Track)')
                            ->options(AbstractSubmission::TRACKS)
                            ->required(),
                        Forms\Components\Select::make('presentation_format')
                            ->label('Format Presentasi')
                            ->options(AbstractSubmission::FORMATS)
                            ->required(),
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Presentasi')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('abstract_text')
                            ->label('Isi Abstrak')
                            ->rows(7)
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('keywords')
                            ->label('Kata Kunci')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('super_admin_notes')
                            ->label('Catatan Keputusan Final Super Admin')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['reviewer', 'latestReview', 'presentationSchedule.room']))
            ->defaultSort('submitted_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Abstrak')
                    ->searchable()
                    ->limit(48)
                    ->tooltip(fn (AbstractSubmission $record): string => $record->title)
                    ->description(fn (AbstractSubmission $record): string => $record->track),
                Tables\Columns\TextColumn::make('author_name')
                    ->label('Speaker / Penulis')
                    ->searchable()
                    ->description(fn (AbstractSubmission $record): string => $record->phone_whatsapp),
                Tables\Columns\TextColumn::make('reviewer.name')
                    ->label('Reviewer')
                    ->placeholder('Belum ditugaskan')
                    ->description(function (AbstractSubmission $record): ?string {
                        $review = $record->latestReview;
                        if (! $review || ! $review->isCompleted()) {
                            return null;
                        }
                        $score = $review->averageScore() !== null ? ' (' . number_format($review->averageScore(), 1) . '/5)' : '';

                        return 'Rekomendasi: ' . $review->recommendationLabel() . $score;
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status Alur')
                    ->badge()
                    ->formatStateUsing(fn (AbstractSubmission $record): string => $record->statusLabel())
                    ->color(fn (string $state): string => match ($state) {
                        AbstractSubmission::STATUS_ACCEPTED => 'success',
                        AbstractSubmission::STATUS_REVIEWED => 'info',
                        AbstractSubmission::STATUS_UNDER_REVIEW => 'warning',
                        AbstractSubmission::STATUS_REVISION_REQUIRED => 'warning',
                        AbstractSubmission::STATUS_REJECTED => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('presentationSchedule.room.name')
                    ->label('Jadwal Presentasi')
                    ->placeholder('Belum dijadwalkan')
                    ->badge()
                    ->color('primary')
                    ->description(function (AbstractSubmission $record): ?string {
                        $sched = $record->presentationSchedule;
                        if (! $sched) {
                            return null;
                        }

                        return $sched->formattedDate() . ' · ' . $sched->formattedTimeRange();
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status Alur')
                    ->options(AbstractSubmission::STATUSES),
                Tables\Filters\SelectFilter::make('track')
                    ->label('Jalur Riset')
                    ->options(AbstractSubmission::TRACKS),
            ])
            ->actions([
                Tables\Actions\Action::make('assignReviewer')
                    ->label('Tugaskan Reviewer')
                    ->icon('heroicon-o-user-plus')
                    ->color('info')
                    ->visible(fn (AbstractSubmission $record): bool => in_array($record->status, [
                        AbstractSubmission::STATUS_SUBMITTED,
                        AbstractSubmission::STATUS_UNDER_REVIEW,
                        AbstractSubmission::STATUS_REVISION_REQUIRED,
                    ], true))
                    ->form([
                        Forms\Components\Select::make('reviewer_id')
                            ->label('Pilih Reviewer')
                            ->options(fn () => User::where('role', User::ROLE_REVIEWER)->pluck('name', 'id'))
                            ->default(fn (AbstractSubmission $record) => $record->reviewer_id)
                            ->required(),
                    ])
                    ->action(function (AbstractSubmission $record, array $data): void {
                        $record->update([
                            'reviewer_id' => $data['reviewer_id'],
                            'status' => AbstractSubmission::STATUS_UNDER_REVIEW,
                        ]);

                        Notification::make()
                            ->title("Reviewer ditugaskan untuk {$record->code}")
                            ->body('Naskah kini masuk ke meja penilaian Reviewer.')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('finalDecision')
                    ->label('Persetujuan Super Admin')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (AbstractSubmission $record): bool => in_array($record->status, [
                        AbstractSubmission::STATUS_REVIEWED,
                        AbstractSubmission::STATUS_UNDER_REVIEW,
                        AbstractSubmission::STATUS_REVISION_REQUIRED,
                    ], true))
                    ->form(fn (AbstractSubmission $record): array => [
                        Forms\Components\Placeholder::make('review_summary')
                            ->label('Hasil Evaluasi Reviewer')
                            ->content(function () use ($record): string {
                                $review = $record->latestReview;
                                if (! $review || ! $review->isCompleted()) {
                                    return 'Belum ada penilaian selesai dari Reviewer.';
                                }
                                $avg = $review->averageScore() !== null ? number_format($review->averageScore(), 1) . ' / 5.0' : '—';

                                return "Rekomendasi: {$review->recommendationLabel()} (Skor {$avg}) — {$review->comments_for_author}";
                            }),
                        Forms\Components\Select::make('decision')
                            ->label('Keputusan Final Super Admin')
                            ->options([
                                AbstractSubmission::STATUS_ACCEPTED => 'OK · Setujui & Terbitkan Hasil ke Peserta',
                                AbstractSubmission::STATUS_REVISION_REQUIRED => 'Minta Revisi ke Peserta',
                                AbstractSubmission::STATUS_REJECTED => 'Tolak Naskah',
                            ])
                            ->default(fn () => match ($record->latestReview?->recommendation) {
                                AbstractReview::REC_MINOR_REVISION, AbstractReview::REC_MAJOR_REVISION => AbstractSubmission::STATUS_REVISION_REQUIRED,
                                AbstractReview::REC_REJECT => AbstractSubmission::STATUS_REJECTED,
                                default => AbstractSubmission::STATUS_ACCEPTED,
                            })
                            ->required(),
                        Forms\Components\Textarea::make('super_admin_notes')
                            ->label('Catatan Final Super Admin (Opsional)')
                            ->default($record->super_admin_notes)
                            ->rows(3),
                    ])
                    ->action(function (AbstractSubmission $record, array $data): void {
                        $record->update([
                            'status' => $data['decision'],
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                            'super_admin_notes' => $data['super_admin_notes'] ?? null,
                        ]);

                        Notification::make()
                            ->title("Keputusan final {$record->code} disimpan: {$record->fresh()->statusLabel()}")
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('schedulePresentation')
                    ->label(fn (AbstractSubmission $record): string => $record->presentationSchedule ? 'Ubah Jadwal' : 'Jadwalkan Ruangan')
                    ->icon('heroicon-o-calendar-days')
                    ->color('primary')
                    ->visible(fn (AbstractSubmission $record): bool => $record->status === AbstractSubmission::STATUS_ACCEPTED)
                    ->form(function (AbstractSubmission $record): array {
                        $existing = $record->presentationSchedule;
                        $matchedRoom = $existing?->room
                            ?? ConferenceRoom::where('track', $record->track)->where('is_active', true)->first()
                            ?? ConferenceRoom::where('is_active', true)->first();

                        $defaultDate = $existing?->presentation_date?->toDateString() ?? '2027-08-19';
                        $defaultStart = $existing?->start_time ? Carbon::parse($existing->start_time)->format('H:i') : '08:00';
                        $defaultEnd = $existing?->end_time ? Carbon::parse($existing->end_time)->format('H:i') : '08:10';

                        if (! $existing && $matchedRoom) {
                            $lastInRoom = PresentationSchedule::where('conference_room_id', $matchedRoom->id)
                                ->whereDate('presentation_date', $defaultDate)
                                ->orderByDesc('end_time')
                                ->first();

                            if ($lastInRoom) {
                                $nextStart = Carbon::parse($lastInRoom->end_time)
                                    ->addMinutes((int) $matchedRoom->break_between_slots_minutes);
                                $nextEnd = $nextStart->copy()
                                    ->addMinutes((int) $matchedRoom->slot_duration_minutes);
                                $defaultStart = $nextStart->format('H:i');
                                $defaultEnd = $nextEnd->format('H:i');
                            }
                        }

                        return [
                            Forms\Components\Select::make('conference_room_id')
                                ->label('Ruangan Presentasi')
                                ->options(fn () => ConferenceRoom::where('is_active', true)
                                    ->orderBy('code')
                                    ->get()
                                    ->mapWithKeys(fn (ConferenceRoom $room) => [$room->id => $room->displayLabel()]))
                                ->default($matchedRoom?->id)
                                ->required(),
                            Forms\Components\DatePicker::make('presentation_date')
                                ->label('Tanggal Presentasi')
                                ->default($defaultDate)
                                ->required(),
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\TimePicker::make('start_time')
                                    ->label('Jam Mulai')
                                    ->seconds(false)
                                    ->default($defaultStart)
                                    ->required(),
                                Forms\Components\TimePicker::make('end_time')
                                    ->label('Jam Selesai')
                                    ->seconds(false)
                                    ->default($defaultEnd)
                                    ->required(),
                            ]),
                            Forms\Components\TextInput::make('session_label')
                                ->label('Label Sesi (Opsional)')
                                ->default($existing?->session_label ?? 'Sesi 1 · Pagi')
                                ->maxLength(120),
                        ];
                    })
                    ->action(function (AbstractSubmission $record, array $data): void {
                        $nextOrder = PresentationSchedule::where('conference_room_id', $data['conference_room_id'])
                            ->whereDate('presentation_date', $data['presentation_date'])
                            ->count() + 1;

                        PresentationSchedule::updateOrCreate(
                            ['abstract_submission_id' => $record->id],
                            [
                                'conference_room_id' => $data['conference_room_id'],
                                'presentation_date' => $data['presentation_date'],
                                'start_time' => $data['start_time'],
                                'end_time' => $data['end_time'],
                                'slot_order' => $record->presentationSchedule?->slot_order ?? $nextOrder,
                                'session_label' => $data['session_label'] ?? null,
                                'scheduled_by' => auth()->id(),
                            ]
                        );

                        $room = ConferenceRoom::find($data['conference_room_id']);

                        Notification::make()
                            ->title("Jadwal presentasi {$record->author_name} tersimpan")
                            ->body("{$room?->name} · {$data['presentation_date']} ({$data['start_time']} – {$data['end_time']})")
                            ->success()
                            ->send();
                    }),

                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAbstractSubmissions::route('/'),
            'create' => Pages\CreateAbstractSubmission::route('/create'),
            'edit' => Pages\EditAbstractSubmission::route('/{record}/edit'),
        ];
    }
}
