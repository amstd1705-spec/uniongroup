<?php

namespace App\Http\Controllers;

use App\Models\AbstractSubmission;
use App\Models\PaymentInvoice;
use App\Models\PublicEnquiry;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\AvatarUpload;
use App\Support\ConferenceMailer;
use App\Support\CurrencyRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PublicSubmissionController extends Controller
{

    /**
     * Save real public Abstract Submission (/abstract-submission) into DB.
     */
    public function submitAbstract(Request $request): RedirectResponse
    {
        $combinedName = trim((string) $request->input('first_name', '') . ' ' . (string) $request->input('last_name', ''));
        if ($combinedName !== '') {
            $request->merge(['author_name' => $combinedName]);
        }

        $validated = $request->validate([
            'first_name' => ['nullable', 'string', 'max:120'],
            'last_name' => ['nullable', 'string', 'max:120'],
            'author_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'affiliation' => ['required', 'string', 'max:255'],
            'track' => ['required', 'string', 'max:180'],
            'title' => ['required', 'string', 'max:200'],
            'abstract' => ['required', 'string', 'min:80', 'max:3500'],
            'format' => ['required', 'string', 'max:80'],
            'coauthors' => ['nullable', 'string', 'max:1000'],
        ]);

        $trackMap = [
            'Social Sciences & Cultural Studies' => 'Track 1 · Social Sciences & Cultural Studies',
            'Language, Linguistics & Communication' => 'Track 2 · Language, Linguistics & Communication',
            'Tourism, Hospitality & Destination Management' => 'Track 3 · Tourism, Hospitality & Destination Management',
            'Interdisciplinary & Emerging Perspectives' => 'Track 4 · Interdisciplinary & Emerging Perspectives',
        ];
        $track = $trackMap[$validated['track']] ?? $validated['track'];

        $formatMap = [
            'In-person oral presentation' => 'in_person_oral',
            'In-person poster presentation' => 'in_person_poster',
            'Live virtual presentation' => 'virtual_live',
            'in_person_oral' => 'in_person_oral',
            'in_person_poster' => 'in_person_poster',
            'virtual_live' => 'virtual_live',
        ];
        $format = $formatMap[$validated['format']] ?? 'in_person_oral';

        $submittedEmail = strtolower(trim($validated['email']));
        $createdNewUser = false;
        $user = User::where('email', $submittedEmail)->first();
        if (! $user) {
            $user = User::create([
                'name' => $validated['author_name'],
                'email' => $submittedEmail,
                'role' => User::ROLE_PESERTA,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
            $createdNewUser = true;
        }

        $submission = AbstractSubmission::create([
            'user_id' => $user->id,
            'author_name' => $validated['author_name'],
            'author_email' => $submittedEmail,
            'phone_whatsapp' => $validated['phone'],
            'affiliation' => $validated['affiliation'],
            'co_authors' => AbstractSubmission::normalizeCoAuthors($validated['coauthors'] ?? null),
            'track' => $track,
            'title' => $validated['title'],
            'abstract_text' => $validated['abstract'],
            'presentation_format' => $format,
            'status' => AbstractSubmission::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        // Ensure participant also has an invoice ready in Keuangan & Portal Peserta
        if (! PaymentInvoice::where('user_id', $user->id)->exists()) {
            $category = $format === 'virtual_live' ? 'virtual_presenter' : 'early_presenter';
            $usd = $this->categoryUsdAmount($category);
            PaymentInvoice::create([
                'user_id' => $user->id,
                'payer_name' => $validated['author_name'],
                'payer_email' => $validated['email'],
                'phone_whatsapp' => $validated['phone'],
                'affiliation' => $validated['affiliation'],
                'category' => $category,
                'amount_usd' => $usd,
                'base_amount_idr' => $usd * self::USD_TO_IDR,
                'payment_method' => 'bank_transfer',
                'status' => PaymentInvoice::STATUS_UNPAID,
            ]);
        }

        $accountHint = $createdNewUser
            ? " Akun Portal Peserta dibuat otomatis ({$user->email} · password default: password)."
            : " Pantau status review melalui Portal Peserta ({$user->email}).";

        ConferenceMailer::sendSafe(
            recipientEmail: $submittedEmail,
            subject: "ICSoLT 2027 · Abstract Received ({$submission->code})",
            kicker: 'Abstract Submission',
            heading: 'Abstract Submission Confirmation',
            greeting: 'Dear ' . $validated['author_name'] . ',',
            paragraphs: [
                'Thank you for submitting your abstract to ICSoLT 2027. Your manuscript has been recorded and forwarded for peer review.',
                $createdNewUser
                    ? "Your Participant Portal account is now active ({$user->email} · default password: password). You may sign in anytime to track review status and payment."
                    : "You may track your review progress anytime via the Participant Portal ({$user->email}).",
            ],
            details: [
                'Submission Code' => $submission->code,
                'Title' => $submission->title,
                'Track' => $submission->track,
                'Institution' => $submission->affiliation,
            ],
            actionLabel: 'Open Participant Portal',
            actionUrl: url('/login'),
        );

        return back()->with(
            'abstract_success',
            "Abstrak berhasil dikirim dengan kode {$submission->code} dan telah masuk antrean admin.{$accountHint}"
        );
    }

    /**
     * Save real public Registration (/registration) into users + payment_invoices.
     */
    public function submitRegistration(Request $request): RedirectResponse
    {
        $allowedCategories = array_keys(PaymentInvoice::CATEGORIES);
        $combinedName = trim((string) $request->input('first_name', '') . ' ' . (string) $request->input('last_name', ''));
        if ($combinedName !== '') {
            $request->merge(['payer_name' => $combinedName]);
        }

        $validated = $request->validate([
            'first_name' => ['nullable', 'string', 'max:120'],
            'last_name' => ['nullable', 'string', 'max:120'],
            'payer_name' => ['required', 'string', 'max:255'],
            'payer_email' => ['required', 'email', 'max:255'],
            'phone_whatsapp' => ['required', 'string', 'max:40'],
            'affiliation' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:' . implode(',', $allowedCategories)],
            'payment_method' => ['required', 'in:bank_transfer,international_wire,virtual_account'],
        ]);

        $submittedEmail = strtolower(trim($validated['payer_email']));
        $createdNewUser = false;
        $user = User::where('email', $submittedEmail)->first();
        if (! $user) {
            $user = User::create([
                'name' => $validated['payer_name'],
                'email' => $submittedEmail,
                'role' => User::ROLE_PESERTA,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
            $createdNewUser = true;
        }

        $usd = $this->categoryUsdAmount($validated['category']);
        $invoice = PaymentInvoice::create([
            'user_id' => $user->id,
            'payer_name' => $validated['payer_name'],
            'payer_email' => $submittedEmail,
            'phone_whatsapp' => $validated['phone_whatsapp'],
            'affiliation' => $validated['affiliation'],
            'category' => $validated['category'],
            'amount_usd' => $usd,
            'base_amount_idr' => CurrencyRate::usdToIdr($usd),
            'payment_method' => $validated['payment_method'],
            'status' => PaymentInvoice::STATUS_UNPAID,
        ]);

        $accountHint = $createdNewUser
            ? " Akun Portal Peserta otomatis aktif ({$user->email} · password default: password)."
            : " Masuk ke Portal Peserta ({$user->email}) untuk unggah konfirmasi transfer.";

        ConferenceMailer::sendSafe(
            recipientEmail: $submittedEmail,
            subject: "ICSoLT 2027 · Registration Invoice ({$invoice->invoice_number})",
            kicker: 'Conference Registration',
            heading: 'Registration & Invoice Confirmation',
            greeting: 'Dear ' . $validated['payer_name'] . ',',
            paragraphs: [
                'Thank you for completing your ICSoLT 2027 registration. Please find your invoice details below.',
                'Sign in to the Participant Portal to upload your payment confirmation for Finance verification.',
            ],
            details: array_filter([
                'Invoice Number' => $invoice->invoice_number,
                'Total Transfer (IDR)' => $invoice->formattedTotalIdr(),
                'Unique Code' => $invoice->formattedUniqueCode(),
                'Portal Email' => $user->email,
                'Default Password' => $createdNewUser ? 'password' : null,
            ]),
            actionLabel: 'Sign In to Participant Portal',
            actionUrl: url('/login'),
        );

        return back()->with(
            'registration_success',
            "Registrasi tersimpan! Nomor Invoice {$invoice->invoice_number} · Nominal transfer: {$invoice->formattedTotalIdr()} (kode unik {$invoice->formattedUniqueCode()}).{$accountHint}"
        );
    }

    /**
     * Save all public enquiries (contact, speaker, co-host, sponsor, partner, host, excursion, newsletter) to DB.
     */
    public function submitEnquiry(Request $request): RedirectResponse
    {
        $type = (string) $request->input('enquiry_type', 'contact');
        $allowedTypes = array_keys(PublicEnquiry::TYPES);
        if (! in_array($type, $allowedTypes, true)) {
            $type = 'contact';
        }

        if ($type === 'newsletter') {
            $validated = $request->validate([
                'email' => ['required', 'email', 'max:255'],
            ]);

            $exists = PublicEnquiry::where('enquiry_type', 'newsletter')
                ->where('email', $validated['email'])
                ->exists();

            if (! $exists) {
                PublicEnquiry::create([
                    'enquiry_type' => 'newsletter',
                    'email' => $validated['email'],
                    'subject' => 'Langganan Newsletter ICSoLT',
                    'status' => PublicEnquiry::STATUS_NEW,
                ]);
            }

            return back()->with('newsletter_success', __('Thank you! Your email has been subscribed to ICSoLT updates.'));
        }

        $combinedName = trim((string) $request->input('first_name', '') . ' ' . (string) $request->input('last_name', ''));
        if ($combinedName !== '') {
            $request->merge(['name' => $combinedName]);
        }

        if ($type === 'excursion') {
            $validated = $request->validate([
                'first_name' => ['nullable', 'string', 'max:120'],
                'last_name' => ['nullable', 'string', 'max:120'],
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['required', 'string', 'max:40'],
                'destinations' => ['required', 'array', 'min:1'],
                'destinations.*' => ['string', 'max:255'],
                'notes' => ['nullable', 'string', 'max:2000'],
            ]);

            PublicEnquiry::create([
                'enquiry_type' => 'excursion',
                'name' => $validated['name'],
                'email' => $request->user()?->email,
                'phone' => $validated['phone'],
                'subject' => 'Rencana Wisata (' . count($validated['destinations']) . ' destinasi)',
                'message' => $validated['notes'] ?? null,
                'metadata' => ['destinations' => array_values($validated['destinations'])],
                'status' => PublicEnquiry::STATUS_NEW,
            ]);

            return back()->with('excursion_success', __('Your excursion itinerary preference has been saved and forwarded to the ICSoLT organising committee.'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'organisation' => ['nullable', 'string', 'max:255'],
            'topic' => ['nullable', 'string', 'max:160'],
            'partner_role' => ['nullable', 'string', 'max:80'],
            'viewer_mode' => ['nullable', 'string', 'max:120'],
            'speaker_role' => ['nullable', 'string', 'max:160'],
            'talk_title' => ['nullable', 'string', 'max:220'],
            'interest' => ['required', 'string', 'min:10', 'max:3000'],
            'logo_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo_file')) {
            $logoPath = AvatarUpload::storePartnerLogo($request->file('logo_file'), $type);
        }

        $subject = match ($type) {
            'contact' => $validated['topic'] ?: 'Pertanyaan Umum',
            'partner', 'host', 'co-host' => ! empty($validated['partner_role'])
                ? $validated['partner_role'] . ' — ' . ($validated['organisation'] ?? 'Partner')
                : (PublicEnquiry::TYPES[$type] ?? ucfirst($type)),
            'viewer' => ! empty($validated['viewer_mode'])
                ? 'Viewer — ' . $validated['viewer_mode']
                : 'Pendaftar Viewer',
            'speaker' => trim(($validated['speaker_role'] ? $validated['speaker_role'] . ' — ' : '') . ($validated['talk_title'] ?? 'Usulan Pembicara')),
            default => PublicEnquiry::TYPES[$type] ?? ucfirst($type),
        };

        $metadata = array_filter([
            'topic' => $validated['topic'] ?? null,
            'partner_role' => $validated['partner_role'] ?? null,
            'viewer_mode' => $validated['viewer_mode'] ?? null,
            'speaker_role' => $validated['speaker_role'] ?? null,
            'talk_title' => $validated['talk_title'] ?? null,
        ]);

        $enquiry = PublicEnquiry::create([
            'enquiry_type' => $type,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'organisation' => $validated['organisation'] ?? null,
            'subject' => $subject,
            'message' => $validated['interest'],
            'logo_file' => $logoPath,
            'metadata' => ! empty($metadata) ? $metadata : null,
            'status' => PublicEnquiry::STATUS_NEW,
        ]);

        $enqDetails = array_filter([
            'Category' => $enquiry->typeLabel(),
            'Name' => $enquiry->name,
            'Institution' => $enquiry->organisation,
            'Subject' => $enquiry->subject,
            'Phone / WhatsApp' => $enquiry->phone,
        ]);

        ConferenceMailer::sendSafe(
            recipientEmail: $enquiry->email,
            subject: "ICSoLT 2027 · Confirmation: {$subject}",
            kicker: $enquiry->typeLabel(),
            heading: 'Submission Received',
            greeting: 'Dear ' . $enquiry->name . ',',
            paragraphs: [
                'Thank you for contacting and registering with ICSoLT 2027. Our team has received your submission and will review it promptly.',
            ],
            details: $enqDetails,
            footnote: 'ICSoLT 2027 Secretariat · Bali, Indonesia',
        );

        ConferenceMailer::notifySecretariat(
            subject: "[ICSoLT] New {$enquiry->typeLabel()}: {$enquiry->name}",
            kicker: 'Public Form Submission',
            heading: $enquiry->typeLabel(),
            paragraphs: [$enquiry->message],
            details: $enqDetails + ['Email' => $enquiry->email],
            actionLabel: 'Review in Admin Portal',
            actionUrl: url('/portal/admin?tab=pesan'),
        );

        return back()->with(
            'public_success',
            __('Thank you! Your submission has been saved and forwarded directly to our team.')
        );
    }

    private function categoryUsdAmount(string $category): int
    {
        $cfg = SiteSetting::allValues();
        $map = [
            'early_presenter' => (int) ($cfg['fee_presenter_early'] ?? 320),
            'standard_presenter' => (int) ($cfg['fee_presenter_standard'] ?? 390),
            'student_presenter' => (int) ($cfg['fee_student_early'] ?? 220),
            'in_person_attendee' => (int) ($cfg['fee_attendee_early'] ?? 190),
            'virtual_presenter' => (int) ($cfg['fee_virtual_presenter_early'] ?? 160),
            'virtual_attendee' => (int) ($cfg['fee_virtual_attendee_early'] ?? 95),
            'co_host' => PaymentInvoice::CATEGORIES['co_host']['usd'] ?? 1500,
            'sponsor' => PaymentInvoice::CATEGORIES['sponsor']['usd'] ?? 2500,
        ];

        return $map[$category] ?? (int) (PaymentInvoice::CATEGORIES[$category]['usd'] ?? 190);
    }
}
