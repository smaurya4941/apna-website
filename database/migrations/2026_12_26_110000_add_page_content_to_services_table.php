<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Every service page uses one layout, so its text moves from the views into these columns. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('headline')->nullable()->after('slug');
            $table->text('intro')->nullable()->after('summary');
            $table->json('features')->nullable()->after('benefits');
            $table->json('process')->nullable()->after('features');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['headline', 'intro', 'features', 'process']);
        });
    }
};
