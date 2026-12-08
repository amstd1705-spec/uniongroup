<?php

namespace Database\Seeders;

use App\Models\AbstractReview;
use App\Models\AbstractSubmission;
use App\Models\ConferenceRoom;
use App\Models\ParticipantItinerary;
use App\Models\PaymentInvoice;
use App\Models\PresentationSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PortalDemoSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::where('email', 'superadmin@icsolt-conference.org')->first();
        $reviewer = User::where('email', 'reviewer@icsolt-conference.org')->first();
        $peserta = User::where('email', 'peserta@icsolt-conference.org')->first();
        $keuangan = User::where('email', 'keuangan@icsolt-conference.org')->first();

        if (! $reviewer || ! $peserta) {
            return;
        }

        // Helper to ensure every presenter/author has a real Peserta login account (no orphan user_id = null)
        $ensurePeserta = function (string $name, string $email): User {
            return User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'role' => User::ROLE_PESERTA,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        };

        $siti = $ensurePeserta('Dr. Siti Rahmawati', 's.rahmawati@ugm.ac.id');
        $daniel = $ensurePeserta('Prof. Daniel Okafor', 'd.okafor@unimelb.edu.au');
        $ayu = $ensurePeserta('Ayu Pratiwi Kusuma', 'ayu.kusuma@poltekpar-bali.ac.id');

        $submissions = [
            [
                'code' => 'ABS-2027-014',
                'user_id' => $peserta->id,
                'reviewer_id' => $reviewer->id,
                'author_name' => 'Peserta ICSoLT',
                'author_email' => $peserta->email,
                'phone_whatsapp' => '+62 812-3890-4412',
                'affiliation' => 'Universitas Udayana, Denpasar',
                'co_authors' => 'Ni Made Sri Wahyuni, Putu Eka Pratama',
                'track' => 'Track 3 · Tourism, Hospitality & Destination Management',
                'title' => 'Living Heritage Governance and Community-Led Cultural Tourism in Southern Bali',
                'abstract_text' => 'Community-managed heritage villages in southern Bali face intensifying tension between high-volume visitor demand and customary spatial governance. Drawing on eighteen months of ethnographic fieldwork across three desa adat in Badung and Gianyar, this paper examines how local banjar councils negotiate carrying capacity, revenue sharing, and ritual calendars with regional hospitality operators. Using semi-structured interviews with 42 customary leaders, homestay hosts, and tour guides alongside municipal visitor logs, our findings identify three governance mechanisms that sustain ritual integrity without excluding younger residents from tourism livelihoods. First, staggered ceremonial access permits separate sacred observances from commercial tours. Second, transparent village cooperative ledgers distribute entrance fees into youth language and gamelan preservation funds. Third, bilingual interpretive signage authored by residents reframes cultural encounters around reciprocity rather than spectacle. The study contributes an empirically grounded framework for regenerative destination management applicable across island heritage economies in Southeast Asia.',
                'keywords' => 'living heritage, desa adat, regenerative tourism, Bali, cultural governance',
                'presentation_format' => 'in_person_oral',
                'status' => AbstractSubmission::STATUS_UNDER_REVIEW,
                'submitted_at' => now()->subDays(9),
            ],
            [
                'code' => 'ABS-2027-019',
                'user_id' => $siti->id,
                'reviewer_id' => $reviewer->id,
                'author_name' => $siti->name,
                'author_email' => $siti->email,
                'phone_whatsapp' => '+62 811-2650-8831',
                'affiliation' => 'Universitas Gadjah Mada, Yogyakarta',
                'co_authors' => 'Hannah Lindqvist',
                'track' => 'Track 2 · Language, Linguistics & Communication',
                'title' => 'Multilingual Linguistic Landscapes and Script Visibility in Nusa Dua Hospitality Corridors',
                'abstract_text' => 'Public signage in international resort enclaves reveals subtle hierarchies among heritage scripts, national languages, and global lingua francas. This study analyses a georeferenced corpus of 486 commercial, civic, and regulatory signs collected along Nusa Dua and Tanjung Benoa corridors in Bali. Employing multimodal discourse analysis and quantitative script-prominence coding, we compare Aksara Bali, Indonesian, English, Mandarin, Japanese, and Russian inscriptions across five hospitality tiers. Results demonstrate that while Aksara Bali appears frequently on municipal gateways following provincial language regulations, private hospitality venues predominantly treat the heritage script as ornamental typography rather than functional wayfinding. Conversely, boutique community cafés and artisan cooperatives deploy trilingual Indonesian-Balinese-English menus that foreground local ecological and culinary vocabularies. We argue that hospitality linguistic planning can move beyond symbolic compliance by integrating participatory translation workshops between local linguists and destination designers, strengthening both cultural legibility and visitor engagement.',
                'keywords' => 'linguistic landscape, Aksara Bali, multilingual signage, hospitality discourse',
                'presentation_format' => 'in_person_oral',
                'status' => AbstractSubmission::STATUS_REVIEWED,
                'submitted_at' => now()->subDays(7),
            ],
            [
                'code' => 'ABS-2027-022',
                'user_id' => $peserta->id,
                'reviewer_id' => $reviewer->id,
                'approved_by' => $superAdmin?->id,
                'author_name' => 'Peserta ICSoLT',
                'author_email' => $peserta->email,
                'phone_whatsapp' => '+62 812-3890-4412',
                'affiliation' => 'Universitas Udayana, Denpasar',
                'co_authors' => 'Dr. Arya Mahendra',
                'track' => 'Track 4 · Interdisciplinary & Emerging Perspectives',
                'title' => 'Critical AI Literacy and Oral Archiving Practices in Humanities Higher Education',
                'abstract_text' => 'As generative language models enter undergraduate humanities classrooms across Indonesia, instructors confront dual challenges: preventing uncritical automation of academic writing while leveraging digital tools to document under-resourced regional oral traditions. This mixed-methods classroom study follows 118 undergraduate students across four linguistics and anthropology seminars over two semesters. Students co-designed field transcription workflows combining human elder-verified translation with automated speech-to-text error audits. Pre- and post-semester rubrics, reflective journals, and focus groups indicate that structured error-auditing tasks significantly improve students’ awareness of dialectal bias, hallucinated cultural references, and citation ethics compared to prohibition-only policies. Importantly, students documented 26 hours of coastal folklore narratives with explicit community consent protocols. The paper outlines a transferable studio syllabus for critical AI literacy that anchors technological fluency in local epistemic accountability and collaborative field ethics.',
                'keywords' => 'AI literacy, oral archiving, humanities pedagogy, dialectal bias, higher education',
                'presentation_format' => 'virtual_live',
                'status' => AbstractSubmission::STATUS_ACCEPTED,
                'submitted_at' => now()->subDays(15),
                'approved_at' => now()->subDays(4),
                'super_admin_notes' => 'Disetujui (OK) untuk sesi paralel Track 4. Silakan hadir 15 menit sebelum jadwal presentasi.',
            ],
            [
                'code' => 'ABS-2027-027',
                'user_id' => $daniel->id,
                'reviewer_id' => null,
                'author_name' => $daniel->name,
                'author_email' => $daniel->email,
                'phone_whatsapp' => '+61 412 889 304',
                'affiliation' => 'The University of Melbourne, Australia',
                'co_authors' => 'Meera Subramaniam',
                'track' => 'Track 1 · Social Sciences & Cultural Studies',
                'title' => 'Diaspora Memory, Culinary Networks, and Urban Belonging in Asia-Pacific Port Cities',
                'abstract_text' => 'Small family-run eateries operated by Southeast Asian migrants in Melbourne and Sydney function as informal civic archives where memory, language maintenance, and inter-generational care intersect. Based on oral histories with 34 restaurant founders and visual mapping of dining room ephemera, this research investigates how culinary spaces mediate urban belonging beyond multicultural branding. Our analysis traces three recurring spatial practices: multilingual recipe notebooks passed across generations, reciprocal credit networks linking food suppliers with newly arrived postgraduate students, and seasonal festival menus that reconnect diaspora youth with ancestral calendars. Rather than framing migrant hospitality solely through entrepreneurial resilience, the study highlights the everyday social infrastructure sustained inside neighborhood kitchens and offers policy insights for municipal cultural heritage planners across Asia-Pacific gateway cities.',
                'keywords' => 'diaspora studies, culinary networks, urban belonging, oral history, Asia-Pacific',
                'presentation_format' => 'in_person_oral',
                'status' => AbstractSubmission::STATUS_SUBMITTED,
                'submitted_at' => now()->subDays(4),
            ],
            [
                'code' => 'ABS-2027-031',
                'user_id' => $ayu->id,
                'reviewer_id' => $reviewer->id,
                'author_name' => $ayu->name,
                'author_email' => $ayu->email,
                'phone_whatsapp' => '+62 819-3302-1190',
                'affiliation' => 'Politeknik Pariwisata Bali',
                'co_authors' => null,
                'track' => 'Track 3 · Tourism, Hospitality & Destination Management',
                'title' => 'Low-Carbon Coastal Transit Corridors for MICE Delegates in Nusa Dua',
                'abstract_text' => 'International academic and business conferences contribute disproportionately to urban transport emissions during peak multi-day sessions. Evaluating delegate mobility patterns across four major convention venues in Nusa Dua, this applied study models the emissions impact of electric shuttle loops, shaded pedestrian linkages, and consolidated airport transfer windows. Survey responses from 310 past conference attendees reveal that schedule predictability and clear multilingual wayfinding outweigh fare discounts when delegates choose shared shuttles over private ride-hailing. Scenario simulations indicate a 41 percent reduction in per-delegate ground transport emissions when event organizers integrate shuttle passes directly into conference badges. Practical coordination templates for hotel clusters and municipal transit agencies are presented.',
                'keywords' => 'sustainable MICE, low-carbon mobility, Nusa Dua, conference logistics',
                'presentation_format' => 'in_person_poster',
                'status' => AbstractSubmission::STATUS_REVISION_REQUIRED,
                'submitted_at' => now()->subDays(12),
            ],
        ];

        $submissionModels = [];
        foreach ($submissions as $data) {
            $submissionModels[$data['code']] = AbstractSubmission::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }

        AbstractReview::updateOrCreate(
            [
                'abstract_submission_id' => $submissionModels['ABS-2027-019']->id,
                'reviewer_id' => $reviewer->id,
            ],
            [
                'originality_score' => 5,
                'methodology_score' => 5,
                'relevance_score' => 5,
                'clarity_score' => 4,
                'recommendation' => AbstractReview::REC_ACCEPT,
                'comments_for_author' => 'Korpus lanskap linguistik sangat kaya dan relevan dengan pelestarian Aksara Bali di koridor pariwisata Nusa Dua. Direkomendasikan OK untuk presentasi oral.',
                'confidential_notes' => 'Siap disetujui Super Admin dan dijadwalkan di Room C.',
                'reviewed_at' => now()->subDays(2),
            ]
        );

        AbstractReview::updateOrCreate(
            [
                'abstract_submission_id' => $submissionModels['ABS-2027-022']->id,
                'reviewer_id' => $reviewer->id,
            ],
            [
                'originality_score' => 5,
                'methodology_score' => 4,
                'relevance_score' => 5,
                'clarity_score' => 5,
                'recommendation' => AbstractReview::REC_ACCEPT,
                'comments_for_author' => 'Riset sangat relevan dengan tema lintas disiplin ICSoLT 2027. Protokol persetujuan komunitas dan audit galat dialek menjadi kekuatan utama.',
                'confidential_notes' => 'Sangat layak untuk sesi paralel unggulan di Track 4.',
                'reviewed_at' => now()->subDays(5),
            ]
        );

        AbstractReview::updateOrCreate(
            [
                'abstract_submission_id' => $submissionModels['ABS-2027-031']->id,
                'reviewer_id' => $reviewer->id,
            ],
            [
                'originality_score' => 4,
                'methodology_score' => 3,
                'relevance_score' => 4,
                'clarity_score' => 4,
                'recommendation' => AbstractReview::REC_MINOR_REVISION,
                'comments_for_author' => 'Topik sangat aplikatif untuk penyelenggaraan MICE di Nusa Dua. Mohon jelaskan asumsi faktor emisi dalam simulasi skenario 41%.',
                'confidential_notes' => 'Perlu revisi metodologi singkat sebelum penerimaan final.',
                'reviewed_at' => now()->subDays(3),
            ]
        );

        // Seed Conference Rooms with Session Chairs
        $roomDefs = [
            [
                'code' => 'ROOM-A',
                'name' => 'Room A',
                'track' => 'Track 1 · Social Sciences & Cultural Studies',
                'session_chair' => 'Prof. Dr. I Made Santika, M.Si.',
                'location' => 'Lantai 2 · Wing Utara, BNDCC Nusa Dua',
                'capacity' => 80,
                'slot_duration_minutes' => 10,
                'break_between_slots_minutes' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'ROOM-B',
                'name' => 'Room B',
                'track' => 'Track 3 · Tourism, Hospitality & Destination Management',
                'session_chair' => 'Dr. Lukas Weber',
                'location' => 'Lantai 2 · Wing Selatan, BNDCC Nusa Dua',
                'capacity' => 80,
                'slot_duration_minutes' => 10,
                'break_between_slots_minutes' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'ROOM-C',
                'name' => 'Room C',
                'track' => 'Track 2 · Language, Linguistics & Communication',
                'session_chair' => 'Dr. Nadia Al-Mansoor',
                'location' => 'Lantai 2 · Ruang Ubud, BNDCC Nusa Dua',
                'capacity' => 60,
                'slot_duration_minutes' => 10,
                'break_between_slots_minutes' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'ROOM-D',
                'name' => 'Room D',
                'track' => 'Track 4 · Interdisciplinary & Emerging Perspectives',
                'session_chair' => 'Dr. Kenji Takahashi',
                'location' => 'Lantai 2 · Ruang Kintamani, BNDCC Nusa Dua',
                'capacity' => 60,
                'slot_duration_minutes' => 10,
                'break_between_slots_minutes' => 1,
                'is_active' => true,
            ],
        ];

        $rooms = [];
        foreach ($roomDefs as $roomDef) {
            $rooms[$roomDef['code']] = ConferenceRoom::updateOrCreate(
                ['code' => $roomDef['code']],
                $roomDef
            );
        }

        // Seed real Peserta accounts + accepted abstracts + verified invoices + Room A parallel slots (Laba, Redy, Ocha, Dina, Anton, Kunar)
        $roomASpeakers = [
            ['code' => 'ABS-2027-041', 'inv' => 'INV-2027-0201', 'uCode' => 411, 'name' => 'Laba', 'email' => 'laba@icsolt-conference.org', 'affiliation' => 'Universitas Udayana', 'title' => 'Social Cohesion and Customary Governance in Balinese Village Cooperatives'],
            ['code' => 'ABS-2027-042', 'inv' => 'INV-2027-0202', 'uCode' => 412, 'name' => 'Redy', 'email' => 'redy@icsolt-conference.org', 'affiliation' => 'Universitas Airlangga', 'title' => 'Youth Civic Participation and Digital Public Spheres in Eastern Indonesia'],
            ['code' => 'ABS-2027-043', 'inv' => 'INV-2027-0203', 'uCode' => 413, 'name' => 'Ocha', 'email' => 'ocha@icsolt-conference.org', 'affiliation' => 'Universitas Gadjah Mada', 'title' => 'Cultural Identity Negotiation Among Coastal Artisan Communities'],
            ['code' => 'ABS-2027-044', 'inv' => 'INV-2027-0204', 'uCode' => 414, 'name' => 'Dina', 'email' => 'dina@icsolt-conference.org', 'affiliation' => 'Universitas Indonesia', 'title' => 'Gender-Inclusive Social Protection Policies in Post-Pandemic Urban Settlements'],
            ['code' => 'ABS-2027-045', 'inv' => 'INV-2027-0205', 'uCode' => 415, 'name' => 'Anton', 'email' => 'anton@icsolt-conference.org', 'affiliation' => 'Universitas Hasanuddin', 'title' => 'Intergenerational Memory and Maritime Heritage Preservation'],
            ['code' => 'ABS-2027-046', 'inv' => 'INV-2027-0206', 'uCode' => 416, 'name' => 'Kunar', 'email' => 'kunar@icsolt-conference.org', 'affiliation' => 'Universitas Pendidikan Ganesha', 'title' => 'Community Ritual Economy and Sustainable Local Livelihoods'],
        ];

        $cursorA = Carbon::parse('08:00:00');
        foreach ($roomASpeakers as $idx => $speaker) {
            $speakerUser = $ensurePeserta($speaker['name'], $speaker['email']);
            $phone = '+62 812-7000-010' . ($idx + 1);

            $sub = AbstractSubmission::updateOrCreate(
                ['code' => $speaker['code']],
                [
                    'user_id' => $speakerUser->id,
                    'reviewer_id' => $reviewer->id,
                    'approved_by' => $superAdmin?->id,
                    'author_name' => $speakerUser->name,
                    'author_email' => $speakerUser->email,
                    'phone_whatsapp' => $phone,
                    'affiliation' => $speaker['affiliation'],
                    'track' => 'Track 1 · Social Sciences & Cultural Studies',
                    'title' => $speaker['title'],
                    'abstract_text' => 'This study investigates contemporary social and cultural transformations across Indonesian communities using qualitative fieldwork and participatory dialogue, offering actionable insights for inclusive governance and living heritage sustainability.',
                    'keywords' => 'social sciences, cultural studies, community governance, heritage',
                    'presentation_format' => 'in_person_oral',
                    'status' => AbstractSubmission::STATUS_ACCEPTED,
                    'submitted_at' => now()->subDays(14 - $idx),
                    'approved_at' => now()->subDays(6),
                ]
            );

            AbstractReview::updateOrCreate(
                [
                    'abstract_submission_id' => $sub->id,
                    'reviewer_id' => $reviewer->id,
                ],
                [
                    'originality_score' => 5,
                    'methodology_score' => 4,
                    'relevance_score' => 5,
                    'clarity_score' => 4,
                    'recommendation' => AbstractReview::REC_ACCEPT,
                    'comments_for_author' => 'Kontribusi riset sosial-budaya sangat jelas dan siap dipresentasikan pada sesi paralel Room A.',
                    'reviewed_at' => now()->subDays(7),
                ]
            );

            PaymentInvoice::updateOrCreate(
                ['invoice_number' => $speaker['inv']],
                [
                    'user_id' => $speakerUser->id,
                    'payer_name' => $speakerUser->name,
                    'payer_email' => $speakerUser->email,
                    'phone_whatsapp' => $phone,
                    'affiliation' => $speaker['affiliation'],
                    'category' => 'early_presenter',
                    'amount_usd' => 320,
                    'base_amount_idr' => 5120000,
                    'unique_code' => $speaker['uCode'],
                    'total_amount_idr' => 5120000 + $speaker['uCode'],
                    'payment_method' => 'bank_transfer',
                    'transfer_reference' => 'BNI-TRF-202705-' . $speaker['uCode'],
                    'transfer_date' => now()->subDays(5)->toDateString(),
                    'status' => PaymentInvoice::STATUS_VERIFIED,
                    'verified_by' => $keuangan?->id,
                    'verified_at' => now()->subDays(4),
                    'finance_notes' => 'Mutasi cocok dengan kode unik ' . $speaker['uCode'] . '.',
                ]
            );

            $startA = $cursorA->copy();
            $endA = $startA->copy()->addMinutes(10);

            PresentationSchedule::updateOrCreate(
                ['abstract_submission_id' => $sub->id],
                [
                    'conference_room_id' => $rooms['ROOM-A']->id,
                    'presentation_date' => '2027-08-19',
                    'start_time' => $startA->format('H:i:s'),
                    'end_time' => $endA->format('H:i:s'),
                    'slot_order' => $idx + 1,
                    'session_label' => 'Sesi 1 · Pagi',
                    'scheduled_by' => $superAdmin?->id,
                ]
            );

            $cursorA = $endA->copy()->addMinute();
        }

        // Room B parallel presenter: Prima (real Peserta account)
        $primaUser = $ensurePeserta('Prima', 'prima@icsolt-conference.org');
        $primaSub = AbstractSubmission::updateOrCreate(
            ['code' => 'ABS-2027-047'],
            [
                'user_id' => $primaUser->id,
                'reviewer_id' => $reviewer->id,
                'approved_by' => $superAdmin?->id,
                'author_name' => $primaUser->name,
                'author_email' => $primaUser->email,
                'phone_whatsapp' => '+62 812-7000-0201',
                'affiliation' => 'Politeknik Pariwisata Bali',
                'track' => 'Track 3 · Tourism, Hospitality & Destination Management',
                'title' => 'Regenerative Hospitality Indicators for Eco-Certified Resorts in Southern Bali',
                'abstract_text' => 'Evaluating eco-certified hospitality operations in southern Bali, this research establishes measurable regenerative tourism indicators integrating local supply chains, water stewardship, and host-community workforce empowerment.',
                'keywords' => 'tourism, regenerative hospitality, Bali, destination management',
                'presentation_format' => 'in_person_oral',
                'status' => AbstractSubmission::STATUS_ACCEPTED,
                'submitted_at' => now()->subDays(13),
                'approved_at' => now()->subDays(5),
            ]
        );

        AbstractReview::updateOrCreate(
            [
                'abstract_submission_id' => $primaSub->id,
                'reviewer_id' => $reviewer->id,
            ],
            [
                'originality_score' => 5,
                'methodology_score' => 5,
                'relevance_score' => 5,
                'clarity_score' => 5,
                'recommendation' => AbstractReview::REC_ACCEPT,
                'comments_for_author' => 'Indikator pariwisata regeneratif sangat tajam dan relevan dengan Track 3. Siap presentasi di Room B.',
                'reviewed_at' => now()->subDays(6),
            ]
        );

        PaymentInvoice::updateOrCreate(
            ['invoice_number' => 'INV-2027-0207'],
            [
                'user_id' => $primaUser->id,
                'payer_name' => $primaUser->name,
                'payer_email' => $primaUser->email,
                'phone_whatsapp' => '+62 812-7000-0201',
                'affiliation' => 'Politeknik Pariwisata Bali',
                'category' => 'early_presenter',
                'amount_usd' => 320,
                'base_amount_idr' => 5120000,
                'unique_code' => 417,
                'total_amount_idr' => 5120417,
                'payment_method' => 'bank_transfer',
                'transfer_reference' => 'BNI-TRF-202705-417',
                'transfer_date' => now()->subDays(5)->toDateString(),
                'status' => PaymentInvoice::STATUS_VERIFIED,
                'verified_by' => $keuangan?->id,
                'verified_at' => now()->subDays(4),
                'finance_notes' => 'Mutasi cocok dengan kode unik 417.',
            ]
        );

        PresentationSchedule::updateOrCreate(
            ['abstract_submission_id' => $primaSub->id],
            [
                'conference_room_id' => $rooms['ROOM-B']->id,
                'presentation_date' => '2027-08-19',
                'start_time' => '08:00:00',
                'end_time' => '08:10:00',
                'slot_order' => 1,
                'session_label' => 'Sesi 1 · Pagi',
                'scheduled_by' => $superAdmin?->id,
            ]
        );

        // Room D parallel presenter: Peserta ICSoLT (ABS-2027-022)
        PresentationSchedule::updateOrCreate(
            ['abstract_submission_id' => $submissionModels['ABS-2027-022']->id],
            [
                'conference_room_id' => $rooms['ROOM-D']->id,
                'presentation_date' => '2027-08-19',
                'start_time' => '08:00:00',
                'end_time' => '08:10:00',
                'slot_order' => 1,
                'session_label' => 'Sesi 1 · Pagi',
                'scheduled_by' => $superAdmin?->id,
            ]
        );

        // Payment Invoices linked to real Peserta users (Peserta ICSoLT, Siti, Ayu, Daniel)
        $invoices = [
            [
                'invoice_number' => 'INV-2027-0102',
                'user_id' => $peserta->id,
                'payer_name' => $peserta->name,
                'payer_email' => $peserta->email,
                'phone_whatsapp' => '+62 812-3890-4412',
                'affiliation' => 'Universitas Udayana, Denpasar',
                'category' => 'early_presenter',
                'amount_usd' => 320,
                'base_amount_idr' => 5120000,
                'unique_code' => 347,
                'total_amount_idr' => 5120347,
                'payment_method' => 'bank_transfer',
                'transfer_reference' => null,
                'transfer_date' => null,
                'proof_note' => null,
                'status' => PaymentInvoice::STATUS_UNPAID,
                'verified_by' => null,
                'verified_at' => null,
                'finance_notes' => 'Silakan transfer tepat sesuai nominal termasuk kode unik 347 agar verifikasi otomatis lebih cepat.',
            ],
            [
                'invoice_number' => 'INV-2027-0108',
                'user_id' => $siti->id,
                'payer_name' => $siti->name,
                'payer_email' => $siti->email,
                'phone_whatsapp' => '+62 811-2650-8831',
                'affiliation' => 'Universitas Gadjah Mada, Yogyakarta',
                'category' => 'early_presenter',
                'amount_usd' => 320,
                'base_amount_idr' => 5120000,
                'unique_code' => 518,
                'total_amount_idr' => 5120518,
                'payment_method' => 'bank_transfer',
                'transfer_reference' => 'BNI-TRF-20270514-8821',
                'transfer_date' => now()->subDays(2)->toDateString(),
                'proof_note' => 'Transfer via BNI Mobile Banking atas nama Siti Rahmawati, nominal tepat Rp 5.120.518.',
                'status' => PaymentInvoice::STATUS_PENDING_VERIFICATION,
                'verified_by' => null,
                'verified_at' => null,
                'finance_notes' => null,
            ],
            [
                'invoice_number' => 'INV-2027-0111',
                'user_id' => $ayu->id,
                'payer_name' => $ayu->name,
                'payer_email' => $ayu->email,
                'phone_whatsapp' => '+62 819-3302-1190',
                'affiliation' => 'Politeknik Pariwisata Bali',
                'category' => 'student_presenter',
                'amount_usd' => 220,
                'base_amount_idr' => 3520000,
                'unique_code' => 214,
                'total_amount_idr' => 3520214,
                'payment_method' => 'bank_transfer',
                'transfer_reference' => 'MANDIRI-20270510-4410',
                'transfer_date' => now()->subDays(6)->toDateString(),
                'proof_note' => 'Sudah melampirkan KTM aktif dan bukti transfer Mandiri Rp 3.520.214.',
                'status' => PaymentInvoice::STATUS_VERIFIED,
                'verified_by' => $keuangan?->id,
                'verified_at' => now()->subDays(5),
                'finance_notes' => 'Mutasi cocok dengan kode unik 214. KTM terverifikasi.',
            ],
            [
                'invoice_number' => 'INV-2027-0115',
                'user_id' => $daniel->id,
                'payer_name' => $daniel->name,
                'payer_email' => $daniel->email,
                'phone_whatsapp' => '+61 412 889 304',
                'affiliation' => 'The University of Melbourne, Australia',
                'category' => 'standard_presenter',
                'amount_usd' => 390,
                'base_amount_idr' => 6240000,
                'unique_code' => 762,
                'total_amount_idr' => 6240762,
                'payment_method' => 'international_wire',
                'transfer_reference' => 'SWIFT-ANZ-20270515-9902',
                'transfer_date' => now()->subDay()->toDateString(),
                'proof_note' => 'International wire initiated via ANZ with reference code 762.',
                'status' => PaymentInvoice::STATUS_PENDING_VERIFICATION,
                'verified_by' => null,
                'verified_at' => null,
                'finance_notes' => null,
            ],
        ];

        foreach ($invoices as $invoice) {
            PaymentInvoice::updateOrCreate(
                ['invoice_number' => $invoice['invoice_number']],
                $invoice
            );
        }

        // Seed Peserta itinerary
        $itineraries = [
            [
                'day_label' => 'Hari 1 · 19 Agu',
                'title' => 'Opening Keynote & Sesi 1: Social Sciences & Cultural Studies',
                'location' => 'Main Plenary Hall, Nusa Dua',
                'schedule_time' => '09:00 – 12:30 WITA',
                'category' => ParticipantItinerary::CATEGORY_CONFERENCE,
                'is_selected' => true,
            ],
            [
                'day_label' => 'Hari 1 · 19 Agu',
                'title' => 'Sesi 2: Language, Linguistics & Communication Parallel Panels',
                'location' => 'Pecatu & Ubud Rooms, Nusa Dua',
                'schedule_time' => '14:00 – 17:00 WITA',
                'category' => ParticipantItinerary::CATEGORY_CONFERENCE,
                'is_selected' => true,
            ],
            [
                'day_label' => 'Hari 2 · 20 Agu',
                'title' => 'Sesi 2: Tourism, Hospitality & Destination Management Forum',
                'location' => 'Kintamani Auditorium, Nusa Dua',
                'schedule_time' => '10:30 – 15:30 WITA',
                'category' => ParticipantItinerary::CATEGORY_CONFERENCE,
                'is_selected' => true,
            ],
            [
                'day_label' => 'Hari 3 · 21 Agu',
                'title' => 'Program Tambahan: Uluwatu Temple & Kecak Sunset Performance',
                'location' => 'Pura Luhur Uluwatu, Badung',
                'schedule_time' => '16:00 – 20:00 WITA',
                'category' => ParticipantItinerary::CATEGORY_ADDITIONAL,
                'is_selected' => true,
            ],
            [
                'day_label' => 'Hari 4 · 22 Agu',
                'title' => 'Program Tambahan: Penglipuran Heritage Village & Subak Study Tour',
                'location' => 'Desa Adat Penglipuran, Bangli',
                'schedule_time' => '08:30 – 15:00 WITA',
                'category' => ParticipantItinerary::CATEGORY_ADDITIONAL,
                'is_selected' => false,
            ],
            [
                'day_label' => 'Hari 4 · 22 Agu',
                'title' => 'Program Tambahan: Ubud Literary & Museum Cultural Walk',
                'location' => 'Ubud Royal Palace & ARMA Museum',
                'schedule_time' => '13:00 – 18:00 WITA',
                'category' => ParticipantItinerary::CATEGORY_ADDITIONAL,
                'is_selected' => false,
            ],
        ];

        foreach ($itineraries as $item) {
            ParticipantItinerary::updateOrCreate(
                [
                    'user_id' => $peserta->id,
                    'title' => $item['title'],
                ],
                array_merge($item, ['user_id' => $peserta->id])
            );
        }
    }
}
