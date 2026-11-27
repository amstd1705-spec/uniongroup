<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConferenceFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_conference_info_dropdown_and_payment_info_page_work(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/')
            ->assertOk()
            ->assertSee('conference/payment-info');

        $this->withSession(['locale' => 'en'])
            ->get('/conference/payment-info')
            ->assertOk()
            ->assertSee('Payment Info')
            ->assertSee('Online card payment')
            ->assertSee('Bank transfer (TT)');
    }

    public function test_committee_page_has_named_members_photos_read_more_cta_and_reviewer_form(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/conference/committee');

        $response->assertOk()
            ->assertSee('Steering Committee')
            ->assertSee('Scientific Committee')
            ->assertSee('Organising Committee')
            ->assertSee('Prof. Dr. I Made Santika')
            ->assertSee('Dr. Kenji Takahashi')
            ->assertSee('Ni Luh Putu Ayu Lestari')
            ->assertSee('images/portraits/member-1.svg')
            ->assertSee('Become a committee member')
            ->assertSee('Register as a Reviewer or Committee Contributor')
            ->assertSee('name="enquiry_type" value="reviewer"', false);
    }

    public function test_speakers_have_slider_photos_and_registration_form(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/')
            ->assertOk()
            ->assertSee('data-slider', false)
            ->assertSee('Apply as a speaker')
            ->assertSee('Studies of language as social practice')
            ->assertSee('prose-read-more', false);

        $this->withSession(['locale' => 'en'])
            ->get('/conference/speakers')
            ->assertOk()
            ->assertSee('data-slider', false)
            ->assertSee('Speaker Registration &amp; Talk Proposal', false)
            ->assertSee('name="enquiry_type" value="speaker"', false);
    }

    public function test_venue_has_whatsapp_secretariat_and_accommodation_options(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/conference/venue')
            ->assertOk()
            ->assertSee('https://wa.me/628113802027', false)
            ->assertSee('Recommended Accommodation for Conference Guests')
            ->assertSee('Nusa Dua Beach Hotel &amp; Spa', false)
            ->assertSee('Courtyard by Marriott Bali Nusa Dua Resort');
    }

    public function test_visa_information_includes_country_specific_links(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/conference/visa-information')
            ->assertOk()
            ->assertSee('Australia')
            ->assertSee('https://www.smartraveller.gov.au/destinations/asia/indonesia', false)
            ->assertSee('https://evisa.imigrasi.go.id', false);
    }

    public function test_abstract_submission_has_phone_whatsapp_and_additional_program_has_excursion_planner(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/abstract-submission')
            ->assertOk()
            ->assertSee('Phone / WhatsApp number')
            ->assertSee('name="phone"', false);

        $this->withSession(['locale' => 'en'])
            ->get('/additional-program')
            ->assertOk()
            ->assertSee('Multi-day additional programme schedule (4 days)')
            ->assertSee('Customise Your Visit: Where Would You Like to Go?')
            ->assertSee('Uluwatu Temple &amp; Kecak Sunset Performance', false)
            ->assertSee('data-excursion-planner', false);
    }

    public function test_expanded_opportunities_links_to_host_and_co_host_and_program_has_session_2(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/conference/expanded-opportunities')
            ->assertOk()
            ->assertSee('Go to Host &amp; Co-Host page', false)
            ->assertSee('/host-and-co-host');

        $this->withSession(['locale' => 'en'])
            ->get('/conference/tentative-program')
            ->assertOk()
            ->assertSee('Session 2');
    }

    public function test_seeded_users_can_login_with_all_four_roles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $accounts = [
            ['email' => 'superadmin@icsolt-conference.org', 'role' => User::ROLE_SUPER_ADMIN, 'label' => 'Super Admin'],
            ['email' => 'reviewer@icsolt-conference.org', 'role' => User::ROLE_REVIEWER, 'label' => 'Reviewer'],
            ['email' => 'peserta@icsolt-conference.org', 'role' => User::ROLE_PESERTA, 'label' => 'Peserta'],
            ['email' => 'keuangan@icsolt-conference.org', 'role' => User::ROLE_KEUANGAN, 'label' => 'Keuangan'],
        ];

        $this->withSession(['locale' => 'en'])->get('/login')->assertOk()->assertSee('Portal Login');
        $this->get('/dashboard')->assertRedirect('/login');

        foreach ($accounts as $account) {
            $loginResponse = $this->post('/login', [
                'email' => $account['email'],
                'password' => 'password',
            ]);

            $loginResponse->assertRedirect('/dashboard');
            $this->assertAuthenticated();

            $this->get('/dashboard')
                ->assertOk()
                ->assertSee($account['email'])
                ->assertSee($account['label']);

            $this->post('/logout')->assertRedirect('/');
            $this->assertGuest();
        }
    }
}
