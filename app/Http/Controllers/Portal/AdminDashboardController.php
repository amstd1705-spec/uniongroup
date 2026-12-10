<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AbstractSubmission;
use App\Models\CommitteeMember;
use App\Models\ConferenceJournal;
use App\Models\ConferencePartner;
use App\Models\ConferenceProceeding;
use App\Models\ConferenceRoom;
use App\Models\PaymentInvoice;
use App\Models\PresentationSchedule;
use App\Models\PublicEnquiry;
use App\Models\SitePage;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\AvatarUpload;
use App\Support\ConferenceMailer;
use App\Support\PageBlockCodec;
use App\Support\Site;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'ringkasan');
        $allowedTabs = ['ringkasan', 'abstrak', 'jadwal', 'reviewer', 'komite', 'partner', 'publikasi', 'news', 'pesan', 'keuangan', 'pengguna', 'pengaturan', 'navbar', 'halaman'];
        if (! in_array($tab, $allowedTabs, true)) {
            $tab = 'ringkasan';
        }

        $stats = [
            'abstracts_total' => AbstractSubmission::count(),
            'awaiting_assign' => AbstractSubmission::where('status', AbstractSubmission::STATUS_SUBMITTED)->count(),
            'awaiting_approval' => AbstractSubmission::where('status', AbstractSubmission::STATUS_REVIEWED)->count(),
            'accepted_total' => AbstractSubmission::where('status', AbstractSubmission::STATUS_ACCEPTED)->count(),
            'published_speakers' => AbstractSubmission::where('status', AbstractSubmission::STATUS_ACCEPTED)->where('is_published_public', true)->count(),
            'scheduled_total' => PresentationSchedule::count(),
            'rooms_total' => ConferenceRoom::count(),
            'reviewer_pending' => CommitteeMember::onlyReviewers()->where('status', CommitteeMember::STATUS_PENDING)->count(),
            'reviewer_total' => CommitteeMember::onlyReviewers()->count(),
            'committee_pending' => CommitteeMember::onlyCommittee()->where('status', CommitteeMember::STATUS_PENDING)->count(),
            'committee_total' => CommitteeMember::onlyCommittee()->count(),
            'partners_total' => ConferencePartner::count(),
            'partners_visible' => ConferencePartner::where('is_visible', true)->count(),
            'journals_total' => ConferenceJournal::count(),
            'proceedings_total' => ConferenceProceeding::count(),
            'enquiries_new' => PublicEnquiry::where('status', PublicEnquiry::STATUS_NEW)->count(),
            'enquiries_total' => PublicEnquiry::count(),
            'pending_invoices' => PaymentInvoice::where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)->count(),
            'verified_revenue' => (int) PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)->sum('total_amount_idr'),
            'users_total' => User::count(),
            'pages_total' => SitePage::count(),
            'pages_customized' => SitePage::where('is_customized', true)->count(),
        ];

        $viewData = [
            'tab' => $tab,
            'stats' => $stats,
            'tracks' => AbstractSubmission::TRACKS,
            'formats' => AbstractSubmission::FORMATS,
            'statuses' => AbstractSubmission::STATUSES,
            'roles' => User::ROLES,
            'reviewers' => User::where('role', User::ROLE_REVIEWER)->orderBy('name')->get(),
            'rooms' => ConferenceRoom::with(['schedules.submission'])->orderBy('code')->get(),
        ];

        if ($tab === 'ringkasan') {
            $viewData['recentSubmissions'] = AbstractSubmission::query()
                ->with(['reviewer', 'latestReview', 'presentationSchedule.room'])
                ->orderByRaw("CASE WHEN status IN ('submitted', 'reviewed') THEN 0 ELSE 1 END")
                ->latest('submitted_at')
                ->take(8)
                ->get();
            $viewData['pendingInvoices'] = PaymentInvoice::query()
                ->where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)
                ->latest('updated_at')
                ->take(6)
                ->get();
        } elseif ($tab === 'abstrak') {
            $statusFilter = (string) $request->query('status', '');
            $trackFilter = (string) $request->query('track', '');
            $search = trim((string) $request->query('q', ''));

            $q = AbstractSubmission::query()
                ->with(['reviewer', 'latestReview', 'presentationSchedule.room', 'approver']);

            if ($statusFilter !== '') {
                $q->where('status', $statusFilter);
            }
            if ($trackFilter !== '') {
                $q->where('track', $trackFilter);
            }
            if ($search !== '') {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('author_name', 'like', "%{$search}%")
                        ->orWhere('affiliation', 'like', "%{$search}%");
                });
            }

            $viewData['submissions'] = $q
                ->orderByRaw("CASE WHEN status = 'reviewed' THEN 0 WHEN status = 'submitted' THEN 1 WHEN status = 'under_review' THEN 2 ELSE 3 END")
                ->latest('submitted_at')
                ->get();
            $viewData['statusFilter'] = $statusFilter;
            $viewData['trackFilter'] = $trackFilter;
            $viewData['search'] = $search;
            $viewData['userDirectory'] = $this->buildUserDirectory();
        } elseif ($tab === 'jadwal') {
            $search = trim((string) $request->query('q', ''));
            $viewData['search'] = $search;
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $viewData['rooms'] = $viewData['rooms']->map(function (ConferenceRoom $room) use ($needle) {
                    $roomMatches = str_contains(mb_strtolower($room->name . ' ' . $room->code . ' ' . $room->track . ' ' . ($room->session_chair ?? '') . ' ' . ($room->location ?? '')), $needle);
                    if ($roomMatches) {
                        return $room;
                    }
                    $matchedSchedules = $room->schedules->filter(function (PresentationSchedule $sched) use ($needle): bool {
                        $hay = mb_strtolower(implode(' ', [
                            $sched->submission?->author_name ?? '',
                            $sched->submission?->code ?? '',
                            $sched->submission?->title ?? '',
                            $sched->submission?->affiliation ?? '',
                            $sched->session_chair ?? '',
                            $sched->session_label ?? '',
                        ]));

                        return str_contains($hay, $needle);
                    })->values();

                    $room->setRelation('schedules', $matchedSchedules);

                    return $matchedSchedules->isNotEmpty() ? $room : null;
                })->filter()->values();
            }
            $viewData['unscheduledAccepted'] = AbstractSubmission::query()
                ->where('status', AbstractSubmission::STATUS_ACCEPTED)
                ->whereDoesntHave('presentationSchedule')
                ->orderBy('track')
                ->orderBy('author_name')
                ->get();
        } elseif ($tab === 'reviewer' || $tab === 'komite') {
            $isReviewerTab = $tab === 'reviewer';
            $statusFilter = (string) $request->query('status', '');
            $search = trim((string) $request->query('q', ''));
            $q = ($isReviewerTab ? CommitteeMember::onlyReviewers() : CommitteeMember::onlyCommittee())
                ->with(['user', 'approver']);
            if ($statusFilter !== '') {
                $q->where('status', $statusFilter);
            }
            if ($search !== '') {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('affiliation', 'like', "%{$search}%")
                        ->orWhere('division', 'like', "%{$search}%")
                        ->orWhere('role_title', 'like', "%{$search}%")
                        ->orWhere('track', 'like', "%{$search}%");
                });
            }
            $viewData['committeeMembers'] = $q
                ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'approved' THEN 1 ELSE 2 END")
                ->latest()
                ->get();
            $viewData['panelMode'] = $tab;
            $viewData['statusFilter'] = $statusFilter;
            $viewData['search'] = $search;
            $viewData['committeeDivisions'] = $isReviewerTab
                ? CommitteeMember::REVIEWER_DIVISIONS
                : CommitteeMember::COMMITTEE_DIVISIONS;
            $viewData['userDirectory'] = $this->buildUserDirectory();
        } elseif ($tab === 'partner') {
            $categoryFilter = (string) $request->query('category', '');
            $search = trim((string) $request->query('q', ''));
            $q = ConferencePartner::query()->with(['enquiry', 'creator']);
            if ($categoryFilter !== '') {
                $q->where('category', $categoryFilter);
            }
            if ($search !== '') {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('role_label', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%");
                });
            }
            $viewData['partners'] = $q
                ->orderByRaw("CASE WHEN category = 'host' THEN 0 WHEN category = 'co_host' THEN 1 ELSE 2 END")
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
            $viewData['categoryFilter'] = $categoryFilter;
            $viewData['search'] = $search;
            $viewData['partnerCategories'] = ConferencePartner::CATEGORIES;
            $viewData['partnerCounts'] = [
                'host' => ConferencePartner::where('category', ConferencePartner::CATEGORY_HOST)->count(),
                'co_host' => ConferencePartner::where('category', ConferencePartner::CATEGORY_CO_HOST)->count(),
                'academic_partner' => ConferencePartner::where('category', ConferencePartner::CATEGORY_ACADEMIC)->count(),
            ];
        } elseif ($tab === 'publikasi') {
            $subTab = (string) $request->query('sub', 'journals');
            if (! in_array($subTab, ['journals', 'proceedings'], true)) {
                $subTab = 'journals';
            }
            $categoryFilter = (string) $request->query('category', '');
            $search = trim((string) $request->query('q', ''));

            $jq = ConferenceJournal::query()->orderBy('is_visible')->orderBy('sort_order')->orderByDesc('id');
            if ($subTab === 'journals' && $categoryFilter !== '') {
                $jq->where('category', $categoryFilter);
            }
            if ($subTab === 'journals' && $search !== '') {
                $jq->where(function ($sub) use ($search) {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('abbreviation', 'like', "%{$search}%")
                        ->orWhere('publisher', 'like', "%{$search}%")
                        ->orWhere('e_issn', 'like', "%{$search}%")
                        ->orWhere('p_issn', 'like', "%{$search}%");
                });
            }

            $pq = ConferenceProceeding::query()->orderBy('is_visible')->orderBy('sort_order')->orderByDesc('id');
            if ($subTab === 'proceedings' && $search !== '') {
                $pq->where(function ($sub) use ($search) {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('abbreviation', 'like', "%{$search}%")
                        ->orWhere('conference_name', 'like', "%{$search}%")
                        ->orWhere('publisher', 'like', "%{$search}%")
                        ->orWhere('e_isbn', 'like', "%{$search}%")
                        ->orWhere('p_isbn', 'like', "%{$search}%");
                });
            }

            $viewData['pubSubTab'] = $subTab;
            $viewData['categoryFilter'] = $categoryFilter;
            $viewData['search'] = $search;
            $viewData['journalCategories'] = ConferenceJournal::CATEGORIES;
            $viewData['journals'] = $jq->get();
            $viewData['proceedings'] = $pq->get();
        } elseif ($tab === 'news') {
            $newsPage = $this->loadNewsSitePage();
            $blocks = is_array($newsPage->blocks) ? $newsPage->blocks : [];
            $galleryItems = [];
            $articleItems = [];
            foreach ($blocks as $b) {
                if (($b['type'] ?? null) === 'gallery') {
                    $galleryItems = array_values((array) ($b['items'] ?? []));
                } elseif (($b['type'] ?? null) === 'news') {
                    $articleItems = array_values((array) ($b['items'] ?? []));
                }
            }
            $viewData['newsPage'] = $newsPage;
            $viewData['newsSubTab'] = in_array($request->query('sub'), ['gallery', 'articles'], true) ? $request->query('sub') : 'gallery';
            $viewData['galleryItems'] = $galleryItems;
            $viewData['articleItems'] = $articleItems;
        } elseif ($tab === 'pesan') {
            $typeFilter = (string) $request->query('type', '');
            $statusFilter = (string) $request->query('status', '');
            $search = trim((string) $request->query('q', ''));
            $q = PublicEnquiry::query()->with('handler');
            if ($typeFilter !== '') {
                $q->where('enquiry_type', $typeFilter);
            }
            if ($statusFilter !== '') {
                $q->where('status', $statusFilter);
            }
            if ($search !== '') {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('organisation', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            }
            $viewData['enquiries'] = $q
                ->orderByRaw("CASE WHEN status = 'new' THEN 0 WHEN status = 'in_progress' THEN 1 ELSE 2 END")
                ->latest()
                ->get();
            $viewData['typeFilter'] = $typeFilter;
            $viewData['statusFilter'] = $statusFilter;
            $viewData['search'] = $search;
            $viewData['enquiryTypes'] = PublicEnquiry::TYPES;
            $viewData['enquiryStatuses'] = PublicEnquiry::STATUSES;
        } elseif ($tab === 'keuangan') {
            $statusFilter = (string) $request->query('status', '');
            $search = trim((string) $request->query('q', ''));

            $q = PaymentInvoice::query()->with(['user', 'verifier']);
            if ($statusFilter !== '') {
                $q->where('status', $statusFilter);
            }
            if ($search !== '') {
                $q->where(function ($sub) use ($search) {
                    $sub->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('payer_name', 'like', "%{$search}%")
                        ->orWhere('payer_email', 'like', "%{$search}%")
                        ->orWhere('unique_code', 'like', "%{$search}%")
                        ->orWhere('transfer_reference', 'like', "%{$search}%");
                });
            }

            $viewData['invoices'] = $q
                ->orderByRaw("CASE WHEN status = 'pending_verification' THEN 0 WHEN status = 'unpaid' THEN 1 ELSE 2 END")
                ->latest('updated_at')
                ->get();
            $viewData['statusFilter'] = $statusFilter;
            $viewData['search'] = $search;
            $viewData['categories'] = PaymentInvoice::categoriesWithLiveRates();
            $viewData['methods'] = PaymentInvoice::PAYMENT_METHODS;
            $viewData['participants'] = User::where('role', User::ROLE_PESERTA)->orderBy('name')->get();
        } elseif ($tab === 'pengguna') {
            $roleFilter = (string) $request->query('role', '');
            $search = trim((string) $request->query('q', ''));
            $q = User::query()->orderBy('role')->orderBy('name');
            if ($roleFilter !== '') {
                $q->where('role', $roleFilter);
            }
            if ($search !== '') {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            }
            $viewData['users'] = $q->get();
            $viewData['roleFilter'] = $roleFilter;
            $viewData['search'] = $search;
        } elseif ($tab === 'pengaturan') {
            $viewData['settings'] = SiteSetting::allValues();
            $viewData['subTab'] = (string) $request->query('section', 'identitas');
        } elseif ($tab === 'navbar') {
            $viewData['navbarTree'] = Site::rawMenuTree();
            $viewData['navbarIsCustom'] = trim((string) SiteSetting::getValue('navbar_menu_json', '')) !== '';
            $viewData['availablePaths'] = array_merge(
                ['/' => '/ (Beranda)', '/abstract-submission' => '/abstract-submission', '/registration' => '/registration'],
                collect(Site::rawContentPages())->mapWithKeys(fn (array $p, string $path) => [$path => '/' . $path . ' · ' . ($p['title'] ?? $path)])->all()
            );
        } elseif ($tab === 'halaman') {
            if (SitePage::count() === 0) {
                SitePage::syncFromContentFiles(false);
            }
            $groupFilter = (string) $request->query('group', '');
            $search = trim((string) $request->query('q', ''));
            $q = SitePage::query()->orderBy('section_group')->orderBy('title');
            if ($groupFilter !== '') {
                $q->where('section_group', $groupFilter);
            }
            if ($search !== '') {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('path', 'like', "%{$search}%");
                });
            }
            $viewData['sitePages'] = $q->get();
            $viewData['pageGroups'] = SitePage::query()->select('section_group')->distinct()->orderBy('section_group')->pluck('section_group');
            $viewData['groupFilter'] = $groupFilter;
            $viewData['search'] = $search;
        }

        return view('portal.admin.index', $viewData);
    }

    // ---------------------------------------------------------------- Abstracts & Reviews

    public function storeAbstract(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'author_name' => ['required', 'string', 'max:255'],
            'author_email' => ['required', 'email', 'max:255'],
            'phone_whatsapp' => ['required', 'string', 'max:40'],
            'affiliation' => ['required', 'string', 'max:255'],
            'co_authors' => ['nullable', 'string', 'max:1000'],
            'track' => ['required', 'string', 'max:180'],
            'presentation_format' => ['required', 'in:in_person_oral,in_person_poster,virtual_live'],
            'title' => ['required', 'string', 'max:220'],
            'abstract_text' => ['required', 'string', 'min:40', 'max:4000'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'reviewer_id' => ['nullable', 'exists:users,id'],
        ]);

        $submittedEmail = strtolower(trim($validated['author_email']));
        if (! empty($validated['user_id'])) {
            $linkedUserId = (int) $validated['user_id'];
        } else {
            $authorUser = User::firstOrCreate(
                ['email' => $submittedEmail],
                [
                    'name' => $validated['author_name'],
                    'role' => User::ROLE_PESERTA,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $linkedUserId = $authorUser->id;
        }

        $sub = AbstractSubmission::create([
            'user_id' => $linkedUserId,
            'author_name' => $validated['author_name'],
            'author_email' => $submittedEmail,
            'phone_whatsapp' => $validated['phone_whatsapp'],
            'affiliation' => $validated['affiliation'],
            'co_authors' => AbstractSubmission::normalizeCoAuthors($validated['co_authors'] ?? null),
            'track' => $validated['track'],
            'presentation_format' => $validated['presentation_format'],
            'title' => $validated['title'],
            'abstract_text' => $validated['abstract_text'],
            'keywords' => $validated['keywords'] ?? null,
            'reviewer_id' => $validated['reviewer_id'] ?: null,
            'status' => ! empty($validated['reviewer_id'])
                ? AbstractSubmission::STATUS_UNDER_REVIEW
                : AbstractSubmission::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('portal.admin', ['tab' => 'abstrak'])
            ->with('portal_success', "Abstrak {$sub->code} berhasil ditambahkan.");
    }

    public function assignReviewer(Request $request, AbstractSubmission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'reviewer_id' => ['required', 'exists:users,id'],
        ]);

        $reviewer = User::findOrFail($validated['reviewer_id']);
        $reviewerTrack = CommitteeMember::query()
            ->where(function ($q) use ($reviewer) {
                $q->where('user_id', $reviewer->id)
                    ->orWhere('email', $reviewer->email);
            })
            ->whereNotNull('track')
            ->where('track', '!=', '')
            ->value('track');

        if ($reviewerTrack && $submission->track !== $reviewerTrack) {
            return back()->withErrors([
                'reviewer_id' => "Penugasan ditolak: {$reviewer->name} terdaftar di {$reviewerTrack}, sedangkan naskah {$submission->code} berada di {$submission->track}.",
            ]);
        }

        $submission->update([
            'reviewer_id' => $validated['reviewer_id'],
            'status' => AbstractSubmission::STATUS_UNDER_REVIEW,
        ]);

        return back()->with('portal_success', "Reviewer {$reviewer->name} ditugaskan untuk {$submission->code}. Naskah kini masuk meja penilaian Reviewer.");
    }

    public function finalDecision(Request $request, AbstractSubmission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:accepted,revision_required,rejected'],
            'super_admin_notes' => ['nullable', 'string', 'max:2000'],
            'is_published_public' => ['nullable', 'boolean'],
        ]);

        $isAccepted = $validated['decision'] === AbstractSubmission::STATUS_ACCEPTED;
        $publishPublic = $isAccepted ? $request->boolean('is_published_public', (bool) $submission->is_published_public) : false;

        $submission->update([
            'status' => $validated['decision'],
            'is_published_public' => $publishPublic,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'super_admin_notes' => $validated['super_admin_notes'] ?? null,
        ]);

        $autoScheduleNote = '';

        // Automatically assign a Room & next sequential time slot when Super Admin approves (ACC / OK)!
        if ($isAccepted && ! $submission->presentationSchedule()->exists()) {
            $room = ConferenceRoom::where('is_active', true)
                ->where('track', $submission->track)
                ->orderBy('code')
                ->first()
                ?? ConferenceRoom::where('is_active', true)->orderBy('code')->first();

            if ($room) {
                $date = SiteSetting::getValue('conference_start_date', '2027-08-19');
                $duration = max(5, (int) $room->slot_duration_minutes);
                $break = max(0, (int) $room->break_between_slots_minutes);

                $lastInRoom = PresentationSchedule::where('conference_room_id', $room->id)
                    ->whereDate('presentation_date', $date)
                    ->orderByDesc('end_time')
                    ->first();

                $slotStart = $lastInRoom
                    ? Carbon::parse($lastInRoom->end_time)->addMinutes($break)
                    : Carbon::parse('08:00:00');
                $slotEnd = $slotStart->copy()->addMinutes($duration);
                $order = $lastInRoom ? ((int) $lastInRoom->slot_order + 1) : 1;

                PresentationSchedule::create([
                    'conference_room_id' => $room->id,
                    'abstract_submission_id' => $submission->id,
                    'presentation_date' => $date,
                    'start_time' => $slotStart->format('H:i:s'),
                    'end_time' => $slotEnd->format('H:i:s'),
                    'slot_order' => $order,
                    'session_label' => 'Sesi 1 · Pagi',
                    'scheduled_by' => $request->user()->id,
                ]);

                $autoScheduleNote = " & otomatis terjadwal di {$room->name} ({$slotStart->format('H.i')}–{$slotEnd->format('H.i')})";
            }
        }

        Site::clearCache();

        return back()->with('portal_success', "Keputusan final {$submission->code} disimpan: {$submission->fresh()->statusLabel()}{$autoScheduleNote}.");
    }

    public function updateAbstract(Request $request, AbstractSubmission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'affiliation' => ['required', 'string', 'max:255'],
            'co_authors' => ['nullable', 'string', 'max:1000'],
            'track' => ['required', 'string', 'max:180'],
            'title' => ['required', 'string', 'max:220'],
            'phone_whatsapp' => ['required', 'string', 'max:40'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $updateData = collect($validated)->except('profile_photo')->all();
        $updateData['co_authors'] = AbstractSubmission::normalizeCoAuthors($updateData['co_authors'] ?? null);
        $submission->update($updateData);

        if ($request->hasFile('profile_photo')) {
            $author = $submission->author;
            if (! $author && $submission->author_email) {
                $author = User::where('email', $submission->author_email)->first();
            }
            if ($author) {
                AvatarUpload::delete($author->profile_photo);
                $photoPath = AvatarUpload::store($request->file('profile_photo'), 'user-' . $author->id);
                $author->update(['profile_photo' => $photoPath]);
                CommitteeMember::where('user_id', $author->id)->update(['photo' => $photoPath]);
            }
        }

        Site::clearCache();

        return back()->with('portal_success', "Data speaker & naskah {$submission->code} berhasil diperbarui.");
    }

    public function toggleAbstractVisibility(AbstractSubmission $submission): RedirectResponse
    {
        if ($submission->status !== AbstractSubmission::STATUS_ACCEPTED) {
            return back()->withErrors(['visibility' => 'Hanya naskah berstatus Diterima (OK) yang dapat ditampilkan di website publik.']);
        }

        $next = ! (bool) $submission->is_published_public;
        $submission->update(['is_published_public' => $next]);
        Site::clearCache();

        return back()->with(
            'portal_success',
            $next
                ? "{$submission->author_name} ({$submission->code}) sekarang TAMPIL (Show) di halaman publik Speakers & Program."
                : "{$submission->author_name} ({$submission->code}) disembunyikan (Hide) dari website publik."
        );
    }

    // ---------------------------------------------------------------- Committee & Reviewer Applications

    public function storeCommittee(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'academic_title' => ['nullable', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'affiliation' => ['required', 'string', 'max:255'],
            'division' => ['required', 'string', 'max:120'],
            'role_title' => ['required', 'string', 'max:160'],
            'track' => ['nullable', 'string', 'max:255'],
            'profile_link' => ['nullable', 'url', 'max:500'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_visible' => ['nullable', 'boolean'],
            'create_reviewer_account' => ['nullable', 'boolean'],
        ]);

        $userId = ! empty($validated['user_id']) ? (int) $validated['user_id'] : null;
        $createdNewAccount = false;

        if (! $userId && $request->boolean('create_reviewer_account')) {
            $existing = User::where('email', $validated['email'])->first();
            if ($existing) {
                $userId = $existing->id;
            } else {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'role' => User::ROLE_REVIEWER,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]);
                $userId = $user->id;
                $createdNewAccount = true;
            }
        }

        $linkedUser = $userId ? User::find($userId) : null;
        $photoPath = $linkedUser?->profile_photo ?: ('images/portraits/member-' . random_int(1, 8) . '.svg');

        if ($request->hasFile('photo')) {
            $photoPath = AvatarUpload::store($request->file('photo'), 'committee-' . ($userId ?: 'new'));
            if ($linkedUser) {
                AvatarUpload::delete($linkedUser->profile_photo);
                $linkedUser->update(['profile_photo' => $photoPath]);
            }
        }

        $member = CommitteeMember::create([
            'user_id' => $userId,
            'academic_title' => trim((string) ($validated['academic_title'] ?? '')) ?: null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'affiliation' => $validated['affiliation'],
            'division' => $validated['division'],
            'role_title' => $validated['role_title'],
            'track' => $validated['track'] ?? null,
            'profile_link' => trim((string) ($validated['profile_link'] ?? '')) ?: null,
            'bio' => $validated['bio'] ?? null,
            'photo' => $photoPath,
            'status' => CommitteeMember::STATUS_APPROVED,
            'is_visible' => $request->boolean('is_visible', true),
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        Site::clearCache();

        $accountNote = $createdNewAccount
            ? ' & akun Reviewer baru dibuat (password default: password).'
            : ($userId ? ' & terhubung ke akun terdaftar.' : '.');

        $targetTab = $member->isReviewerRole() ? 'reviewer' : 'komite';

        return redirect()
            ->route('portal.admin', ['tab' => $targetTab])
            ->with('portal_success', ($member->isReviewerRole() ? "Reviewer {$member->name}" : "Anggota komite {$member->name}") . " ditambahkan{$accountNote}");
    }

    public function updateCommittee(Request $request, CommitteeMember $committeeMember): RedirectResponse
    {
        $validated = $request->validate([
            'academic_title' => ['nullable', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'affiliation' => ['required', 'string', 'max:255'],
            'division' => ['required', 'string', 'max:120'],
            'role_title' => ['required', 'string', 'max:160'],
            'track' => ['nullable', 'string', 'max:255'],
            'profile_link' => ['nullable', 'url', 'max:500'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $payload = collect($validated)->except('photo')->all();
        $payload['academic_title'] = trim((string) ($payload['academic_title'] ?? '')) ?: null;
        $payload['profile_link'] = trim((string) ($payload['profile_link'] ?? '')) ?: null;

        if ($request->hasFile('photo')) {
            AvatarUpload::delete($committeeMember->photo);
            $newPhoto = AvatarUpload::store($request->file('photo'), 'committee-' . $committeeMember->id);
            $payload['photo'] = $newPhoto;

            if ($committeeMember->user) {
                AvatarUpload::delete($committeeMember->user->profile_photo);
                $committeeMember->user->update(['profile_photo' => $newPhoto]);
            }
        }

        $committeeMember->update($payload);
        Site::clearCache();

        return back()->with('portal_success', "Data komite {$committeeMember->name} diperbarui.");
    }

    public function approveCommittee(Request $request, CommitteeMember $committeeMember): RedirectResponse
    {
        if ($committeeMember->isReviewerRole()) {
            $uploadedPhoto = str_starts_with((string) $committeeMember->photo, 'uploads/') ? $committeeMember->photo : null;
            $user = User::firstOrCreate(
                ['email' => strtolower(trim($committeeMember->email))],
                [
                    'name' => $committeeMember->name,
                    'role' => User::ROLE_REVIEWER,
                    'profile_photo' => $uploadedPhoto,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            if ($uploadedPhoto && ! $user->profile_photo) {
                $user->update(['profile_photo' => $uploadedPhoto]);
            }

            $committeeMember->update([
                'user_id' => $user->id,
                'status' => CommitteeMember::STATUS_APPROVED,
                'is_visible' => true,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ]);

            Site::clearCache();

            ConferenceMailer::sendSafe(
                recipientEmail: $committeeMember->email,
                subject: 'ICSoLT 2027 · Reviewer Account Approved',
                kicker: 'Reviewer Portal Access',
                heading: 'Your Reviewer Application Has Been Approved',
                greeting: 'Dear ' . $committeeMember->displayName() . ',',
                paragraphs: [
                    'We are pleased to inform you that your application to join the ICSoLT 2027 review panel has been approved.',
                    'Your Reviewer Portal account is now active. Please sign in using your registered email and default password below (we recommend updating your password after signing in).',
                ],
                details: [
                    'Role' => $committeeMember->role_title ?: $committeeMember->division,
                    'Primary Track' => $committeeMember->track ?: 'All Tracks',
                    'Login Email' => $user->email,
                    'Default Password' => 'password',
                ],
                actionLabel: 'Sign In to Reviewer Portal',
                actionUrl: url('/login'),
            );

            return back()->with('portal_success', "{$committeeMember->name} disetujui sebagai Reviewer, otomatis mendapat akun login Reviewer ({$user->email} / password: password), dan tampil (Show) di halaman Committee.");
        }

        // Join as Committee (Organising Committee / Steering Committee): data only, NO portal login account created
        $committeeMember->update([
            'status' => CommitteeMember::STATUS_APPROVED,
            'is_visible' => true,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        Site::clearCache();

        ConferenceMailer::sendSafe(
            recipientEmail: $committeeMember->email,
            subject: 'ICSoLT 2027 · Committee Membership Approved',
            kicker: 'Conference Committee',
            heading: 'Your Committee Membership Is Confirmed',
            greeting: 'Dear ' . $committeeMember->displayName() . ',',
            paragraphs: [
                'We are pleased to confirm your appointment to the ICSoLT 2027 Conference Committee. Your profile is now listed on the official Conference Committee page.',
            ],
            details: [
                'Role' => $committeeMember->role_title ?: $committeeMember->division,
                'Institution' => $committeeMember->affiliation,
            ],
            actionLabel: 'View Conference Committee',
            actionUrl: url('/conference/committee'),
        );

        return back()->with('portal_success', "{$committeeMember->name} disetujui sebagai anggota Komite (data saja, tanpa akun login) dan tampil (Show) di halaman Committee.");
    }

    public function rejectCommittee(CommitteeMember $committeeMember): RedirectResponse
    {
        $committeeMember->update([
            'status' => CommitteeMember::STATUS_REJECTED,
            'is_visible' => false,
        ]);

        Site::clearCache();

        ConferenceMailer::sendSafe(
            recipientEmail: $committeeMember->email,
            subject: 'ICSoLT 2027 · Committee / Reviewer Application Update',
            kicker: 'Application Update',
            heading: 'Application Status Update',
            greeting: 'Dear ' . $committeeMember->displayName() . ',',
            paragraphs: [
                'Thank you for your interest in contributing to ICSoLT 2027. After careful review, we are unable to confirm your committee/reviewer placement for this edition.',
                'We warmly welcome your participation as a presenter or attendee at the conference.',
            ],
        );

        return back()->with('portal_success', "Pendaftaran komite {$committeeMember->name} ditolak.");
    }

    public function toggleCommitteeVisibility(CommitteeMember $committeeMember): RedirectResponse
    {
        if ($committeeMember->status !== CommitteeMember::STATUS_APPROVED) {
            return back()->withErrors(['committee' => 'Approve anggota komite terlebih dahulu sebelum menampilkannya ke publik.']);
        }

        $next = ! (bool) $committeeMember->is_visible;
        $committeeMember->update(['is_visible' => $next]);
        Site::clearCache();

        return back()->with(
            'portal_success',
            $next
                ? "{$committeeMember->name} sekarang TAMPIL (Show) di halaman publik /conference/committee."
                : "{$committeeMember->name} disembunyikan (Hide) dari halaman publik."
        );
    }

    public function destroyCommittee(CommitteeMember $committeeMember): RedirectResponse
    {
        $name = $committeeMember->name;
        $committeeMember->delete();
        Site::clearCache();

        return back()->with('portal_success', "Data komite {$name} dihapus.");
    }

    // ---------------------------------------------------------------- Public Enquiries

    public function updateEnquiry(Request $request, PublicEnquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $enquiry->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $enquiry->admin_notes,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ]);

        return back()->with('portal_success', "Status pesan #{$enquiry->id} diperbarui menjadi {$enquiry->statusLabel()}.");
    }

    public function destroyEnquiry(PublicEnquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return back()->with('portal_success', 'Pesan / permintaan publik telah dihapus.');
    }

    // ---------------------------------------------------------------- Conference Partners (Host, Co-Host, Academic Partner)

    public function publishEnquiryAsPartner(Request $request, PublicEnquiry $enquiry): RedirectResponse
    {
        $rawCategory = $enquiry->metadata['partner_role']
            ?? ($enquiry->enquiry_type === 'host' ? 'host' : ($enquiry->enquiry_type === 'co-host' ? 'co_host' : 'academic_partner'));
        $category = ConferencePartner::normalizeCategory((string) $rawCategory);

        $partner = ConferencePartner::updateOrCreate(
            ['enquiry_id' => $enquiry->id],
            [
                'category' => $category,
                'role_label' => ConferencePartner::DEFAULT_ROLE_LABELS[$category] ?? 'Partner',
                'name' => $enquiry->organisation ?: ($enquiry->name ?: 'Partner Institution'),
                'logo_path' => $enquiry->logo_file,
                'cta_label' => $category === ConferencePartner::CATEGORY_ACADEMIC ? 'Contact Coordinator' : 'Contact Secretariat',
                'cta_href' => $enquiry->email ? ('mailto:' . $enquiry->email) : '#partner-form',
                'summary' => $enquiry->message,
                'is_visible' => true,
                'created_by' => $request->user()->id,
            ]
        );

        $enquiry->update([
            'status' => PublicEnquiry::STATUS_RESOLVED,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
            'admin_notes' => trim(($enquiry->admin_notes ? $enquiry->admin_notes . ' | ' : '') . "Dipublikasikan ke {$partner->categoryLabel()}"),
        ]);

        Site::clearCache();

        ConferenceMailer::sendSafe(
            recipientEmail: $enquiry->email,
            subject: "ICSoLT 2027 · {$partner->categoryLabel()} Partnership Approved",
            kicker: 'Institutional Partnership',
            heading: 'Your Institutional Partnership Is Published',
            greeting: 'Dear ' . ($enquiry->name ?: $partner->name) . ',',
            paragraphs: [
                "We are pleased to confirm that {$partner->name} has been approved and published as an official {$partner->categoryLabel()} for ICSoLT 2027.",
            ],
            details: [
                'Institution' => $partner->name,
                'Category' => $partner->categoryLabel(),
            ],
            actionLabel: 'View Host & Co-Host Page',
            actionUrl: url('/host-and-co-host'),
        );

        return redirect()
            ->route('portal.admin', ['tab' => 'partner'])
            ->with('portal_success', "{$partner->name} disetujui & dipublikasikan sebagai {$partner->categoryLabel()} di halaman /host-and-co-host.");
    }

    public function rejectEnquiryAsPartner(Request $request, PublicEnquiry $enquiry): RedirectResponse
    {
        $enquiry->update([
            'status' => PublicEnquiry::STATUS_RESOLVED,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
            'admin_notes' => trim(($enquiry->admin_notes ? $enquiry->admin_notes . ' | ' : '') . 'Ditolak oleh Admin'),
        ]);

        ConferenceMailer::sendSafe(
            recipientEmail: $enquiry->email,
            subject: 'ICSoLT 2027 · Partnership Application Update',
            kicker: 'Institutional Partnership',
            heading: 'Partnership Application Update',
            greeting: 'Dear ' . ($enquiry->name ?: 'Partner') . ',',
            paragraphs: [
                'Thank you for your interest in partnering with ICSoLT 2027. At this time, we are unable to proceed with your institutional partnership request.',
            ],
        );

        return back()->with('portal_success', "Permintaan partner dari {$enquiry->name} ditolak.");
    }

    public function approvePartner(ConferencePartner $conferencePartner): RedirectResponse
    {
        $conferencePartner->update(['status' => 'approved', 'is_visible' => true]);
        Site::clearCache();

        return back()->with('portal_success', "{$conferencePartner->name} disetujui dan tampil di website.");
    }

    public function rejectPartner(ConferencePartner $conferencePartner): RedirectResponse
    {
        $conferencePartner->update(['status' => 'rejected', 'is_visible' => false]);
        Site::clearCache();

        return back()->with('portal_success', "{$conferencePartner->name} ditolak.");
    }

    public function storePartner(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys(ConferencePartner::CATEGORIES))],
            'role_label' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'cta_label' => ['nullable', 'string', 'max:120'],
            'cta_href' => ['nullable', 'string', 'max:500'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_visible' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $logoPath = $request->hasFile('logo')
            ? AvatarUpload::storePartnerLogo($request->file('logo'), $validated['category'])
            : null;

        $partner = ConferencePartner::create([
            'category' => $validated['category'],
            'role_label' => trim((string) ($validated['role_label'] ?? '')) ?: (ConferencePartner::DEFAULT_ROLE_LABELS[$validated['category']] ?? null),
            'name' => $validated['name'],
            'location' => trim((string) ($validated['location'] ?? '')) ?: null,
            'logo_path' => $logoPath,
            'cta_label' => trim((string) ($validated['cta_label'] ?? '')) ?: null,
            'cta_href' => trim((string) ($validated['cta_href'] ?? '')) ?: null,
            'summary' => trim((string) ($validated['summary'] ?? '')) ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_visible' => $request->boolean('is_visible', true),
            'created_by' => $request->user()->id,
        ]);

        Site::clearCache();

        return redirect()
            ->route('portal.admin', ['tab' => 'partner'])
            ->with('portal_success', "{$partner->name} ({$partner->categoryLabel()}) berhasil ditambahkan dan tayang di website.");
    }

    public function updatePartner(Request $request, ConferencePartner $conferencePartner): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys(ConferencePartner::CATEGORIES))],
            'role_label' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'cta_label' => ['nullable', 'string', 'max:120'],
            'cta_href' => ['nullable', 'string', 'max:500'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $payload = [
            'category' => $validated['category'],
            'role_label' => trim((string) ($validated['role_label'] ?? '')) ?: null,
            'name' => $validated['name'],
            'location' => trim((string) ($validated['location'] ?? '')) ?: null,
            'cta_label' => trim((string) ($validated['cta_label'] ?? '')) ?: null,
            'cta_href' => trim((string) ($validated['cta_href'] ?? '')) ?: null,
            'summary' => trim((string) ($validated['summary'] ?? '')) ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];

        if ($request->hasFile('logo')) {
            AvatarUpload::delete($conferencePartner->logo_path);
            $payload['logo_path'] = AvatarUpload::storePartnerLogo($request->file('logo'), $validated['category'] . '-' . $conferencePartner->id);
        }

        $conferencePartner->update($payload);
        Site::clearCache();

        return back()->with('portal_success', "Data partner {$conferencePartner->name} diperbarui.");
    }

    public function togglePartnerVisibility(ConferencePartner $conferencePartner): RedirectResponse
    {
        $next = ! (bool) $conferencePartner->is_visible;
        $conferencePartner->update(['is_visible' => $next]);
        Site::clearCache();

        return back()->with(
            'portal_success',
            $next
                ? "{$conferencePartner->name} sekarang TAMPIL (Show) di halaman Partner."
                : "{$conferencePartner->name} disembunyikan (Hide) dari halaman publik."
        );
    }

    public function destroyPartner(ConferencePartner $conferencePartner): RedirectResponse
    {
        $name = $conferencePartner->name;
        AvatarUpload::delete($conferencePartner->logo_path);
        $conferencePartner->delete();
        Site::clearCache();

        return back()->with('portal_success', "Data partner {$name} dihapus.");
    }

    // ---------------------------------------------------------------- Journals & Proceedings

    public function storeJournal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys(ConferenceJournal::CATEGORIES))],
            'e_issn' => ['nullable', 'string', 'max:60'],
            'p_issn' => ['nullable', 'string', 'max:60'],
            'abbreviation' => ['required', 'string', 'max:60'],
            'full_name' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:3000'],
            'url_journal' => ['nullable', 'url', 'max:500'],
            'url_current' => ['nullable', 'url', 'max:500'],
            'url_indexing' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_visible' => ['nullable', 'boolean'],
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $coverPath = $request->hasFile('cover')
            ? AvatarUpload::storePublicationCover($request->file('cover'), 'journal-' . $validated['abbreviation'])
            : null;

        $journal = ConferenceJournal::create([
            'category' => $validated['category'],
            'e_issn' => trim((string) ($validated['e_issn'] ?? '')) ?: null,
            'p_issn' => trim((string) ($validated['p_issn'] ?? '')) ?: null,
            'abbreviation' => $validated['abbreviation'],
            'full_name' => $validated['full_name'],
            'publisher' => trim((string) ($validated['publisher'] ?? '')) ?: null,
            'short_description' => trim((string) ($validated['short_description'] ?? '')) ?: null,
            'cover_path' => $coverPath,
            'url_journal' => trim((string) ($validated['url_journal'] ?? '')) ?: null,
            'url_current' => trim((string) ($validated['url_current'] ?? '')) ?: null,
            'url_indexing' => trim((string) ($validated['url_indexing'] ?? '')) ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_visible' => $request->boolean('is_visible', true),
            'created_by' => $request->user()->id,
        ]);

        Site::clearCache();

        return redirect()
            ->route('portal.admin', ['tab' => 'publikasi', 'sub' => 'journals'])
            ->with('portal_success', "Journal {$journal->abbreviation} ({$journal->full_name}) berhasil ditambahkan.");
    }

    public function updateJournal(Request $request, ConferenceJournal $conferenceJournal): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys(ConferenceJournal::CATEGORIES))],
            'e_issn' => ['nullable', 'string', 'max:60'],
            'p_issn' => ['nullable', 'string', 'max:60'],
            'abbreviation' => ['required', 'string', 'max:60'],
            'full_name' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:3000'],
            'url_journal' => ['nullable', 'url', 'max:500'],
            'url_current' => ['nullable', 'url', 'max:500'],
            'url_indexing' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $payload = [
            'category' => $validated['category'],
            'e_issn' => trim((string) ($validated['e_issn'] ?? '')) ?: null,
            'p_issn' => trim((string) ($validated['p_issn'] ?? '')) ?: null,
            'abbreviation' => $validated['abbreviation'],
            'full_name' => $validated['full_name'],
            'publisher' => trim((string) ($validated['publisher'] ?? '')) ?: null,
            'short_description' => trim((string) ($validated['short_description'] ?? '')) ?: null,
            'url_journal' => trim((string) ($validated['url_journal'] ?? '')) ?: null,
            'url_current' => trim((string) ($validated['url_current'] ?? '')) ?: null,
            'url_indexing' => trim((string) ($validated['url_indexing'] ?? '')) ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];

        if ($request->hasFile('cover')) {
            AvatarUpload::delete($conferenceJournal->cover_path);
            $payload['cover_path'] = AvatarUpload::storePublicationCover($request->file('cover'), 'journal-' . $conferenceJournal->id);
        }

        $conferenceJournal->update($payload);
        Site::clearCache();

        return back()->with('portal_success', "Data journal {$conferenceJournal->full_name} diperbarui.");
    }

    public function approveJournal(ConferenceJournal $conferenceJournal): RedirectResponse
    {
        $conferenceJournal->update(['status' => 'approved', 'is_visible' => true]);
        Site::clearCache();

        return back()->with('portal_success', "Journal {$conferenceJournal->abbreviation} disetujui dan tampil di /journal.");
    }

    public function rejectJournal(ConferenceJournal $conferenceJournal): RedirectResponse
    {
        $conferenceJournal->update(['status' => 'rejected', 'is_visible' => false]);
        Site::clearCache();

        return back()->with('portal_success', "Journal {$conferenceJournal->abbreviation} ditolak.");
    }

    public function toggleJournalVisibility(ConferenceJournal $conferenceJournal): RedirectResponse
    {
        $next = ! (bool) $conferenceJournal->is_visible;
        $conferenceJournal->update(['is_visible' => $next]);
        Site::clearCache();

        return back()->with('portal_success', $next ? "Journal {$conferenceJournal->abbreviation} ditampilkan (Show)." : "Journal {$conferenceJournal->abbreviation} disembunyikan (Hide).");
    }

    public function destroyJournal(ConferenceJournal $conferenceJournal): RedirectResponse
    {
        $name = $conferenceJournal->full_name;
        AvatarUpload::delete($conferenceJournal->cover_path);
        $conferenceJournal->delete();
        Site::clearCache();

        return back()->with('portal_success', "Journal {$name} dihapus.");
    }

    public function storeProceeding(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'e_isbn' => ['nullable', 'string', 'max:80'],
            'p_isbn' => ['nullable', 'string', 'max:80'],
            'abbreviation' => ['required', 'string', 'max:60'],
            'full_name' => ['required', 'string', 'max:255'],
            'conference_name' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:3000'],
            'url_proceedings' => ['nullable', 'url', 'max:500'],
            'url_indexing' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_visible' => ['nullable', 'boolean'],
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $coverPath = $request->hasFile('cover')
            ? AvatarUpload::storePublicationCover($request->file('cover'), 'proceeding-' . $validated['abbreviation'])
            : null;

        $proc = ConferenceProceeding::create([
            'e_isbn' => trim((string) ($validated['e_isbn'] ?? '')) ?: null,
            'p_isbn' => trim((string) ($validated['p_isbn'] ?? '')) ?: null,
            'abbreviation' => $validated['abbreviation'],
            'full_name' => $validated['full_name'],
            'conference_name' => trim((string) ($validated['conference_name'] ?? '')) ?: null,
            'publisher' => trim((string) ($validated['publisher'] ?? '')) ?: null,
            'short_description' => trim((string) ($validated['short_description'] ?? '')) ?: null,
            'cover_path' => $coverPath,
            'url_proceedings' => trim((string) ($validated['url_proceedings'] ?? '')) ?: null,
            'url_indexing' => trim((string) ($validated['url_indexing'] ?? '')) ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_visible' => $request->boolean('is_visible', true),
            'created_by' => $request->user()->id,
        ]);

        Site::clearCache();

        return redirect()
            ->route('portal.admin', ['tab' => 'publikasi', 'sub' => 'proceedings'])
            ->with('portal_success', "Proceeding {$proc->abbreviation} berhasil ditambahkan.");
    }

    public function updateProceeding(Request $request, ConferenceProceeding $conferenceProceeding): RedirectResponse
    {
        $validated = $request->validate([
            'e_isbn' => ['nullable', 'string', 'max:80'],
            'p_isbn' => ['nullable', 'string', 'max:80'],
            'abbreviation' => ['required', 'string', 'max:60'],
            'full_name' => ['required', 'string', 'max:255'],
            'conference_name' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:3000'],
            'url_proceedings' => ['nullable', 'url', 'max:500'],
            'url_indexing' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $payload = [
            'e_isbn' => trim((string) ($validated['e_isbn'] ?? '')) ?: null,
            'p_isbn' => trim((string) ($validated['p_isbn'] ?? '')) ?: null,
            'abbreviation' => $validated['abbreviation'],
            'full_name' => $validated['full_name'],
            'conference_name' => trim((string) ($validated['conference_name'] ?? '')) ?: null,
            'publisher' => trim((string) ($validated['publisher'] ?? '')) ?: null,
            'short_description' => trim((string) ($validated['short_description'] ?? '')) ?: null,
            'url_proceedings' => trim((string) ($validated['url_proceedings'] ?? '')) ?: null,
            'url_indexing' => trim((string) ($validated['url_indexing'] ?? '')) ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];

        if ($request->hasFile('cover')) {
            AvatarUpload::delete($conferenceProceeding->cover_path);
            $payload['cover_path'] = AvatarUpload::storePublicationCover($request->file('cover'), 'proceeding-' . $conferenceProceeding->id);
        }

        $conferenceProceeding->update($payload);
        Site::clearCache();

        return back()->with('portal_success', "Data proceeding {$conferenceProceeding->full_name} diperbarui.");
    }

    public function approveProceeding(ConferenceProceeding $conferenceProceeding): RedirectResponse
    {
        $conferenceProceeding->update(['status' => 'approved', 'is_visible' => true]);
        Site::clearCache();

        return back()->with('portal_success', "Proceeding {$conferenceProceeding->abbreviation} disetujui dan tampil di /proceedings.");
    }

    public function rejectProceeding(ConferenceProceeding $conferenceProceeding): RedirectResponse
    {
        $conferenceProceeding->update(['status' => 'rejected', 'is_visible' => false]);
        Site::clearCache();

        return back()->with('portal_success', "Proceeding {$conferenceProceeding->abbreviation} ditolak.");
    }

    public function toggleProceedingVisibility(ConferenceProceeding $conferenceProceeding): RedirectResponse
    {
        $next = ! (bool) $conferenceProceeding->is_visible;
        $conferenceProceeding->update(['is_visible' => $next]);
        Site::clearCache();

        return back()->with('portal_success', $next ? "Proceeding {$conferenceProceeding->abbreviation} ditampilkan (Show)." : "Proceeding {$conferenceProceeding->abbreviation} disembunyikan (Hide).");
    }

    public function destroyProceeding(ConferenceProceeding $conferenceProceeding): RedirectResponse
    {
        $name = $conferenceProceeding->full_name;
        AvatarUpload::delete($conferenceProceeding->cover_path);
        $conferenceProceeding->delete();
        Site::clearCache();

        return back()->with('portal_success', "Proceeding {$name} dihapus.");
    }

    // ---------------------------------------------------------------- News & Gallery (Synced with SitePage /news)

    private function loadNewsSitePage(): SitePage
    {
        $page = SitePage::where('path', 'news')->first();
        if ($page) {
            return $page;
        }

        $def = Site::rawContentPages()['news'] ?? ['title' => 'News & Gallery', 'eyebrow' => 'Updates', 'lead' => '', 'blocks' => []];

        return SitePage::create([
            'path' => 'news',
            'section_group' => 'Halaman Utama',
            'title' => $def['title'] ?? 'News & Gallery',
            'eyebrow' => $def['eyebrow'] ?? 'Updates',
            'lead' => $def['lead'] ?? '',
            'blocks' => $def['blocks'] ?? [],
            'is_customized' => false,
        ]);
    }

    private function updateNewsBlockItems(SitePage $page, string $blockType, array $items, int $userId): void
    {
        $blocks = is_array($page->blocks) ? $page->blocks : [];
        $updated = false;
        foreach ($blocks as $idx => $b) {
            if (($b['type'] ?? null) === $blockType) {
                $blocks[$idx]['items'] = array_values($items);
                $updated = true;
                break;
            }
        }
        if (! $updated) {
            $newBlock = $blockType === 'gallery'
                ? ['type' => 'gallery', 'heading' => 'Photo Gallery', 'items' => array_values($items)]
                : ['type' => 'news', 'items' => array_values($items)];
            array_unshift($blocks, $newBlock);
        }

        $page->update([
            'blocks' => $blocks,
            'is_customized' => true,
            'updated_by' => $userId,
        ]);
        SitePage::clearCache();
    }

    public function storeNewsGallery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'caption' => ['required', 'string', 'max:1000'],
            'date' => ['nullable', 'string', 'max:80'],
            'image_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $page = $this->loadNewsSitePage();
        $items = [];
        foreach ((array) $page->blocks as $b) {
            if (($b['type'] ?? null) === 'gallery') {
                $items = array_values((array) ($b['items'] ?? []));
                break;
            }
        }

        $imagePath = AvatarUpload::storeCmsMedia($request->file('image_file'), 'gallery');
        array_unshift($items, array_filter([
            'image' => $imagePath,
            'title' => $validated['title'],
            'caption' => $validated['caption'],
            'date' => trim((string) ($validated['date'] ?? '')) ?: null,
        ], fn ($v) => $v !== null));

        $this->updateNewsBlockItems($page, 'gallery', $items, $request->user()->id);

        return redirect()->route('portal.admin', ['tab' => 'news', 'sub' => 'gallery'])
            ->with('portal_success', 'Foto galeri berhasil ditambahkan dan langsung tayang di /news.');
    }

    public function updateNewsGallery(Request $request, int $index): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'caption' => ['required', 'string', 'max:1000'],
            'date' => ['nullable', 'string', 'max:80'],
            'image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $page = $this->loadNewsSitePage();
        $items = [];
        foreach ((array) $page->blocks as $b) {
            if (($b['type'] ?? null) === 'gallery') {
                $items = array_values((array) ($b['items'] ?? []));
                break;
            }
        }
        if (! isset($items[$index])) {
            return back()->withErrors(['gallery' => 'Foto galeri tidak ditemukan.']);
        }

        $imagePath = $items[$index]['image'] ?? 'images/gallery/plenary-hall.svg';
        if ($request->hasFile('image_file')) {
            AvatarUpload::delete($imagePath);
            $imagePath = AvatarUpload::storeCmsMedia($request->file('image_file'), 'gallery');
        }

        $items[$index] = array_filter([
            'image' => $imagePath,
            'title' => $validated['title'],
            'caption' => $validated['caption'],
            'date' => trim((string) ($validated['date'] ?? '')) ?: null,
        ], fn ($v) => $v !== null);

        $this->updateNewsBlockItems($page, 'gallery', $items, $request->user()->id);

        return back()->with('portal_success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroyNewsGallery(Request $request, int $index): RedirectResponse
    {
        $page = $this->loadNewsSitePage();
        $items = [];
        foreach ((array) $page->blocks as $b) {
            if (($b['type'] ?? null) === 'gallery') {
                $items = array_values((array) ($b['items'] ?? []));
                break;
            }
        }
        if (isset($items[$index])) {
            AvatarUpload::delete($items[$index]['image'] ?? null);
            array_splice($items, $index, 1);
            $this->updateNewsBlockItems($page, 'gallery', $items, $request->user()->id);
        }

        return back()->with('portal_success', 'Foto galeri dihapus.');
    }

    public function storeNewsArticle(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'string', 'max:40'],
            'tag' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'string', 'max:5000'],
            'cta' => ['nullable', 'string', 'max:120'],
            'href' => ['nullable', 'string', 'max:500'],
        ]);

        $page = $this->loadNewsSitePage();
        $items = [];
        foreach ((array) $page->blocks as $b) {
            if (($b['type'] ?? null) === 'news') {
                $items = array_values((array) ($b['items'] ?? []));
                break;
            }
        }

        array_unshift($items, array_filter([
            'date' => $validated['date'],
            'tag' => $validated['tag'],
            'title' => $validated['title'],
            'summary' => $validated['summary'],
            'body' => $validated['body'],
            'cta' => trim((string) ($validated['cta'] ?? '')) ?: null,
            'href' => trim((string) ($validated['href'] ?? '')) ?: null,
        ], fn ($v) => $v !== null));

        $this->updateNewsBlockItems($page, 'news', $items, $request->user()->id);

        return redirect()->route('portal.admin', ['tab' => 'news', 'sub' => 'articles'])
            ->with('portal_success', 'Berita baru berhasil ditambahkan dan langsung tayang di /news.');
    }

    public function updateNewsArticle(Request $request, int $index): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'string', 'max:40'],
            'tag' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'string', 'max:5000'],
            'cta' => ['nullable', 'string', 'max:120'],
            'href' => ['nullable', 'string', 'max:500'],
        ]);

        $page = $this->loadNewsSitePage();
        $items = [];
        foreach ((array) $page->blocks as $b) {
            if (($b['type'] ?? null) === 'news') {
                $items = array_values((array) ($b['items'] ?? []));
                break;
            }
        }
        if (! isset($items[$index])) {
            return back()->withErrors(['news' => 'Artikel berita tidak ditemukan.']);
        }

        $items[$index] = array_filter([
            'date' => $validated['date'],
            'tag' => $validated['tag'],
            'title' => $validated['title'],
            'summary' => $validated['summary'],
            'body' => $validated['body'],
            'cta' => trim((string) ($validated['cta'] ?? '')) ?: null,
            'href' => trim((string) ($validated['href'] ?? '')) ?: null,
        ], fn ($v) => $v !== null);

        $this->updateNewsBlockItems($page, 'news', $items, $request->user()->id);

        return back()->with('portal_success', 'Berita berhasil diperbarui.');
    }

    public function destroyNewsArticle(Request $request, int $index): RedirectResponse
    {
        $page = $this->loadNewsSitePage();
        $items = [];
        foreach ((array) $page->blocks as $b) {
            if (($b['type'] ?? null) === 'news') {
                $items = array_values((array) ($b['items'] ?? []));
                break;
            }
        }
        if (isset($items[$index])) {
            array_splice($items, $index, 1);
            $this->updateNewsBlockItems($page, 'news', $items, $request->user()->id);
        }

        return back()->with('portal_success', 'Berita dihapus.');
    }

    public function destroyAbstract(AbstractSubmission $submission): RedirectResponse
    {
        $code = $submission->code;
        $submission->delete();

        return back()->with('portal_success', "Abstrak {$code} telah dihapus.");
    }

    // ---------------------------------------------------------------- Rooms & Schedules

    public function storeRoom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:conference_rooms,code'],
            'name' => ['required', 'string', 'max:120'],
            'track' => ['required', 'string', 'max:255'],
            'session_chair' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:5', 'max:2000'],
            'slot_duration_minutes' => ['required', 'integer', 'min:5', 'max:60'],
            'break_between_slots_minutes' => ['required', 'integer', 'min:0', 'max:30'],
        ]);

        $room = ConferenceRoom::create(array_merge($validated, ['is_active' => true]));

        return redirect()
            ->route('portal.admin', ['tab' => 'jadwal'])
            ->with('portal_success', "Ruangan {$room->name} berhasil ditambahkan.");
    }

    public function updateRoom(Request $request, ConferenceRoom $room): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'track' => ['required', 'string', 'max:255'],
            'session_chair' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'slot_duration_minutes' => ['required', 'integer', 'min:5', 'max:60'],
            'break_between_slots_minutes' => ['required', 'integer', 'min:0', 'max:30'],
        ]);

        $durationChanged = (int) $room->slot_duration_minutes !== (int) $validated['slot_duration_minutes'];
        $breakChanged = (int) $room->break_between_slots_minutes !== (int) $validated['break_between_slots_minutes'];

        $room->update($validated);

        $resynced = 0;
        if ($durationChanged || $breakChanged) {
            $duration = (int) $room->slot_duration_minutes;
            $break = (int) $room->break_between_slots_minutes;

            $byDate = PresentationSchedule::where('conference_room_id', $room->id)
                ->orderBy('presentation_date')
                ->orderBy('start_time')
                ->orderBy('slot_order')
                ->get()
                ->groupBy(fn (PresentationSchedule $s) => $s->presentation_date?->format('Y-m-d') ?? 'default');

            foreach ($byDate as $slots) {
                $first = $slots->first();
                if (! $first) {
                    continue;
                }
                $cursor = Carbon::parse($first->start_time);
                $order = 1;
                foreach ($slots as $slot) {
                    $start = $cursor->copy();
                    $end = $start->copy()->addMinutes($duration);
                    $slot->update([
                        'start_time' => $start->format('H:i:s'),
                        'end_time' => $end->format('H:i:s'),
                        'slot_order' => $order++,
                    ]);
                    $cursor = $end->copy()->addMinutes($break);
                    $resynced++;
                }
            }
        }

        $syncMsg = $resynced > 0 ? " {$resynced} slot jadwal presentasi otomatis disesuaikan." : '';

        return redirect()
            ->route('portal.admin', ['tab' => 'jadwal'])
            ->with('portal_success', "Detail ruangan {$room->name} diperbarui.{$syncMsg}");
    }

    public function destroyRoom(ConferenceRoom $room): RedirectResponse
    {
        $name = $room->name;
        $room->delete();

        return redirect()
            ->route('portal.admin', ['tab' => 'jadwal'])
            ->with('portal_success', "Ruangan {$name} dihapus.");
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'abstract_submission_id' => ['required', 'exists:abstract_submissions,id'],
            'conference_room_id' => ['required', 'exists:conference_rooms,id'],
            'presentation_date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'max:8'],
            'end_time' => ['required', 'string', 'max:8'],
            'session_label' => ['nullable', 'string', 'max:120'],
            'session_chair' => ['nullable', 'string', 'max:255'],
        ]);

        $submission = AbstractSubmission::findOrFail($validated['abstract_submission_id']);
        $room = ConferenceRoom::findOrFail($validated['conference_room_id']);

        $existingOrder = PresentationSchedule::where('conference_room_id', $room->id)
            ->whereDate('presentation_date', $validated['presentation_date'])
            ->count() + 1;

        PresentationSchedule::updateOrCreate(
            ['abstract_submission_id' => $submission->id],
            [
                'conference_room_id' => $room->id,
                'presentation_date' => $validated['presentation_date'],
                'start_time' => Carbon::parse($validated['start_time'])->format('H:i:s'),
                'end_time' => Carbon::parse($validated['end_time'])->format('H:i:s'),
                'slot_order' => $submission->presentationSchedule?->slot_order ?? $existingOrder,
                'session_label' => $validated['session_label'] ?: 'Sesi 1 · Pagi',
                'session_chair' => $validated['session_chair'] ?: null,
                'scheduled_by' => $request->user()->id,
            ]
        );

        return back()->with('portal_success', "Jadwal presentasi {$submission->author_name} tersimpan di {$room->name} ({$validated['start_time']}–{$validated['end_time']}).");
    }

    public function autoScheduleRoom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'conference_room_id' => ['required', 'exists:conference_rooms,id'],
            'presentation_date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'max:8'],
            'slot_duration_minutes' => ['required', 'integer', 'min:5', 'max:60'],
            'break_between_slots_minutes' => ['required', 'integer', 'min:0', 'max:30'],
            'session_label' => ['nullable', 'string', 'max:120'],
            'only_verified_payment' => ['nullable', 'boolean'],
        ]);

        $room = ConferenceRoom::findOrFail($validated['conference_room_id']);
        $duration = (int) $validated['slot_duration_minutes'];
        $break = (int) $validated['break_between_slots_minutes'];

        $query = AbstractSubmission::query()
            ->where('status', AbstractSubmission::STATUS_ACCEPTED)
            ->where('track', $room->track)
            ->whereDoesntHave('presentationSchedule')
            ->orderBy('approved_at')
            ->orderBy('id');

        if ($request->boolean('only_verified_payment')) {
            $verifiedUserIds = PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)->whereNotNull('user_id')->pluck('user_id');
            $verifiedEmails = PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)->pluck('payer_email');
            $query->where(function ($sub) use ($verifiedUserIds, $verifiedEmails) {
                $sub->whereIn('user_id', $verifiedUserIds)->orWhereIn('author_email', $verifiedEmails);
            });
        }

        $submissions = $query->get();

        if ($submissions->isEmpty()) {
            return redirect()
                ->route('portal.admin', ['tab' => 'jadwal'])
                ->with('portal_success', "Semua speaker Diterima (OK) pada {$room->track} sudah memiliki jadwal.");
        }

        $lastInRoom = PresentationSchedule::where('conference_room_id', $room->id)
            ->whereDate('presentation_date', $validated['presentation_date'])
            ->orderByDesc('end_time')
            ->first();

        $cursor = $lastInRoom
            ? Carbon::parse($lastInRoom->end_time)->addMinutes($break)
            : Carbon::parse($validated['start_time']);

        $order = $lastInRoom ? ((int) $lastInRoom->slot_order + 1) : 1;

        foreach ($submissions as $submission) {
            $slotStart = $cursor->copy();
            $slotEnd = $slotStart->copy()->addMinutes($duration);

            PresentationSchedule::create([
                'conference_room_id' => $room->id,
                'abstract_submission_id' => $submission->id,
                'presentation_date' => $validated['presentation_date'],
                'start_time' => $slotStart->format('H:i:s'),
                'end_time' => $slotEnd->format('H:i:s'),
                'slot_order' => $order++,
                'session_label' => $validated['session_label'] ?: 'Sesi 1 · Pagi',
                'scheduled_by' => $request->user()->id,
            ]);

            $cursor = $slotEnd->copy()->addMinutes($break);
        }

        return redirect()
            ->route('portal.admin', ['tab' => 'jadwal'])
            ->with('portal_success', "{$submissions->count()} speaker otomatis dijadwalkan berurutan di {$room->name}.");
    }

    public function destroySchedule(PresentationSchedule $schedule): RedirectResponse
    {
        $speaker = $schedule->submission?->author_name ?? 'Speaker';
        $schedule->delete();

        return back()->with('portal_success', "Slot jadwal {$speaker} dihapus.");
    }

    // ---------------------------------------------------------------- Users & Roles

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', 'string', 'min:6'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoPath = $request->hasFile('profile_photo')
            ? AvatarUpload::store($request->file('profile_photo'), 'user-new')
            : null;

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'profile_photo' => $photoPath,
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('portal.admin', ['tab' => 'pengguna'])
            ->with('portal_success', "Akun {$user->name} ({$user->roleLabel()}) berhasil dibuat.");
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'string', 'min:6'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        if ($request->hasFile('profile_photo')) {
            AvatarUpload::delete($user->profile_photo);
            $newPhoto = AvatarUpload::store($request->file('profile_photo'), 'user-' . $user->id);
            $payload['profile_photo'] = $newPhoto;
            CommitteeMember::where('user_id', $user->id)->update(['photo' => $newPhoto]);
        } elseif ($request->boolean('remove_photo')) {
            AvatarUpload::delete($user->profile_photo);
            $payload['profile_photo'] = null;
        }

        $user->update($payload);
        Site::clearCache();

        return redirect()
            ->route('portal.admin', ['tab' => 'pengguna'])
            ->with('portal_success', "Akun & profil {$user->name} diperbarui.");
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ((int) $user->id === (int) $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.']);
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('portal.admin', ['tab' => 'pengguna'])
            ->with('portal_success', "Akun {$name} telah dihapus.");
    }

    // ---------------------------------------------------------------- Website Settings

    public function saveSettings(Request $request): RedirectResponse
    {
        $section = (string) $request->input('_section', 'identitas');
        $allowedKeys = array_keys(SiteSetting::defaults());
        $payload = $request->only($allowedKeys);

        // Auto-sync human-readable conference date labels if start/end date changed and user clicked auto_sync
        if ($request->boolean('auto_format_dates') && ! empty($payload['conference_start_date'])) {
            $start = Carbon::parse($payload['conference_start_date']);
            $end = ! empty($payload['conference_end_date']) ? Carbon::parse($payload['conference_end_date']) : $start->copy();
            if ($end->lt($start)) {
                $end = $start->copy();
            }
            if ($start->isSameMonth($end) && $start->isSameYear($end)) {
                $payload['conference_dates_label'] = $start->isSameDay($end)
                    ? $start->format('j F Y')
                    : sprintf('%d–%d %s', $start->day, $end->day, $start->format('F Y'));
                $payload['conference_dates_short'] = $start->isSameDay($end)
                    ? $start->format('j M Y')
                    : sprintf('%d–%d %s', $start->day, $end->day, $start->format('M Y'));
            } else {
                $payload['conference_dates_label'] = $start->format('j F') . ' – ' . $end->format('j F Y');
                $payload['conference_dates_short'] = $start->format('j M') . ' – ' . $end->format('j M Y');
            }
            $payload['site_edition_year'] = $start->format('Y');
            $payload['program_day_1_date'] = $start->format('j F');
            $payload['program_day_2_date'] = $start->copy()->addDay()->format('j F');
            $payload['program_day_3_date'] = $start->copy()->addDays(2)->format('j F');
        }

        if ($request->boolean('auto_format_dates') && ! empty($payload['abstract_deadline_date'])) {
            $dl = Carbon::parse($payload['abstract_deadline_date']);
            $payload['abstract_deadline_label'] = $dl->format('j F Y');
            $payload['abstract_deadline_short'] = $dl->format('j M Y');
        }

        SiteSetting::setMany($payload);
        Site::clearCache();

        return redirect()
            ->route('portal.admin', ['tab' => 'pengaturan', 'section' => $section])
            ->with('portal_success', 'Pengaturan website berhasil disimpan dan langsung aktif di seluruh halaman publik.');
    }

    public function resetSettings(): RedirectResponse
    {
        SiteSetting::query()->delete();
        SiteSetting::clearCache();
        Site::clearCache();

        return redirect()
            ->route('portal.admin', ['tab' => 'pengaturan'])
            ->with('portal_success', 'Semua pengaturan website dikembalikan ke nilai bawaan.');
    }

    // ---------------------------------------------------------------- Navbar Menu Manager

    public function saveNavbar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'navbar_json' => ['required', 'string'],
        ]);

        $decoded = json_decode($validated['navbar_json'], true);
        if (! is_array($decoded)) {
            return back()->withErrors(['navbar_json' => 'Struktur menu navbar tidak valid.']);
        }

        $cleanTree = Site::normalizeMenuNodes($decoded);
        if ($cleanTree === []) {
            return back()->withErrors(['navbar_json' => 'Minimal harus ada 1 menu di navbar.']);
        }

        SiteSetting::setMany([
            'navbar_menu_json' => json_encode($cleanTree, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
        Site::clearCache();

        return redirect()
            ->route('portal.admin', ['tab' => 'navbar'])
            ->with('portal_success', 'Menu navbar berhasil disimpan dan langsung aktif di website publik.');
    }

    public function resetNavbar(): RedirectResponse
    {
        SiteSetting::where('key', 'navbar_menu_json')->delete();
        SiteSetting::clearCache();
        Site::clearCache();

        return redirect()
            ->route('portal.admin', ['tab' => 'navbar'])
            ->with('portal_success', 'Menu navbar dikembalikan ke pengaturan bawaan.');
    }

    // ---------------------------------------------------------------- CMS Pages (37 Halaman)

    public function syncPages(): RedirectResponse
    {
        $count = SitePage::syncFromContentFiles(false);

        return redirect()
            ->route('portal.admin', ['tab' => 'halaman'])
            ->with('portal_success', "Sinkronisasi selesai ({$count} halaman bawaan diperbarui). Halaman yang sudah diedit Admin tetap aman.");
    }

    public function uploadPageMedia(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $path = AvatarUpload::storeCmsMedia($request->file('file'), 'media');

        return response()->json([
            'path' => $path,
            'url' => asset($path),
        ]);
    }

    public function editPage(SitePage $sitePage): View
    {
        return view('portal.admin.page-editor', [
            'sitePage' => $sitePage,
            'formBlocks' => PageBlockCodec::toFormBlocks((array) $sitePage->blocks),
            'stats' => [
                'awaiting_assign' => AbstractSubmission::where('status', AbstractSubmission::STATUS_SUBMITTED)->count(),
                'awaiting_approval' => AbstractSubmission::where('status', AbstractSubmission::STATUS_REVIEWED)->count(),
                'pending_invoices' => PaymentInvoice::where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)->count(),
            ],
        ]);
    }

    public function updatePage(Request $request, SitePage $sitePage): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'lead' => ['nullable', 'string', 'max:2000'],
            'cta_label' => ['nullable', 'string', 'max:120'],
            'cta_href' => ['nullable', 'string', 'max:255'],
            'blocks_json' => ['required', 'string'],
        ]);

        $decoded = json_decode($validated['blocks_json'], true);
        if (! is_array($decoded)) {
            return back()->withErrors(['blocks_json' => 'Struktur blok konten tidak valid.']);
        }

        $sitePage->update([
            'title' => $validated['title'],
            'eyebrow' => $validated['eyebrow'] ?? '',
            'lead' => $validated['lead'] ?? '',
            'cta_label' => $validated['cta_label'] ?: null,
            'cta_href' => $validated['cta_href'] ?: null,
            'blocks' => PageBlockCodec::fromFormBlocks($decoded),
            'is_customized' => true,
            'updated_by' => $request->user()->id,
        ]);

        SitePage::clearCache();

        return redirect()
            ->route('portal.admin.pages.edit', $sitePage)
            ->with('portal_success', "Halaman \"{$sitePage->title}\" berhasil disimpan dan langsung tayang di website.");
    }

    public function resetPage(SitePage $sitePage): RedirectResponse
    {
        $sitePage->resetToDefault();

        return back()->with('portal_success', "Halaman \"{$sitePage->title}\" dikembalikan ke konten bawaan.");
    }

    /**
     * Build enriched directory of registered users (Peserta, Reviewer, etc.) for auto-fill dropdowns.
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildUserDirectory(): array
    {
        $users = User::query()
            ->orderByRaw("CASE WHEN role = 'peserta' THEN 0 WHEN role = 'reviewer' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->get();

        $abstractsByUser = AbstractSubmission::query()
            ->whereNotNull('user_id')
            ->latest('id')
            ->get()
            ->groupBy('user_id');

        $invoicesByUser = PaymentInvoice::query()
            ->whereNotNull('user_id')
            ->latest('id')
            ->get()
            ->groupBy('user_id');

        return $users->map(function (User $u) use ($abstractsByUser, $invoicesByUser): array {
            /** @var AbstractSubmission|null $sub */
            $sub = $abstractsByUser->get($u->id)?->first();
            /** @var PaymentInvoice|null $inv */
            $inv = $invoicesByUser->get($u->id)?->first();

            return [
                'id' => $u->id,
                'name' => $sub?->author_name ?: $u->name,
                'email' => $u->email,
                'role' => $u->role,
                'role_label' => $u->roleLabel(),
                'phone' => $sub?->phone_whatsapp ?: ($inv?->phone_whatsapp ?: ''),
                'affiliation' => $sub?->affiliation ?: ($inv?->affiliation ?: ''),
                'track' => $sub?->track ?: '',
                'avatar_url' => $u->avatarUrl() ?? '',
                'status_tag' => $sub?->status === AbstractSubmission::STATUS_ACCEPTED
                    ? 'Speaker ACC'
                    : ($sub ? $sub->statusLabel() : ''),
            ];
        })->values()->all();
    }
}
