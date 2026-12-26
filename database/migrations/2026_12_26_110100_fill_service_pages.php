<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Brings an installed website up to date, because seeders only fill empty tables:
 * moves the text of the hand-built pages into the database and adds the services that had no page.
 * Nothing that was written in the admin panel is changed.
 */
return new class extends Migration
{
    /** Hand-built page => original address of its service. */
    private const TEMPLATES = [
        'business-website' => 'business-website-development',
        'seo' => 'seo-services',
        'app-development' => 'app-development',
        'crm' => 'crm-development',
        'school-management' => 'school-management-software',
        'website-optimization' => 'website-optimization',
        'laravel' => 'laravel-development',
    ];

    private const NEW_SERVICES = [
        'mern-stack-development', 'wordpress-development', 'ecommerce-development',
        'desktop-application-development', 'google-meta-ads', 'social-media-marketing',
    ];

    public function up(): void
    {
        // A new installation gets all of this from the seeders.
        if (DB::table('services')->doesntExist()) {
            return;
        }

        $pages = require database_path('seeders/data/service-pages.php');

        DB::transaction(function () use ($pages) {
            // Services without a template already show their own text on the standard page.
            foreach (DB::table('services')->whereIn('template', array_keys(self::TEMPLATES))->get() as $service) {
                $page = $pages[self::TEMPLATES[$service->template]];

                DB::table('services')->where('id', $service->id)->update([...$this->columns($page), 'updated_at' => now()]);
                $this->addFaqs($service->id, $page['faqs']);
            }

            $categories = DB::table('service_categories')->pluck('id', 'slug');
            $position = (int) DB::table('services')->max('sort_order');

            foreach (require database_path('seeders/data/services.php') as $service) {
                $slug = $service['slug'];

                if (! in_array($slug, self::NEW_SERVICES, true)
                    || ! isset($categories[$service['category']])
                    || DB::table('services')->where('slug', $slug)->exists()) {
                    continue;
                }

                $id = DB::table('services')->insertGetId([
                    'service_category_id' => $categories[$service['category']],
                    'title' => $service['title'],
                    'slug' => $slug,
                    'summary' => $service['summary'],
                    'benefits' => json_encode($service['benefits']),
                    'icon' => $service['icon'],
                    'meta_title' => $service['meta_title'],
                    'meta_description' => $service['meta_description'],
                    'is_featured' => false,
                    'is_published' => true,
                    'sort_order' => ++$position,
                    'created_at' => now(),
                    'updated_at' => now(),
                    ...$this->columns($pages[$slug]),
                ]);
                $this->addFaqs($id, $pages[$slug]['faqs']);
            }
        });
    }

    /** The content stays: by now it may have been edited. */
    public function down(): void {}

    /** @return array<string, ?string> */
    private function columns(array $page): array
    {
        return [
            'headline' => $page['headline'],
            'intro' => $page['intro'],
            'features' => json_encode($page['features']),
            'process' => isset($page['process']) ? json_encode($page['process']) : null,
        ];
    }

    /** Only for a service without questions of its own. */
    private function addFaqs(int $serviceId, array $faqs): void
    {
        if (DB::table('faqs')->where('service_id', $serviceId)->exists()) {
            return;
        }

        $position = (int) DB::table('faqs')->max('sort_order');

        foreach ($faqs as $question => $answer) {
            DB::table('faqs')->insert([
                'service_id' => $serviceId, 'question' => $question, 'answer' => $answer, 'sort_order' => ++$position,
                'is_published' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }
};
