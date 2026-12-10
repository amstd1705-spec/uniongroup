<?php

namespace App\Support;

use App\Models\AbstractSubmission;
use App\Models\CommitteeMember;
use App\Models\ConferenceJournal;
use App\Models\ConferencePartner;
use App\Models\ConferenceProceeding;
use App\Models\PresentationSchedule;
use App\Models\SitePage;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

/**
 * Central source for the ICSoLT navigation tree and the content pages.
 *
 * - Menu structure:  resources/content/menu.php
 * - Page content:    resources/content/*.php (every file returns [path => page])
 */
class Site
{
    private static ?array $rawMenu = null;
    private static ?array $rawPages = null;

    /** @var array<string, array> */
    private static array $localizedMenu = [];

    /** @var array<string, array> */
    private static array $localizedPages = [];

    private const NON_TRANSLATABLE_KEYS = [
        'path',
        'menu_key',
        'href',
        'cta_href',
        'primary_href',
        'secondary_href',
        'layout',
        'type',
        'tone',
        'enquiry_type',
        'default_partner_role',
        'cols',
        'highlight',
        'photo',
        'logo',
        'image',
        'cover',
        'url_journal',
        'url_current',
        'url_indexing',
        'url_proceedings',
        'e_issn',
        'p_issn',
        'e_isbn',
        'p_isbn',
        'category',
        'profile_link',
        'slider',
        'id',
        'external',
        'enabled',
    ];

    /**
     * Full raw navigation tree (including disabled items) for the Admin Navbar editor.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function rawMenuTree(): array
    {
        try {
            $json = trim((string) SiteSetting::getValue('navbar_menu_json', ''));
            if ($json !== '') {
                $decoded = json_decode($json, true);
                if (is_array($decoded) && $decoded !== []) {
                    return self::normalizeMenuNodes($decoded);
                }
            }
        } catch (Throwable) {
            // Fall back to static menu file before DB is ready
        }

        self::$rawMenu ??= require resource_path('content/menu.php');

        return self::normalizeMenuNodes(self::$rawMenu);
    }

    public static function menu(): array
    {
        $locale = app()->getLocale();

        if (! isset(self::$localizedMenu[$locale])) {
            $enabledOnly = self::filterEnabledMenuNodes(self::rawMenuTree());
            self::$localizedMenu[$locale] = self::translateNode($enabledOnly);
        }

        return self::$localizedMenu[$locale];
    }

    /**
     * Ensure every node has clean label, optional path, enabled flag, and children array.
     *
     * @param  array<int, mixed>  $nodes
     * @return array<int, array<string, mixed>>
     */
    public static function normalizeMenuNodes(array $nodes): array
    {
        $out = [];
        foreach ($nodes as $node) {
            if (! is_array($node)) {
                continue;
            }
            $label = trim((string) ($node['label'] ?? ''));
            if ($label === '') {
                continue;
            }
            $item = [
                'label' => $label,
                'menu_key' => Str::slug($label),
                'enabled' => array_key_exists('enabled', $node) ? (bool) $node['enabled'] : true,
            ];
            $path = isset($node['path']) ? trim((string) $node['path']) : '';
            if ($path !== '') {
                $item['path'] = $path;
            }
            if (! empty($node['children']) && is_array($node['children'])) {
                $children = self::normalizeMenuNodes($node['children']);
                if ($children !== []) {
                    $item['children'] = $children;
                }
            }
            $out[] = $item;
        }

        return $out;
    }

    /**
     * Strip disabled menu items before rendering the public navigation bar.
     *
     * @param  array<int, array<string, mixed>>  $nodes
     * @return array<int, array<string, mixed>>
     */
    private static function filterEnabledMenuNodes(array $nodes): array
    {
        $out = [];
        foreach ($nodes as $node) {
            if (array_key_exists('enabled', $node) && ! $node['enabled']) {
                continue;
            }
            if (! empty($node['children']) && is_array($node['children'])) {
                $node['children'] = self::filterEnabledMenuNodes($node['children']);
                if ($node['children'] === [] && empty($node['path'])) {
                    continue;
                }
            }
            $out[] = $node;
        }

        return $out;
    }

    /** @return array<string, array> raw default content pages loaded from resources/content/pages-*.php */
    public static function rawContentPages(): array
    {
        if (self::$rawPages === null) {
            $pages = [];
            foreach (glob(resource_path('content/pages-*.php')) as $file) {
                $pages += require $file;
            }
            self::$rawPages = $pages;
        }

        return self::$rawPages;
    }

    /** @return array<string, array> every content page keyed by its URL path (no leading slash) */
    public static function pages(): array
    {
        $locale = app()->getLocale();

        if (! isset(self::$localizedPages[$locale])) {
            $basePages = self::applyDynamicSettings(self::rawContentPages());
            $customPages = SitePage::allAsContentArray();

            foreach ($customPages as $path => $customPage) {
                $basePages[$path] = $customPage;
            }

            $basePages = self::appendLivePublishedBlocks($basePages);

            self::$localizedPages[$locale] = self::translateNode($basePages);
        }

        return self::$localizedPages[$locale];
    }

    /**
     * Inject live Show-enabled Committee Members & Accepted Presenters into public pages.
     *
     * @param  array<string, array>  $pages
     * @return array<string, array>
     */
    private static function appendLivePublishedBlocks(array $pages): array
    {
        try {
            // 1. Live Show-enabled Committee & Reviewer roster inside Committee Structure (no duplicate top grid)
            if (isset($pages['conference/committee']) && Schema::hasTable('committee_members')) {
                $visibleCommittee = CommitteeMember::query()
                    ->with('user')
                    ->where('status', CommitteeMember::STATUS_APPROVED)
                    ->where('is_visible', true)
                    ->orderBy('id')
                    ->get();

                foreach ($pages['conference/committee']['blocks'] as $bIdx => $block) {
                    if (($block['type'] ?? null) === 'cards' && ! empty($block['items'])) {
                        foreach ($block['items'] as $cIdx => $card) {
                            $titleLower = strtolower((string) ($card['title'] ?? ''));
                            $matched = $visibleCommittee->filter(function (CommitteeMember $m) use ($titleLower): bool {
                                $div = strtolower((string) $m->division);
                                if (str_contains($titleLower, 'steering')) {
                                    return str_contains($div, 'conference chair')
                                        || str_contains($div, 'co-chair')
                                        || str_contains($div, 'steering')
                                        || str_contains($div, 'advisory');
                                }
                                if (str_contains($titleLower, 'organising')) {
                                    return str_contains($div, 'organising') || str_contains($div, 'operations');
                                }
                                if (str_contains($titleLower, 'scientific')) {
                                    return str_contains($div, 'scientific') && ! $m->isReviewerRole();
                                }
                                if (str_contains($titleLower, 'reviewer')) {
                                    return $m->isReviewerRole();
                                }

                                return false;
                            })->sortBy(function (CommitteeMember $m): int {
                                $div = strtolower((string) $m->division);
                                if (str_contains($div, 'conference chair')) {
                                    return 1;
                                }
                                if (str_contains($div, 'co-chair')) {
                                    return 2;
                                }
                                if (str_contains($div, 'advisory')) {
                                    return 3;
                                }

                                return 10 + (int) $m->id;
                            });

                            $pages['conference/committee']['blocks'][$bIdx]['items'][$cIdx]['members'] = $matched->map(fn (CommitteeMember $m): array => array_filter([
                                'name' => $m->displayName(),
                                'role' => $m->role_title ?: $m->division,
                                'division' => $m->division,
                                'affiliation' => $m->affiliation,
                                'email' => $m->email ?: null,
                                'track' => $m->isReviewerRole() ? ($m->track ?: null) : null,
                                'profile_link' => $m->profile_link ?: null,
                                'bio' => $m->bio ?: null,
                                'photo' => $m->resolvedPhoto(),
                            ], fn ($v) => $v !== null))->values()->all();
                        }
                    }
                }
            }

            // 2. Live Show-enabled Accepted Presenters on /conference/speakers & /conference/tentative-program (100% DB-driven)
            if (Schema::hasTable('abstract_submissions') && Schema::hasColumn('abstract_submissions', 'is_published_public')) {
                $publishedSpeakers = AbstractSubmission::query()
                    ->where('status', AbstractSubmission::STATUS_ACCEPTED)
                    ->where('is_published_public', true)
                    ->with(['author', 'presentationSchedule.room'])
                    ->orderBy('track')
                    ->orderBy('author_name')
                    ->get();

                if (isset($pages['conference/speakers'])) {
                    if ($publishedSpeakers->isNotEmpty()) {
                        $speakerPeople = $publishedSpeakers->values()->map(function (AbstractSubmission $sub, int $idx): array {
                            $sched = $sub->presentationSchedule;
                            $scheduleDayTime = $sched
                                ? ($sched->formattedDate() . ' · ' . $sched->formattedTimeRange() . ' WITA')
                                : $sub->formatLabel();
                            $scheduleRoom = $sched?->room?->name;

                            return [
                                'role' => $sub->track,
                                'name' => $sub->author_name,
                                'affiliation' => $sub->affiliation,
                                'schedule' => $scheduleDayTime,
                                'room' => $scheduleRoom,
                                'talk' => '“' . $sub->title . '”',
                                'photo' => $sub->author?->profile_photo ?: ('images/portraits/member-' . (($idx % 8) + 1) . '.svg'),
                                'read_more' => $sub->abstract_text,
                            ];
                        })->all();

                        array_unshift($pages['conference/speakers']['blocks'], [
                            'type' => 'people',
                            'heading' => 'Confirmed Presenters & Accepted Speakers',
                            'intro' => 'Accepted presenters published by the ICSoLT admin along with their assigned parallel sessions.',
                            'slider' => true,
                            'items' => $speakerPeople,
                        ]);
                    } else {
                        array_unshift($pages['conference/speakers']['blocks'], [
                            'type' => 'notice',
                            'text' => 'Belum ada pembicara yang dipublikasikan. Pembicara akan otomatis tampil di sini setelah admin menyetujui abstrak dan mengaktifkan tombol Show.',
                        ]);
                    }
                }

                if ($publishedSpeakers->isNotEmpty() && isset($pages['conference/tentative-program']) && Schema::hasTable('presentation_schedules')) {
                    $publishedSchedules = PresentationSchedule::query()
                        ->with(['room', 'submission'])
                        ->whereHas('submission', fn ($q) => $q
                            ->where('status', AbstractSubmission::STATUS_ACCEPTED)
                            ->where('is_published_public', true))
                        ->orderBy('presentation_date')
                        ->orderBy('conference_room_id')
                        ->orderBy('start_time')
                        ->get();

                    if ($publishedSchedules->isNotEmpty()) {
                        $rows = $publishedSchedules->map(fn (PresentationSchedule $s): array => [
                            ($s->room?->name ?? '—') . ($s->effectiveSessionChair() ? ' (Chair: ' . $s->effectiveSessionChair() . ')' : ''),
                            $s->formattedDate() . ' · ' . $s->formattedTimeRange(),
                            $s->submission?->author_name . ' (' . ($s->submission?->affiliation ?? '') . ')',
                            $s->submission?->title ?? '',
                        ])->all();

                        array_splice($pages['conference/tentative-program']['blocks'], 1, 0, [[
                            'type' => 'table',
                            'heading' => 'Confirmed Parallel Sessions & Speakers',
                            'intro' => 'Live parallel room schedule published by the organising committee.',
                            'head' => ['Room & Session Chair', 'Date & Slot (WITA)', 'Presenter', 'Presentation Title'],
                            'rows' => $rows,
                        ]]);
                    }
                }
            }
            // 3. Live Show-enabled Host, Co-Host & Academic Partners from conference_partners table
            if (Schema::hasTable('conference_partners')) {
                $visiblePartners = ConferencePartner::query()
                    ->where('is_visible', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();

                $hosts = $visiblePartners->where('category', ConferencePartner::CATEGORY_HOST)->map(fn (ConferencePartner $p) => $p->toPublicCardArray())->values()->all();
                $coHosts = $visiblePartners->where('category', ConferencePartner::CATEGORY_CO_HOST)->map(fn (ConferencePartner $p) => $p->toPublicCardArray())->values()->all();
                $academics = $visiblePartners->where('category', ConferencePartner::CATEGORY_ACADEMIC)->map(fn (ConferencePartner $p) => $p->toPublicCardArray())->values()->all();

                $allGroups = array_values(array_filter([
                    $hosts !== [] ? ['title' => 'Host', 'layout' => 'featured', 'items' => $hosts] : null,
                    $coHosts !== [] ? ['title' => 'Co-Host', 'layout' => 'featured', 'items' => $coHosts] : null,
                    $academics !== [] ? ['title' => 'Academic Partners', 'layout' => 'grid', 'items' => $academics] : null,
                ]));

                $targetGroupMap = [
                    'host-and-co-host' => $allGroups,
                    'join/partner' => $allGroups,
                    'join/partner/host' => $hosts !== [] ? [['title' => 'Host', 'layout' => 'featured', 'items' => $hosts]] : [],
                    'join/partner/co-host' => $coHosts !== [] ? [['title' => 'Co-Host', 'layout' => 'featured', 'items' => $coHosts]] : [],
                    'join/partner/academic-partner' => $academics !== [] ? [['title' => 'Academic Partners', 'layout' => 'grid', 'items' => $academics]] : [],
                ];

                foreach ($targetGroupMap as $pPath => $liveGroups) {
                    if (! isset($pages[$pPath]['blocks'])) {
                        continue;
                    }
                    foreach ($pages[$pPath]['blocks'] as $bIdx => $block) {
                        if (($block['type'] ?? null) === 'partners') {
                            $pages[$pPath]['blocks'][$bIdx]['groups'] = $liveGroups;
                        }
                    }
                }
            }

            // 4. Live Journals Directory (/journal) from conference_journals table
            if (isset($pages['journal']) && Schema::hasTable('conference_journals')) {
                $liveJournals = ConferenceJournal::query()
                    ->where('is_visible', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->map(fn (ConferenceJournal $j) => $j->toPublicArray())
                    ->values()
                    ->all();

                $injected = false;
                foreach ($pages['journal']['blocks'] as $bIdx => $block) {
                    if (($block['type'] ?? null) === 'journal_directory') {
                        $pages['journal']['blocks'][$bIdx]['items'] = $liveJournals;
                        $injected = true;
                    }
                }
                if (! $injected) {
                    array_unshift($pages['journal']['blocks'], ['type' => 'journal_directory', 'items' => $liveJournals]);
                }
            }

            // 5. Live Proceedings Directory (/proceedings) from conference_proceedings table
            if (isset($pages['proceedings']) && Schema::hasTable('conference_proceedings')) {
                $liveProceedings = ConferenceProceeding::query()
                    ->where('is_visible', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->map(fn (ConferenceProceeding $pr) => $pr->toPublicArray())
                    ->values()
                    ->all();

                $injected = false;
                foreach ($pages['proceedings']['blocks'] as $bIdx => $block) {
                    if (($block['type'] ?? null) === 'proceeding_directory') {
                        $pages['proceedings']['blocks'][$bIdx]['items'] = $liveProceedings;
                        $injected = true;
                    }
                }
                if (! $injected) {
                    array_unshift($pages['proceedings']['blocks'], ['type' => 'proceeding_directory', 'items' => $liveProceedings]);
                }
            }
        } catch (Throwable) {
            // Ignore during early boot before migrations run
        }

        return $pages;
    }

    public static function clearCache(): void
    {
        self::$localizedMenu = [];
        self::$localizedPages = [];
    }

    /**
     * Overlay live Super Admin website settings onto content pages before translation.
     *
     * @param  array<string, array>  $pages
     * @return array<string, array>
     */
    private static function applyDynamicSettings(array $pages): array
    {
        $s = SiteSetting::allValues();
        $waUrl = SiteSetting::whatsappUrl('Hello ' . $s['site_short_name'] . ' Secretariat, I would like to ask about venue and accommodation.');

        // 1. Contact page
        if (isset($pages['contact']['blocks'][0]['items'])) {
            $contactFacts = [
                ['Email', $s['contact_email']],
                ['WhatsApp / Phone', $s['contact_phone']],
                ['Location', $s['contact_address']],
                ['Response time', $s['contact_response_time']],
            ];
            if ($s['instagram_url'] !== '') {
                $contactFacts[] = ['Instagram', $s['instagram_url']];
            }
            if ($s['linkedin_url'] !== '') {
                $contactFacts[] = ['LinkedIn', $s['linkedin_url']];
            }
            if ($s['youtube_url'] !== '') {
                $contactFacts[] = ['YouTube', $s['youtube_url']];
            }
            $pages['contact']['blocks'][0]['items'] = $contactFacts;
        }

        // 2. Dates of Importance page
        if (isset($pages['conference/dates-of-importance']['blocks'][0]['items'])) {
            $dates = [
                $s['abstract_deadline_label'],
                $s['acceptance_notice_label'],
                $s['early_registration_label'],
                $s['camera_ready_label'],
                $s['conference_dates_label'],
            ];
            foreach ($dates as $idx => $dateLabel) {
                if (isset($pages['conference/dates-of-importance']['blocks'][0]['items'][$idx])) {
                    $pages['conference/dates-of-importance']['blocks'][0]['items'][$idx]['date'] = $dateLabel;
                }
            }
        }

        // 3. Venue page
        if (isset($pages['conference/venue'])) {
            if (isset($pages['conference/venue']['blocks'][0]['items'])) {
                $pages['conference/venue']['blocks'][0]['items'] = [
                    ['Destination', $s['destination']],
                    ['Conference area', $s['venue_area']],
                    ['Conference dates', $s['conference_dates_label']],
                    ['Format', $s['conference_format']],
                    ['Specific venue', $s['venue_specific']],
                    ['Secretariat WhatsApp', $s['contact_phone']],
                ];
            }
            if (isset($pages['conference/venue']['blocks'][2]['items'][2]['href'])) {
                $pages['conference/venue']['blocks'][2]['items'][2]['href'] = $waUrl;
            }
        }

        // 4. Payment Info pages (bank details & early registration date)
        foreach (['conference/payment-info', 'join/attendee/payment-info'] as $paymentPath) {
            if (! isset($pages[$paymentPath]['blocks'])) {
                continue;
            }
            foreach ($pages[$paymentPath]['blocks'] as $bIdx => $block) {
                if (($block['type'] ?? null) === 'facts' && ($block['heading'] ?? '') === 'Bank account details') {
                    $pages[$paymentPath]['blocks'][$bIdx]['items'] = [
                        ['Account name', $s['bank_account_holder']],
                        ['Bank name and branch', $s['bank_name']],
                        ['Account number / IBAN', $s['bank_account_number']],
                        ['SWIFT / BIC code', $s['bank_swift_code'] ?: 'Provided on the official invoice only'],
                    ];
                }
            }
        }

        // 5. Attendee Fee & Co-Host Fee tables
        if (isset($pages['join/attendee/attendee-fee']['blocks'][0]['rows'])) {
            $pages['join/attendee/attendee-fee']['blocks'][0]['head'] = [
                'Category',
                'Early rate (until ' . $s['early_registration_label'] . ')',
                'Standard rate',
            ];
            $pages['join/attendee/attendee-fee']['blocks'][0]['rows'] = [
                ['In-person attendee', 'US$ ' . $s['fee_attendee_early'], 'US$ ' . $s['fee_attendee_standard']],
                ['Virtual attendee', 'US$ ' . $s['fee_virtual_attendee_early'], 'US$ ' . $s['fee_virtual_attendee_standard']],
            ];
        }

        if (isset($pages['join/co-host/co-host-fee']['blocks'][1]['rows'])) {
            $pages['join/co-host/co-host-fee']['blocks'][1]['head'] = [
                'Category',
                'Early rate (until ' . $s['early_registration_label'] . ')',
                'Standard rate',
            ];
            $pages['join/co-host/co-host-fee']['blocks'][1]['rows'] = [
                ['In-person presenter', 'US$ ' . $s['fee_presenter_early'], 'US$ ' . $s['fee_presenter_standard']],
                ['In-person attendee', 'US$ ' . $s['fee_attendee_early'], 'US$ ' . $s['fee_attendee_standard']],
                ['Virtual presenter', 'US$ ' . $s['fee_virtual_presenter_early'], 'US$ ' . $s['fee_virtual_presenter_standard']],
                ['Virtual attendee', 'US$ ' . $s['fee_virtual_attendee_early'], 'US$ ' . $s['fee_virtual_attendee_standard']],
            ];
        }

        // 6. Presenter Fee table
        if (isset($pages['join/presenter/presenter-fee']['blocks'][0]['rows'])) {
            $pages['join/presenter/presenter-fee']['blocks'][0]['head'] = [
                'Category',
                'Early rate (until ' . $s['early_registration_label'] . ')',
                'Standard rate',
            ];
            $pages['join/presenter/presenter-fee']['blocks'][0]['rows'] = [
                ['In-person presenter', 'US$ ' . $s['fee_presenter_early'], 'US$ ' . $s['fee_presenter_standard']],
                ['Student presenter', 'US$ ' . $s['fee_student_early'], 'US$ ' . $s['fee_student_standard']],
                ['Virtual presenter', 'US$ ' . $s['fee_virtual_presenter_early'], 'US$ ' . $s['fee_virtual_presenter_standard']],
            ];
        }

        // 7. Global recursive replacement for default dates, email, phone & WhatsApp across all non-customized content pages
        $waBase = SiteSetting::whatsappUrl();
        $replacements = [
            '19–21 August 2027' => $s['conference_dates_label'],
            '19–21 Aug 2027' => $s['conference_dates_short'],
            '30 April 2027' => $s['abstract_deadline_label'],
            '21 May 2027' => $s['acceptance_notice_label'],
            '15 June 2027' => $s['early_registration_label'],
            '10 July 2027' => $s['camera_ready_label'],
            'secretariat@icsolt-conference.org' => $s['contact_email'],
            'https://wa.me/628113802027' => $waBase,
            '+62 811-380-2027' => $s['contact_phone'],
        ];

        $pages = self::replaceTokensRecursively($pages, $replacements);

        return $pages;
    }

    /**
     * @param  array<string, string>  $replacements
     */
    private static function replaceTokensRecursively(mixed $value, array $replacements): mixed
    {
        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $value[$k] = self::replaceTokensRecursively($v, $replacements);
            }

            return $value;
        }

        if (is_string($value)) {
            return strtr($value, $replacements);
        }

        return $value;
    }

    public static function page(string $path): ?array
    {
        return self::pages()[trim($path, '/')] ?? null;
    }

    public static function routeName(string $path): string
    {
        return 'page.' . str_replace('/', '.', trim($path, '/'));
    }

    /** Turn a menu/content href into a full URL. */
    public static function href(?string $href): string
    {
        if ($href === null || $href === '') {
            return '#';
        }
        if (preg_match('#^(https?:|mailto:|tel:|\#)#', $href)) {
            return $href;
        }
        if ($href === '/') {
            return route('home');
        }

        return url($href);
    }

    /**
     * Find the chain of menu nodes leading to $path (top-level ancestor first).
     *
     * @return array<int, array>
     */
    public static function trail(string $path, ?array $nodes = null): array
    {
        $path = trim($path, '/');
        foreach ($nodes ?? self::menu() as $node) {
            if (isset($node['path']) && trim($node['path'], '/') === $path) {
                return [$node];
            }
            if (! empty($node['children'])) {
                $found = self::trail($path, $node['children']);
                if ($found) {
                    return [$node, ...$found];
                }
            }
        }

        return [];
    }

    /** Whether a menu node (or any descendant) matches the given path. */
    public static function contains(array $node, string $path): bool
    {
        $path = trim($path, '/');
        if (isset($node['path']) && trim($node['path'], '/') === $path) {
            return true;
        }
        foreach ($node['children'] ?? [] as $child) {
            if (self::contains($child, $path)) {
                return true;
            }
        }

        return false;
    }

    private static function translateNode(mixed $node, ?string $key = null): mixed
    {
        if (is_array($node)) {
            $result = [];
            if (isset($node['label']) && is_string($node['label']) && ! isset($node['menu_key'])) {
                $result['menu_key'] = Str::slug($node['label']);
            }
            foreach ($node as $k => $v) {
                if (is_string($k) && in_array($k, self::NON_TRANSLATABLE_KEYS, true)) {
                    $result[$k] = $v;
                    continue;
                }
                if ($k === 'date' && is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
                    $result[$k] = $v;
                    continue;
                }
                $result[$k] = self::translateNode($v, is_string($k) ? $k : null);
            }

            return $result;
        }

        if (is_string($node) && trim($node) !== '') {
            if (
                preg_match('/^US\$\s*\d+$/', $node)
                || preg_match('/^\d{2}:\d{2}\s*[–-]\s*\d{2}:\d{2}$/', $node)
                || $node === '—'
                || filter_var($node, FILTER_VALIDATE_EMAIL)
            ) {
                return $node;
            }

            return __($node);
        }

        return $node;
    }
}
