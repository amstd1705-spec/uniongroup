<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Models\User;
use App\Support\Site;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class WebsiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Pengaturan Website';

    protected static ?string $navigationLabel = 'Informasi Website';

    protected static ?string $title = 'Pengaturan Informasi Website';

    protected static ?string $slug = 'website-settings';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.website-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isSuperAdmin();
    }

    public function mount(): void
    {
        $this->form->fill(SiteSetting::allValues());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Pengaturan Website')
                    ->persistTabInQueryString()
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Identitas & Beranda')
                            ->icon('heroicon-o-home')
                            ->schema([
                                Forms\Components\Section::make('Identitas Konferensi')
                                    ->description('Tampil di judul halaman, bagian Hero Beranda, dan Footer website.')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('site_short_name')
                                            ->label('Nama Singkat Konferensi')
                                            ->placeholder('ICSoLT 2027')
                                            ->required(),
                                        Forms\Components\TextInput::make('site_edition_year')
                                            ->label('Tahun Edisi')
                                            ->placeholder('2027')
                                            ->maxLength(10)
                                            ->required(),
                                        Forms\Components\TextInput::make('site_full_name')
                                            ->label('Nama Lengkap Konferensi')
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('hero_eyebrow')
                                            ->label('Label Atas Hero (Eyebrow)')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('hero_subtitle')
                                            ->label('Subjudul Hero Beranda')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('conference_theme')
                                            ->label('Tema Konferensi')
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Tentang ICSoLT & Footer')
                                    ->columns(1)
                                    ->schema([
                                        Forms\Components\Textarea::make('about_paragraph_1')
                                            ->label('Paragraf Tentang ICSoLT (1)')
                                            ->rows(3),
                                        Forms\Components\Textarea::make('about_paragraph_2')
                                            ->label('Paragraf Tentang ICSoLT (2)')
                                            ->rows(3),
                                        Forms\Components\Textarea::make('footer_tagline')
                                            ->label('Deskripsi Singkat di Footer')
                                            ->rows(2),
                                        Forms\Components\TextInput::make('footer_copyright')
                                            ->label('Teks Hak Cipta Footer'),
                                        Forms\Components\TextInput::make('footer_disclaimer')
                                            ->label('Catatan Kaki Footer'),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Tanggal & Countdown')
                            ->icon('heroicon-o-calendar-days')
                            ->schema([
                                Forms\Components\Section::make('Tanggal Pelaksanaan Konferensi')
                                    ->description('Mengubah tanggal di sini otomatis memperbarui Hero Beranda, Bar Atas, Strip Tanggal Penting, dan halaman Dates of Importance.')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\DatePicker::make('conference_start_date')
                                            ->label('Tanggal Mulai Konferensi')
                                            ->live()
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::syncConferenceDateLabels($get, $set))
                                            ->required(),
                                        Forms\Components\DatePicker::make('conference_end_date')
                                            ->label('Tanggal Selesai Konferensi')
                                            ->live()
                                            ->afterStateUpdated(fn (Get $get, Set $set) => self::syncConferenceDateLabels($get, $set))
                                            ->required(),
                                        Forms\Components\TextInput::make('conference_dates_label')
                                            ->label('Teks Tanggal Lengkap (Hero & Halaman)')
                                            ->helperText('Otomatis terisi dari tanggal mulai & selesai, tetap bisa diedit manual.')
                                            ->required(),
                                        Forms\Components\TextInput::make('conference_dates_short')
                                            ->label('Teks Tanggal Singkat (Strip Tanggal)')
                                            ->required(),
                                        Forms\Components\TextInput::make('dates_status_note')
                                            ->label('Keterangan Status Tanggal')
                                            ->placeholder('confirmed dates / provisional dates'),
                                        Forms\Components\TextInput::make('program_day_1_date')
                                            ->label('Label Tanggal Hari 1 (Program)'),
                                        Forms\Components\TextInput::make('program_day_2_date')
                                            ->label('Label Tanggal Hari 2 (Program)'),
                                        Forms\Components\TextInput::make('program_day_3_date')
                                            ->label('Label Tanggal Hari 3 (Program)'),
                                    ]),

                                Forms\Components\Section::make('Batas Waktu (Deadlines) & Countdown Timer')
                                    ->description('Tanggal Batas Abstrak menggerakkan Countdown Timer di Beranda secara otomatis.')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\DatePicker::make('abstract_deadline_date')
                                            ->label('Tanggal Batas Abstrak (Countdown Timer)')
                                            ->live()
                                            ->afterStateUpdated(function (?string $state, Set $set): void {
                                                if (! $state) {
                                                    return;
                                                }
                                                $date = Carbon::parse($state);
                                                $set('abstract_deadline_label', $date->format('j F Y'));
                                                $set('abstract_deadline_short', $date->format('j M Y'));
                                            })
                                            ->required(),
                                        Forms\Components\TextInput::make('abstract_deadline_label')
                                            ->label('Teks Batas Abstrak (Lengkap)')
                                            ->required(),
                                        Forms\Components\TextInput::make('abstract_deadline_short')
                                            ->label('Teks Batas Abstrak (Singkat)')
                                            ->required(),
                                        Forms\Components\TextInput::make('acceptance_notice_label')
                                            ->label('Tanggal Pemberitahuan Penerimaan (LOA)')
                                            ->required(),
                                        Forms\Components\TextInput::make('early_registration_label')
                                            ->label('Batas Registrasi Awal / Early Bird (Lengkap)')
                                            ->required(),
                                        Forms\Components\TextInput::make('early_registration_short')
                                            ->label('Batas Registrasi Awal (Singkat)')
                                            ->required(),
                                        Forms\Components\TextInput::make('camera_ready_label')
                                            ->label('Batas Makalah Final / Camera-Ready (Lengkap)')
                                            ->required(),
                                        Forms\Components\TextInput::make('camera_ready_short')
                                            ->label('Batas Makalah Final (Singkat)')
                                            ->required(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Lokasi & Venue')
                            ->icon('heroicon-o-map-pin')
                            ->schema([
                                Forms\Components\Section::make('Informasi Lokasi & Tempat Acara')
                                    ->description('Tampil di Hero Beranda, Seksi Venue Beranda, dan halaman Venue.')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('destination')
                                            ->label('Kota / Destinasi Utama')
                                            ->placeholder('Bali, Indonesia')
                                            ->required(),
                                        Forms\Components\TextInput::make('venue_area')
                                            ->label('Kawasan / Area Venue')
                                            ->placeholder('Nusa Dua')
                                            ->required(),
                                        Forms\Components\TextInput::make('venue_area_note')
                                            ->label('Catatan Area di Hero')
                                            ->placeholder('proposed venue: Nusa Dua'),
                                        Forms\Components\TextInput::make('venue_specific')
                                            ->label('Nama Gedung / Hotel Resmi')
                                            ->placeholder('Bali Nusa Dua Convention Center (BNDCC)'),
                                        Forms\Components\TextInput::make('conference_format')
                                            ->label('Format Pelaksanaan')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('venue_heading')
                                            ->label('Judul Seksi Venue di Beranda')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('venue_description')
                                            ->label('Deskripsi Venue di Beranda')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Kontak & Sosial')
                            ->icon('heroicon-o-phone')
                            ->schema([
                                Forms\Components\Section::make('Kontak Sekretariat')
                                    ->description('Otomatis memperbarui link Email & tombol WhatsApp di Navbar, Beranda, Footer, halaman Contact, Venue, dan Portal Peserta.')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('contact_email')
                                            ->label('Email Sekretariat Resmi')
                                            ->email()
                                            ->required(),
                                        Forms\Components\TextInput::make('contact_phone')
                                            ->label('Nomor Telepon / WhatsApp (Tampilan)')
                                            ->placeholder('+62 811-380-2027')
                                            ->required(),
                                        Forms\Components\TextInput::make('whatsapp_number')
                                            ->label('Nomor WhatsApp untuk Link wa.me (Angka Saja)')
                                            ->helperText('Awali dengan kode negara tanpa tanda +, misal: 628113802027')
                                            ->required(),
                                        Forms\Components\TextInput::make('contact_address')
                                            ->label('Alamat / Lokasi Sekretariat')
                                            ->required(),
                                        Forms\Components\TextInput::make('contact_response_time')
                                            ->label('Estimasi Waktu Respon')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('contact_email_note')
                                            ->label('Catatan Kontak di Footer')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('utility_bar_text')
                                            ->label('Teks Bar Atas Website (Opsional)')
                                            ->helperText('Kosongkan agar otomatis mengikuti Tanggal Konferensi + Destinasi.')
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Tautan Media Sosial (Opsional)')
                                    ->description('Jika diisi, tautan akan otomatis muncul di Footer dan halaman Contact.')
                                    ->columns(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('instagram_url')
                                            ->label('URL Instagram')
                                            ->url()
                                            ->placeholder('https://instagram.com/...'),
                                        Forms\Components\TextInput::make('linkedin_url')
                                            ->label('URL LinkedIn')
                                            ->url()
                                            ->placeholder('https://linkedin.com/...'),
                                        Forms\Components\TextInput::make('youtube_url')
                                            ->label('URL YouTube')
                                            ->url()
                                            ->placeholder('https://youtube.com/...'),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Biaya & Rekening Bank')
                            ->icon('heroicon-o-banknotes')
                            ->schema([
                                Forms\Components\Section::make('Tarif Registrasi Publik (USD)')
                                    ->description('Tampil di tabel Participation Options di Beranda dan halaman Fee.')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('fee_presenter_early')->label('In-Person Presenter · Early (USD)')->numeric()->prefix('US$')->required(),
                                        Forms\Components\TextInput::make('fee_presenter_standard')->label('In-Person Presenter · Standard (USD)')->numeric()->prefix('US$')->required(),
                                        Forms\Components\TextInput::make('fee_student_early')->label('Student Presenter · Early (USD)')->numeric()->prefix('US$')->required(),
                                        Forms\Components\TextInput::make('fee_student_standard')->label('Student Presenter · Standard (USD)')->numeric()->prefix('US$')->required(),
                                        Forms\Components\TextInput::make('fee_attendee_early')->label('In-Person Attendee · Early (USD)')->numeric()->prefix('US$')->required(),
                                        Forms\Components\TextInput::make('fee_attendee_standard')->label('In-Person Attendee · Standard (USD)')->numeric()->prefix('US$')->required(),
                                        Forms\Components\TextInput::make('fee_virtual_presenter_early')->label('Virtual Presenter · Early (USD)')->numeric()->prefix('US$')->required(),
                                        Forms\Components\TextInput::make('fee_virtual_presenter_standard')->label('Virtual Presenter · Standard (USD)')->numeric()->prefix('US$')->required(),
                                        Forms\Components\TextInput::make('fee_virtual_attendee_early')->label('Virtual Attendee · Early (USD)')->numeric()->prefix('US$')->required(),
                                        Forms\Components\TextInput::make('fee_virtual_attendee_standard')->label('Virtual Attendee · Standard (USD)')->numeric()->prefix('US$')->required(),
                                    ]),

                                Forms\Components\Section::make('Rekening Bank Sekretariat')
                                    ->description('Tampil di Slip Tagihan Portal Peserta dan halaman Payment Info.')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('bank_name')
                                            ->label('Nama Bank & Cabang')
                                            ->required(),
                                        Forms\Components\TextInput::make('bank_account_number')
                                            ->label('Nomor Rekening / IBAN')
                                            ->required(),
                                        Forms\Components\TextInput::make('bank_account_holder')
                                            ->label('Atas Nama Rekening')
                                            ->required(),
                                        Forms\Components\TextInput::make('bank_swift_code')
                                            ->label('Kode SWIFT / BIC'),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Beranda, Abstrak & Registrasi')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Ringkasan Program 3 Hari & CTA Penutup Beranda')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('home_program_day1_title')->label('Judul Program Hari 1'),
                                        Forms\Components\TextInput::make('home_program_day1_desc')->label('Ringkasan Program Hari 1'),
                                        Forms\Components\TextInput::make('home_program_day2_title')->label('Judul Program Hari 2'),
                                        Forms\Components\TextInput::make('home_program_day2_desc')->label('Ringkasan Program Hari 2'),
                                        Forms\Components\TextInput::make('home_program_day3_title')->label('Judul Program Hari 3'),
                                        Forms\Components\TextInput::make('home_program_day3_desc')->label('Ringkasan Program Hari 3'),
                                        Forms\Components\TextInput::make('home_closing_heading')->label('Judul CTA Bawah Beranda'),
                                        Forms\Components\TextInput::make('home_closing_text')->label('Deskripsi CTA Bawah Beranda'),
                                    ]),

                                Forms\Components\Section::make('Halaman Kirim Abstrak (/abstract-submission)')
                                    ->schema([
                                        Forms\Components\TextInput::make('abstract_page_heading')->label('Judul Halaman Abstrak'),
                                        Forms\Components\Textarea::make('abstract_page_lead')->label('Pengantar Halaman Abstrak')->rows(2),
                                        Forms\Components\Textarea::make('abstract_guidance_lines')
                                            ->label('Poin Panduan Pengiriman (1 poin per baris)')
                                            ->rows(5),
                                    ]),

                                Forms\Components\Section::make('Halaman Registrasi (/registration)')
                                    ->schema([
                                        Forms\Components\TextInput::make('registration_page_heading')->label('Judul Halaman Registrasi'),
                                        Forms\Components\Textarea::make('registration_page_lead')->label('Pengantar Halaman Registrasi')->rows(2),
                                        Forms\Components\Textarea::make('registration_notice_text')->label('Catatan Penting di Bawah Paket')->rows(2),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        SiteSetting::setMany($state);
        Site::clearCache();

        Notification::make()
            ->title('Pengaturan website berhasil disimpan')
            ->body('Perubahan langsung aktif di situs publik dan portal peserta.')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('previewWebsite')
                ->label('Lihat Website')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url('/', shouldOpenInNewTab: true),
            Action::make('resetDefaults')
                ->label('Reset ke Default')
                ->icon('heroicon-o-arrow-path')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Reset semua pengaturan ke nilai bawaan?')
                ->modalDescription('Semua informasi website (tanggal, kontak, lokasi, tarif, dan rekening) akan dikembalikan ke data awal.')
                ->action(function (): void {
                    SiteSetting::query()->delete();
                    SiteSetting::clearCache();
                    Site::clearCache();
                    $this->form->fill(SiteSetting::allValues());

                    Notification::make()
                        ->title('Pengaturan dikembalikan ke bawaan')
                        ->success()
                        ->send();
                }),
        ];
    }

    private static function syncConferenceDateLabels(Get $get, Set $set): void
    {
        $startRaw = $get('conference_start_date');
        $endRaw = $get('conference_end_date');

        if (! $startRaw) {
            return;
        }

        $start = Carbon::parse($startRaw);
        $end = $endRaw ? Carbon::parse($endRaw) : $start->copy();

        if ($end->lt($start)) {
            $end = $start->copy();
        }

        if ($start->isSameMonth($end) && $start->isSameYear($end)) {
            $label = $start->isSameDay($end)
                ? $start->format('j F Y')
                : sprintf('%d–%d %s', $start->day, $end->day, $start->format('F Y'));
            $short = $start->isSameDay($end)
                ? $start->format('j M Y')
                : sprintf('%d–%d %s', $start->day, $end->day, $start->format('M Y'));
        } else {
            $label = $start->format('j F') . ' – ' . $end->format('j F Y');
            $short = $start->format('j M') . ' – ' . $end->format('j M Y');
        }

        $set('conference_dates_label', $label);
        $set('conference_dates_short', $short);
        $set('site_edition_year', $start->format('Y'));
        $set('program_day_1_date', $start->format('j F'));
        $set('program_day_2_date', $start->copy()->addDay()->format('j F'));
        $set('program_day_3_date', $start->copy()->addDays(2)->format('j F'));
    }
}
