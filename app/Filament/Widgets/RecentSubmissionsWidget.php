<?php

namespace App\Filament\Widgets;

use App\Models\AbstractSubmission;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentSubmissionsWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Abstrak Terbaru';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isSuperAdmin();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(AbstractSubmission::query()->with(['reviewer', 'presentationSchedule.room'])->latest('submitted_at'))
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('Kode')->weight('bold'),
                Tables\Columns\TextColumn::make('title')->label('Judul')->limit(50),
                Tables\Columns\TextColumn::make('author_name')->label('Speaker')->description(fn (AbstractSubmission $record): string => $record->phone_whatsapp),
                Tables\Columns\TextColumn::make('reviewer.name')->label('Reviewer')->placeholder('Belum ditugaskan'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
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
                    ->label('Ruangan')
                    ->badge()
                    ->color('primary')
                    ->placeholder('—')
                    ->description(fn (AbstractSubmission $record): ?string => $record->presentationSchedule?->formattedTimeRange()),
            ])
            ->paginated([5]);
    }
}
