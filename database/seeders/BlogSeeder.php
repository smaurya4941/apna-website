<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class BlogSeeder extends Seeder
{
    public const CATEGORIES = [
        'web-development' => ['Web Development', 'How business websites and web applications are planned, built and kept in good shape.'],
        'business-growth' => ['Business Growth', 'Ways to use websites and software to win customers and save time in daily work.'],
        'software-costs' => ['Software Costs', 'What websites and custom software cost, what changes the price and how to plan a budget.'],
        'tech-stacks' => ['Tech Stacks', 'Plain-language comparisons of technologies and business systems, to help you choose.'],
        'seo' => ['SEO', 'Practical advice on search engines, local search and website speed for small businesses.'],
    ];

    /** Runs on every deploy, so it only fills an empty table. */
    public function run(): void
    {
        if (BlogPost::query()->exists()) {
            return;
        }

        $author = User::first();
        $categories = [];

        foreach (self::CATEGORIES as $slug => [$name, $description]) {
            $categories[$slug] = BlogCategory::firstOrCreate(['slug' => $slug], compact('name', 'description'))->id;
        }

        $daysAgo = 0;

        foreach (require database_path('seeders/data/blog-posts.php') as $slug => $post) {
            BlogPost::create([
                ...Arr::except($post, 'category'),
                'slug' => $slug,
                'blog_category_id' => $categories[$post['category']],
                'author_id' => $author?->id,
                'status' => 'Published',
                'published_at' => now()->subDays($daysAgo += 3),
            ]);
        }
    }
}
