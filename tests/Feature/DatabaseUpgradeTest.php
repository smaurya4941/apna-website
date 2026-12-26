<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** The 2026_12_26 migrations must keep everything an existing database holds. */
class DatabaseUpgradeTest extends TestCase
{
    use DatabaseMigrations;

    private const MIGRATIONS = 9;

    public function test_existing_data_survives_the_upgrade(): void
    {
        $this->artisan('migrate:rollback', ['--step' => self::MIGRATIONS])->assertSuccessful();
        $this->assertFalse(Schema::hasTable('services'));
        $this->assertFalse(Schema::hasColumn('users', 'role'));

        $now = ['created_at' => '2026-01-02 03:04:05', 'updated_at' => '2026-01-02 03:04:05'];
        $user = DB::table('users')->insertGetId(['name' => 'Old', 'email' => 'old@example.com', 'password' => 'x'] + $now);
        $category = DB::table('blog_categories')->insertGetId(['name' => 'Tips', 'slug' => 'tips'] + $now);
        DB::table('blog_posts')->insert(['title' => 'Post', 'slug' => 'post', 'content' => 'Text',
            'blog_category_id' => $category, 'author_id' => $user] + $now);
        $lead = DB::table('leads')->insertGetId(['name' => 'Lead', 'email' => 'lead@example.com', 'message' => 'Hi', 'status' => 'new',
            'file_path' => 'leads/a.pdf', 'original_file_name' => 'a.pdf', 'file_type' => 'pdf'] + $now);
        DB::table('lead_notes')->insert(['lead_id' => $lead, 'note' => 'Note'] + $now);
        DB::table('lead_timelines')->insert(['lead_id' => $lead, 'action' => 'Lead Created'] + $now);
        DB::table('testimonials')->insert(['client_name' => 'Sarah Jenkins', 'company_name' => 'TechFlow Solutions',
            'feedback' => 'Good', 'rating' => 5] + $now);
        DB::table('testimonials')->insert(['client_name' => 'Real Client', 'feedback' => 'Good', 'rating' => 5] + $now);

        $this->artisan('migrate')->assertSuccessful();

        $this->assertDatabaseHas('users', ['id' => $user, 'role' => 'admin', 'is_active' => true]);
        $this->assertDatabaseHas('blog_posts', ['slug' => 'post', 'author_id' => $user, 'blog_category_id' => $category]);
        $this->assertDatabaseHas('leads', ['id' => $lead, 'status' => 'New']);
        $this->assertDatabaseHas('lead_files', ['lead_id' => $lead, 'file_path' => 'leads/a.pdf', 'original_name' => 'a.pdf']);
        $this->assertDatabaseHas('lead_notes', ['lead_id' => $lead, 'note' => 'Note']);
        $this->assertDatabaseHas('lead_timelines', ['lead_id' => $lead]);
        $this->assertDatabaseHas('testimonials', ['client_name' => 'Sarah Jenkins', 'is_sample' => true]);
        $this->assertDatabaseHas('testimonials', ['client_name' => 'Real Client', 'is_sample' => false]);
    }
}
