<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** The 2026_12_26 migrations must keep everything an existing database holds. */
class DatabaseUpgradeTest extends TestCase
{
    use DatabaseMigrations;

    private const MIGRATIONS = 12;

    private const PHASE_4_MIGRATIONS = 3;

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

    public function test_an_installed_website_gets_the_new_service_pages(): void
    {
        $this->seed(DatabaseSeeder::class);
        $fresh = Service::where('slug', 'crm-development')->sole();
        $new = ['mern-stack-development', 'wordpress-development', 'ecommerce-development',
            'desktop-application-development', 'google-meta-ads', 'social-media-marketing'];

        // Back to the database as it was in Phase 3, with changes made in the admin panel.
        $this->artisan('migrate:rollback', ['--step' => self::PHASE_4_MIGRATIONS])->assertSuccessful();
        DB::table('faqs')->whereNotNull('service_id')->delete();
        DB::table('services')->whereIn('slug', array_diff($new, ['ecommerce-development']))->delete();
        DB::table('services')->where('slug', 'ecommerce-development')->update(['title' => 'Our own shop page']);
        DB::table('services')->where('slug', 'crm-development')->update(['template' => 'crm', 'slug' => 'crm', 'title' => 'Edited CRM', 'summary' => 'Edited summary']);
        DB::table('services')->where('slug', 'seo-services')->update(['template' => 'seo']);
        DB::table('services')->where('slug', 'laravel-development')->update(['template' => null, 'body' => 'Own text']);
        $seo = Service::where('slug', 'seo-services')->sole();
        DB::table('faqs')->insert(['service_id' => $seo->id, 'question' => 'Own question?', 'answer' => 'Yes.']);

        $this->artisan('migrate')->assertSuccessful();

        $crm = Service::where('slug', 'crm')->sole();
        $this->assertSame(['Edited CRM', 'Edited summary'], [$crm->title, $crm->summary]);
        $this->assertSame([$fresh->headline, $fresh->intro, $fresh->features], [$crm->headline, $crm->intro, $crm->features]);
        $this->assertSame(2, $crm->faqs()->count());
        $this->assertSame(['Own question?'], $seo->faqs()->pluck('question')->all());
        $this->assertNotNull($seo->fresh()->process);
        $this->assertDatabaseHas('services', ['slug' => 'laravel-development', 'body' => 'Own text', 'headline' => null]);
        $this->assertDatabaseHas('services', ['slug' => 'ecommerce-development', 'title' => 'Our own shop page', 'headline' => null]);
        $this->assertSame(13, Service::count());

        foreach ($new as $slug) {
            $this->get("/services/{$slug}")->assertOk();
        }
    }
}
