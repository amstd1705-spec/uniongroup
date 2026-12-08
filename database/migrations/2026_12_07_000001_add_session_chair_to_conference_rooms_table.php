<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conference_rooms', function (Blueprint $table) {
            $table->string('session_chair')->nullable()->after('track');
        });

        Schema::table('presentation_schedules', function (Blueprint $table) {
            $table->string('session_chair')->nullable()->after('session_label');
        });
    }

    public function down(): void
    {
        Schema::table('presentation_schedules', function (Blueprint $table) {
            $table->dropColumn('session_chair');
        });

        Schema::table('conference_rooms', function (Blueprint $table) {
            $table->dropColumn('session_chair');
        });
    }
};
