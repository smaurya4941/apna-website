<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /** Posts on one page: two rows of three cards. */
    private const PER_PAGE = 6;

    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? Str::limit(Str::squish($search), 100, '') : '';

        $posts = BlogPost::with('category')
            ->published()
            ->when($search !== '', fn ($query) => $query->whereIn('id', $this->matching($search)))
            ->latest('published_at')
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->appends(array_filter(['search' => $search], fn ($value) => $value !== ''));
        abort_if($posts->currentPage() > 1 && $posts->isEmpty(), 404);

        return view('pages.blog.index', compact('posts', 'search'));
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

        $relatedPosts = BlogPost::where('blog_category_id', $post->blog_category_id)
            ->whereKeyNot($post->id)
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        return view('pages.blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'categories' => BlogCategory::whereHas('posts', fn ($query) => $query->published())
                ->withCount(['posts' => fn ($query) => $query->published()])
                ->orderByDesc('posts_count')
                ->orderBy('name')
                ->take(8)
                ->get(),
            'recentPosts' => BlogPost::published()
                ->whereKeyNot([$post->id, ...$relatedPosts->modelKeys()])
                ->latest('published_at')
                ->latest('id')
                ->take(3)
                ->get(),
            'popularTopics' => $this->popularTopics(),
        ]);
    }

    /**
     * Posts that contain every word of the search. The text is compared without its HTML,
     * so a search for "strong" does not find every post with bold words.
     *
     * @return list<int>
     */
    private function matching(string $search): array
    {
        $patterns = array_map(fn (string $word) => '/(?<![\pL\pN])'.preg_quote($word, '/').'/iu', explode(' ', $search));

        return BlogPost::with('category')
            ->published()
            ->get(['id', 'title', 'excerpt', 'content', 'blog_category_id'])
            ->filter(function (BlogPost $post) use ($patterns) {
                $text = implode(' ', [$post->title, $post->category?->name, $post->excerpt, $post->plainText()]);

                return collect($patterns)->every(fn (string $pattern) => preg_match($pattern, $text) === 1);
            })
            ->modelKeys();
    }

    /** @return list<string> Topics that appear in the most posts. */
    private function popularTopics(): array
    {
        return Cache::remember('blog_popular_topics', 600, fn () => BlogPost::published()
            ->get(['id', 'title', 'content'])
            ->flatMap(fn (BlogPost $post) => $post->topics(PHP_INT_MAX))
            ->countBy()
            ->sortDesc()
            ->keys()
            ->take(8)
            ->all());
    }
}
