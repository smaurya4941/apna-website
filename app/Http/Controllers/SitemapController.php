<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Service;

class SitemapController extends Controller
{
    public function index()
    {
        $posts = BlogPost::where('status', 'Published')->latest('published_at')->get();
        $categories = BlogCategory::all();

        return response()->view('sitemap', [
            'services' => Service::listed(),
            'projects' => Project::published()->ordered()->get(),
            'posts' => $posts,
            'categories' => $categories,
        ])->header('Content-Type', 'text/xml');
    }
}
