<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['lead_notes', 'lead_timelines'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                // Empty when the visitor or the system caused the entry.
                $table->foreignId('user_id')->nullable()->after('lead_id')->constrained()->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['lead_notes', 'lead_timelines'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });

            Schema::table($name, function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }
    }
};
