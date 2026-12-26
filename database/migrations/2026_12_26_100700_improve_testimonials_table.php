<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->foreignId('project_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0)->after('is_hidden');
            // Placeholder reviews that must be replaced or hidden before launch.
            $table->boolean('is_sample')->default(false)->after('sort_order');

            $table->index(['is_hidden', 'is_featured', 'sort_order']);
        });

        // Mark the reviews that came with the original seeder.
        $samples = [
            'Sarah Jenkins' => 'TechFlow Solutions',
            'Marcus Chen' => 'EduPro Academy',
            'Elena Rodriguez' => 'Boutique Retail',
            'David Thompson' => 'Global Logistics Inc.',
            'Jessica Wong' => 'Creative Agency',
        ];

        foreach ($samples as $client => $company) {
            DB::table('testimonials')
                ->where('client_name', $client)
                ->where('company_name', $company)
                ->update(['is_sample' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropIndex(['is_hidden', 'is_featured', 'sort_order']);
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn(['project_id', 'sort_order', 'is_sample']);
        });
    }
};
