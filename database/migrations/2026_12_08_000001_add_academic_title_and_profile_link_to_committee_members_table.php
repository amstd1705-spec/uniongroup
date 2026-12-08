<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('committee_members', function (Blueprint $table): void {
            $table->string('academic_title', 80)->nullable()->after('name');
            $table->string('profile_link', 500)->nullable()->after('bio');
        });

        Schema::table('public_enquiries', function (Blueprint $table): void {
            $table->string('logo_file')->nullable()->after('metadata');
        });
    }

    public function down(): void
    {
        Schema::table('committee_members', function (Blueprint $table): void {
            $table->dropColumn(['academic_title', 'profile_link']);
        });

        Schema::table('public_enquiries', function (Blueprint $table): void {
            $table->dropColumn('logo_file');
        });
    }
};
