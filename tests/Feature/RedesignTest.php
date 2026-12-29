<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedesignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_sections_are_in_the_agreed_order(): void
    {
        $this->get('/')->assertOk()->assertSeeInOrder([
            'Get a Quote', 'See Our Work', 'id="about"', 'id="technologies-title"', 'id="services"', 'id="industries"', 'id="work"',
            'id="team"', 'id="cta-title"', 'id="how-we-work"', 'id="testimonials"', 'id="faq"', 'id="contact"', 'id="blog"',
        ], false);
    }

    public function test_about_page_sections_and_map_follow_the_company_details(): void
    {
        $this->get('/about')->assertOk()
            ->assertSeeInOrder(['id="our-story"', 'id="numbers"', 'id="how-we-work"', 'id="principles"', 'id="cta-title"', 'id="team"', 'id="contact"'], false)
            ->assertViewHas('projectCount', Project::published()->count())
            ->assertSee('OpenStreetMap');

        config(['company.address.locality' => 'Connaught Place, New Delhi']);

        $this->get('/about')->assertOk()->assertSee('Connaught Place')->assertDontSee('OpenStreetMap');
    }

    public function test_contact_page_sections_and_map_follow_the_company_details(): void
    {
        $this->get('/contact?service=seo-services')->assertOk()
            ->assertSeeInOrder(['id="contact-information"', 'Our Address', 'Contact Number', 'Email Address', 'id="enquiry"', 'map-sector-62-noida-wide.webp'], false)
            ->assertSeeInOrder(['name="name"', 'name="email"', 'name="phone"', 'name="company"', 'name="project_type"', 'name="message"', 'name="budget"', 'name="timeline"', 'name="file"'], false)
            ->assertSee('placeholder="Email address*"', false)
            ->assertSee('value="SEO Services" selected', false)
            ->assertDontSee('<details open class', false);

        config(['company.address.locality' => 'Connaught Place, New Delhi']);

        $this->get('/contact')->assertOk()->assertSee('Connaught Place')->assertDontSee('OpenStreetMap');
    }

    public function test_contact_page_opens_the_extra_fields_when_they_need_attention(): void
    {
        $this->from('/contact')->followingRedirects()->post('/contact/submit', [
            'name' => 'Asha', 'email' => 'not-an-email', 'message' => 'Need a website', 'budget' => '₹1L+',
        ])->assertSee('<details open class', false)->assertSee('value="₹1L+" selected', false);
    }

    public function test_logo_shows_only_with_the_name_drawn_in_it(): void
    {
        foreach (['logo.png', 'favicon.svg', 'favicon.ico', 'apple-touch-icon.png', 'images/logo.svg', 'images/logo-inverse.svg', 'images/logo-mark.svg', 'images/logo-mark-inverse.svg', 'images/logo-email.png'] as $file) {
            $this->assertFileExists(public_path($file));
        }

        config(['company.name' => config('company.logo_name')]);
        $this->get('/')->assertOk()->assertSee('images/logo-inverse.svg', false);
        $this->get('/login')->assertOk()->assertSee('images/logo.svg', false);

        config(['company.name' => 'New Studio']);
        $this->get('/')->assertOk()->assertSee('images/logo-mark-inverse.svg', false)->assertDontSee('images/logo-inverse.svg', false);
    }

    public function test_footer_shows_social_icons_and_links_the_ones_with_an_address(): void
    {
        config(['company.social' => ['youtube' => 'https://youtube.com/@example']]);

        $footer = str($this->get('/')->assertOk()->getContent())->after('<footer');

        foreach (['title="Facebook"', 'title="X (Twitter)"', 'title="LinkedIn"', 'href="https://youtube.com/@example"'] as $expected) {
            $this->assertStringContainsString($expected, $footer);
        }
        $this->assertStringNotContainsString('title="YouTube"', $footer);
    }

    public function test_homepage_numbers_and_posts_come_from_the_database(): void
    {
        Project::published()->first()->update(['is_published' => false]);
        BlogPost::create(['title' => 'Our newest article', 'slug' => 'our-newest-article', 'blog_category_id' => BlogCategory::first()->id,
            'content' => '<p>Text</p>', 'status' => 'Published', 'published_at' => now()]);

        $this->get('/')->assertOk()
            ->assertViewHas('projectCount', Project::published()->count())
            ->assertViewHas('serviceCount', Service::published()->count())
            ->assertSee('Our newest article')
            ->assertSee('images/home/article-1.webp', false);
    }

    public function test_homepage_opens_without_any_content(): void
    {
        Project::query()->delete();
        TeamMember::query()->delete();
        Testimonial::query()->delete();
        BlogPost::query()->delete();
        Service::query()->update(['is_published' => false]);

        $this->get('/')->assertOk()
            ->assertDontSee('id="technologies-title"', false)
            ->assertDontSee('id="services"', false)
            ->assertDontSee('id="work"', false)
            ->assertDontSee('id="team"', false)
            ->assertDontSee('id="testimonials"', false)
            ->assertDontSee('id="industries"', false)
            ->assertDontSee('id="blog"', false)
            ->assertSee('id="contact"', false);

        foreach (['/services', '/portfolio', '/team', '/about', '/testimonials', '/contact', '/project-estimator'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_every_public_page_has_one_main_heading(): void
    {
        foreach (array_keys(SiteBrandingTest::publicPages()) as $path) {
            if ($path !== '/login') {
                $this->assertSame(1, substr_count($this->get($path)->getContent(), '<h1'), $path);
            }
        }
    }

    public function test_enquiry_from_each_form_is_saved_and_confirmed(): void
    {
        foreach (['/', '/about', '/contact', '/project-estimator'] as $page) {
            $this->from($page)->followingRedirects()->post('/contact/submit', [
                'name' => 'Asha', 'email' => 'asha@example.com', 'message' => "Need a website, sent from {$page}", 'project_type' => 'SEO Services',
            ])->assertOk()->assertSee('Your message has been received');
        }

        $this->assertSame(4, Lead::whereNotNull('service_id')->count());
    }

    public function test_service_page_follows_the_new_layout(): void
    {
        $this->get('/services/laravel-development')->assertOk()
            ->assertSeeInOrder(['images/services/laravel-development.webp', 'aria-label="Key benefits"', 'images/blog/', 'id="what-we-do"',
                'href="#related-work"', 'id="how-we-work"', 'id="related-work"', 'id="faq"', 'id="related-services"'], false)
            ->assertViewHas('projectCount', Project::published()->count());

        foreach (Service::all() as $service) {
            $this->assertNotSame('images/services/default.webp', $service->picture(), $service->slug);
            array_map(fn ($photo) => $this->assertFileExists(public_path($photo)), $service->gallery());
        }

        Service::firstWhere('slug', 'seo-services')->update(['slug' => 'search-help']);
        $this->get('/services/search-help')->assertOk()->assertSee('images/services/default.webp')->assertDontSee('href="#related-work"', false);
    }

    public function test_team_page_shows_every_member_as_a_card(): void
    {
        $page = $this->get('/team')->assertOk()
            ->assertSeeInOrder(['images/page-team.webp', 'Our Team', 'Expert team', 'Meet the leadership team'], false);
        $this->assertFileExists(public_path('images/page-team.webp'));

        foreach (TeamMember::published()->get() as $member) {
            $page->assertSee('id="'.$member->slug.'"', false)->assertSee($member->name);
            $this->get('/')->assertSee('/team#'.$member->slug, false);
        }

        TeamMember::query()->delete();
        $this->get('/team')->assertOk()->assertSee('Team profiles are coming soon.');
    }

    public function test_work_page_lists_projects_by_page_and_industry(): void
    {
        $page = $this->get('/portfolio')->assertOk()->assertSee('images/page-work.webp')->assertDontSee('noindex')
            ->assertSee('/portfolio?industry=healthcare', false);
        foreach (Project::published()->get() as $project) {
            $page->assertSee(route('portfolio.details', $project));
        }

        $this->get('/portfolio?industry=healthcare')->assertOk()
            ->assertSee('Healthcare Projects')->assertSee('Blood Donation Matcher')->assertDontSee('AI Resume Builder')->assertSee('noindex, follow');
        foreach (['?industry=unknown', '?industry[]=healthcare', '?page=2'] as $query) {
            $this->get('/portfolio'.$query)->assertNotFound();
        }

        foreach (range(1, 4) as $number) {
            Project::create(['title' => "Extra {$number}", 'slug' => "extra-{$number}", 'summary' => 'Text', 'sort_order' => 90 + $number, 'industry_id' => Project::first()->industry_id]);
        }
        $this->get('/portfolio')->assertSee('Page 1 of 2')->assertDontSee('Extra 3');
        $this->get('/portfolio?page=2')->assertOk()->assertSee('Extra 3')->assertSee('Extra 4')->assertDontSee('Extra 2');
    }

    public function test_project_page_shows_its_information_and_neighbours(): void
    {
        [$first, $second] = Project::published()->ordered()->get()->all();
        $last = Project::published()->ordered()->get()->last();

        $this->get(route('portfolio.details', $first))->assertOk()
            ->assertSeeInOrder(['Project Details', '<h1', $first->title, 'The problem', 'Project Information', 'Category:', $first->industry->name,
                'What we built', 'The results of our project', 'Need something similar?', '/contact?service=school-management-software', 'More projects'], false)
            ->assertSeeInOrder([route('portfolio.details', $last).'" rel="prev"', route('portfolio.details', $second).'" rel="next"'], false)
            ->assertSee('w=1400', false);

        Project::whereKeyNot([$first->id, $second->id])->delete();
        $this->get(route('portfolio.details', $second))->assertSee('rel="next"', false)->assertDontSee('rel="prev"', false);
        $second->delete();
        $first->services()->detach();
        $this->get(route('portfolio.details', $first))->assertOk()->assertDontSee('More projects')->assertSee('images/services/default.webp');
    }

    public function test_failed_enquiry_keeps_the_answers_and_marks_the_field(): void
    {
        $this->from('/contact')->followingRedirects()->post('/contact/submit', [
            'name' => 'Asha', 'email' => 'not-an-email', 'message' => 'Need a website', 'project_type' => 'SEO Services',
        ])
            ->assertSee('Your message was not sent')
            ->assertSee('id="email-error"', false)
            ->assertSee('aria-describedby="email-error"', false)
            ->assertSee('value="Asha"', false)
            ->assertSee('value="SEO Services" selected', false);

        $this->assertSame(0, Lead::count());
    }

    public function test_estimator_opens_with_the_service_from_the_address(): void
    {
        $this->get('/services/crm-development')->assertSee('/project-estimator?service=crm-development');
        $this->get('/project-estimator?service=crm-development')->assertViewHas('selected', 'crm-development');
        $this->get('/project-estimator?service=unknown')->assertOk()->assertViewHas('selected', null);
        $this->get('/project-estimator')->assertOk()->assertViewHas('selected', null);
    }

    public function test_estimator_follows_the_new_layout(): void
    {
        $this->get('/project-estimator')->assertOk()
            ->assertSeeInOrder(['images/page-estimator.webp', 'id="estimate-title"', 'x-data="estimator(', 'What happens next', 'Prefer to talk?'], false)
            ->assertSee(config('company.phone'));
    }

    public function test_homepage_shows_testimonial_changes_at_once(): void
    {
        $testimonial = Testimonial::where('is_featured', true)->orderBy('sort_order')->latest()->first();
        $this->get('/')->assertSee($testimonial->client_name);

        $this->actingAs(User::first())->patch(route('admin.testimonials.toggle', $testimonial), ['is_hidden' => 1]);

        $this->get('/')->assertDontSee($testimonial->client_name);
    }

    public function test_reviews_page_counts_only_real_visible_reviews(): void
    {
        $this->get('/testimonials')->assertOk()
            ->assertSee('images/page-reviews.webp', false)
            ->assertSee(Testimonial::first()->client_name)
            ->assertViewHas('projectCount', Project::published()->count())
            ->assertDontSee('Based on');

        $review = ['client_name' => 'Real Client', 'feedback' => 'Good work', 'is_sample' => false];
        Testimonial::create([...$review, 'rating' => 5]);
        $this->get('/testimonials')->assertSee('Based on 1 review')->assertDontSee('Based on 1 reviews');

        Testimonial::create([...$review, 'rating' => 4]);
        Testimonial::create([...$review, 'rating' => 1, 'is_hidden' => true]);
        $this->get('/testimonials')->assertSee('4.5 out of 5 stars')->assertSee('Based on 2 reviews');
    }

    public function test_blog_cards_show_picture_category_and_reading_time(): void
    {
        $post = BlogPost::with('category')->firstWhere('slug', 'crm-vs-erp-explained');
        $post->update(['published_at' => now(), 'content' => '<p>'.str_repeat('word ', 399).'end</p><p>one more</p>']);

        $this->assertSame(3, $post->readingMinutes());
        $this->get('/blog')->assertOk()
            ->assertSee('images/blog/crm-vs-erp-explained.webp', false)
            ->assertSee(route('blog.category', $post->category->slug), false)
            ->assertSee('3 min read');

        $post->update(['featured_image' => 'https://example.com/own.jpg']);
        $this->get('/blog')->assertSee('https://example.com/own.jpg', false)->assertDontSee('images/blog/crm-vs-erp-explained.webp', false);

        foreach (glob(public_path('images/blog/*.webp')) as $file) {
            $this->assertTrue(BlogPost::where('slug', basename($file, '.webp'))->exists(), $file);
        }
    }

    public function test_article_page_shows_sidebar_related_posts_and_share_links(): void
    {
        $post = BlogPost::with('category')->firstWhere('slug', 'laravel-vs-mern-for-business-applications');
        $related = BlogPost::where('blog_category_id', $post->blog_category_id)->whereKeyNot($post->id)->firstOrFail();
        $this->assertContains('Laravel', $post->topics());

        $page = $this->get("/blog/{$post->slug}")->assertOk()
            ->assertSeeInOrder(['Blog Details', '<h1', 'class="article"', 'Tag:', 'Share:', 'id="related-title"', 'id="ask"', 'id="blog-search"', 'id="categories-title"', 'id="recent-title"', 'id="topics-title"'], false)
            ->assertSee('https://wa.me/?text=', false)
            ->assertSee(route('blog.index', ['search' => 'Laravel']), false);
        $this->assertSame(1, substr_count($page->getContent(), '"'.route('blog.show', $related->slug).'"'));

        BlogPost::whereKeyNot($post->id)->update(['status' => 'Draft']);
        $this->get("/blog/{$post->slug}")->assertOk()->assertDontSee('id="related-title"', false)->assertDontSee('id="recent-title"', false);
    }

    public function test_blog_search_finds_words_and_ignores_html(): void
    {
        $category = BlogCategory::create(['name' => 'Many', 'slug' => 'many']);
        foreach (range(1, 8) as $number) {
            BlogPost::create(['title' => "Zebra {$number}", 'slug' => "zebra-{$number}", 'blog_category_id' => $category->id,
                'content' => '<p class="quokka">Rapidly striped</p>', 'status' => $number === 8 ? 'Draft' : 'Published', 'published_at' => now()]);
        }

        $this->get('/blog?search=ZEBRA+striped')->assertOk()->assertSee('7 articles found')->assertSee('noindex, follow', false)->assertSee('search=ZEBRA%20striped&amp;page=2', false);
        $this->get('/blog?search=zebra&page=2')->assertOk()->assertSee('Page 2 of 2');
        $this->get('/blog?search=quokka')->assertOk()->assertSee('No articles found');
        $this->get('/blog?search='.urlencode('<script>%_(['))->assertOk()->assertSee('No articles found')->assertDontSee('<script>%', false);
        foreach (['/blog?search[]=a', '/blog?search=', '/blog?search=%20'] as $path) {
            $this->get($path)->assertOk()->assertSee('Our Blog')->assertDontSee('noindex');
        }
    }

    public function test_question_from_an_article_reaches_the_team(): void
    {
        $post = BlogPost::published()->firstOrFail();
        $data = ['name' => 'Asha', 'email' => 'asha@example.com', 'message' => 'Which one for a shop?', 'article' => $post->slug];

        foreach (range(1, 2) as $time) {
            $this->from("/blog/{$post->slug}")->followingRedirects()->post('/contact/submit', $data)->assertOk()->assertSee('Your message has been received');
        }
        $this->assertSame("Which one for a shop?\n\nSent from the article: {$post->title}", Lead::sole()->message);

        $this->post('/contact/submit', [...$data, 'article' => 'no-such-post'])->assertSessionHasNoErrors();
        $this->assertSame('Which one for a shop?', Lead::latest('id')->first()->message);
    }

    public function test_blog_lists_every_post_once_across_pages(): void
    {
        $category = BlogCategory::create(['name' => 'Many', 'slug' => 'many']);
        BlogCategory::create(['name' => 'Nothing here', 'slug' => 'nothing-here']);

        foreach (range(1, 12) as $number) {
            BlogPost::create(['title' => "Post {$number}", 'slug' => "post-{$number}", 'blog_category_id' => $category->id,
                'content' => '<h2>Part</h2><p>Text</p>', 'status' => 'Published', 'published_at' => now()->subDays($number)]);
        }

        $first = $this->get('/blog/category/many')->assertOk()->assertSee('Page 1 of 2')->assertDontSee('Nothing here');
        $second = $this->get('/blog/category/many?page=2')->assertOk();

        foreach (range(1, 12) as $number) {
            $link = '"'.route('blog.show', "post-{$number}").'"';
            $this->assertSame(1, substr_count($first->getContent().$second->getContent(), $link), "Post {$number}");
        }

        // The same on the main list, where the posts of all categories come together.
        $pages = (int) ceil(BlogPost::published()->count() / 6);
        $list = collect(range(1, $pages))->map(fn ($page) => $this->get("/blog?page={$page}")->assertOk()->getContent())->implode('');
        foreach (BlogPost::published()->pluck('slug') as $slug) {
            $this->assertSame(1, substr_count($list, '"'.route('blog.show', $slug).'"'), $slug);
        }

        $this->get('/blog/category/nothing-here')->assertOk()->assertSee('no articles in this category');
        $this->get('/blog/post-1')->assertOk()->assertSee('class="article"', false);
    }
}
