<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SiteSetting extends Model
{
    public const CACHE_KEY = 'icsolt_site_settings_v1';

    protected $fillable = [
        'key',
        'value',
    ];

    /** @var array<string, mixed>|null */
    private static ?array $memoryCache = null;

    /**
     * Default values matching the current ICSoLT 2027 website so everything works out-of-the-box.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            // 1. Identitas & Hero Beranda
            'site_short_name' => 'ICSoLT 2027',
            'site_edition_year' => '2027',
            'site_full_name' => 'International Conference on Social Sciences, Language, and Tourism',
            'hero_eyebrow' => 'Proposed international conference · Hybrid participation',
            'hero_subtitle' => 'Listening across disciplines. Rethinking communities, communication and responsible travel.',
            'conference_theme' => '“Living Heritage, Inclusive Societies and Responsible Futures”',
            'about_paragraph_1' => 'Social structures shape whose voices are heard. Language carries memory, identity and knowledge. Tourism changes places and livelihoods. ICSoLT brings these fields into dialogue so research can attend to the people and contexts behind them.',
            'about_paragraph_2' => 'The proposed programme welcomes rigorous empirical studies, critical perspectives and practice-based work. We particularly value contributions that connect disciplines without losing sight of local histories and lived experience.',
            'footer_tagline' => 'An interdisciplinary meeting for researchers, educators, practitioners and communities shaping more inclusive, thoughtful futures.',
            'footer_copyright' => '© 2027 ICSoLT · International Conference on Social Sciences, Language, and Tourism',
            'footer_disclaimer' => 'Dates, venue, speakers and rates are provisional and subject to confirmation.',

            // 2. Tanggal Penting & Countdown
            'conference_start_date' => '2027-08-19',
            'conference_end_date' => '2027-08-21',
            'conference_dates_label' => '19–21 August 2027',
            'conference_dates_short' => '19–21 Aug 2027',
            'dates_status_note' => 'provisional dates',
            'abstract_deadline_date' => '2027-04-30',
            'abstract_deadline_label' => '30 April 2027',
            'abstract_deadline_short' => '30 Apr 2027',
            'acceptance_notice_label' => '21 May 2027',
            'early_registration_label' => '15 June 2027',
            'early_registration_short' => '15 Jun 2027',
            'camera_ready_label' => '10 July 2027',
            'camera_ready_short' => '10 Jul 2027',
            'program_day_1_date' => '19 August',
            'program_day_2_date' => '20 August',
            'program_day_3_date' => '21 August',

            // 3. Lokasi & Venue
            'destination' => 'Bali, Indonesia',
            'venue_area' => 'Nusa Dua',
            'venue_area_note' => 'proposed venue: Nusa Dua',
            'venue_specific' => 'To be confirmed by the organising committee',
            'conference_format' => 'Hybrid: in-person in Bali and live virtual participation',
            'venue_heading' => 'A proposed gathering in Nusa Dua',
            'venue_description' => 'Bali, Indonesia is the proposed host destination for the in-person programme, with virtual access planned to support participation across time zones. Nusa Dua is under consideration as the conference area; a specific venue and accommodation arrangements have not been confirmed.',

            // 4. Kontak & Sosial
            'contact_email' => 'secretariat@icsolt-conference.org',
            'contact_email_note' => 'Sample contact address: replace with a verified organiser email before launch. Event details remain subject to confirmation.',
            'contact_phone' => '+62 811-380-2027',
            'whatsapp_number' => '628113802027',
            'contact_address' => 'Bali, Indonesia',
            'contact_response_time' => 'We aim to reply within a few working days',
            'utility_bar_text' => '',
            'instagram_url' => '',
            'linkedin_url' => '',
            'youtube_url' => '',

            // 5. Biaya Registrasi (USD) & Rekening Bank
            'fee_presenter_early' => '320',
            'fee_presenter_standard' => '390',
            'fee_student_early' => '220',
            'fee_student_standard' => '270',
            'fee_attendee_early' => '190',
            'fee_attendee_standard' => '240',
            'fee_virtual_presenter_early' => '160',
            'fee_virtual_presenter_standard' => '200',
            'fee_virtual_attendee_early' => '95',
            'fee_virtual_attendee_standard' => '120',
            'bank_name' => 'Bank BNI',
            'bank_account_number' => '1705 2027 8890',
            'bank_account_holder' => 'Panitia ICSoLT 2027 Indonesia',
            'bank_swift_code' => 'BNINIDJA',

            // 6. Halaman Khusus (Beranda, Abstract Submission, Registration)
            'home_closing_heading' => 'Bring your research to the table.',
            'home_closing_text' => 'Contribute an abstract or follow the proposed conference updates.',
            'home_program_day1_title' => 'Welcome & shared foundations',
            'home_program_day1_desc' => 'Opening plenary · Parallel research sessions · Welcome reception',
            'home_program_day2_title' => 'Methods, language & place',
            'home_program_day2_desc' => 'Keynote conversation · Track sessions · Research exchange',
            'home_program_day3_title' => 'Practice & responsible futures',
            'home_program_day3_desc' => 'Applied panels · Closing plenary · Publication and next steps',
            'abstract_page_heading' => 'Share your research with ICSoLT',
            'abstract_page_lead' => 'Prepare a concise, original abstract that makes its research question, approach and contribution clear. The form below demonstrates the proposed submission fields; it is not connected to a submission system.',
            'abstract_guidance_lines' => "Choose one primary track and a concise, informative title.\nWrite an original abstract of 150–250 words in academic English.\nIdentify the research question, approach, contribution and track relevance.\nIndicate your preferred presentation format; allocation is subject to review.\nRemove identifying information if a future review process requires anonymisation.",
            'registration_page_heading' => 'Choose how you would like to take part',
            'registration_page_lead' => 'Review the indicative planning categories below. Final registration fees, inclusions, payment methods and terms have not been announced.',
            'registration_notice_text' => 'Registration is not open. Do not send payment or personal information through this preview website.',
        ];
    }

    /**
     * Load all settings merged with defaults. Safe even before the table is migrated.
     *
     * @return array<string, string>
     */
    public static function allValues(): array
    {
        if (self::$memoryCache !== null) {
            return self::$memoryCache;
        }

        $defaults = self::defaults();

        try {
            $stored = Cache::remember(self::CACHE_KEY, 3600, function (): array {
                if (! Schema::hasTable('site_settings')) {
                    return [];
                }

                return self::query()
                    ->pluck('value', 'key')
                    ->map(fn ($val) => $val === null ? '' : (string) $val)
                    ->all();
            });
        } catch (Throwable) {
            $stored = [];
        }

        $merged = $defaults;
        foreach ($stored as $key => $val) {
            if ($val !== '' || in_array($key, ['utility_bar_text', 'instagram_url', 'linkedin_url', 'youtube_url'], true)) {
                $merged[$key] = $val;
            }
        }

        return self::$memoryCache = $merged;
    }

    public static function getValue(string $key, ?string $fallback = null): string
    {
        $all = self::allValues();

        return $all[$key] ?? ($fallback ?? '');
    }

    /**
     * Save multiple settings at once and flush caches.
     *
     * @param  array<string, mixed>  $values
     */
    public static function setMany(array $values): void
    {
        $allowedKeys = array_keys(self::defaults());

        foreach ($values as $key => $value) {
            if (! in_array($key, $allowedKeys, true)) {
                continue;
            }

            self::updateOrCreate(
                ['key' => $key],
                ['value' => is_scalar($value) ? trim((string) $value) : '']
            );
        }

        self::clearCache();
    }

    public static function clearCache(): void
    {
        self::$memoryCache = null;
        Cache::forget(self::CACHE_KEY);
    }

    public static function whatsappUrl(?string $message = null): string
    {
        $digits = preg_replace('/\D+/', '', self::getValue('whatsapp_number', '628113802027'));
        if ($digits === '') {
            $digits = '628113802027';
        }

        $url = 'https://wa.me/' . $digits;

        if ($message !== null && $message !== '') {
            $url .= '?text=' . rawurlencode($message);
        }

        return $url;
    }

    public static function utilityBarSummary(): string
    {
        $custom = trim(self::getValue('utility_bar_text'));
        if ($custom !== '') {
            return $custom;
        }

        $dates = __(self::getValue('conference_dates_label'));
        $dest = __(self::getValue('destination'));
        $prefix = __('Proposed edition');

        return "{$prefix} · {$dates} · {$dest}";
    }

    public static function countdownIsoDeadline(): string
    {
        $date = trim(self::getValue('abstract_deadline_date', '2027-04-30'));
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = '2027-04-30';
        }

        return "{$date}T23:59:59+08:00";
    }
}
