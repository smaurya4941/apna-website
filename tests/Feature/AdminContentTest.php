<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Once;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_every_form_opens(): void
    {
        foreach (['team', 'services', 'projects', 'faqs', 'users', 'testimonials', 'blog.posts', 'blog.categories'] as $section) {
            $this->get(route("admin.{$section}.create"))->assertOk();
        }

        foreach ([
            route('admin.team.edit', TeamMember::first()),
            route('admin.faqs.edit', Faq::first()),
            route('admin.users.edit', User::first()),
            route('admin.testimonials.edit', Testimonial::first()),
            route('admin.blog.posts.edit', BlogPost::first()),
            ...Service::all()->map(fn ($service) => route('admin.services.edit', $service)),
            ...Project::all()->map(fn ($project) => route('admin.projects.edit', $project)),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_team_member_from_form_to_team_page(): void
    {
        $this->post('/admin/team', [
            'name' => 'Riya Sharma', 'bio' => 'Builds <b>apps</b>.', 'is_published' => '1',
            'photo' => UploadedFile::fake()->image('riya.jpg', 2000, 1000),
            'social_links' => ['linkedin' => 'https://linkedin.com/in/riya', 'youtube' => 'https://youtube.com/@riya', 'github' => ''],
        ])->assertSessionHasNoErrors()->assertRedirect('/admin/team');

        $member = TeamMember::firstWhere('slug', 'riya-sharma');
        $this->assertSame(['linkedin' => 'https://linkedin.com/in/riya', 'youtube' => 'https://youtube.com/@riya'], $member->social_links);
        $this->assertSame(5, (int) $member->sort_order);
        Storage::disk('public')->assertExists($member->photo);
        $this->assertStringEndsWith('.webp', $member->photo);
        $this->assertSame([800, 400], array_slice(getimagesizefromstring(Storage::disk('public')->get($member->photo)), 0, 2));

        $this->get('/team')->assertOk()
            ->assertSee('Riya Sharma')
            ->assertSee('Builds <b>apps</b>.')
            ->assertSee('https://linkedin.com/in/riya')
            ->assertSee('/storage/'.$member->photo)
            ->assertDontSee('mt-1 font-medium text-primary', false);
        $member->update(['sort_order' => 0]); // the homepage and About show the first four members
        foreach (['/', '/about', '/team'] as $path) {
            $this->get($path)
                ->assertSee('aria-label="Riya Sharma: LinkedIn"', false)
                ->assertSee('href="https://youtube.com/@riya"', false)
                ->assertDontSee('aria-label="Riya Sharma: Facebook"', false) // no address: an icon, not a link
                ->assertDontSee('Riya Sharma: GitHub');
        }
        $this->get('/sitemap.xml')->assertSee(route('team'));

        // A replaced or removed photo does not stay on the server.
        $old = $member->photo;
        $this->put(route('admin.team.update', $member), ['name' => 'Riya Sharma', 'designation' => 'Developer', 'is_published' => '1',
            'photo' => UploadedFile::fake()->image('new.png', 300, 300)])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($old);
        $new = $member->fresh()->photo;
        Storage::disk('public')->assertExists($new);
        $this->get('/team')->assertSee('Developer');

        $this->put(route('admin.team.update', $member), ['name' => 'Riya Sharma', 'is_published' => '1', 'remove_photo' => '1']);
        $this->assertNull($member->fresh()->photo);
        Storage::disk('public')->assertMissing($new);

        $this->patch(route('admin.team.publish', $member));
        $this->get('/team')->assertDontSee('Riya Sharma');

        $this->delete(route('admin.team.destroy', $member));
        $this->assertModelMissing($member);
    }

    public function test_unsafe_team_input_is_rejected(): void
    {
        $this->post('/admin/team', [
            'name' => '', 'photo' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
            'social_links' => ['linkedin' => 'javascript:alert(1)'],
        ])->assertSessionHasErrors(['name', 'photo', 'social_links.linkedin']);

        $this->post('/admin/team', ['name' => 'A', 'social_links' => ['unknown' => 'https://example.com']])->assertSessionHasErrors('social_links');
        $this->assertSame(4, TeamMember::count());
    }

    public function test_order_is_saved_without_touching_update_dates(): void
    {
        TeamMember::query()->toBase()->update(['updated_at' => '2026-01-01 00:00:00']);
        $ids = TeamMember::ordered()->pluck('id')->reverse()->values()->all();

        $this->patchJson('/admin/team/reorder', ['ids' => $ids])->assertOk();

        $this->assertSame($ids, TeamMember::ordered()->pluck('id')->all());
        $this->assertSame('2026-01-01', TeamMember::first()->updated_at->format('Y-m-d'));
        $this->patchJson('/admin/team/reorder', ['ids' => [999]])->assertUnprocessable();
        $this->patchJson('/admin/team/reorder', ['ids' => [$ids[0], $ids[0]]])->assertUnprocessable();
    }

    public function test_service_can_be_added_moved_and_hidden(): void
    {
        $data = [
            'service_category_id' => Service::first()->service_category_id, 'title' => 'Shop Development', 'slug' => '',
            'summary' => 'Online shops.', 'body' => 'We build shops.', 'icon' => 'cart', 'benefits' => ['Fast', '', 'Safe'],
            'base_price' => '50000', 'base_weeks' => '4', 'is_published' => '1',
        ];

        $this->post('/admin/services', [...$data, 'base_weeks' => ''])->assertSessionHasErrors('base_weeks');
        $this->post('/admin/services', [...$data, 'icon' => '<script>'])->assertSessionHasErrors('icon');
        $this->post('/admin/services', [...$data, 'features' => [['title' => '', 'text' => 'No title']]])->assertSessionHasErrors('features.0.title');
        $this->post('/admin/services', [...$data, 'process' => [['title' => 'A', 'icon' => 'x']]])->assertSessionHasErrors('process.0');
        $this->post('/admin/services', $data)->assertSessionHasNoErrors();

        $service = Service::firstWhere('slug', 'shop-development');
        $this->assertSame(['Fast', 'Safe'], $service->benefits);
        $icon = $service->icon;
        $this->assertStringStartsWith('<path', $icon);

        Faq::create(['service_id' => $service->id, 'question' => 'Can I sell abroad?', 'answer' => 'Yes.']);
        $this->flushOnce()->get('/services/shop-development')->assertOk()->assertSee('We build shops.')->assertSee('Can I sell abroad?');
        $this->get('/')->assertDontSee('Can I sell abroad?');

        $this->put(route('admin.services.update', $service), [...$data, 'slug' => 'ecommerce', 'icon' => ''])->assertSessionHasNoErrors();
        $this->assertSame($icon, $service->fresh()->icon);
        $this->flushOnce()->get('/services/shop-development')->assertRedirect('/services/ecommerce')->assertStatus(301);
        $this->get('/services/ecommerce')->assertOk();

        // Moving it back must not cause a redirect loop.
        $this->put('/admin/services/ecommerce', [...$data, 'slug' => 'shop-development'])->assertSessionHasNoErrors();
        $this->flushOnce()->get('/services/shop-development')->assertOk();
        $this->get('/services/ecommerce')->assertRedirect('/services/shop-development');

        $this->patch('/admin/services/shop-development/publish');
        $this->flushOnce()->get('/services/shop-development')->assertNotFound();
    }

    public function test_saving_an_unchanged_service_keeps_its_content(): void
    {
        $service = Service::firstWhere('slug', 'crm-development');
        $before = $service->only(['title', 'headline', 'summary', 'intro', 'body', 'icon', 'benefits', 'features', 'process', 'base_price', 'meta_title', 'meta_description']);

        $this->put(route('admin.services.update', $service), [
            // A form sends nothing for a list without rows.
            ...collect($before)->except('icon')->reject(fn ($value) => $value === null)->all(), 'icon' => '', 'slug' => $service->slug,
            'service_category_id' => $service->service_category_id, 'base_weeks' => $service->base_weeks, 'is_published' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertSame($before, $service->fresh()->only(array_keys($before)));
    }

    public function test_service_page_text_comes_from_the_form(): void
    {
        $service = Service::firstWhere('slug', 'seo-services');
        $data = ['title' => 'SEO', 'slug' => 'seo-services', 'summary' => 'Card text.', 'service_category_id' => $service->service_category_id, 'is_published' => '1'];

        $this->put(route('admin.services.update', $service), [...$data,
            'headline' => 'Be <found>', 'intro' => 'Opening text.',
            'features' => [['title' => 'Audits', 'text' => 'Full check.'], ['title' => '', 'text' => '']],
            'process' => [['title' => 'Only step', 'text' => '']],
        ])->assertSessionHasNoErrors();

        $this->assertSame([['title' => 'Audits', 'text' => 'Full check.']], $service->fresh()->features);
        $this->get('/services/seo-services')->assertOk()
            ->assertSeeInOrder(['Be <found>', 'Opening text.', 'Audits', 'Full check.', 'Only step'])
            ->assertDontSee('Launch and support');

        // Everything cleared: the title, summary and standard steps take over.
        $this->put(route('admin.services.update', $service), [...$data, 'headline' => '', 'intro' => ''])->assertSessionHasNoErrors();
        $this->assertNull($service->fresh()->process);
        $this->get('/services/seo-services')->assertOk()
            ->assertSeeInOrder(['Card text.', 'How we work', 'Launch and support'])
            ->assertDontSee('What we do');
    }

    public function test_project_from_form_to_case_study(): void
    {
        $data = [
            'title' => 'Clinic App', 'summary' => 'Bookings for clinics.', 'industry' => 'Healthcare', 'client_name' => 'City Clinic',
            'problem' => 'Long queues.', 'solution' => 'Online booking.', 'live_url' => 'https://clinic.example.com', 'completed_on' => '2026-11-05',
            'features' => [['title' => 'Booking', 'text' => 'Any time.'], ['title' => '', 'text' => '']],
            'results' => ['Shorter queues', ''], 'technologies' => ['laravel', 'Kotlin', 'C#', 'C++'],
            'services' => [Service::first()->id], 'is_published' => '1',
        ];

        $this->post('/admin/projects', $data)->assertSessionHasErrors('cover');
        $this->post('/admin/projects', [...$data, 'cover' => UploadedFile::fake()->image('c.jpg', 800, 450),
            'screenshots' => [UploadedFile::fake()->image('1.png', 400, 300), UploadedFile::fake()->image('2.png', 400, 300)]])
            ->assertSessionHasNoErrors();

        $project = Project::firstWhere('slug', 'clinic-app');
        $this->assertSame([['title' => 'Booking', 'text' => 'Any time.']], $project->features);
        $this->assertEqualsCanonicalizing(['Laravel', 'Kotlin', 'C#', 'C++'], $project->technologies->pluck('name')->all());
        $this->assertCount(2, $project->images);

        $this->get('/portfolio/clinic-app')->assertOk()
            ->assertSeeInOrder(['Clinic App', 'Long queues.', '/storage/'.$project->images[0]->path, 'November 2026', 'City Clinic', 'https://clinic.example.com', 'Online booking.', 'Booking', 'Shorter queues']);
        $this->get('/portfolio')->assertSee('Healthcare');

        [$first, $second] = $project->images->all();
        $cover = $project->cover_image;
        $this->put(route('admin.projects.update', $project), [...$data, 'technologies' => ['Laravel'],
            'images' => [$first->id => ['alt_text' => 'Booking screen'], $second->id => ['alt_text' => 'x', 'delete' => '1']]])
            ->assertSessionHasNoErrors();

        $this->assertSame('Booking screen', $first->fresh()->alt_text);
        $this->assertModelMissing($second);
        Storage::disk('public')->assertMissing($second->path);
        Storage::disk('public')->assertExists([$cover, $first->path]);
        $this->assertSame(['Laravel'], $project->fresh()->technologies->pluck('name')->all());

        $this->delete(route('admin.projects.destroy', $project));
        Storage::disk('public')->assertMissing([$cover, $first->path]);
    }

    public function test_images_of_another_project_cannot_be_changed(): void
    {
        [$project, $other] = Project::take(2)->get()->all();
        $image = $other->images()->create(['path' => 'projects/a.webp', 'alt_text' => 'Original']);

        $this->put(route('admin.projects.update', $project), ['title' => $project->title, 'slug' => $project->slug, 'summary' => 'S',
            'images' => [$image->id => ['delete' => '1']]])->assertSessionHasNoErrors();

        $this->assertModelExists($image);
    }

    public function test_general_question_appears_on_the_homepage(): void
    {
        $this->post('/admin/faqs', ['service_id' => '', 'question' => 'Do you work remotely?', 'answer' => 'Yes.', 'is_published' => '1'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Do you work remotely?');

        $this->patch(route('admin.faqs.publish', Faq::firstWhere('question', 'Do you work remotely?')));
        $this->get('/')->assertDontSee('Do you work remotely?');
    }

    public function test_company_settings_are_saved_and_cleared(): void
    {
        $data = [
            'name' => 'New Studio', 'tagline' => 'Better software', 'description' => 'We build software.', 'email' => 'hi@example.com',
            'phone' => '+91 98765 43210', 'whatsapp' => '+91 98765 43210',
            'address' => ['locality' => 'Lucknow', 'country' => 'India', 'country_code' => 'in'],
            'social' => ['linkedin' => 'https://linkedin.com/company/x', 'instagram' => ''],
        ];

        $this->put('/admin/settings', [...$data, 'phone' => '98765'])->assertSessionHasErrors('phone');
        $this->put('/admin/settings', [...$data, 'social' => ['linkedin' => 'javascript:alert(1)']])->assertSessionHasErrors('social.linkedin');
        $this->put('/admin/settings', $data)->assertSessionHasNoErrors();

        $defaults = config('company');
        Setting::applyToConfig();
        $this->assertSame(['New Studio', 'Lucknow', 'IN'], [config('company.name'), config('company.address.locality'), config('company.address.country_code')]);
        $this->get('/contact')->assertSee('New Studio')->assertSee('hi@example.com')->assertSee('https://linkedin.com/company/x');

        $this->put('/admin/settings', [...$data, 'social' => ['linkedin' => '']])->assertSessionHasNoErrors();
        config(['company' => $defaults]);
        Setting::applyToConfig();
        $this->assertArrayNotHasKey('linkedin', config('company.social'));
    }

    public function test_blog_html_is_cleaned(): void
    {
        $post = BlogPost::first();
        $post->update(['content' => '<h2 class="big">Title</h2><p>Text <a href="https://example.com">link</a></p><script>alert(1)</script><img src="x" onerror="alert(2)"><a href="javascript:alert(3)">bad</a>']);

        $html = $this->get(route('blog.show', $post->slug))->assertOk()->getContent();

        $this->assertStringContainsString('<h2 class="big">Title</h2>', $html);
        $this->assertStringContainsString('href="https://example.com"', $html);
        foreach (['alert(1)', 'onerror', 'javascript:alert'] as $unsafe) {
            $this->assertStringNotContainsString($unsafe, $html);
        }
    }

    private function flushOnce(): static
    {
        Once::flush(); // Each test request shares one PHP process; real requests do not.

        return $this;
    }
}
