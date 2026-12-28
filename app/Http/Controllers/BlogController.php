<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;

class BlogController extends Controller
{
    /** Posts on one page: two rows of three cards. */
    private const PER_PAGE = 6;

    public function index()
    {
        $posts = BlogPost::with('category')
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->paginate(self::PER_PAGE);
        abort_if($posts->currentPage() > 1 && $posts->isEmpty(), 404);

        return view('pages.blog.index', compact('posts'));
    }

    public function category($slug)
    {
        $category = BlogCategory::where('slug', $slug)->firstOrFail();

        $posts = BlogPost::with('category')
            ->where('blog_category_id', $category->id)
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->paginate(self::PER_PAGE);
        abort_if($posts->currentPage() > 1 && $posts->isEmpty(), 404);

        return view('pages.blog.category', [
            'category' => $category,
            'posts' => $posts,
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
}
