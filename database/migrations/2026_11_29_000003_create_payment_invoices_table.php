<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 32)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payer_name');
            $table->string('payer_email');
            $table->string('phone_whatsapp', 40)->nullable();
            $table->string('affiliation')->nullable();
            $table->string('category', 40)->default('early_presenter');
            $table->unsignedInteger('amount_usd')->default(320);
            $table->unsignedBigInteger('base_amount_idr')->default(5120000);
            $table->unsignedSmallInteger('unique_code');
            $table->unsignedBigInteger('total_amount_idr');
            $table->string('payment_method', 40)->default('bank_transfer');
            $table->string('transfer_reference', 120)->nullable();
            $table->date('transfer_date')->nullable();
            $table->text('proof_note')->nullable();
            $table->string('status', 32)->default('unpaid');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('finance_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_invoices');
    }
};
