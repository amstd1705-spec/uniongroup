<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conference_partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquiry_id')->nullable()->constrained('public_enquiries')->nullOnDelete();
            $table->string('category', 40)->default('academic_partner'); // host | co_host | academic_partner
            $table->string('role_label', 120)->nullable();
            $table->string('name');
            $table->string('location')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('cta_label', 120)->nullable();
            $table->string('cta_href', 500)->nullable();
            $table->text('summary')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['category', 'is_visible', 'sort_order']);
        });

        $now = now();
        DB::table('conference_partners')->insert([
            [
                'category' => 'host',
                'role_label' => 'Host Institution',
                'name' => 'ICSoLT Indonesia Secretariat',
                'location' => 'Bali, Indonesia',
                'logo_path' => 'images/partners/host-institution.svg',
                'cta_label' => 'Contact Secretariat',
                'cta_href' => '#partner-form',
                'summary' => 'Leads overall event governance, Bali venue coordination, and international delegate relations.',
                'sort_order' => 1,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'co_host',
                'role_label' => 'Co-Hosting Partner',
                'name' => 'Institut Pariwisata dan Bisnis Internasional (IPBI)',
                'location' => 'Bali, Indonesia',
                'logo_path' => 'images/partners/cohost-institution.svg',
                'cta_label' => 'Apply as Co-Host',
                'cta_href' => '/join/partner/co-host',
                'summary' => 'Co-organises thematic panels, scientific committee engagement, and delegate hospitality in Bali.',
                'sort_order' => 1,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'academic_partner',
                'role_label' => 'Academic Partner',
                'name' => 'International Social Sciences Network',
                'location' => 'Asia-Pacific',
                'logo_path' => 'images/partners/academic-partner.svg',
                'cta_label' => 'Contact Coordinator',
                'cta_href' => '#partner-form',
                'summary' => null,
                'sort_order' => 1,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'academic_partner',
                'role_label' => 'Academic Partner',
                'name' => 'Multilingual & ELT Research Hub',
                'location' => 'Southeast Asia',
                'logo_path' => 'images/partners/cohost-institution.svg',
                'cta_label' => 'Contact Coordinator',
                'cta_href' => '#partner-form',
                'summary' => null,
                'sort_order' => 2,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'academic_partner',
                'role_label' => 'Academic Partner',
                'name' => 'Sustainable Tourism Consortium',
                'location' => 'Bali, Indonesia',
                'logo_path' => 'images/partners/host-institution.svg',
                'cta_label' => 'Contact Coordinator',
                'cta_href' => '#partner-form',
                'summary' => null,
                'sort_order' => 3,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'academic_partner',
                'role_label' => 'Academic Partner',
                'name' => 'Global Interdisciplinary Forum',
                'location' => 'Across the Globe',
                'logo_path' => 'images/partners/academic-partner.svg',
                'cta_label' => 'Contact Coordinator',
                'cta_href' => '#partner-form',
                'summary' => null,
                'sort_order' => 4,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('conference_partners');
    }
};
