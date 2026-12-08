<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['conference_partners', 'conference_journals', 'conference_proceedings'] as $tableName) {
            if (! Schema::hasColumn($tableName, 'status')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('status', 24)->default('approved')->after('is_visible');
                });
            }
            DB::table($tableName)->where('is_visible', false)->update(['status' => 'pending']);
        }
    }

    public function down(): void
    {
        foreach (['conference_partners', 'conference_journals', 'conference_proceedings'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
