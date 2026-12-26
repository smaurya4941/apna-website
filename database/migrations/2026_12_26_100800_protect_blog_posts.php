<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropForeign(['blog_category_id']);
            $table->dropForeign(['author_id']);
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->unsignedBigInteger('author_id')->nullable()->change();
        });

        // Removing a user or a category must never delete articles.
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->foreign('blog_category_id')->references('id')->on('blog_categories')->restrictOnDelete();
            $table->foreign('author_id')->references('id')->on('users')->nullOnDelete();

            $table->string('meta_title')->nullable()->after('content');
            $table->string('og_image')->nullable()->after('meta_description');

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
            $table->dropForeign(['blog_category_id']);
            $table->dropForeign(['author_id']);
        });

        // author_id stays nullable: articles may have lost their author by now.
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'og_image']);
            $table->foreign('blog_category_id')->references('id')->on('blog_categories')->cascadeOnDelete();
            $table->foreign('author_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
