<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('abstract_submissions', function (Blueprint $table) {
            $table->boolean('is_published_public')->default(false)->after('status')->index();
        });

        Schema::create('committee_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone', 40)->nullable();
            $table->string('affiliation');
            $table->string('division', 120)->default('Scientific Committee / Peer Reviewer');
            $table->string('role_title', 160)->default('Committee Member & Reviewer');
            $table->string('track')->nullable();
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->string('status', 32)->default('pending')->index(); // pending, approved, rejected
            $table->boolean('is_visible')->default(false)->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('committee_members');

        Schema::table('abstract_submissions', function (Blueprint $table) {
            $table->dropColumn('is_published_public');
        });
    }
};
