<?php

namespace Database\Seeders;

use App\Models\AbstractReview;
use App\Models\AbstractSubmission;
use App\Models\CommitteeMember;
use App\Models\ConferenceJournal;
use App\Models\ConferencePartner;
use App\Models\ConferenceProceeding;
use App\Models\ConferenceRoom;
use App\Models\ParticipantItinerary;
use App\Models\PaymentInvoice;
use App\Models\PresentationSchedule;
use App\Models\PublicEnquiry;
use App\Models\User;
use App\Support\Site;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CleanHostingDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach ([
            'presentation_schedules',
            'abstract_reviews',
            'abstract_submissions',
            'payment_invoices',
            'participant_itineraries',
            'committee_members',
            'conference_partners',
            'conference_journals',
            'conference_proceedings',
            'public_enquiries',
            'users',
        ] as $table) {
            DB::table($table)->truncate();
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // 1. Core 4 Role Accounts + 3 Academic Presenters (password: "password")
        $password = Hash::make('password');

        $superAdmin = User::create([
            'name' => 'Super Admin ICSoLT',
            'email' => 'superadmin@icsolt-conference.org',
            'role' => User::ROLE_SUPER_ADMIN,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $reviewer = User::create([
            'name' => 'Dr. I Wayan Suryasa',
            'email' => 'reviewer@icsolt-conference.org',
            'role' => User::ROLE_REVIEWER,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $keuangan = User::create([
            'name' => 'Tim Keuangan ICSoLT',
            'email' => 'keuangan@icsolt-conference.org',
            'role' => User::ROLE_KEUANGAN,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $peserta = User::create([
            'name' => 'Ni Luh Putu Sari',
            'email' => 'peserta@icsolt-conference.org',
            'role' => User::ROLE_PESERTA,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $siti = User::create([
            'name' => 'Dr. Siti Rahmawati',
            'email' => 's.rahmawati@ugm.ac.id',
            'role' => User::ROLE_PESERTA,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $daniel = User::create([
            'name' => 'Prof. Daniel Okafor',
            'email' => 'd.okafor@unimelb.edu.au',
            'role' => User::ROLE_PESERTA,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $ayu = User::create([
            'name' => 'Ayu Pratiwi Kusuma',
            'email' => 'ayu.kusuma@poltekpar-bali.ac.id',
            'role' => User::ROLE_PESERTA,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        // 2. 4 Professional Abstract Submissions
        $abs1 = AbstractSubmission::create([
            'code' => 'ABS-2027-001',
            'user_id' => $peserta->id,
            'reviewer_id' => $reviewer->id,
            'approved_by' => $superAdmin->id,
            'author_name' => $peserta->name,
            'author_email' => $peserta->email,
            'phone_whatsapp' => '+62 812-3890-4412',
            'affiliation' => 'Universitas Udayana, Denpasar',
            'co_authors' => 'Ni Made Sri Wahyuni, Putu Eka Pratama',
            'track' => 'Track 1 · Social Sciences & Cultural Studies',
            'title' => 'Living Heritage Governance and Community-Led Cultural Tourism in Southern Bali',
            'abstract_text' => 'Community-managed heritage villages in southern Bali face intensifying tension between high-volume visitor demand and customary spatial governance. Drawing on eighteen months of ethnographic fieldwork across three desa adat in Badung and Gianyar, this paper examines how local banjar councils negotiate carrying capacity, revenue sharing, and ritual calendars with regional hospitality operators. Our findings identify three governance mechanisms that sustain ritual integrity without excluding younger residents from tourism livelihoods.',
            'keywords' => 'living heritage, desa adat, regenerative tourism, Bali, cultural governance',
            'presentation_format' => 'in_person_oral',
            'status' => AbstractSubmission::STATUS_ACCEPTED,
            'is_published_public' => true,
            'submitted_at' => now()->subDays(10),
            'approved_at' => now()->subDays(3),
        ]);

        $abs2 = AbstractSubmission::create([
            'code' => 'ABS-2027-002',
            'user_id' => $siti->id,
            'reviewer_id' => $reviewer->id,
            'approved_by' => $superAdmin->id,
            'author_name' => $siti->name,
            'author_email' => $siti->email,
            'phone_whatsapp' => '+62 811-2650-8831',
            'affiliation' => 'Universitas Gadjah Mada, Yogyakarta',
            'co_authors' => 'Hannah Lindqvist',
            'track' => 'Track 2 · Language, Linguistics & Communication',
            'title' => 'Multilingual Linguistic Landscapes and Script Visibility in Nusa Dua Hospitality Corridors',
            'abstract_text' => 'Public signage in international resort enclaves reveals subtle hierarchies among heritage scripts, national languages, and global lingua francas. This study analyses a georeferenced corpus of 486 commercial, civic, and regulatory signs collected along Nusa Dua and Tanjung Benoa corridors in Bali, demonstrating how participatory translation workshops between local linguists and destination designers strengthen both cultural legibility and visitor engagement.',
            'keywords' => 'linguistic landscape, Aksara Bali, multilingual signage, hospitality discourse',
            'presentation_format' => 'in_person_oral',
            'status' => AbstractSubmission::STATUS_ACCEPTED,
            'is_published_public' => true,
            'submitted_at' => now()->subDays(8),
            'approved_at' => now()->subDays(2),
        ]);

        $abs3 = AbstractSubmission::create([
            'code' => 'ABS-2027-003',
            'user_id' => $daniel->id,
            'reviewer_id' => $reviewer->id,
            'author_name' => $daniel->name,
            'author_email' => $daniel->email,
            'phone_whatsapp' => '+61 412 889 204',
            'affiliation' => 'University of Melbourne, Australia',
            'co_authors' => 'Dr. Arya Mahendra',
            'track' => 'Track 3 · Tourism, Hospitality & Destination Management',
            'title' => 'Regenerative Hospitality Indicators for Eco-Certified Resorts in Island Destinations',
            'abstract_text' => 'Eco-certification schemes in tropical island hospitality often prioritise energy metrics while overlooking socio-cultural reciprocity. This comparative study evaluates 24 eco-certified resorts across Bali and Lombok, proposing an integrated regenerative hospitality index covering water stewardship, fair local procurement, and cultural heritage investment.',
            'keywords' => 'regenerative hospitality, eco-certification, island tourism, sustainability metrics',
            'presentation_format' => 'in_person_oral',
            'status' => AbstractSubmission::STATUS_REVIEWED,
            'submitted_at' => now()->subDays(5),
        ]);

        $abs4 = AbstractSubmission::create([
            'code' => 'ABS-2027-004',
            'user_id' => $ayu->id,
            'reviewer_id' => $reviewer->id,
            'author_name' => $ayu->name,
            'author_email' => $ayu->email,
            'phone_whatsapp' => '+62 813-3902-1174',
            'affiliation' => 'Politeknik Pariwisata Bali',
            'co_authors' => null,
            'track' => 'Track 4 · Interdisciplinary & Emerging Perspectives',
            'title' => 'Ethical AI Adoption and Cultural Storytelling in Community-Based UMKM Platforms',
            'abstract_text' => 'Micro and small cultural enterprises in Bali increasingly adopt generative tools for multilingual product storytelling. Through participatory workshops with 30 artisan cooperatives, this research maps ethical guardrails for preserving authentic Balinese narrative voice while expanding international market reach.',
            'keywords' => 'ethical AI, UMKM, cultural storytelling, creative economy',
            'presentation_format' => 'virtual_live',
            'status' => AbstractSubmission::STATUS_UNDER_REVIEW,
            'submitted_at' => now()->subDays(2),
        ]);

        // 3. 3 Abstract Reviews
        AbstractReview::create([
            'abstract_submission_id' => $abs1->id,
            'reviewer_id' => $reviewer->id,
            'relevance_score' => 5,
            'methodology_score' => 5,
            'originality_score' => 4,
            'clarity_score' => 5,
            'recommendation' => 'accept',
            'comments_for_author' => 'Strong ethnographic grounding with clear policy implications for community-led heritage governance.',
            'reviewed_at' => now()->subDays(4),
        ]);

        AbstractReview::create([
            'abstract_submission_id' => $abs2->id,
            'reviewer_id' => $reviewer->id,
            'relevance_score' => 5,
            'methodology_score' => 4,
            'originality_score' => 5,
            'clarity_score' => 5,
            'recommendation' => 'accept',
            'comments_for_author' => 'Well-structured corpus study of Aksara Bali and multilingual hospitality signage.',
            'reviewed_at' => now()->subDays(3),
        ]);

        AbstractReview::create([
            'abstract_submission_id' => $abs3->id,
            'reviewer_id' => $reviewer->id,
            'relevance_score' => 4,
            'methodology_score' => 4,
            'originality_score' => 4,
            'clarity_score' => 4,
            'recommendation' => 'minor_revision',
            'comments_for_author' => 'Solid comparative dataset; clarify indicator weighting methodology in the final camera-ready version.',
            'reviewed_at' => now()->subDay(),
        ]);

        // 4. 2 Presentation Schedules (matching Room A & Room C)
        $roomA = ConferenceRoom::where('code', 'ROOM-A')->first() ?? ConferenceRoom::first();
        $roomC = ConferenceRoom::where('code', 'ROOM-C')->first() ?? ConferenceRoom::skip(1)->first() ?? $roomA;

        if ($roomA) {
            PresentationSchedule::create([
                'abstract_submission_id' => $abs1->id,
                'conference_room_id' => $roomA->id,
                'presentation_date' => '2027-08-19',
                'start_time' => '09:00:00',
                'end_time' => '09:15:00',
                'slot_order' => 1,
                'session_label' => 'Parallel Track 1 · Cultural Governance',
                'session_chair' => 'Prof. Dr. I Made Santika',
                'scheduled_by' => $superAdmin->id,
            ]);
        }

        if ($roomC) {
            PresentationSchedule::create([
                'abstract_submission_id' => $abs2->id,
                'conference_room_id' => $roomC->id,
                'presentation_date' => '2027-08-19',
                'start_time' => '09:20:00',
                'end_time' => '09:35:00',
                'slot_order' => 1,
                'session_label' => 'Parallel Track 2 · Linguistic Landscapes',
                'session_chair' => 'Dr. I Wayan Suryasa',
                'scheduled_by' => $superAdmin->id,
            ]);
        }

        // 5. 4 Payment Invoices (using live CurrencyRate)
        $early = PaymentInvoice::resolveCategory('early_presenter');
        $student = PaymentInvoice::resolveCategory('student_presenter');
        $attendee = PaymentInvoice::resolveCategory('in_person_attendee');
        $virtual = PaymentInvoice::resolveCategory('virtual_presenter');

        PaymentInvoice::create([
            'user_id' => $peserta->id,
            'payer_name' => $peserta->name,
            'payer_email' => $peserta->email,
            'phone_whatsapp' => '+62 812-3890-4412',
            'affiliation' => 'Universitas Udayana, Denpasar',
            'category' => 'early_presenter',
            'amount_usd' => $early['usd'],
            'base_amount_idr' => $early['idr'],
            'payment_method' => 'bank_transfer',
            'transfer_reference' => 'TRX-BCA-20270801',
            'transfer_date' => now()->subDays(2)->toDateString(),
            'status' => PaymentInvoice::STATUS_VERIFIED,
            'verified_by' => $keuangan->id,
            'verified_at' => now()->subDay(),
            'finance_notes' => 'Pembayaran terverifikasi sesuai mutasi rekening.',
        ]);

        PaymentInvoice::create([
            'user_id' => $siti->id,
            'payer_name' => $siti->name,
            'payer_email' => $siti->email,
            'phone_whatsapp' => '+62 811-2650-8831',
            'affiliation' => 'Universitas Gadjah Mada, Yogyakarta',
            'category' => 'early_presenter',
            'amount_usd' => $early['usd'],
            'base_amount_idr' => $early['idr'],
            'payment_method' => 'bank_transfer',
            'transfer_reference' => 'TRX-MANDIRI-88412',
            'transfer_date' => now()->toDateString(),
            'proof_note' => 'Sudah transfer beserta kode unik.',
            'status' => PaymentInvoice::STATUS_PENDING_VERIFICATION,
        ]);

        PaymentInvoice::create([
            'user_id' => $daniel->id,
            'payer_name' => $daniel->name,
            'payer_email' => $daniel->email,
            'phone_whatsapp' => '+61 412 889 204',
            'affiliation' => 'University of Melbourne, Australia',
            'category' => 'in_person_attendee',
            'amount_usd' => $attendee['usd'],
            'base_amount_idr' => $attendee['idr'],
            'payment_method' => 'international_wire',
            'status' => PaymentInvoice::STATUS_UNPAID,
        ]);

        PaymentInvoice::create([
            'user_id' => $ayu->id,
            'payer_name' => $ayu->name,
            'payer_email' => $ayu->email,
            'phone_whatsapp' => '+62 813-3902-1174',
            'affiliation' => 'Politeknik Pariwisata Bali',
            'category' => 'virtual_presenter',
            'amount_usd' => $virtual['usd'],
            'base_amount_idr' => $virtual['idr'],
            'payment_method' => 'virtual_account',
            'status' => PaymentInvoice::STATUS_UNPAID,
        ]);

        // 6. 4 Committee & Reviewer Members
        CommitteeMember::create([
            'name' => 'I Made Santika',
            'academic_title' => 'Prof. Dr.',
            'email' => 'santika@unud.ac.id',
            'phone' => '+62 812-3601-7710',
            'affiliation' => 'Universitas Udayana, Bali',
            'division' => 'Steering Committee',
            'role_title' => 'Conference Chair',
            'track' => 'Track 1 · Social Sciences & Cultural Studies',
            'bio' => 'Professor of Cultural Studies focusing on Balinese customary governance and sustainable heritage policy.',
            'status' => CommitteeMember::STATUS_APPROVED,
            'is_visible' => true,
            'approved_by' => $superAdmin->id,
            'approved_at' => now()->subDays(14),
        ]);

        CommitteeMember::create([
            'name' => 'Ni Ketut Dewi Larasati',
            'academic_title' => 'M.Par.',
            'email' => 'dewi.larasati@poltekpar-bali.ac.id',
            'phone' => '+62 813-3844-9021',
            'affiliation' => 'Politeknik Pariwisata Bali',
            'division' => 'Organising Committee',
            'role_title' => 'Program & Secretariat Coordinator',
            'track' => 'Track 3 · Tourism, Hospitality & Destination Management',
            'bio' => 'Coordinates conference logistics, institutional host partnerships, and delegate hospitality in Nusa Dua.',
            'status' => CommitteeMember::STATUS_APPROVED,
            'is_visible' => true,
            'approved_by' => $superAdmin->id,
            'approved_at' => now()->subDays(12),
        ]);

        CommitteeMember::create([
            'user_id' => $reviewer->id,
            'name' => 'I Wayan Suryasa',
            'academic_title' => 'Dr.',
            'email' => $reviewer->email,
            'phone' => '+62 811-3990-4520',
            'affiliation' => 'ITB STIKOM Bali',
            'division' => 'Reviewer',
            'role_title' => 'Lead Peer Reviewer',
            'track' => 'Track 2 · Language, Linguistics & Communication',
            'bio' => 'Applied linguistics scholar specialising in multilingual discourse, translation studies, and academic publishing.',
            'status' => CommitteeMember::STATUS_APPROVED,
            'is_visible' => true,
            'approved_by' => $superAdmin->id,
            'approved_at' => now()->subDays(10),
        ]);

        CommitteeMember::create([
            'name' => 'Lukas Weber',
            'academic_title' => 'Ph.D.',
            'email' => 'l.weber@unibe.ch',
            'phone' => '+41 79 442 18 90',
            'affiliation' => 'University of Bern, Switzerland',
            'division' => 'Session Chair',
            'role_title' => 'Session Chair Candidate',
            'track' => 'Track 3 · Tourism, Hospitality & Destination Management',
            'bio' => 'Researcher in sustainable alpine and island tourism governance.',
            'status' => CommitteeMember::STATUS_PENDING,
            'is_visible' => false,
        ]);

        // 7. 4 Conference Partners (Host, Co-Host, Sponsor, Partner)
        ConferencePartner::create([
            'category' => 'host',
            'role_label' => 'Official Host Institution',
            'name' => 'Universitas Udayana',
            'location' => 'Denpasar, Bali, Indonesia',
            'cta_label' => 'Visit Institution',
            'cta_href' => 'https://www.unud.ac.id',
            'summary' => 'Lead academic host supporting interdisciplinary research tracks and local cultural governance symposia.',
            'sort_order' => 1,
            'is_visible' => true,
            'status' => 'approved',
            'created_by' => $superAdmin->id,
        ]);

        ConferencePartner::create([
            'category' => 'co_host',
            'role_label' => 'Academic Co-Host',
            'name' => 'Politeknik Pariwisata Bali',
            'location' => 'Nusa Dua, Bali, Indonesia',
            'cta_label' => 'Visit Co-Host',
            'cta_href' => 'https://ppb.ac.id',
            'summary' => 'Co-hosting Track 3 sessions and coordinating destination management field visits across southern Bali.',
            'sort_order' => 2,
            'is_visible' => true,
            'status' => 'approved',
            'created_by' => $superAdmin->id,
        ]);

        ConferencePartner::create([
            'category' => 'sponsor',
            'role_label' => 'Gold Conference Sponsor',
            'name' => 'Nusa Dua Convention & Cultural Trust',
            'location' => 'Badung, Bali, Indonesia',
            'cta_label' => 'Learn More',
            'cta_href' => '#partner-form',
            'summary' => 'Supporting plenary keynote sessions, delegate cultural showcases, and early-career researcher grants.',
            'sort_order' => 3,
            'is_visible' => true,
            'status' => 'approved',
            'created_by' => $superAdmin->id,
        ]);

        ConferencePartner::create([
            'category' => 'partner',
            'role_label' => 'International Academic Partner',
            'name' => 'Southeast Asian Linguistics & Heritage Network',
            'location' => 'Singapore & Kuala Lumpur',
            'cta_label' => 'Explore Network',
            'cta_href' => '#partner-form',
            'summary' => 'Collaborating on peer-review panels and cross-border editorial workshops for conference presenters.',
            'sort_order' => 4,
            'is_visible' => true,
            'status' => 'approved',
            'created_by' => $superAdmin->id,
        ]);

        // 8. 3 Conference Journals
        ConferenceJournal::create([
            'category' => 'scopus',
            'e_issn' => '2549-8762',
            'p_issn' => '2088-3410',
            'abbreviation' => 'JSH-BALI',
            'full_name' => 'Journal of Social Heritage and Tourism Studies',
            'publisher' => 'Udayana Academic Press',
            'short_description' => 'Peer-reviewed international journal publishing interdisciplinary studies on cultural heritage, community governance, and sustainable tourism.',
            'url_journal' => 'https://journal.icsolt-conference.org/jsh',
            'url_current' => 'https://journal.icsolt-conference.org/jsh/issue/current',
            'sort_order' => 1,
            'is_visible' => true,
            'status' => 'approved',
            'created_by' => $superAdmin->id,
        ]);

        ConferenceJournal::create([
            'category' => 'sinta',
            'e_issn' => '2615-4021',
            'abbreviation' => 'LING-COM',
            'full_name' => 'Nusantara Journal of Applied Linguistics & Communication',
            'publisher' => 'Indonesian Applied Linguistics Society',
            'short_description' => 'SINTA-accredited journal dedicated to multilingual education, linguistic landscapes, and intercultural hospitality discourse.',
            'url_journal' => 'https://journal.icsolt-conference.org/lingcom',
            'sort_order' => 2,
            'is_visible' => true,
            'status' => 'approved',
            'created_by' => $superAdmin->id,
        ]);

        ConferenceJournal::create([
            'category' => 'international',
            'e_issn' => '2722-1190',
            'abbreviation' => 'IJRDH',
            'full_name' => 'International Journal of Regenerative Destination & Hospitality',
            'publisher' => 'Asia-Pacific Hospitality Consortium',
            'short_description' => 'Publishes empirical research on regenerative resort operations, smart destinations, and inclusive local economic ecosystems.',
            'url_journal' => 'https://journal.icsolt-conference.org/ijrdh',
            'sort_order' => 3,
            'is_visible' => true,
            'status' => 'approved',
            'created_by' => $superAdmin->id,
        ]);

        // 9. 2 Conference Proceedings
        ConferenceProceeding::create([
            'e_isbn' => '978-623-8901-12-4',
            'p_isbn' => '978-623-8901-11-7',
            'abbreviation' => 'ICSOLT-PROC 2027',
            'full_name' => 'Proceedings of the International Conference on Social Sciences, Language, and Tourism 2027',
            'conference_name' => 'ICSoLT 2027 · Nusa Dua, Bali',
            'publisher' => 'ICSoLT Scientific Press',
            'short_description' => 'Official peer-reviewed conference proceedings volume compiling selected full papers across all four conference tracks.',
            'url_proceedings' => 'https://proceedings.icsolt-conference.org/2027',
            'sort_order' => 1,
            'is_visible' => true,
            'status' => 'approved',
            'created_by' => $superAdmin->id,
        ]);

        ConferenceProceeding::create([
            'e_isbn' => '978-623-8901-08-7',
            'abbreviation' => 'HERITAGE-SYMP 2026',
            'full_name' => 'ASEAN Living Heritage & Sustainable Destinations Symposium Proceedings',
            'conference_name' => 'Pre-ICSoLT Regional Symposium 2026',
            'publisher' => 'Udayana Academic Press',
            'short_description' => 'Archival symposium volume documenting regional policy dialogues on cultural tourism and community resilience.',
            'url_proceedings' => 'https://proceedings.icsolt-conference.org/2026',
            'sort_order' => 2,
            'is_visible' => true,
            'status' => 'approved',
            'created_by' => $superAdmin->id,
        ]);

        // 10. 2 Public Enquiries
        PublicEnquiry::create([
            'enquiry_type' => 'co-host',
            'name' => 'Dr. Hendra Wijaya',
            'email' => 'h.wijaya@undiksha.ac.id',
            'phone' => '+62 812-3988-1020',
            'organisation' => 'Universitas Pendidikan Ganesha',
            'subject' => 'Co-Host Partnership Proposal for Track 2',
            'message' => 'We would like to propose institutional co-hosting collaboration for the Linguistics & Multilingual Education panel at ICSoLT 2027.',
            'status' => PublicEnquiry::STATUS_NEW,
        ]);

        PublicEnquiry::create([
            'enquiry_type' => 'contact',
            'name' => 'Prof. Kenji Takahashi',
            'email' => 'k.takahashi@kyoto-u.ac.jp',
            'phone' => '+81 90-4120-8821',
            'organisation' => 'Kyoto University',
            'subject' => 'Group Registration & Visa Invitation Letter',
            'message' => 'Could the secretariat advise on the timeline for official visa invitation letters for three presenters from our faculty?',
            'status' => PublicEnquiry::STATUS_NEW,
        ]);

        // 11. 3 Participant Itineraries for default Peserta
        ParticipantItinerary::create([
            'user_id' => $peserta->id,
            'day_label' => 'Hari 1 · 18 Agu 2027',
            'title' => 'Opening Keynote & Plenary Panel: Living Heritage Futures',
            'location' => 'Main Ballroom, BNDCC Nusa Dua',
            'schedule_time' => '09:00 – 11:30 WITA',
            'category' => ParticipantItinerary::CATEGORY_CONFERENCE,
            'is_selected' => true,
        ]);

        ParticipantItinerary::create([
            'user_id' => $peserta->id,
            'day_label' => 'Hari 2 · 19 Agu 2027',
            'title' => 'Parallel Track 1 Session: Cultural Governance',
            'location' => 'Room A · Wing Utara',
            'schedule_time' => '09:00 – 12:00 WITA',
            'category' => ParticipantItinerary::CATEGORY_CONFERENCE,
            'is_selected' => true,
        ]);

        ParticipantItinerary::create([
            'user_id' => $peserta->id,
            'day_label' => 'Hari 4 · 21 Agu 2027',
            'title' => 'Cultural Heritage Field Visit: Penglipuran & Subak Landscape',
            'location' => 'Bangli, Bali (Shuttle dari BNDCC)',
            'schedule_time' => '08:00 – 15:00 WITA',
            'category' => ParticipantItinerary::CATEGORY_ADDITIONAL,
            'is_selected' => false,
        ]);

        Site::clearCache();
    }
}
