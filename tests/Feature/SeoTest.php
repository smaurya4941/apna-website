<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\Media;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function searchData(string $path): array
    {
        $html = $this->get($path)->assertOk()->getContent();
        preg_match('/<title>(.*?)<\/title>/', $html, $title);
        preg_match_all('/<meta (?:name|property)="([^"]+)" content="([^"]*)"/', $html, $meta);
        preg_match_all('/<link rel="canonical" href="([^"]+)"/', $html, $canonical);

        return ['title' => $title[1], 'canonical' => $canonical[1], ...array_combine($meta[1], $meta[2])];
    }

    /** @return array<string, array<string, mixed>> Items by type */
    private function schema(string $path): array
    {
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $this->get($path)->assertOk()->getContent(), $blocks);
        $items = [];

        foreach ($blocks[1] as $block) {
            $data = json_decode($block, true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame('https://schema.org', $data['@context']);

            foreach ($data['@graph'] ?? [$data] as $item) {
                $items[$item['@type']][] = $item;
            }
        }

        return $items;
    }

    private function postInput(BlogPost $post, array $changes = []): array
    {
        return [...$post->only(['title', 'slug', 'blog_category_id', 'excerpt', 'content', 'meta_title', 'meta_description', 'status']), ...$changes];
    }

    public function test_every_page_has_complete_and_unique_search_data(): void
    {
        $paths = array_diff(array_keys(SiteBrandingTest::publicPages()), ['/login', '/testimonials']);
        $paths = [...$paths, ...BlogPost::pluck('slug')->map(fn ($slug) => "/blog/{$slug}"), ...BlogCategory::pluck('slug')->map(fn ($slug) => "/blog/category/{$slug}")];
        $titles = $descriptions = [];

        foreach ($paths as $path) {
            $head = $this->searchData($path);
            $this->assertSame([rtrim(url($path), '/')], $head['canonical'], $path);
            $this->assertSame($head['canonical'][0], $head['og:url']);
            $this->assertStringStartsWith('index', $head['robots'], $path);
            $this->assertStringStartsWith('http', $head['og:image'], $path);
            $this->assertSame('summary_large_image', $head['twitter:card']);
            $this->assertLessThanOrEqual(170, mb_strlen(html_entity_decode($head['description'], ENT_QUOTES)), $path);
            $titles[$path] = $head['title'];
            $descriptions[$path] = $head['description'];
        }

        $this->assertSame($titles, array_unique($titles));
        $this->assertSame($descriptions, array_unique($descriptions));
    }

    public function test_canonical_ignores_campaigns_and_keeps_the_page_number(): void
    {
        $this->assertSame([url('/contact')], $this->searchData('/contact?service=seo-services&utm_source=x&page=2')['canonical']);
        $this->assertSame([url('/blog')], $this->searchData('/blog?page=1')['canonical']);

        $category = BlogCategory::first();
        foreach (range(1, 12) as $number) {
            BlogPost::create(['title' => "P{$number}", 'slug' => "p-{$number}", 'blog_category_id' => $category->id, 'content' => 'x', 'status' => 'Published', 'published_at' => now()]);
        }

        $second = $this->searchData('/blog?page=2&utm_source=x');
        $this->assertSame([url('/blog?page=2')], $second['canonical']);
        $this->assertStringContainsString('(page 2)', $second['title']);

        foreach (['/blog?page=99', "/blog/category/{$category->slug}?page=99", '/testimonials?page=99'] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_live_website_always_names_its_main_domain(): void
    {
        $this->app['env'] = 'production';
        config(['app.url' => 'https://example.com']);

        $this->assertSame(['https://example.com/about'], $this->searchData('http://www.example.com/about')['canonical']);
        $this->get('http://www.example.com/robots.txt')->assertSee('Sitemap: https://example.com/sitemap.xml');
        $this->get('http://www.example.com/sitemap.xml')->assertSee('<loc>https://example.com/services</loc>', false)->assertDontSee('www.example.com');

        config(['app.url' => 'http://localhost:8000']);
        $this->assertStringNotContainsString('localhost', $this->searchData('http://www.example.com/about')['canonical'][0]);
    }

    public function test_robots_file(): void
    {
        $this->get('/robots.txt')->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertHeaderMissing('Set-Cookie')
            ->assertSee('Disallow: /admin/')
            ->assertSee('Sitemap: '.url('/sitemap.xml'));

        // Blocking a test copy would hide its "noindex" from crawlers.
        config(['app.noindex' => true]);
        $this->get('/robots.txt')->assertDontSee('Disallow: /')->assertDontSee('Sitemap')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_sitemap_lists_only_open_and_indexable_pages(): void
    {
        BlogCategory::create(['name' => 'Empty', 'slug' => 'empty']);
        BlogPost::where('slug', 'crm-vs-erp-explained')->update(['status' => 'Draft']);

        $response = $this->get('/sitemap.xml')->assertOk()->assertHeaderMissing('Set-Cookie');
        $urls = array_map('strval', simplexml_load_string($response->getContent())->xpath('//*[local-name()="loc"]'));

        $this->assertSame($urls, array_unique($urls));
        $this->assertNotContains(url('/blog/category/empty'), $urls);
        $this->assertNotContains(url('/blog/crm-vs-erp-explained'), $urls);
        $this->assertNotContains(url('/testimonials'), $urls);
        $this->assertContains(url('/project-estimator'), $urls);

        foreach ($urls as $url) {
            $this->assertSame([$url], $this->searchData($url)['canonical']);
        }
    }

    public function test_sample_reviews_and_empty_categories_stay_out_of_search(): void
    {
        $category = BlogCategory::create(['name' => 'Empty', 'slug' => 'empty']);
        $this->assertSame('noindex, follow', $this->searchData("/blog/category/{$category->slug}")['robots']);

        $head = $this->searchData('/testimonials');
        $this->assertSame(['noindex, follow', []], [$head['robots'], $head['canonical']]);

        Testimonial::first()->update(['is_sample' => false, 'is_hidden' => false]);
        $this->assertStringStartsWith('index', $this->searchData('/testimonials')['robots']);
        $this->get('/sitemap.xml')->assertSee(url('/testimonials'));
    }

    public function test_structured_data(): void
    {
        $home = $this->schema('/');
        $this->assertArrayHasKey('WebSite', $home);
        $organization = $home['Organization'][0]['@id'];

        $service = $this->schema('/services/seo-services');
        $this->assertSame(['@id' => $organization], $service['Service'][0]['provider']);
        $crumbs = $service['BreadcrumbList'][0]['itemListElement'];
        $this->assertSame(['Home', 'Services', 'SEO Services'], array_column($crumbs, 'name'));
        $this->assertSame([1, 2, 3], array_column($crumbs, 'position'));

        $members = $this->schema('/team')['Person'];
        $this->assertSame(TeamMember::pluck('name')->all(), array_column($members, 'name'));
        $this->get('/team')->assertSee('id="'.TeamMember::first()->slug.'"', false);

        $post = BlogPost::first();
        $article = $this->schema("/blog/{$post->slug}")['BlogPosting'][0];
        $this->assertSame('Organization', $article['author']['@type']);
        $this->assertNotEmpty($article['image'][0]);
        $this->get("/blog/{$post->slug}")->assertDontSee('By Admin');

        $post->update(['author_id' => User::factory()->create(['name' => 'Asha "A" </script>'])->id]);
        $article = $this->schema("/blog/{$post->slug}")['BlogPosting'][0];
        $this->assertSame(['Person', 'Asha "A" </script>'], [$article['author']['@type'], $article['author']['name']]);

        foreach (['/', '/testimonials', '/services/seo-services'] as $path) {
            $this->assertStringNotContainsString('"@type":"Review"', json_encode($this->schema($path)));
            $this->assertStringNotContainsString('aggregateRating', json_encode($this->schema($path)));
        }
    }

    public function test_error_pages(): void
    {
        $this->get('/missing-page')->assertNotFound()
            ->assertSee('We could not find that page')
            ->assertSee('images/page-404.webp', false)
            ->assertSee('noindex, follow', false)
            ->assertDontSee('rel="canonical"', false)
            ->assertSee(route('services.index'));

        config(['app.debug' => false]);
        Route::get('/_broken', fn () => throw new \RuntimeException('secret detail'));
        $this->get('/_broken')->assertStatus(500)->assertSee('Something went wrong on our side')->assertDontSee('secret detail');

        foreach ([403, 419, 429, 503] as $code) {
            Route::get("/_error-{$code}", fn () => abort($code));
            $this->get("/_error-{$code}")->assertStatus($code)->assertSee("Error {$code}")->assertSee('noindex', false);
        }
    }

    public function test_share_picture_is_cut_shown_replaced_and_removed(): void
    {
        Storage::fake('public');
        $this->actingAs(User::first());
        $service = Service::where('slug', 'seo-services')->sole();
        $input = [...$service->only(['service_category_id', 'title', 'slug', 'summary', 'benefits', 'features']), 'is_published' => 1];
        $default = $this->searchData('/services/seo-services')['og:image'];

        $save = fn (array $extra) => $this->put(route('admin.services.update', $service), [...$input, ...$extra])->assertSessionHasNoErrors();
        $save(['share_image' => UploadedFile::fake()->image('a.png', 900, 1400)]);
        $first = $service->fresh()->og_image;
        $this->assertSame([1200, 630], array_slice(getimagesize(Storage::disk('public')->path($first)), 0, 2));
        $head = $this->searchData('/services/seo-services');
        $this->assertSame([Media::url($first), '1200', '630'], [$head['og:image'], $head['og:image:width'], $head['og:image:height']]);

        $save(['share_image' => UploadedFile::fake()->image('b.jpg', 1600, 500)]);
        Storage::disk('public')->assertMissing($first);

        $save(['remove_share_image' => 1]);
        $this->assertNull($service->fresh()->og_image);
        $this->assertSame([], Storage::disk('public')->allFiles('share'));
        $this->assertSame($default, $this->searchData('/services/seo-services')['og:image']);
    }

    public function test_company_share_picture_is_the_standard_picture(): void
    {
        Storage::fake('public');
        $company = config('company');
        $input = [...collect($company)->only(['name', 'tagline', 'description', 'email', 'phone', 'whatsapp', 'address'])->all(), 'social' => []];

        $this->actingAs(User::first())->put(route('admin.settings.update'), [...$input, 'share_image' => UploadedFile::fake()->image('a.jpg', 1300, 700)])->assertSessionHasNoErrors();
        $path = Setting::firstWhere('key', 'share_image')->value;
        Setting::applyToConfig();
        $this->assertSame(Media::url($path), $this->searchData('/about')['og:image']);

        // Saving without a new picture keeps it.
        $this->put(route('admin.settings.update'), $input)->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists($path);

        $this->put(route('admin.settings.update'), [...$input, 'remove_share_image' => 1])->assertSessionHasNoErrors();
        $this->assertNull(Setting::firstWhere('key', 'share_image'));
        Storage::disk('public')->assertMissing($path);
    }

    public function test_wide_uploads_get_a_small_copy(): void
    {
        Storage::fake('public');
        $this->actingAs(User::first());
        $post = BlogPost::first();

        $this->put(route('admin.blog.posts.update', $post), $this->postInput($post, ['featured_image' => UploadedFile::fake()->image('a.jpg', 2000, 1000)]))->assertSessionHasNoErrors();
        $path = $post->fresh()->featured_image;
        $this->assertStringEndsWith('-w1600.webp', $path);
        $this->assertSame(800, getimagesize(Storage::disk('public')->path(Media::smallPath($path)))[0]);
        $this->get("/blog/{$post->slug}")->assertSee(Media::url(Media::smallPath($path)).' 800w', false)->assertSee('fetchpriority="high"', false);

        $this->put(route('admin.blog.posts.update', $post), $this->postInput($post, ['featured_image' => UploadedFile::fake()->image('b.jpg', 600, 300)]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing([$path, Media::smallPath($path)]);
        $this->assertNull(Media::srcset($post->fresh()->featured_image));

        $this->delete(route('admin.blog.posts.destroy', $post));
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_changed_blog_addresses_redirect(): void
    {
        $this->actingAs(User::first());
        $post = BlogPost::first();
        [$oldPost, $category] = [$post->slug, $post->category];
        $oldCategory = $category->slug;

        $this->put(route('admin.blog.posts.update', $post), $this->postInput($post, ['slug' => 'New Address']))->assertSessionHasNoErrors();
        $this->put(route('admin.blog.categories.update', $category), ['name' => $category->name, 'slug' => 'new-category'])->assertSessionHasNoErrors();

        $this->get("/blog/{$oldPost}")->assertStatus(301)->assertRedirect('/blog/new-address');
        $this->get("/blog/category/{$oldCategory}")->assertStatus(301)->assertRedirect('/blog/category/new-category');

        // The cleaned address is checked, not the typed one.
        $other = BlogPost::whereKeyNot($post->id)->first();
        $this->put(route('admin.blog.posts.update', $other), $this->postInput($other, ['slug' => 'New  Address!']))->assertSessionHasErrors('slug');
    }

    public function test_blog_dates_are_entered_in_local_time(): void
    {
        $this->actingAs(User::first());
        $input = ['title' => 'Dated', 'blog_category_id' => BlogCategory::first()->id, 'content' => '<p>Text</p>'];

        $this->post(route('admin.blog.posts.store'), [...$input, 'status' => 'Published', 'published_at' => '2026-12-01T10:00'])->assertSessionHasNoErrors();
        $post = BlogPost::where('slug', 'dated')->sole();
        $this->assertSame('2026-12-01 04:30:00', $post->published_at->utc()->toDateTimeString());
        $this->get(route('admin.blog.posts.edit', $post))->assertSee('value="2026-12-01T10:00"', false)->assertSee('searchPreview', false);

        $this->put(route('admin.blog.posts.update', $post), $this->postInput($post, ['published_at' => '']))->assertSessionHasNoErrors();
        $this->assertNotNull($post->fresh()->published_at);

        $this->post(route('admin.blog.posts.store'), [...$input, 'title' => 'Later', 'status' => 'Scheduled'])->assertSessionHasErrors('published_at');
    }

    public function test_article_links_open(): void
    {
        foreach (BlogPost::all() as $post) {
            preg_match_all('/href="(\/[^"]*)"/', $post->content, $links);
            $this->assertNotEmpty($links[1], $post->slug);

            foreach (array_unique($links[1]) as $link) {
                $this->get($link)->assertOk();
            }
        }
    }

    public function test_share_picture_of_a_project_falls_back_to_its_cover(): void
    {
        $project = Project::first();

        $this->assertSame(e($project->cover_url), $this->searchData(route('portfolio.details', $project))['og:image']);
    }
}
