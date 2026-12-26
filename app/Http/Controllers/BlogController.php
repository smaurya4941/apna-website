<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index()
    {
        $featuredPost = BlogPost::with('category', 'author')
            ->published()
            ->latest('published_at')
            ->first();

        $latestPosts = BlogPost::with('category', 'author')
            ->published()
            ->when($featuredPost, function ($query, $featuredPost) {
                return $query->where('id', '!=', $featuredPost->id);
            })
            ->latest('published_at')
            ->paginate(9);
        abort_if($latestPosts->currentPage() > 1 && $latestPosts->isEmpty(), 404);

        $popularCategories = $this->popularCategories();

        return view('pages.blog.index', compact('featuredPost', 'latestPosts', 'popularCategories'));
    }

    public function category($slug)
    {
        $category = BlogCategory::where('slug', $slug)->firstOrFail();

        $posts = BlogPost::with('category', 'author')
            ->where('blog_category_id', $category->id)
            ->published()
            ->latest('published_at')
            ->paginate(9);
        abort_if($posts->currentPage() > 1 && $posts->isEmpty(), 404);

        return view('pages.blog.category', [
            'category' => $category,
            'posts' => $posts,
            'popularCategories' => $this->popularCategories(),
        ]);
    }

    public function show($slug)
    {
        $post = BlogPost::with('category', 'author')
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        $relatedPosts = BlogPost::with('category', 'author')
            ->where('blog_category_id', $post->blog_category_id)
            ->where('id', '!=', $post->id)
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.blog.show', compact('post', 'relatedPosts'));
    }

    private function popularCategories()
    {
        $published = fn ($query) => $query->published();

        return BlogCategory::whereHas('posts', $published)
            ->withCount(['posts' => $published])
            ->orderByDesc('posts_count')
            ->take(5)
            ->get();
    }
}
