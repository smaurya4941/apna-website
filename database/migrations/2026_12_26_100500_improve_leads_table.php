<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Old single-file columns: move anything still stored there to lead_files first.
        DB::table('leads')->whereNotNull('file_path')->orderBy('id')->each(function (object $lead) {
            if (DB::table('lead_files')->where('lead_id', $lead->id)->where('file_path', $lead->file_path)->exists()) {
                return;
            }

            DB::table('lead_files')->insert([
                'lead_id' => $lead->id,
                'original_name' => $lead->original_file_name ?: basename($lead->file_path),
                'file_path' => $lead->file_path,
                'file_type' => $lead->file_type,
                'category' => 'Other',
                'created_at' => $lead->created_at,
                'updated_at' => $lead->updated_at,
            ]);
        });

        // Statuses are capitalised everywhere else ("New", "Contacted", ...).
        DB::table('leads')->where('status', 'new')->update(['status' => 'New']);

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'original_file_name', 'file_type']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->string('status')->default('New')->change();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->after('industry')->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->after('priority')->constrained('users')->nullOnDelete();
            $table->string('landing_page')->nullable()->after('source');
            $table->string('utm_source')->nullable()->after('landing_page');
            $table->string('utm_medium')->nullable()->after('utm_source');
            $table->string('utm_campaign')->nullable()->after('utm_medium');

            $table->index(['status', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropForeign(['assigned_to']);
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['service_id', 'assigned_to', 'landing_page', 'utm_source', 'utm_medium', 'utm_campaign']);
            $table->string('file_path')->nullable();
            $table->string('original_file_name')->nullable();
            $table->string('file_type')->nullable();
        });
    }
};
