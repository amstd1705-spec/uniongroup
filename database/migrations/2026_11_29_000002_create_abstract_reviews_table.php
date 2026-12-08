<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abstract_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('abstract_submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('originality_score')->nullable();
            $table->unsignedTinyInteger('methodology_score')->nullable();
            $table->unsignedTinyInteger('relevance_score')->nullable();
            $table->unsignedTinyInteger('clarity_score')->nullable();
            $table->string('recommendation', 32)->default('pending');
            $table->text('comments_for_author')->nullable();
            $table->text('confidential_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['abstract_submission_id', 'reviewer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abstract_reviews');
    }
};
