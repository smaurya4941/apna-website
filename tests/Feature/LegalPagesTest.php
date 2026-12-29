<?php

namespace Tests\Feature;

use App\Models\Lead;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_pages_show_the_configured_company_details(): void
    {
        config([
            'company.name' => 'Example Studio',
            'company.email' => 'team@example.com',
            'company.email_url' => 'mailto:team@example.com',
        ]);

        foreach (['/privacy-policy' => 'Privacy Policy', '/terms' => 'Terms of Use'] as $path => $title) {
            $this->get($path)->assertOk()
                ->assertSee($title)
                ->assertSee('images/page-legal.webp', false)
                ->assertSee('run by Example Studio')
                ->assertSee('mailto:team@example.com', false)
                ->assertDontSee('Apna Developer');
        }

        $this->get('/privacy-policy')->assertSee('after '.Lead::SPAM_DAYS.' days');
    }

    public function test_every_page_links_to_them_and_the_sitemap_lists_them(): void
    {
        foreach (['/', '/privacy-policy', '/terms', '/sitemap.xml'] as $path) {
            $this->get($path)->assertSee(url('/privacy-policy'), false)->assertSee(url('/terms'), false);
        }
    }

    public function test_every_enquiry_form_has_the_privacy_note(): void
    {
        foreach (['/', '/contact', '/project-estimator'] as $path) {
            $this->get($path)->assertSee('We use your details to answer your enquiry.');
        }
    }
}
