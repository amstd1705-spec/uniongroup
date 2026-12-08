<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conference_journals', function (Blueprint $table) {
            $table->id();
            $table->string('category', 50)->default('tourism'); // social_sciences | languages | tourism | interdisciplinary
            $table->string('e_issn', 60)->nullable();
            $table->string('p_issn', 60)->nullable();
            $table->string('abbreviation', 60);
            $table->string('full_name');
            $table->string('publisher')->nullable();
            $table->text('short_description')->nullable();
            $table->string('cover_path')->nullable();
            $table->string('url_journal', 500)->nullable();
            $table->string('url_current', 500)->nullable();
            $table->string('url_indexing', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['category', 'is_visible', 'sort_order']);
        });

        Schema::create('conference_proceedings', function (Blueprint $table) {
            $table->id();
            $table->string('e_isbn', 80)->nullable();
            $table->string('p_isbn', 80)->nullable();
            $table->string('abbreviation', 60);
            $table->string('full_name');
            $table->string('conference_name')->nullable();
            $table->string('publisher')->nullable();
            $table->text('short_description')->nullable();
            $table->string('cover_path')->nullable();
            $table->string('url_proceedings', 500)->nullable();
            $table->string('url_indexing', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_visible', 'sort_order']);
        });

        $now = now();
        DB::table('conference_journals')->insert([
            [
                'category' => 'tourism',
                'e_issn' => '2656-0000',
                'p_issn' => '2655-0000',
                'abbreviation' => 'JRET',
                'full_name' => 'Journal of Research in Ecotourism and Tourism',
                'publisher' => 'Warmadewa University Press',
                'short_description' => 'Peer-reviewed journal publishing empirical and applied studies in sustainable tourism, ecotourism, hospitality, and destination management across the Asia-Pacific region.',
                'cover_path' => 'images/covers/journal-tourism.svg',
                'url_journal' => 'https://ejournal.warmadewa.ac.id/index.php/jret',
                'url_current' => 'https://ejournal.warmadewa.ac.id/index.php/jret/issue/current',
                'url_indexing' => 'https://ejournal.warmadewa.ac.id/index.php/jret',
                'sort_order' => 1,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'languages',
                'e_issn' => '2443-0668',
                'p_issn' => '2406-9019',
                'abbreviation' => 'RETORIKA',
                'full_name' => 'RETORIKA: Jurnal Ilmu Bahasa',
                'publisher' => 'Warmadewa University Press',
                'short_description' => 'Scholarly journal focusing on applied linguistics, discourse analysis, sociolinguistics, English language teaching (ELT), and multilingual communication.',
                'cover_path' => 'images/covers/journal-language.svg',
                'url_journal' => 'https://ejournal.warmadewa.ac.id/portal/',
                'url_current' => 'https://ejournal.warmadewa.ac.id/portal/',
                'url_indexing' => 'https://ejournal.warmadewa.ac.id/portal/',
                'sort_order' => 2,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'social_sciences',
                'e_issn' => '2579-8162',
                'p_issn' => '2579-8154',
                'abbreviation' => 'JSSCS',
                'full_name' => 'Journal of Social Sciences and Cultural Studies',
                'publisher' => 'ICSoLT Partner Press',
                'short_description' => 'Publishes interdisciplinary research on cultural heritage, social equity, public governance, community wellbeing, and Sustainable Development Goals (SDGs).',
                'cover_path' => 'images/covers/journal-social.svg',
                'url_journal' => 'https://ejournal.warmadewa.ac.id/portal/',
                'url_current' => 'https://ejournal.warmadewa.ac.id/portal/',
                'url_indexing' => 'https://ejournal.warmadewa.ac.id/portal/',
                'sort_order' => 3,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category' => 'interdisciplinary',
                'e_issn' => '2829-1400',
                'p_issn' => '2829-1397',
                'abbreviation' => 'JIEP',
                'full_name' => 'Journal of Interdisciplinary & Emerging Perspectives',
                'publisher' => 'ICSoLT Partner Press',
                'short_description' => 'Dedicated to cross-cutting scholarship bridging AI in the humanities, creative economies, UMKM, spatial planning, eco-literacy, and digital transformation.',
                'cover_path' => 'images/covers/journal-interdisciplinary.svg',
                'url_journal' => 'https://ejournal.warmadewa.ac.id/portal/',
                'url_current' => 'https://ejournal.warmadewa.ac.id/portal/',
                'url_indexing' => 'https://ejournal.warmadewa.ac.id/portal/',
                'sort_order' => 4,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('conference_proceedings')->insert([
            [
                'e_isbn' => '978-623-0000-01-4',
                'p_isbn' => '978-623-0000-02-1',
                'abbreviation' => 'ICSoLT-PROC 2027',
                'full_name' => 'Proceedings of the International Conference on Social Sciences, Language, and Tourism (ICSoLT 2027)',
                'conference_name' => 'ICSoLT 2027 · Bali, Indonesia · 19–21 August 2027',
                'publisher' => 'ICSoLT Academic Press & Partner Publishers',
                'short_description' => 'Official peer-reviewed conference proceedings compiling accepted full papers across Social Sciences & Cultural Studies, Language, Linguistics & Communication, Tourism, Hospitality & Destination Management, and Interdisciplinary Perspectives.',
                'cover_path' => 'images/covers/proceeding-icsolt.svg',
                'url_proceedings' => 'https://www.mdpi.com/2504-3900/45/1',
                'url_indexing' => 'https://www.mdpi.com/2504-3900/45/1',
                'sort_order' => 1,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('conference_proceedings');
        Schema::dropIfExists('conference_journals');
    }
};
