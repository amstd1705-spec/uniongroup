<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AbstractReviewResource\Pages;
use App\Models\AbstractReview;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AbstractReviewResource extends Resource
{
    protected static ?string $model = AbstractReview::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Akademik & Review';

    protected static ?string $navigationLabel = 'Hasil Penilaian';

    protected static ?string $modelLabel = 'Penilaian Reviewer';

    protected static ?string $pluralModelLabel = 'Hasil Penilaian';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isSuperAdmin();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Ringkasan Penilaian')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('abstract_submission_id')
                            ->label('Abstrak')
                            ->relationship('submission', 'title')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\Select::make('reviewer_id')
                            ->label('Reviewer')
                            ->relationship('reviewer', 'name')
                            ->required(),
                        Forms\Components\Select::make('recommendation')
                            ->label('Rekomendasi')
                            ->options(AbstractReview::RECOMMENDATIONS)
                            ->required(),
                        Forms\Components\TextInput::make('originality_score')->label('Originalitas (1–5)')->numeric()->minValue(1)->maxValue(5),
                        Forms\Components\TextInput::make('methodology_score')->label('Metodologi (1–5)')->numeric()->minValue(1)->maxValue(5),
                        Forms\Components\TextInput::make('relevance_score')->label('Relevansi (1–5)')->numeric()->minValue(1)->maxValue(5),
                        Forms\Components\TextInput::make('clarity_score')->label('Kejelasan (1–5)')->numeric()->minValue(1)->maxValue(5),
                        Forms\Components\Textarea::make('comments_for_author')->label('Catatan untuk Penulis')->rows(3)->columnSpanFull(),
                        Forms\Components\Textarea::make('confidential_notes')->label('Catatan Rahasia untuk Komite')->rows(2)->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('reviewed_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('submission.code')
                    ->label('Kode')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('submission.title')
                    ->label('Judul Naskah')
                    ->limit(44)
                    ->searchable(),
                Tables\Columns\TextColumn::make('reviewer.name')
                    ->label('Reviewer')
                    ->searchable(),
                Tables\Columns\TextColumn::make('average')
                    ->label('Rata-rata')
                    ->state(fn (AbstractReview $record): string => $record->averageScore() !== null ? number_format($record->averageScore(), 1) . ' / 5.0' : '—'),
                Tables\Columns\TextColumn::make('recommendation')
                    ->label('Rekomendasi')
                    ->badge()
                    ->formatStateUsing(fn (AbstractReview $record): string => $record->recommendationLabel())
                    ->color(fn (string $state): string => match ($state) {
                        AbstractReview::REC_ACCEPT => 'success',
                        AbstractReview::REC_MINOR_REVISION, AbstractReview::REC_MAJOR_REVISION => 'warning',
                        AbstractReview::REC_REJECT => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('reviewed_at')
                    ->label('Tanggal Review')
                    ->dateTime('d M Y, H:i')
                    ->placeholder('—'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAbstractReviews::route('/'),
            'edit' => Pages\EditAbstractReview::route('/{record}/edit'),
        ];
    }
}
