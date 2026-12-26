<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteBrandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        config(['company.name' => 'Example Studio']);
    }

    /** @return array<string, array{string}> */
    public static function publicPages(): array
    {
        $paths = [
            '/', '/about', '/team', '/services', '/services/laravel-development', '/services/crm-development',
            '/services/seo-services', '/services/business-website-development',
            '/services/school-management-software', '/services/website-optimization',
            '/services/app-development', '/services/mern-stack-development', '/services/wordpress-development',
            '/services/ecommerce-development', '/services/desktop-application-development',
            '/services/google-meta-ads', '/services/social-media-marketing', '/portfolio', '/portfolio/school-management-system',
            '/contact', '/project-estimator', '/testimonials', '/blog', '/login',
        ];

        return array_combine($paths, array_map(fn (string $path) => [$path], $paths));
    }

    #[DataProvider('publicPages')]
    public function test_page_uses_the_configured_name_and_light_theme(string $path): void
    {
        $response = $this->get($path)->assertOk();
        $html = $response->getContent();

        $this->assertMatchesRegularExpression('/<title>[^<]*Example Studio[^<]*<\/title>/', $html);
        $response->assertDontSee('Trixo', false);
        $response->assertDontSee('dark:', false);
        $response->assertDontSee('theme-toggle', false);
        $response->assertDontSee('localStorage', false);
    }

    #[DataProvider('publicPages')]
    public function test_page_has_one_description(string $path): void
    {
        if ($path === '/login') {
            $this->get($path)->assertSee('noindex', false);

            return;
        }

        $this->assertSame(1, substr_count($this->get($path)->getContent(), '<meta name="description"'));
    }

    public function test_page_descriptions_are_unique(): void
    {
        $descriptions = [];

        foreach (array_keys(self::publicPages()) as $path) {
            if ($path !== '/login') {
                preg_match('/<meta name="description" content="([^"]+)"/', $this->get($path)->getContent(), $match);
                $descriptions[$path] = $match[1] ?? '';
            }
        }

        $this->assertSame($descriptions, array_unique($descriptions));
    }

    public function test_contact_page_shows_the_configured_details(): void
    {
        config([
            'company.email' => 'team@example.com',
            'company.email_url' => 'mailto:team@example.com',
        ]);

        $this->get('/contact')
            ->assertSee('mailto:team@example.com', false)
            ->assertSee(config('company.phone_url'), false)
            ->assertSee(config('company.whatsapp_url'), false);
    }

    public function test_homepage_speaks_as_a_company(): void
    {
        $this->get('/')
            ->assertSee('Why Choose Us')
            ->assertDontSee('Agency Leader')
            ->assertDontSee('Why Choose Me')
            ->assertDontSee('View My Work')
            ->assertDontSee('Years Learning');
    }

    public function test_structured_data_is_valid_json(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['/', '/blog/'.BlogPost::firstOrFail()->slug] as $path) {
            preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $this->get($path)->assertOk()->getContent(), $blocks);

            $this->assertNotEmpty($blocks[1]);

            foreach ($blocks[1] as $block) {
                $this->assertIsArray(json_decode($block, true), "Invalid JSON-LD on {$path}");
            }
        }
    }

    public function test_admin_pages_use_the_configured_name_and_light_theme(): void
    {
        $user = User::factory()->admin()->create();

        foreach (['/dashboard', '/profile', '/admin/leads', '/admin/testimonials', '/admin/blog/posts',
            '/admin/team', '/admin/services', '/admin/projects', '/admin/faqs', '/admin/settings', '/admin/users'] as $path) {
            $this->actingAs($user)->get($path)
                ->assertOk()
                ->assertSee('Admin | Example Studio')
                ->assertDontSee('theme-toggle', false)
                ->assertDontSee('cdn.jsdelivr.net/npm/alpinejs', false);
        }
    }
}
