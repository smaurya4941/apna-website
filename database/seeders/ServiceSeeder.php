<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ServiceSeeder extends Seeder
{
    /** Runs on every deploy, so it only fills an empty table. */
    public function run(): void
    {
        if (ServiceCategory::query()->exists()) {
            return;
        }

        $categories = [
            'web-development' => ['Web Development', 'Business websites, e-commerce and custom web applications.'],
            'mobile-apps' => ['Mobile Apps', 'Android and iOS apps, from first prototype to store release.'],
            'desktop-custom-software' => ['Desktop and Custom Software', 'Desktop applications, CRM and management systems built around your work.'],
            'seo' => ['SEO', 'Technical, local and content SEO, plus website speed.'],
            'digital-marketing' => ['Digital Marketing', 'Google and Meta ads and social media marketing.'],
        ];

        $ids = [];
        $order = 0;

        foreach ($categories as $slug => [$name, $summary]) {
            $ids[$slug] = ServiceCategory::create([
                'name' => $name,
                'slug' => $slug,
                'summary' => $summary,
                'sort_order' => ++$order,
            ])->id;
        }

        $pages = require __DIR__.'/data/service-pages.php';

        foreach (require __DIR__.'/data/services.php' as $index => $service) {
            Service::create([
                ...Arr::except($service, 'category'),
                ...Arr::except($pages[$service['slug']], 'faqs'),
                'service_category_id' => $ids[$service['category']],
                'sort_order' => $index + 1,
            ]);
        }
    }
}
