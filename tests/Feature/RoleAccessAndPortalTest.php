<?php

namespace Tests\Feature;

use App\Models\AbstractSubmission;
use App\Models\ParticipantItinerary;
use App\Models\PaymentInvoice;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PortalDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessAndPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_single_login_redirects_unauthenticated_users_from_admin_and_portals(): void
    {
        $this->get('/portal/admin')->assertRedirect('/login');
        $this->get('/portal/keuangan')->assertRedirect('/login');
        $this->get('/admin/login')->assertRedirect('/login');
        $this->get('/portal/reviewer')->assertRedirect('/login');
        $this->get('/portal/peserta')->assertRedirect('/login');
    }

    public function test_super_admin_can_access_all_custom_admin_tabs(): void
    {
        $superAdmin = User::where('email', 'superadmin@icsolt-conference.org')->firstOrFail();

        foreach (['ringkasan', 'abstrak', 'jadwal', 'keuangan', 'pengguna', 'pengaturan', 'halaman'] as $tab) {
            $this->actingAs($superAdmin)->get('/portal/admin?tab=' . $tab)->assertOk();
        }
    }

    public function test_keuangan_can_access_finance_portal_only(): void
    {
        $keuangan = User::where('email', 'keuangan@icsolt-conference.org')->firstOrFail();

        $this->actingAs($keuangan)->get('/portal/keuangan')->assertOk();
        $this->actingAs($keuangan)->get('/portal/keuangan?tab=tagihan')->assertOk();
        $this->actingAs($keuangan)->get('/portal/admin')->assertRedirect('/portal/keuangan');
        $this->actingAs($keuangan)->get('/portal/reviewer')->assertRedirect('/portal/keuangan');
        $this->actingAs($keuangan)->get('/portal/peserta')->assertRedirect('/portal/keuangan');
    }

    public function test_reviewer_and_peserta_cannot_access_other_portals(): void
    {
        $reviewer = User::where('email', 'reviewer@icsolt-conference.org')->firstOrFail();
        $peserta = User::where('email', 'peserta@icsolt-conference.org')->firstOrFail();

        $this->actingAs($reviewer)->get('/portal/admin')->assertRedirect('/portal/reviewer');
        $this->actingAs($reviewer)->get('/portal/keuangan')->assertRedirect('/portal/reviewer');
        $this->actingAs($reviewer)->get('/portal/peserta')->assertRedirect('/portal/reviewer');
        $this->actingAs($reviewer)->get('/portal/reviewer')->assertOk()->assertSee('Meja Penilaian Naskah');

        $this->actingAs($peserta)->get('/portal/admin')->assertRedirect('/portal/peserta');
        $this->actingAs($peserta)->get('/portal/keuangan')->assertRedirect('/portal/peserta');
        $this->actingAs($peserta)->get('/portal/reviewer')->assertRedirect('/portal/peserta');
        $this->actingAs($peserta)
            ->get('/portal/peserta')
            ->assertOk()
            ->assertSee('Slip Tagihan Registrasi')
            ->assertSee('Room D')
            ->assertDontSee('Laba')
            ->assertDontSee('Prima');
    }

    public function test_reviewer_can_submit_rubric_evaluation(): void
    {
        $reviewer = User::where('email', 'reviewer@icsolt-conference.org')->firstOrFail();
        $submission = AbstractSubmission::where('code', 'ABS-2027-014')->firstOrFail();

        $response = $this->actingAs($reviewer)->post(route('portal.reviewer.review', $submission), [
            'originality_score' => 5,
            'methodology_score' => 4,
            'relevance_score' => 5,
            'clarity_score' => 4,
            'recommendation' => 'accept',
            'comments_for_author' => 'Kontribusi etnografis yang sangat kuat untuk pengembangan pariwisata budaya Bali.',
            'confidential_notes' => 'Rekomendasi presentasi oral utama.',
        ]);

        $response->assertRedirect(route('portal.reviewer', ['paper' => $submission->id]));
        $this->assertDatabaseHas('abstract_reviews', [
            'abstract_submission_id' => $submission->id,
            'reviewer_id' => $reviewer->id,
            'recommendation' => 'accept',
            'originality_score' => 5,
        ]);
        $this->assertSame(AbstractSubmission::STATUS_REVIEWED, $submission->fresh()->status);

        $this->actingAs($reviewer)
            ->get(route('portal.reviewer', ['view' => 'schedule']))
            ->assertOk()
            ->assertSee('Room A')
            ->assertSee('Laba')
            ->assertSee('Room B')
            ->assertSee('Prima');
    }

    public function test_peserta_can_submit_abstract_confirm_payment_with_unique_code_and_toggle_itinerary(): void
    {
        $peserta = User::where('email', 'peserta@icsolt-conference.org')->firstOrFail();

        // 1. Submit new abstract with WhatsApp number
        $this->actingAs($peserta)
            ->post(route('portal.peserta.abstracts.store'), [
                'title' => 'Balinese Subak Terminology in Contemporary Eco-Tourism Signage',
                'track' => 'Track 2 · Language, Linguistics & Communication',
                'presentation_format' => 'in_person_oral',
                'phone_whatsapp' => '+62 812-9900-1122',
                'affiliation' => 'Universitas Udayana',
                'co_authors' => 'Made Dharma',
                'keywords' => 'subak, linguistics, Bali',
                'abstract_text' => str_repeat('Penelitian ini mengkaji terminologi subak dalam papan informasi wisata budaya Bali. ', 6),
            ])
            ->assertRedirect(route('portal.peserta', ['tab' => 'abstrak']));

        $this->assertDatabaseHas('abstract_submissions', [
            'user_id' => $peserta->id,
            'title' => 'Balinese Subak Terminology in Contemporary Eco-Tourism Signage',
            'phone_whatsapp' => '+62 812-9900-1122',
            'status' => AbstractSubmission::STATUS_SUBMITTED,
            'reviewer_id' => null,
        ]);

        // 2. Confirm payment with unique code
        $invoice = PaymentInvoice::where('user_id', $peserta->id)->firstOrFail();
        $this->assertGreaterThanOrEqual(100, $invoice->unique_code);
        $this->assertSame($invoice->base_amount_idr + $invoice->unique_code, $invoice->total_amount_idr);

        $this->actingAs($peserta)
            ->post(route('portal.peserta.invoices.confirm', $invoice), [
                'payment_method' => 'bank_transfer',
                'transfer_reference' => 'BNI-TRF-20270601-7712',
                'transfer_date' => '2027-06-01',
                'phone_whatsapp' => '+62 812-3890-4412',
                'proof_note' => 'Sudah transfer tepat sesuai nominal dan kode unik.',
            ])
            ->assertRedirect(route('portal.peserta', ['tab' => 'pembayaran']));

        $this->assertSame(PaymentInvoice::STATUS_PENDING_VERIFICATION, $invoice->fresh()->status);

        // 3. Toggle itinerary
        $itinerary = ParticipantItinerary::where('user_id', $peserta->id)->firstOrFail();
        $before = $itinerary->is_selected;

        $this->actingAs($peserta)
            ->post(route('portal.peserta.itineraries.toggle', $itinerary))
            ->assertRedirect(route('portal.peserta', ['tab' => 'agenda']));

        $this->assertSame(! $before, $itinerary->fresh()->is_selected);
    }
}
