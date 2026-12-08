<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentInvoiceResource\Pages;
use App\Models\PaymentInvoice;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentInvoiceResource extends Resource
{
    protected static ?string $model = PaymentInvoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Keuangan';

    protected static ?string $navigationLabel = 'Tagihan & Pembayaran';

    protected static ?string $modelLabel = 'Tagihan Pembayaran';

    protected static ?string $pluralModelLabel = 'Tagihan & Pembayaran';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isFilamentUser();
    }

    public static function getNavigationBadge(): ?string
    {
        $pending = PaymentInvoice::where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Pembayar')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('invoice_number')
                            ->label('Nomor Tagihan')
                            ->placeholder('Otomatis (INV-2027-XXXX)')
                            ->maxLength(32)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('user_id')
                            ->label('Akun Peserta (Opsional)')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('payer_name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('payer_email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone_whatsapp')
                            ->label('Nomor HP / WhatsApp')
                            ->tel()
                            ->maxLength(40),
                        Forms\Components\TextInput::make('affiliation')
                            ->label('Institusi / Afiliasi')
                            ->maxLength(255),
                    ]),

                Forms\Components\Section::make('Nominal & Kode Unik Transfer')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('category')
                            ->label('Kategori Partisipasi')
                            ->options(PaymentInvoice::categoryOptions())
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (?string $state, Set $set, Get $get): void {
                                if (! $state || ! isset(PaymentInvoice::CATEGORIES[$state])) {
                                    return;
                                }
                                $meta = PaymentInvoice::CATEGORIES[$state];
                                $set('amount_usd', $meta['usd']);
                                $set('base_amount_idr', $meta['idr']);
                                $unique = (int) ($get('unique_code') ?: PaymentInvoice::generateUniqueCode());
                                $set('unique_code', $unique);
                                $set('total_amount_idr', $meta['idr'] + $unique);
                            }),
                        Forms\Components\Select::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->options(PaymentInvoice::PAYMENT_METHODS)
                            ->default('bank_transfer')
                            ->required(),
                        Forms\Components\TextInput::make('amount_usd')
                            ->label('Referensi Tarif (USD)')
                            ->numeric()
                            ->prefix('US$')
                            ->default(320)
                            ->required(),
                        Forms\Components\TextInput::make('base_amount_idr')
                            ->label('Nominal Dasar (IDR)')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(5120000)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Set $set, Get $get) => $set('total_amount_idr', (int) $state + (int) $get('unique_code')))
                            ->required(),
                        Forms\Components\TextInput::make('unique_code')
                            ->label('Kode Unik (3 Digit)')
                            ->numeric()
                            ->minValue(100)
                            ->maxValue(999)
                            ->default(fn () => PaymentInvoice::generateUniqueCode())
                            ->helperText('Ditambahkan ke nominal dasar agar pencocokan mutasi bank lebih akurat.')
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Set $set, Get $get) => $set('total_amount_idr', (int) $get('base_amount_idr') + (int) $state))
                            ->required(),
                        Forms\Components\TextInput::make('total_amount_idr')
                            ->label('Total Transfer Termasuk Kode Unik (IDR)')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled()
                            ->dehydrated(),
                    ]),

                Forms\Components\Section::make('Konfirmasi & Verifikasi Keuangan')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status Pembayaran')
                            ->options(PaymentInvoice::STATUSES)
                            ->default(PaymentInvoice::STATUS_UNPAID)
                            ->required(),
                        Forms\Components\TextInput::make('transfer_reference')
                            ->label('Nomor Referensi Transfer')
                            ->maxLength(120),
                        Forms\Components\DatePicker::make('transfer_date')
                            ->label('Tanggal Transfer'),
                        Forms\Components\Textarea::make('proof_note')
                            ->label('Catatan Bukti dari Peserta')
                            ->rows(2)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('finance_notes')
                            ->label('Catatan Tim Keuangan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('No. Tagihan')
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('payer_name')
                    ->label('Pembayar')
                    ->searchable()
                    ->description(fn (PaymentInvoice $record): string => (string) ($record->affiliation ?: $record->payer_email)),
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->formatStateUsing(fn (PaymentInvoice $record): string => $record->categoryLabel())
                    ->toggleable(),
                Tables\Columns\TextColumn::make('unique_code')
                    ->label('Kode Unik')
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn ($state): string => str_pad((string) $state, 3, '0', STR_PAD_LEFT))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount_idr')
                    ->label('Total Transfer')
                    ->formatStateUsing(fn (PaymentInvoice $record): string => $record->formattedTotalIdr())
                    ->description(fn (PaymentInvoice $record): string => 'US$ ' . number_format((int) $record->amount_usd))
                    ->sortable(),
                Tables\Columns\TextColumn::make('transfer_reference')
                    ->label('Ref. Transfer')
                    ->placeholder('Belum dikonfirmasi')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (PaymentInvoice $record): string => $record->statusLabel())
                    ->color(fn (string $state): string => match ($state) {
                        PaymentInvoice::STATUS_VERIFIED => 'success',
                        PaymentInvoice::STATUS_PENDING_VERIFICATION => 'warning',
                        PaymentInvoice::STATUS_REJECTED => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('verified_at')
                    ->label('Diverifikasi')
                    ->dateTime('d M Y, H:i')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(PaymentInvoice::STATUSES),
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori')
                    ->options(PaymentInvoice::categoryOptions()),
            ])
            ->actions([
                Tables\Actions\Action::make('verify')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (PaymentInvoice $record): bool => $record->status !== PaymentInvoice::STATUS_VERIFIED)
                    ->form([
                        Forms\Components\Textarea::make('finance_notes')
                            ->label('Catatan Verifikasi')
                            ->default(fn (PaymentInvoice $record): string => "Mutasi terkonfirmasi sesuai kode unik {$record->formattedUniqueCode()}.")
                            ->rows(2),
                    ])
                    ->action(function (PaymentInvoice $record, array $data): void {
                        $record->update([
                            'status' => PaymentInvoice::STATUS_VERIFIED,
                            'verified_by' => auth()->id(),
                            'verified_at' => now(),
                            'finance_notes' => $data['finance_notes'] ?? $record->finance_notes,
                        ]);

                        Notification::make()
                            ->title("Pembayaran {$record->invoice_number} terverifikasi")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (PaymentInvoice $record): bool => $record->status === PaymentInvoice::STATUS_PENDING_VERIFICATION)
                    ->form([
                        Forms\Components\Textarea::make('finance_notes')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->rows(2),
                    ])
                    ->action(function (PaymentInvoice $record, array $data): void {
                        $record->update([
                            'status' => PaymentInvoice::STATUS_REJECTED,
                            'verified_by' => auth()->id(),
                            'verified_at' => now(),
                            'finance_notes' => $data['finance_notes'],
                        ]);

                        Notification::make()
                            ->title("Konfirmasi {$record->invoice_number} ditolak")
                            ->warning()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user() instanceof User && auth()->user()->isSuperAdmin()),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentInvoices::route('/'),
            'create' => Pages\CreatePaymentInvoice::route('/create'),
            'edit' => Pages\EditPaymentInvoice::route('/{record}/edit'),
        ];
    }
}
