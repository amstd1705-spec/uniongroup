<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConferenceRoomResource\Pages;
use App\Models\AbstractSubmission;
use App\Models\ConferenceRoom;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConferenceRoomResource extends Resource
{
    protected static ?string $model = ConferenceRoom::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Jadwal & Ruangan';

    protected static ?string $navigationLabel = 'Ruangan Presentasi';

    protected static ?string $modelLabel = 'Ruangan';

    protected static ?string $pluralModelLabel = 'Ruangan Presentasi';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isSuperAdmin();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Ruangan & Track Paralel')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label('Kode Ruangan')
                            ->placeholder('ROOM-A')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(32),
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Ruangan')
                            ->placeholder('Room A')
                            ->required()
                            ->maxLength(120),
                        Forms\Components\Select::make('track')
                            ->label('Jalur Riset Utama (Track)')
                            ->options(AbstractSubmission::TRACKS)
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('session_chair')
                            ->label('Session Chair / Moderator Default')
                            ->placeholder('Contoh: Dr. I Gde Palguna Reganata, M.Si.')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('location')
                            ->label('Lokasi / Lantai')
                            ->placeholder('Lantai 2 · Bali Nusa Dua Convention Center')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('capacity')
                            ->label('Kapasitas Kursi')
                            ->numeric()
                            ->default(60)
                            ->minValue(5)
                            ->required(),
                        Forms\Components\TextInput::make('slot_duration_minutes')
                            ->label('Durasi Presentasi per Speaker (menit)')
                            ->numeric()
                            ->default(10)
                            ->minValue(5)
                            ->maxValue(60)
                            ->required(),
                        Forms\Components\TextInput::make('break_between_slots_minutes')
                            ->label('Jeda Antar Speaker (menit)')
                            ->helperText('Contoh: durasi 10 menit + jeda 1 menit → 08.00–08.10, 08.11–08.20, dst.')
                            ->numeric()
                            ->default(1)
                            ->minValue(0)
                            ->maxValue(30)
                            ->required(),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Ruangan Aktif')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('code')
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->badge()
                    ->color('primary')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Ruangan')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('track')
                    ->label('Track Paralel')
                    ->wrap()
                    ->searchable()
                    ->description(fn (ConferenceRoom $record): ?string => $record->session_chair ? 'Session Chair: ' . $record->session_chair : null),
                Tables\Columns\TextColumn::make('slot_duration_minutes')
                    ->label('Aturan Slot')
                    ->formatStateUsing(fn (ConferenceRoom $record): string => "{$record->slot_duration_minutes} mnt (+{$record->break_between_slots_minutes} mnt jeda)"),
                Tables\Columns\TextColumn::make('schedules_count')
                    ->label('Presenter Terjadwal')
                    ->counts('schedules')
                    ->badge()
                    ->color('success'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConferenceRooms::route('/'),
            'create' => Pages\CreateConferenceRoom::route('/create'),
            'edit' => Pages\EditConferenceRoom::route('/{record}/edit'),
        ];
    }
}
