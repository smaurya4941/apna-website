<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Redirect;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeding_again_does_not_duplicate_or_restore_content(): void
    {
        $tables = ['users', 'service_categories', 'services', 'industries', 'technologies', 'projects',
            'project_technology', 'project_service', 'faqs', 'team_members', 'blog_posts', 'testimonials'];
        $count = fn () => array_map(fn (string $table) => DB::table($table)->count(), $tables);

        Service::firstWhere('slug', 'crm-development')->update(['title' => 'Edited in admin']);
        Faq::first()->delete();
        $before = $count();

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($before, $count());
        $this->assertDatabaseHas('services', ['title' => 'Edited in admin']);
        $this->assertSame([5, 13, 6, 4], [ServiceCategory::count(), Service::count(), Project::count(), TeamMember::count()]);
        $this->assertSame(5, Testimonial::where('is_sample', true)->count());
        $this->assertTrue(User::first()->isAdmin());
    }

    public function test_every_service_and_project_page_opens_and_is_in_the_sitemap(): void
    {
        $sitemap = $this->get('/sitemap.xml')->assertOk()->getContent();

        $pages = Service::all()->map(fn ($service) => route('services.show', $service))
            ->concat(Project::all()->map(fn ($project) => route('portfolio.details', $project)));

        foreach ($pages as $url) {
            $this->get($url)->assertOk();
            $this->assertStringContainsString("<loc>{$url}</loc>", $sitemap);
        }
    }

    public function test_every_service_page_has_all_its_sections(): void
    {
        foreach (Service::all() as $service) {
            $this->get(route('services.show', $service))
                ->assertOk()
                ->assertSeeInOrder([$service->headline, $service->intro, $service->benefits[0], 'What we do', $service->features[0]['title'],
                    'How we work', $service->processSteps()[0]['title'], 'Frequently asked questions', $service->faqs()->first()->question, 'Related services'])
                ->assertSee(route('contact', ['service' => $service->slug]));
        }
    }

    public function test_services_page_groups_every_service(): void
    {
        $page = $this->get('/services')->assertOk()
            ->assertSeeInOrder(['id="web-development"', 'id="mobile-apps"', 'id="desktop-custom-software"', 'id="seo"', 'id="digital-marketing"'], false);

        foreach (Service::all() as $service) {
            $page->assertSee(route('services.show', $service));
        }

        $page->assertSeeInOrder(['id="technologies"', 'OpenAI API', 'id="work"'], false)
            ->assertViewHas('technologies', fn ($technologies) => $technologies->contains('name', 'Laravel'));
    }

    public function test_services_and_projects_link_to_each_other(): void
    {
        $this->get('/services/laravel-development')
            ->assertSee('/portfolio/inventory-management-system')
            ->assertDontSee('/portfolio/school-management-system');
        $this->get('/services/wordpress-development')->assertDontSee('Related work');
        $this->get('/portfolio/inventory-management-system')
            ->assertSee('/services/laravel-development')
            ->assertSee('/contact?service=laravel-development');

        Project::firstWhere('slug', 'inventory-management-system')->update(['is_published' => false]);
        $this->get('/services/laravel-development')->assertDontSee('/portfolio/inventory-management-system');
    }

    public function test_menu_has_the_agreed_links_and_service_categories(): void
    {
        $header = str($this->get('/about')->getContent())->between('<header', '</header>')->replaceMatches('/<svg.*?<\/svg>/s', '');

        preg_match_all('/<a [^>]*>\s*(\w[\w ]*?)\s*<\/a>/', $header, $links);
        $this->assertSame(['Home', 'Services', ...Service::grouped()->pluck('name'), 'Work', 'Team', 'About', 'Blog', 'Contact', 'Get a Quote'], $links[1]);
        $this->assertSame(1, $header->substrCount('aria-current="page"'));
    }

    public function test_service_with_only_a_summary_and_text_opens(): void
    {
        $service = Service::create([
            'service_category_id' => ServiceCategory::firstWhere('slug', 'digital-marketing')->id,
            'title' => 'Google Ads',
            'slug' => 'google-ads',
            'summary' => 'Search and display campaigns.',
            'body' => 'We plan <b>campaigns</b>.',
        ]);

        $this->get(route('services.show', $service))
            ->assertOk()
            ->assertSee('Search and display campaigns.')
            ->assertSee('We plan <b>campaigns</b>.');
    }

    public function test_unpublished_content_is_hidden(): void
    {
        Service::firstWhere('slug', 'crm-development')->update(['is_published' => false]);
        Project::firstWhere('slug', 'ai-resume-builder')->update(['is_published' => false]);

        $this->get('/services/crm-development')->assertNotFound();
        $this->get('/portfolio/ai-resume-builder')->assertNotFound();
        $this->get('/services')->assertOk()->assertDontSee('/services/crm-development');
        $this->get('/portfolio')->assertOk()->assertDontSee('/portfolio/ai-resume-builder');
        $this->get('/sitemap.xml')->assertDontSee('crm-development')->assertDontSee('ai-resume-builder');
    }

    public function test_project_pages_only_show_their_own_story(): void
    {
        $school = 'Complete digital profiles for every student.';

        $this->get('/portfolio/school-management-system')->assertSee($school);
        $this->get('/portfolio/dynamic-pricing-system')->assertDontSee($school)->assertSee('About this project');
    }

    public function test_deleting_records_keeps_what_depends_on_them(): void
    {
        $service = Service::firstWhere('slug', 'laravel-development');
        $user = User::factory()->create();
        $project = Project::first();

        $lead = Lead::create(['name' => 'A', 'email' => 'a@example.com', 'message' => 'Hi',
            'service_id' => $service->id, 'assigned_to' => $user->id]);
        $note = $lead->notes()->create(['note' => 'Called', 'user_id' => $user->id]);
        $testimonial = Testimonial::first();
        $testimonial->update(['project_id' => $project->id]);
        $post = BlogPost::first();
        $post->forceFill(['author_id' => $user->id])->save();
        $image = $project->images()->create(['path' => 'images/a.jpg', 'alt_text' => 'A']);

        $user->delete();
        $service->delete();
        $project->delete();

        $this->assertSame('New', $lead->fresh()->status);
        $this->assertNull($lead->fresh()->service_id);
        $this->assertNull($lead->fresh()->assigned_to);
        $this->assertNull($note->fresh()->user_id);
        $this->assertNull($testimonial->fresh()->project_id);
        $this->assertNull($post->fresh()->author_id);
        $this->assertModelMissing($image);
        $this->assertDatabaseMissing('project_technology', ['project_id' => $project->id]);

        // An article without an author still opens, on the site and in the admin panel.
        $this->get(route('blog.show', $post->slug))->assertOk();
        $this->get('/blog')->assertOk();
        $this->actingAs(User::first())->get(route('admin.blog.posts.index'))->assertOk();
    }

    public function test_service_category_in_use_cannot_be_deleted(): void
    {
        $this->expectException(QueryException::class);

        ServiceCategory::firstWhere('slug', 'web-development')->delete();
    }

    public function test_blog_category_with_posts_is_kept_with_a_message(): void
    {
        $category = BlogPost::first()->category;
        $posts = BlogPost::count();

        $this->actingAs(User::first())->delete(route('admin.blog.categories.destroy', $category))->assertSessionHas('error');
        $this->get(route('admin.blog.categories.index'))->assertSee('Move or delete the posts');

        $this->assertModelExists($category);
        $this->assertSame($posts, BlogPost::count());

        $empty = BlogCategory::create(['name' => 'Empty', 'slug' => 'empty']);
        $this->delete(route('admin.blog.categories.destroy', $empty));
        $this->assertModelMissing($empty);
    }

    public function test_contact_form_records_service_and_origin(): void
    {
        $this->get('/services/seo-services?utm_source=google&utm_medium=cpc&utm_campaign=launch')->assertOk();
        $this->get('/contact?service=seo-services')->assertOk()
            ->assertViewHas('selectedService', 'SEO Services');

        $this->post('/contact/submit', [
            'name' => 'Asha', 'email' => 'asha@example.com', 'message' => 'Need SEO', 'project_type' => 'SEO Services',
            'form_token' => Crypt::encryptString('form:'.now()->subMinute()->timestamp),
        ])->assertSessionHasNoErrors();

        $lead = Lead::sole();
        $this->assertSame('seo-services', $lead->service->slug);
        $this->assertSame(
            ['/services/seo-services', 'google', 'cpc', 'launch', 'New'],
            [$lead->landing_page, $lead->utm_source, $lead->utm_medium, $lead->utm_campaign, $lead->status],
        );

        $admin = User::first();
        $this->actingAs($admin)->post(route('admin.leads.notes.store', $lead), ['note' => 'Called'])->assertRedirect();
        $this->assertSame($admin->id, $lead->notes()->sole()->user_id);
        $this->get(route('admin.leads.show', $lead))->assertOk()->assertSee('/services/seo-services')->assertSee($admin->name);
        $this->get(route('admin.leads.index', ['project_type' => 'SEO Services']))->assertOk()->assertSee('Asha');
        $this->get(route('admin.leads.index', ['project_type' => 'Other']))->assertOk()->assertDontSee('asha@example.com');
    }

    public function test_malformed_campaign_values_are_ignored(): void
    {
        $this->get('/?utm_source[]=x&utm_medium='.str_repeat('a', 400))->assertOk();

        $origin = session('lead_origin');
        $this->assertArrayNotHasKey('utm_source', $origin);
        $this->assertSame(250, strlen($origin['utm_medium']));
    }

    public function test_inactive_user_cannot_sign_in(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_active' => false])->save();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_role_and_status_cannot_be_mass_assigned(): void
    {
        $user = User::create(['name' => 'B', 'email' => 'b@example.com', 'password' => 'password', 'role' => 'admin']);

        $this->assertFalse($user->fresh()->isAdmin());
    }

    public function test_saved_settings_replace_the_defaults(): void
    {
        Setting::create(['key' => 'name', 'value' => 'New Name']);
        Setting::create(['key' => 'phone', 'value' => '+91 11111 22222']);
        Setting::create(['key' => 'social.github', 'value' => 'https://github.com/example']);
        Setting::create(['key' => 'app.debug', 'value' => '1']);

        Setting::applyToConfig();

        $this->assertSame('New Name', config('company.name'));
        $this->assertSame('New Name', config('app.name'));
        $this->assertSame('tel:+911111122222', config('company.phone_url'));
        $this->assertSame('https://github.com/example', config('company.social.github'));
        $this->assertNull(config('company.app'));
        $this->get('/contact')->assertOk()->assertSee('+91 11111 22222');
    }

    public function test_old_addresses_redirect(): void
    {
        Redirect::create(['from_path' => 'old-page/', 'to_path' => '/about']);
        Redirect::create(['from_path' => '/portfolio/old-name', 'to_path' => '/portfolio', 'status_code' => 302]);
        Redirect::create(['from_path' => '/loop', 'to_path' => '/loop']);

        $this->get('/old-page')->assertStatus(301)->assertRedirect('/about');
        $this->get('/portfolio/old-name')->assertStatus(302)->assertRedirect('/portfolio');
        $this->get('/loop')->assertNotFound();
        $this->get('/missing')->assertNotFound();
        $this->get('/services/saas-development')->assertStatus(301);
    }

    public function test_only_a_test_copy_is_hidden_from_search_engines(): void
    {
        $this->get('/')->assertHeaderMissing('X-Robots-Tag');

        config(['app.noindex' => true]);

        $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/missing')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }
}
