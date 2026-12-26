<?php

use Database\Seeders\BlogSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Brings the first texts of an installed website up to date, because seeders only fill empty tables:
 * the ten short blog posts, the blog category descriptions and some search titles of services.
 * Every text that was changed in the admin panel is left alone.
 */
return new class extends Migration
{
    /** Address => sha1 of the content the post was installed with. */
    private const OLD_POSTS = [
        'laravel-vs-mern-for-business-applications' => '2ef3243f8d75fadfb8472bb2b070f7b6cae45bcb',
        'cost-of-building-a-school-management-system' => 'ab43a79518a3df01a78804b0b3736c94d6c8acf5',
        'why-every-business-needs-a-website-in-2026' => 'da7c9a21b31af1bcb759f4406f369fcf3c4629bd',
        'crm-vs-erp-explained' => '87e8121e54f8c1b3256f203fa3f118f36d753335',
        'how-much-does-custom-software-cost' => 'f2812a1b9a9a55eaf2b7424b9858b71af2234f85',
        'benefits-of-admin-dashboards' => '8febda7f27844521ebc033662ed48a2c765993c4',
        'common-website-mistakes-businesses-make' => '3911b67a115958134dfa714bb63a2486df9fb2e0',
        'seo-basics-for-local-businesses' => '22968e482c9923340442b68996579e0574c9c9be',
        'why-fast-hosting-matters-for-seo' => 'feea84ee05accc70928633cfee3fd33dd5c8402c',
        'building-scalable-apis-with-laravel' => 'f71a827f6f2ad55be7ed58c5269402da88334034',
    ];

    /** Original address => the search title and description the service was installed with. */
    private const OLD_SERVICES = [
        'business-website-development' => ['Website Development', 'High-conversion, custom business websites designed to generate leads and showcase your brand authority. Fast, secure, and mobile-optimized.'],
        'app-development' => ['Android & iOS App Development', 'Plan, design and launch an Android or iOS app. Explore mobile UX design, app development and integration with your existing systems.'],
        'crm-development' => ['Custom CRM Development Services', 'Boost your sales and manage leads effectively with our custom CRM development services. Tailored to your unique business workflow.'],
        'school-management-software' => ['School Management System', 'Modernize your educational institution with our custom School Management Software. Track attendance, grades, fees, and communication in one portal.'],
        'website-optimization' => ['Website Optimization Services | Speed, Core Web Vitals & SEO', 'Make your website lightning fast. Fix Core Web Vitals, reduce load times, improve technical SEO, and boost conversion rates.'],
        'laravel-development' => ['Laravel Development Services | Expert Laravel Agency', 'Hire expert Laravel developers for custom web applications, APIs, and complex business software. We build scalable and secure Laravel solutions.'],
        'seo-services' => ['SEO Services | Technical, Local and On-Page SEO', 'Explore our SEO services, from keyword research and local search to technical fixes, content improvements and reporting on organic enquiries.'],
    ];

    public function up(): void
    {
        DB::transaction(function () {
            $posts = require database_path('seeders/data/blog-posts.php');

            foreach (DB::table('blog_posts')->whereIn('slug', array_keys(self::OLD_POSTS))->get(['id', 'slug', 'content']) as $post) {
                if (sha1($post->content) === self::OLD_POSTS[$post->slug]) {
                    DB::table('blog_posts')->where('id', $post->id)->update([
                        ...array_diff_key($posts[$post->slug], ['category' => true]),
                        'updated_at' => now(),
                    ]);
                }
            }

            foreach (BlogSeeder::CATEGORIES as $slug => [, $description]) {
                DB::table('blog_categories')->where('slug', $slug)->whereNull('description')->update(['description' => $description]);
            }

            $services = array_column(require database_path('seeders/data/services.php'), null, 'slug');

            // Found by the old text, because the address may have been changed.
            foreach (self::OLD_SERVICES as $slug => [$title, $description]) {
                DB::table('services')->where('meta_title', $title)->update(['meta_title' => $services[$slug]['meta_title'], 'updated_at' => now()]);
                DB::table('services')->where('meta_description', $description)->update(['meta_description' => $services[$slug]['meta_description'], 'updated_at' => now()]);
            }
        });
    }

    /** The content stays: by now it may have been edited. */
    public function down(): void {}
};
