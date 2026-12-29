<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\Seo;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /** Lists every page that may appear in search results, and no others. */
    public function index(): Response
    {
        $services = Service::listed();
        $projects = Project::published()->ordered()->get(['slug', 'updated_at']);
        $posts = BlogPost::published()->latest('published_at')->get(['slug', 'blog_category_id', 'updated_at']);
        $members = TeamMember::published()->get(['updated_at']);
        $categories = BlogCategory::whereKey($posts->pluck('blog_category_id')->unique())->orderBy('name')->get();

        $pages = [
            [Seo::route('home')],
            [Seo::route('services.index'), $services->max('updated_at')],
            ...$services->map(fn (Service $service) => [Seo::route('services.show', $service), $service->updated_at]),
            [Seo::route('portfolio'), $projects->max('updated_at')],
            ...$projects->map(fn (Project $project) => [Seo::route('portfolio.details', $project), $project->updated_at]),
            [Seo::route('team'), $members->max('updated_at')],
            [Seo::route('about')],
            [Seo::route('contact')],
            [Seo::route('estimator')],
            ...(Testimonial::real()->exists() ? [[Seo::route('testimonials.index')]] : []),
            [Seo::route('blog.index'), $posts->max('updated_at')],
            ...$categories->map(fn (BlogCategory $category) => [
                Seo::route('blog.category', $category->slug),
                $posts->where('blog_category_id', $category->id)->max('updated_at'),
            ]),
            ...$posts->map(fn (BlogPost $post) => [Seo::route('blog.show', $post->slug), $post->updated_at]),
            [Seo::route('privacy')],
            [Seo::route('terms')],
        ];

        return response()->view('sitemap', compact('pages'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        // A test copy stays readable on purpose: a blocked page can still be listed,
        // because the crawler never sees its "noindex".
        $lines = config('app.noindex')
            ? ['User-agent: *', 'Disallow:']
            : ['User-agent: *', 'Disallow: /admin/', 'Disallow: /dashboard', 'Disallow: /profile', '', 'Sitemap: '.Seo::route('sitemap')];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
