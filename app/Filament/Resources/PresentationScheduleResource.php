<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PresentationScheduleResource\Pages;
use App\Models\AbstractSubmission;
use App\Models\ConferenceRoom;
use App\Models\PresentationSchedule;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class PresentationScheduleResource extends Resource
{
    protected static ?string $model = PresentationSchedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Jadwal & Ruangan';

    protected static ?string $navigationLabel = 'Jadwal Presentasi';

    protected static ?string $modelLabel = 'Jadwal Presentasi';

    protected static ?string $pluralModelLabel = 'Jadwal Presentasi';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isSuperAdmin();
    }

    public static function getNavigationBadge(): ?string
    {
        $count = PresentationSchedule::count();

        return $count > 0 ? (string) $count : null;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Penjadwalan Slot Speaker')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('conference_room_id')
                            ->label('Ruangan Presentasi')
                            ->options(fn () => ConferenceRoom::where('is_active', true)
                                ->orderBy('code')
                                ->get()
                                ->mapWithKeys(fn (ConferenceRoom $room) => [$room->id => $room->displayLabel()]))
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('abstract_submission_id')
                            ->label('Speaker & Judul Abstrak (Diterima / OK)')
                            ->options(function (?PresentationSchedule $record) {
                                return AbstractSubmission::query()
                                    ->where('status', AbstractSubmission::STATUS_ACCEPTED)
                                    ->where(function ($query) use ($record) {
                                        $query->whereDoesntHave('presentationSchedule');
                                        if ($record) {
                                            $query->orWhere('id', $record->abstract_submission_id);
                                        }
                                    })
                                    ->orderBy('author_name')
                                    ->get()
                                    ->mapWithKeys(fn (AbstractSubmission $s) => [
                                        $s->id => "{$s->author_name} ({$s->code}) — {$s->title}",
                                    ]);
                            })
                            ->searchable()
                            ->required(),
                        Forms\Components\DatePicker::make('presentation_date')
                            ->label('Tanggal Presentasi')
                            ->default('2027-08-19')
                            ->required(),
                        Forms\Components\TextInput::make('session_label')
                            ->label('Label Sesi')
                            ->placeholder('Sesi 1 · Pagi')
                            ->default('Sesi 1 · Pagi')
                            ->maxLength(120),
                        Forms\Components\TextInput::make('session_chair')
                            ->label('Session Chair (Opsional — override ruangan)')
                            ->placeholder('Kosongkan untuk pakai Session Chair bawaan ruangan')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\TimePicker::make('start_time')
                            ->label('Jam Mulai')
                            ->seconds(false)
                            ->default('08:00')
                            ->required(),
                        Forms\Components\TimePicker::make('end_time')
                            ->label('Jam Selesai')
                            ->seconds(false)
                            ->default('08:10')
                            ->required(),
                        Forms\Components\TextInput::make('slot_order')
                            ->label('Urutan Slot')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required(),
                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan Moderator / Teknis')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['room', 'submission']))
            ->defaultGroup(
                Group::make('room.name')
                    ->label('Ruangan')
                    ->getDescriptionFromRecordUsing(fn (PresentationSchedule $record): ?string => $record->room?->track)
                    ->collapsible()
            )
            ->defaultSort('start_time')
            ->columns([
                Tables\Columns\TextColumn::make('room.name')
                    ->label('Ruangan')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('presentation_date')
                    ->label('Hari & Tanggal')
                    ->formatStateUsing(fn (PresentationSchedule $record): string => $record->formattedDate())
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_time')
                    ->label('Slot Waktu')
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn (PresentationSchedule $record): string => $record->formattedTimeRange())
                    ->sortable(),
                Tables\Columns\TextColumn::make('submission.author_name')
                    ->label('Speaker / Presenter')
                    ->weight('bold')
                    ->searchable()
                    ->description(fn (PresentationSchedule $record): string => ($record->submission?->code ?? '') . ' · ' . ($record->submission?->affiliation ?? '')),
                Tables\Columns\TextColumn::make('submission.title')
                    ->label('Judul Presentasi')
                    ->limit(50)
                    ->tooltip(fn (PresentationSchedule $record): ?string => $record->submission?->title)
                    ->description(fn (PresentationSchedule $record): ?string => $record->submission?->track)
                    ->searchable(),
                Tables\Columns\TextColumn::make('session_label')
                    ->label('Sesi & Chair')
                    ->placeholder('—')
                    ->description(fn (PresentationSchedule $record): ?string => $record->effectiveSessionChair() ? 'Chair: ' . $record->effectiveSessionChair() : null)
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('conference_room_id')
                    ->label('Ruangan')
                    ->options(fn () => ConferenceRoom::orderBy('code')->pluck('name', 'id')),
                Tables\Filters\SelectFilter::make('presentation_date')
                    ->label('Tanggal')
                    ->options(fn () => PresentationSchedule::query()
                        ->select('presentation_date')
                        ->distinct()
                        ->orderBy('presentation_date')
                        ->get()
                        ->mapWithKeys(fn (PresentationSchedule $s) => [
                            $s->presentation_date->toDateString() => $s->formattedDate(),
                        ])),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPresentationSchedules::route('/'),
            'create' => Pages\CreatePresentationSchedule::route('/create'),
            'edit' => Pages\EditPresentationSchedule::route('/{record}/edit'),
        ];
    }
}
