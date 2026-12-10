<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AbstractSubmission;
use App\Models\CommitteeMember;
use App\Models\ParticipantItinerary;
use App\Models\PaymentInvoice;
use App\Support\AvatarUpload;
use App\Support\Site;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PesertaDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tab = (string) $request->query('tab', 'ringkasan');
        if (! in_array($tab, ['ringkasan', 'abstrak', 'pembayaran', 'jadwal', 'agenda', 'profil'], true)) {
            $tab = 'ringkasan';
        }

        // Automatically switch to the relevant tab if validation failed on a specific form
        if ($request->session()->has('errors')) {
            $errBag = $request->session()->get('errors');
            if ($errBag->hasAny(['title', 'track', 'phone_whatsapp', 'affiliation', 'abstract_text'])) {
                $tab = 'abstrak';
            } elseif ($errBag->hasAny(['payment_method', 'transfer_reference', 'transfer_date', 'category', 'proof_file'])) {
                $tab = 'pembayaran';
            } elseif ($errBag->hasAny(['name', 'profile_photo', 'password'])) {
                $tab = 'profil';
            }
        }

        $submissions = AbstractSubmission::query()
            ->where('user_id', $user->id)
            ->with(['latestReview.reviewer', 'reviewer', 'approver', 'presentationSchedule.room'])
            ->latest('submitted_at')
            ->get();

        $invoice = PaymentInvoice::query()
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        if (! $invoice) {
            $defaultCategory = PaymentInvoice::resolveCategory('early_presenter');
            $invoice = PaymentInvoice::create([
                'user_id' => $user->id,
                'payer_name' => $user->name,
                'payer_email' => $user->email,
                'category' => 'early_presenter',
                'amount_usd' => $defaultCategory['usd'],
                'base_amount_idr' => $defaultCategory['idr'],
                'unique_code' => PaymentInvoice::generateUniqueCode(),
                'payment_method' => 'bank_transfer',
                'status' => PaymentInvoice::STATUS_UNPAID,
            ]);
        }

        $itineraries = ParticipantItinerary::query()
            ->where('user_id', $user->id)
            ->orderBy('id')
            ->get();

        if ($itineraries->isEmpty()) {
            $defaults = [
                ['day_label' => 'Day 1 · 19 Aug', 'title' => 'Opening Plenary & Keynote Speech', 'location' => 'Main Plenary Hall, Nusa Dua', 'schedule_time' => '09:00 – 11:30 WITA', 'category' => ParticipantItinerary::CATEGORY_CONFERENCE],
                ['day_label' => 'Day 1 · 19 Aug', 'title' => 'Welcome Networking Reception', 'location' => 'Garden Pavilion, Nusa Dua', 'schedule_time' => '18:00 – 20:00 WITA', 'category' => ParticipantItinerary::CATEGORY_CONFERENCE],
                ['day_label' => 'Day 2 · 20 Aug', 'title' => 'Parallel Track Sessions & Discussion', 'location' => 'Conference Rooms 1–4', 'schedule_time' => '09:00 – 16:30 WITA', 'category' => ParticipantItinerary::CATEGORY_CONFERENCE],
                ['day_label' => 'Day 3 · 21 Aug', 'title' => 'Ubud Cultural & Subak Heritage Tour', 'location' => 'Ubud & Tegallalang, Bali', 'schedule_time' => '08:30 – 15:30 WITA', 'category' => ParticipantItinerary::CATEGORY_ADDITIONAL],
                ['day_label' => 'Day 3 · 21 Aug', 'title' => 'Uluwatu Temple & Kecak Sunset', 'location' => 'Uluwatu Cliff, Bali', 'schedule_time' => '16:00 – 19:30 WITA', 'category' => ParticipantItinerary::CATEGORY_ADDITIONAL],
            ];
            foreach ($defaults as $item) {
                ParticipantItinerary::create(array_merge($item, [
                    'user_id' => $user->id,
                    'is_selected' => false,
                ]));
            }
            $itineraries = ParticipantItinerary::query()
                ->where('user_id', $user->id)
                ->orderBy('id')
                ->get();
        }

        $mySchedules = $submissions
            ->map(fn (AbstractSubmission $s) => $s->presentationSchedule)
            ->filter()
            ->sortBy(fn ($sched) => ($sched->presentation_date?->format('Y-m-d') ?? '') . ' ' . $sched->start_time)
            ->values();

        $hasSubmission = $submissions->isNotEmpty();
        $hasAssignedOrReviewed = $submissions->contains(fn (AbstractSubmission $s) => in_array($s->status, [
            AbstractSubmission::STATUS_UNDER_REVIEW,
            AbstractSubmission::STATUS_REVIEWED,
            AbstractSubmission::STATUS_REVISION_REQUIRED,
            AbstractSubmission::STATUS_ACCEPTED,
            AbstractSubmission::STATUS_REJECTED,
        ], true));
        $hasReviewed = $submissions->contains(fn (AbstractSubmission $s) => $s->latestReview !== null && $s->latestReview->isCompleted());
        $hasAccepted = $submissions->contains(fn (AbstractSubmission $s) => $s->status === AbstractSubmission::STATUS_ACCEPTED);
        $isPaid = $invoice->status === PaymentInvoice::STATUS_VERIFIED;
        $hasSchedule = $mySchedules->isNotEmpty();

        $firstSchedule = $mySchedules->first();

        // Simple, clear 4-step journey (no confusing jumps)
        $step1Done = $hasSubmission;
        $step2Done = $hasAccepted;
        $step3Done = $isPaid;
        $step4Done = $hasSchedule && $isPaid;

        $milestones = [
            [
                'step' => 1,
                'label' => 'Kirim Abstrak',
                'detail' => $hasSubmission ? $submissions->count() . ' naskah terkirim' : 'Belum mengirim',
                'state' => $step1Done ? 'done' : 'active',
            ],
            [
                'step' => 2,
                'label' => 'Review & OK Admin',
                'detail' => $hasAccepted
                    ? 'Disetujui (OK)'
                    : ($hasReviewed ? 'Menunggu OK Super Admin' : ($hasAssignedOrReviewed ? 'Sedang direview' : 'Menunggu penugasan')),
                'state' => $step2Done ? 'done' : ($step1Done ? 'active' : 'upcoming'),
            ],
            [
                'step' => 3,
                'label' => 'Pembayaran',
                'detail' => $invoice->statusLabel(),
                'state' => $step3Done ? 'done' : ($step2Done ? 'active' : 'upcoming'),
            ],
            [
                'step' => 4,
                'label' => 'Presentasi',
                'detail' => $firstSchedule
                    ? ($firstSchedule->room?->name . ' · ' . $firstSchedule->formattedTimeRange())
                    : 'Menunggu jadwal',
                'state' => $step4Done ? 'done' : (($step3Done || $hasSchedule) ? 'active' : 'upcoming'),
            ],
        ];

        // Single clear "What should I do next?" prompt for the participant
        if (! $hasSubmission) {
            $nextAction = [
                'kicker' => 'Langkah 1 dari 4',
                'title' => 'Mulai dengan mengirim abstrak Anda',
                'body' => 'Pilih jalur riset (track) dan kirimkan abstrak Anda. Setelah dikirim, panitia akan menugaskan Reviewer.',
                'cta_label' => 'Kirim Abstrak Sekarang',
                'cta_href' => route('portal.peserta', ['tab' => 'abstrak', 'compose' => 1]),
            ];
        } elseif (! $hasAccepted) {
            $nextAction = [
                'kicker' => 'Langkah 2 dari 4',
                'title' => $hasReviewed ? 'Hasil review sedang ditinjau Super Admin' : 'Abstrak Anda sedang dalam proses penilaian',
                'body' => 'Anda tidak perlu melakukan tindakan saat ini. Keputusan final (OK) dan catatan review akan muncul di menu Naskah Abstrak.',
                'cta_label' => 'Lihat Status Abstrak',
                'cta_href' => route('portal.peserta', ['tab' => 'abstrak']),
            ];
        } elseif (! $isPaid) {
            $nextAction = [
                'kicker' => 'Langkah 3 dari 4 · Perlu Tindakan',
                'title' => $invoice->status === PaymentInvoice::STATUS_PENDING_VERIFICATION
                    ? 'Konfirmasi pembayaran Anda sedang diverifikasi Keuangan'
                    : 'Abstrak diterima (OK) — selesaikan pembayaran registrasi',
                'body' => $invoice->status === PaymentInvoice::STATUS_PENDING_VERIFICATION
                    ? "Nomor referensi {$invoice->transfer_reference} telah diterima. Tim Keuangan akan mencocokkan mutasi dengan kode unik {$invoice->formattedUniqueCode()}."
                    : "Transfer tepat sebesar {$invoice->formattedTotalIdr()} (termasuk kode unik {$invoice->formattedUniqueCode()}) lalu kirim konfirmasi transfer.",
                'cta_label' => $invoice->status === PaymentInvoice::STATUS_PENDING_VERIFICATION ? 'Lihat Status Pembayaran' : 'Bayar & Konfirmasi Transfer',
                'cta_href' => route('portal.peserta', ['tab' => 'pembayaran']),
            ];
        } else {
            $nextAction = [
                'kicker' => 'Semua Tahap Selesai',
                'title' => $firstSchedule
                    ? "Anda dijadwalkan presentasi di {$firstSchedule->room?->name}"
                    : 'Registrasi lunas — menunggu penetapan ruangan presentasi',
                'body' => $firstSchedule
                    ? "{$firstSchedule->formattedDate()}, pukul {$firstSchedule->formattedTimeRange()} WITA. Silakan hadir 15 menit sebelum sesi dimulai."
                    : 'Abstrak Anda sudah OK dan pembayaran terverifikasi. Panitia akan segera menetapkan ruangan dan slot waktu Anda.',
                'cta_label' => 'Lihat Jadwal Saya',
                'cta_href' => route('portal.peserta', ['tab' => 'jadwal']),
            ];
        }

        $participantPackages = collect(PaymentInvoice::categoriesWithLiveRates())
            ->only(['early_presenter', 'standard_presenter', 'student_presenter', 'in_person_attendee', 'virtual_presenter', 'virtual_attendee'])
            ->all();

        return view('portal.peserta.index', [
            'user' => $user,
            'tab' => $tab,
            'openCompose' => $request->boolean('compose'),
            'nextAction' => $nextAction,
            'submissions' => $submissions,
            'mySchedules' => $mySchedules,
            'invoice' => $invoice,
            'conferenceSessions' => $itineraries->where('category', ParticipantItinerary::CATEGORY_CONFERENCE)->values(),
            'additionalPrograms' => $itineraries->where('category', ParticipantItinerary::CATEGORY_ADDITIONAL)->values(),
            'selectedAgendaCount' => $itineraries->where('is_selected', true)->count(),
            'milestones' => $milestones,
            'tracks' => AbstractSubmission::TRACKS,
            'formats' => AbstractSubmission::FORMATS,
            'packages' => $participantPackages,
        ]);
    }

    public function storeAbstract(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'track' => ['required', 'string', 'max:180'],
            'presentation_format' => ['required', 'in:in_person_oral,in_person_poster,virtual_live'],
            'phone_whatsapp' => ['required', 'string', 'max:40'],
            'affiliation' => ['required', 'string', 'max:180'],
            'co_authors' => ['nullable', 'string', 'max:1000'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'abstract_text' => ['required', 'string', 'min:80', 'max:3500'],
        ], [
            'abstract_text.min' => 'Isi abstrak terlalu singkat (minimal 80 karakter; anjuran 150–250 kata).',
        ]);

        $submission = AbstractSubmission::create([
            'user_id' => $user->id,
            'reviewer_id' => null,
            'author_name' => $user->name,
            'author_email' => $user->email,
            'phone_whatsapp' => $validated['phone_whatsapp'],
            'affiliation' => $validated['affiliation'],
            'co_authors' => AbstractSubmission::normalizeCoAuthors($validated['co_authors'] ?? null),
            'track' => $validated['track'],
            'title' => $validated['title'],
            'abstract_text' => $validated['abstract_text'],
            'keywords' => $validated['keywords'] ?? null,
            'presentation_format' => $validated['presentation_format'],
            'status' => AbstractSubmission::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('portal.peserta', ['tab' => 'abstrak'])
            ->with('portal_success', "Abstrak {$submission->code} berhasil dikirim dan menunggu penugasan Reviewer oleh Admin.");
    }

    public function changePackage(Request $request, PaymentInvoice $invoice): RedirectResponse
    {
        abort_unless((int) $invoice->user_id === (int) $request->user()->id, 403);
        abort_if($invoice->status === PaymentInvoice::STATUS_VERIFIED, 422, 'Tagihan yang sudah terverifikasi tidak dapat diubah.');

        $allowed = ['early_presenter', 'standard_presenter', 'student_presenter', 'in_person_attendee', 'virtual_presenter', 'virtual_attendee'];

        $validated = $request->validate([
            'category' => ['required', 'in:' . implode(',', $allowed)],
        ]);

        $meta = PaymentInvoice::resolveCategory($validated['category']);

        $invoice->update([
            'category' => $validated['category'],
            'amount_usd' => $meta['usd'],
            'base_amount_idr' => $meta['idr'],
            'total_amount_idr' => $meta['idr'] + (int) $invoice->unique_code,
        ]);

        return redirect()
            ->route('portal.peserta', ['tab' => 'pembayaran'])
            ->with('portal_success', "Kategori tagihan diperbarui ke {$meta['label']}. Total transfer: {$invoice->fresh()->formattedTotalIdr()}.");
    }

    public function confirmPayment(Request $request, PaymentInvoice $invoice): RedirectResponse
    {
        abort_unless((int) $invoice->user_id === (int) $request->user()->id, 403);
        abort_if($invoice->status === PaymentInvoice::STATUS_VERIFIED, 422, 'Tagihan ini sudah terverifikasi.');

        $validated = $request->validate([
            'payment_method' => ['required', 'in:bank_transfer,international_wire,virtual_account'],
            'transfer_reference' => ['required', 'string', 'min:4', 'max:120'],
            'transfer_date' => ['required', 'date'],
            'phone_whatsapp' => ['nullable', 'string', 'max:40'],
            'proof_note' => ['nullable', 'string', 'max:1000'],
            'proof_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $proofPath = $invoice->proof_file;
        if ($request->hasFile('proof_file')) {
            AvatarUpload::delete($invoice->proof_file);
            $proofPath = AvatarUpload::storeProof($request->file('proof_file'), 'inv-' . $invoice->id);
        }

        $invoice->update([
            'payment_method' => $validated['payment_method'],
            'transfer_reference' => $validated['transfer_reference'],
            'transfer_date' => $validated['transfer_date'],
            'phone_whatsapp' => $validated['phone_whatsapp'] ?: $invoice->phone_whatsapp,
            'proof_note' => $validated['proof_note'] ?? null,
            'proof_file' => $proofPath,
            'status' => PaymentInvoice::STATUS_PENDING_VERIFICATION,
        ]);

        return redirect()
            ->route('portal.peserta', ['tab' => 'pembayaran'])
            ->with('portal_success', "Konfirmasi & bukti transfer dengan kode unik {$invoice->formattedUniqueCode()} telah diteruskan ke Tim Keuangan.");
    }

    public function storeItinerary(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:' . ParticipantItinerary::CATEGORY_CONFERENCE . ',' . ParticipantItinerary::CATEGORY_ADDITIONAL],
            'title' => ['required', 'string', 'max:200'],
            'day_label' => ['required', 'string', 'max:80'],
            'schedule_time' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:160'],
        ]);

        ParticipantItinerary::create([
            'user_id' => $request->user()->id,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'day_label' => $validated['day_label'],
            'schedule_time' => $validated['schedule_time'],
            'location' => $validated['location'],
            'is_selected' => true,
        ]);

        return redirect()
            ->route('portal.peserta', ['tab' => 'agenda'])
            ->with('portal_success', 'Agenda baru berhasil ditambahkan ke rencana Anda.');
    }

    public function toggleItinerary(Request $request, ParticipantItinerary $itinerary): RedirectResponse|JsonResponse
    {
        abort_unless((int) $itinerary->user_id === (int) $request->user()->id, 403);

        $itinerary->update([
            'is_selected' => ! $itinerary->is_selected,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'id' => $itinerary->id,
                'is_selected' => $itinerary->is_selected,
            ]);
        }

        return redirect()
            ->route('portal.peserta', ['tab' => 'agenda'])
            ->with('portal_success', $itinerary->is_selected ? 'Agenda ditambahkan ke rencana kunjungan Anda.' : 'Agenda dihapus dari rencana kunjungan Anda.');
    }

    public function destroyItinerary(Request $request, ParticipantItinerary $itinerary): RedirectResponse
    {
        abort_unless((int) $itinerary->user_id === (int) $request->user()->id, 403);
        $title = $itinerary->title;
        $itinerary->delete();

        return redirect()
            ->route('portal.peserta', ['tab' => 'agenda'])
            ->with('portal_success', "Agenda \"{$title}\" dihapus.");
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $updates = [
            'name' => $validated['name'],
        ];

        if ($request->hasFile('profile_photo')) {
            AvatarUpload::delete($user->profile_photo);
            $newPath = AvatarUpload::store($request->file('profile_photo'), 'user-' . $user->id);
            $updates['profile_photo'] = $newPath;

            // Keep linked CommitteeMember photo synced if this user is on committee
            CommitteeMember::where('user_id', $user->id)->update(['photo' => $newPath]);
        } elseif ($request->boolean('remove_photo')) {
            AvatarUpload::delete($user->profile_photo);
            $updates['profile_photo'] = null;
        }

        if (! empty($validated['password'])) {
            $updates['password'] = Hash::make($validated['password']);
        }

        $user->update($updates);
        Site::clearCache();

        return redirect()
            ->route('portal.peserta', ['tab' => 'profil'])
            ->with('portal_success', 'Profil & foto Anda berhasil diperbarui.');
    }
}
