<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SitePageResource\Pages;
use App\Models\SitePage;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SitePageResource extends Resource
{
    protected static ?string $model = SitePage::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationGroup = 'Pengaturan Website';

    protected static ?string $navigationLabel = 'Halaman Website (37)';

    protected static ?string $modelLabel = 'Halaman Website';

    protected static ?string $pluralModelLabel = 'Halaman Website';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isSuperAdmin();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Header & Identitas Halaman')
                    ->description('Judul, kategori atas (eyebrow), deskripsi pengantar, dan tombol CTA opsional di bagian atas halaman.')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('path')
                            ->label('URL Path')
                            ->prefix('/')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\TextInput::make('section_group')
                            ->label('Grup Menu')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Halaman')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('eyebrow')
                            ->label('Label Atas (Eyebrow)')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('lead')
                            ->label('Deskripsi Pengantar (Hero Lead)')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('cta_label')
                            ->label('Teks Tombol CTA Hero (Opsional)')
                            ->placeholder('Contoh: Daftar Sekarang'),
                        Forms\Components\TextInput::make('cta_href')
                            ->label('Link Tombol CTA Hero (Opsional)')
                            ->placeholder('Contoh: /registration atau https://...'),
                    ]),

                Forms\Components\Section::make('Konten Halaman (Visual Block Editor)')
                    ->description('Edit isi teks, pembicara, komite, tabel jadwal, berita, FAQ, hingga kartu informasi. Blok bisa ditambah, dihapus, dan diurutkan ulang.')
                    ->schema([
                        Forms\Components\Builder::make('blocks')
                            ->label('Daftar Blok Konten')
                            ->collapsible()
                            ->collapsed()
                            ->cloneable()
                            ->reorderableWithButtons()
                            ->addActionLabel('+ Tambah Blok Konten')
                            ->blocks([
                                Forms\Components\Builder\Block::make('prose')
                                    ->label(fn (?array $state): string => 'Paragraf Teks' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-document-text')
                                    ->schema([
                                        Forms\Components\TextInput::make('heading')->label('Judul Bagian (Opsional)'),
                                        Forms\Components\Textarea::make('paragraphs_text')
                                            ->label('Isi Paragraf')
                                            ->helperText('Pisahkan antar paragraf dengan 1 baris kosong (Enter 2x).')
                                            ->rows(6)
                                            ->required(),
                                        Forms\Components\Textarea::make('read_more_text')
                                            ->label('Teks "Read More" (Opsional)')
                                            ->helperText('Jika diisi, akan muncul tombol lipat "Read more" di bawah paragraf.')
                                            ->rows(3),
                                    ]),

                                Forms\Components\Builder\Block::make('notice')
                                    ->label('Kotak Pemberitahuan / Catatan')
                                    ->icon('heroicon-o-information-circle')
                                    ->schema([
                                        Forms\Components\Select::make('tone')
                                            ->label('Gaya Kotak')
                                            ->options([
                                                'info' => 'Catatan Biasa (Biru)',
                                                'important' => 'Penting / Peringatan (Emas)',
                                            ])
                                            ->default('info')
                                            ->required(),
                                        Forms\Components\Textarea::make('text')
                                            ->label('Isi Pemberitahuan')
                                            ->rows(3)
                                            ->required(),
                                    ]),

                                Forms\Components\Builder\Block::make('checklist')
                                    ->label(fn (?array $state): string => 'Daftar Poin / Checklist' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-check-circle')
                                    ->schema([
                                        Forms\Components\TextInput::make('heading')->label('Judul Daftar (Opsional)'),
                                        Forms\Components\TextInput::make('intro')->label('Pengantar Singkat (Opsional)'),
                                        Forms\Components\Textarea::make('items_text')
                                            ->label('Daftar Poin (1 poin per baris)')
                                            ->rows(6)
                                            ->required(),
                                    ]),

                                Forms\Components\Builder\Block::make('cards')
                                    ->label(fn (?array $state): string => 'Kartu Grid / Divisi' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-squares-2x2')
                                    ->schema([
                                        Forms\Components\Grid::make(3)->schema([
                                            Forms\Components\TextInput::make('heading')->label('Judul Bagian (Opsional)')->columnSpan(2),
                                            Forms\Components\Select::make('cols')
                                                ->label('Jumlah Kolom')
                                                ->options(['1' => '1 Kolom', '2' => '2 Kolom', '3' => '3 Kolom', '4' => '4 Kolom'])
                                                ->default('2'),
                                        ]),
                                        Forms\Components\Textarea::make('intro')->label('Pengantar Singkat (Opsional)')->rows(2),
                                        Forms\Components\Repeater::make('items')
                                            ->label('Daftar Kartu')
                                            ->collapsible()
                                            ->collapsed()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Kartu')
                                            ->schema([
                                                Forms\Components\Grid::make(2)->schema([
                                                    Forms\Components\TextInput::make('title')->label('Judul Kartu')->required(),
                                                    Forms\Components\TextInput::make('tag')->label('Tag / Badge (Opsional)'),
                                                ]),
                                                Forms\Components\Textarea::make('text')->label('Deskripsi Kartu')->rows(3)->required(),
                                                Forms\Components\Grid::make(2)->schema([
                                                    Forms\Components\TextInput::make('cta')->label('Label Tautan CTA (Opsional)'),
                                                    Forms\Components\TextInput::make('href')->label('URL Tautan CTA (Opsional)'),
                                                ]),
                                                Forms\Components\Textarea::make('read_more_text')
                                                    ->label('Detail "Read More" (Opsional · 1 poin per baris)')
                                                    ->rows(2),
                                                Forms\Components\Repeater::make('links')
                                                    ->label('Daftar Tautan Tambahan di Kartu (Opsional)')
                                                    ->collapsed()
                                                    ->defaultItems(0)
                                                    ->columns(2)
                                                    ->schema([
                                                        Forms\Components\TextInput::make('label')->label('Label'),
                                                        Forms\Components\TextInput::make('href')->label('URL'),
                                                    ]),
                                                Forms\Components\Repeater::make('members')
                                                    ->label('Anggota Divisi (Khusus Komite, Opsional)')
                                                    ->collapsed()
                                                    ->defaultItems(0)
                                                    ->columns(2)
                                                    ->schema([
                                                        Forms\Components\TextInput::make('name')->label('Nama'),
                                                        Forms\Components\TextInput::make('role')->label('Jabatan / Peran'),
                                                        Forms\Components\TextInput::make('affiliation')->label('Bidang / Institusi'),
                                                        Forms\Components\TextInput::make('photo')->label('Path Foto')->placeholder('images/portraits/member-1.svg'),
                                                    ]),
                                            ]),
                                    ]),

                                Forms\Components\Builder\Block::make('people')
                                    ->label(fn (?array $state): string => 'Profil Pembicara / Komite' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-users')
                                    ->schema([
                                        Forms\Components\Grid::make(2)->schema([
                                            Forms\Components\TextInput::make('heading')->label('Judul Bagian'),
                                            Forms\Components\Toggle::make('slider')->label('Tampilkan sebagai Slider Geser'),
                                        ]),
                                        Forms\Components\Textarea::make('intro')->label('Pengantar Singkat (Opsional)')->rows(2),
                                        Forms\Components\Repeater::make('items')
                                            ->label('Daftar Profil')
                                            ->collapsible()
                                            ->collapsed()
                                            ->itemLabel(fn (array $state): ?string => trim(($state['name'] ?? '') . (! empty($state['role']) ? ' — ' . $state['role'] : '')) ?: 'Profil')
                                            ->schema([
                                                Forms\Components\Grid::make(2)->schema([
                                                    Forms\Components\TextInput::make('name')->label('Nama Lengkap & Gelar')->required(),
                                                    Forms\Components\TextInput::make('role')->label('Peran / Jabatan')->required(),
                                                    Forms\Components\TextInput::make('affiliation')->label('Institusi & Negara')->required(),
                                                    Forms\Components\TextInput::make('photo')->label('Path Foto (images/... atau storage/...)')->placeholder('images/portraits/member-1.svg'),
                                                ]),
                                                Forms\Components\TextInput::make('talk')->label('Judul Paparan / Topik (Opsional)'),
                                                Forms\Components\Textarea::make('read_more')->label('Biografi / Keterangan Tambahan (Opsional)')->rows(2),
                                            ]),
                                    ]),

                                Forms\Components\Builder\Block::make('table')
                                    ->label(fn (?array $state): string => 'Tabel Data / Jadwal / Tarif' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-table-cells')
                                    ->schema([
                                        Forms\Components\TextInput::make('heading')->label('Judul Tabel (Opsional)'),
                                        Forms\Components\TextInput::make('sub')->label('Subjudul (Opsional)'),
                                        Forms\Components\Textarea::make('intro')->label('Pengantar Singkat (Opsional)')->rows(2),
                                        Forms\Components\TextInput::make('head_text')
                                            ->label('Header Kolom (pisahkan dengan tanda | )')
                                            ->placeholder('Kategori | Early Rate | Standard Rate')
                                            ->required(),
                                        Forms\Components\Textarea::make('rows_text')
                                            ->label('Baris Data (1 baris per line, pisahkan kolom dengan | )')
                                            ->rows(6)
                                            ->required(),
                                        Forms\Components\Textarea::make('note')->label('Catatan Bawah Tabel (Opsional)')->rows(2),
                                    ]),

                                Forms\Components\Builder\Block::make('steps')
                                    ->label(fn (?array $state): string => 'Langkah Bernomor' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-list-bullet')
                                    ->schema([
                                        Forms\Components\TextInput::make('heading')->label('Judul Bagian (Opsional)'),
                                        Forms\Components\Repeater::make('items')
                                            ->label('Daftar Langkah')
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Langkah')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')->label('Judul Langkah')->required(),
                                                Forms\Components\Textarea::make('text')->label('Penjelasan')->rows(2)->required(),
                                            ]),
                                    ]),

                                Forms\Components\Builder\Block::make('timeline')
                                    ->label(fn (?array $state): string => 'Linimasa Tanggal' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-clock')
                                    ->schema([
                                        Forms\Components\TextInput::make('heading')->label('Judul Linimasa'),
                                        Forms\Components\Repeater::make('items')
                                            ->label('Daftar Tanggal')
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => trim(($state['date'] ?? '') . ' · ' . ($state['title'] ?? '')))
                                            ->schema([
                                                Forms\Components\Grid::make(2)->schema([
                                                    Forms\Components\TextInput::make('date')->label('Tanggal')->required(),
                                                    Forms\Components\TextInput::make('title')->label('Nama Agenda')->required(),
                                                ]),
                                                Forms\Components\Textarea::make('text')->label('Deskripsi')->rows(2)->required(),
                                                Forms\Components\Toggle::make('highlight')->label('Sorot sebagai Tanggal Utama'),
                                            ]),
                                    ]),

                                Forms\Components\Builder\Block::make('facts')
                                    ->label(fn (?array $state): string => 'Daftar Fakta / Info' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-identification')
                                    ->schema([
                                        Forms\Components\TextInput::make('heading')->label('Judul Bagian'),
                                        Forms\Components\Repeater::make('items')
                                            ->label('Pasangan Label & Nilai')
                                            ->columns(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('label')->label('Label')->required(),
                                                Forms\Components\TextInput::make('value')->label('Nilai / Keterangan')->required(),
                                            ]),
                                    ]),

                                Forms\Components\Builder\Block::make('faq')
                                    ->label(fn (?array $state): string => 'FAQ (Tanya Jawab)' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-question-mark-circle')
                                    ->schema([
                                        Forms\Components\TextInput::make('heading')->label('Judul Bagian FAQ'),
                                        Forms\Components\Repeater::make('items')
                                            ->label('Daftar Pertanyaan')
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['q'] ?? 'Pertanyaan')
                                            ->schema([
                                                Forms\Components\TextInput::make('q')->label('Pertanyaan')->required(),
                                                Forms\Components\Textarea::make('a')->label('Jawaban')->rows(3)->required(),
                                            ]),
                                    ]),

                                Forms\Components\Builder\Block::make('news')
                                    ->label('Daftar Berita & Pengumuman')
                                    ->icon('heroicon-o-newspaper')
                                    ->schema([
                                        Forms\Components\Repeater::make('items')
                                            ->label('Artikel Berita')
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => trim(($state['date'] ?? '') . ' · ' . ($state['title'] ?? '')))
                                            ->schema([
                                                Forms\Components\Grid::make(2)->schema([
                                                    Forms\Components\DatePicker::make('date')->label('Tanggal Terbit')->required(),
                                                    Forms\Components\TextInput::make('tag')->label('Kategori / Tag')->required(),
                                                ]),
                                                Forms\Components\TextInput::make('title')->label('Judul Berita')->required(),
                                                Forms\Components\Textarea::make('summary')->label('Ringkasan')->rows(2)->required(),
                                                Forms\Components\Textarea::make('body')->label('Isi Lengkap ("Read More")')->rows(4)->required(),
                                                Forms\Components\Grid::make(2)->schema([
                                                    Forms\Components\TextInput::make('cta')->label('Label Tautan (Opsional)'),
                                                    Forms\Components\TextInput::make('href')->label('URL Tautan (Opsional)'),
                                                ]),
                                            ]),
                                    ]),

                                Forms\Components\Builder\Block::make('excursion_planner')
                                    ->label(fn (?array $state): string => 'Pilihan Wisata / Excursion Bali' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-globe-asia-australia')
                                    ->schema([
                                        Forms\Components\TextInput::make('heading')->label('Judul Bagian'),
                                        Forms\Components\Textarea::make('intro')->label('Pengantar')->rows(2),
                                        Forms\Components\Repeater::make('items')
                                            ->label('Daftar Destinasi')
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Destinasi')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')->label('Nama Destinasi')->required(),
                                                Forms\Components\Grid::make(2)->schema([
                                                    Forms\Components\TextInput::make('day')->label('Hari')->required(),
                                                    Forms\Components\TextInput::make('duration')->label('Durasi')->required(),
                                                ]),
                                                Forms\Components\Textarea::make('text')->label('Deskripsi')->rows(2)->required(),
                                            ]),
                                    ]),

                                Forms\Components\Builder\Block::make('links')
                                    ->label(fn (?array $state): string => 'Tautan Terkait' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-link')
                                    ->schema([
                                        Forms\Components\TextInput::make('heading')->label('Judul Bagian (Opsional)'),
                                        Forms\Components\Repeater::make('items')
                                            ->label('Daftar Tautan')
                                            ->columns(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('label')->label('Label Tautan')->required(),
                                                Forms\Components\TextInput::make('href')->label('URL (/contact, #form, atau https://...)')->required(),
                                            ]),
                                    ]),

                                Forms\Components\Builder\Block::make('form')
                                    ->label(fn (?array $state): string => 'Formulir Interaktif' . (! empty($state['heading']) ? ' · ' . $state['heading'] : ''))
                                    ->icon('heroicon-o-clipboard-document-list')
                                    ->schema([
                                        Forms\Components\Grid::make(2)->schema([
                                            Forms\Components\Select::make('enquiry_type')
                                                ->label('Jenis Formulir')
                                                ->options([
                                                    'contact' => 'Kontak Umum',
                                                    'committee' => 'Pendaftaran Komite',
                                                    'reviewer' => 'Pendaftaran Reviewer / Komite',
                                                    'speaker' => 'Pendaftaran Pembicara',
                                                    'co-host' => 'Pendaftaran Co-Host',
                                                    'sponsor' => 'Pendaftaran Sponsor',
                                                    'partner' => 'Pendaftaran Partner',
                                                    'host' => 'Host & Co-Host',
                                                ])
                                                ->required(),
                                            Forms\Components\TextInput::make('id')->label('Anchor ID (Opsional)'),
                                        ]),
                                        Forms\Components\TextInput::make('heading')->label('Judul Formulir')->required(),
                                        Forms\Components\Textarea::make('intro')->label('Deskripsi Singkat')->rows(2),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('section_group')
            ->columns([
                Tables\Columns\TextColumn::make('section_group')
                    ->label('Grup Menu')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Halaman')
                    ->weight('bold')
                    ->searchable()
                    ->description(fn (SitePage $record): string => '/' . $record->path),
                Tables\Columns\TextColumn::make('blocks')
                    ->label('Jumlah Blok')
                    ->formatStateUsing(fn (SitePage $record): string => count((array) $record->blocks) . ' blok'),
                Tables\Columns\TextColumn::make('is_customized')
                    ->label('Status Konten')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Diedit Admin' : 'Bawaan')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('section_group')
                    ->label('Grup Menu')
                    ->options([
                        'Halaman Utama' => 'Halaman Utama (News, Contact, Host, Additional)',
                        'Conference Info' => 'Conference Info',
                        'History' => 'History',
                        'Join · Presenter' => 'Join · Presenter',
                        'Join · Attendee' => 'Join · Attendee',
                        'Join · Co-Host' => 'Join · Co-Host',
                        'Join · Sponsor' => 'Join · Sponsor',
                        'Join · Lainnya' => 'Join · Partner & Committee',
                    ]),
                Tables\Filters\TernaryFilter::make('is_customized')
                    ->label('Status Edit')
                    ->trueLabel('Sudah Diedit Admin')
                    ->falseLabel('Masih Bawaan'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Edit Konten'),
                Tables\Actions\Action::make('visit')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (SitePage $record): string => url($record->path), shouldOpenInNewTab: true),
                Tables\Actions\Action::make('resetDefault')
                    ->label('Reset')
                    ->icon('heroicon-o-arrow-path')
                    ->color('danger')
                    ->visible(fn (SitePage $record): bool => $record->is_customized)
                    ->requiresConfirmation()
                    ->modalHeading(fn (SitePage $record): string => "Reset halaman \"{$record->title}\" ke bawaan?")
                    ->action(function (SitePage $record): void {
                        $record->resetToDefault();

                        Notification::make()
                            ->title("Halaman {$record->title} dikembalikan ke konten bawaan")
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSitePages::route('/'),
            'edit' => Pages\EditSitePage::route('/{record}/edit'),
        ];
    }
}
