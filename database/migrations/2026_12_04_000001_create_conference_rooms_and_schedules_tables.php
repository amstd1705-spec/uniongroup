<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('abstract_submissions', function (Blueprint $table) {
            $table->foreignId('approved_by')->nullable()->after('reviewer_id')->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('submitted_at');
            $table->text('super_admin_notes')->nullable()->after('approved_at');
        });

        Schema::create('conference_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name', 120);
            $table->string('track');
            $table->string('location')->nullable();
            $table->unsignedInteger('capacity')->default(60);
            $table->unsignedSmallInteger('slot_duration_minutes')->default(10);
            $table->unsignedSmallInteger('break_between_slots_minutes')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('presentation_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conference_room_id')->constrained('conference_rooms')->cascadeOnDelete();
            $table->foreignId('abstract_submission_id')->unique()->constrained('abstract_submissions')->cascadeOnDelete();
            $table->date('presentation_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('slot_order')->default(1);
            $table->string('session_label', 120)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('scheduled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['conference_room_id', 'presentation_date', 'start_time'], 'pres_sched_room_date_time_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presentation_schedules');
        Schema::dropIfExists('conference_rooms');

        Schema::table('abstract_submissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by');
            $table->dropColumn(['approved_at', 'super_admin_notes']);
        });
    }
};
