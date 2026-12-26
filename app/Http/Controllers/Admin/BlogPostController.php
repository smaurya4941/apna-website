<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesShareImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogPostRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Redirect;
use App\Support\ImageUpload;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    use ManagesShareImage;

    public function index(): View
    {
        $posts = BlogPost::with('category', 'author')->latest()->paginate(10);

        return view('admin.blog.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return $this->form(new BlogPost(['status' => 'Draft']));
    }

    public function store(BlogPostRequest $request): RedirectResponse
    {
        $this->save($request, new BlogPost(['author_id' => $request->user()->id]));

        return redirect()->route('admin.blog.posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(BlogPost $post): View
    {
        return $this->form($post);
    }

    public function update(BlogPostRequest $request, BlogPost $post): RedirectResponse
    {
        $this->save($request, $post);

        return redirect()->route('admin.blog.posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        $post->delete();
        Media::delete($post->featured_image);
        Media::delete($post->og_image);

        return redirect()->route('admin.blog.posts.index')->with('success', 'Post deleted successfully.');
    }

    private function form(BlogPost $post): View
    {
        return view('admin.blog.posts.form', [
            'post' => $post,
            'categories' => BlogCategory::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    private function save(BlogPostRequest $request, BlogPost $post): void
    {
        $unused = DB::transaction(function () use ($request, $post) {
            $oldPath = $post->exists ? route('blog.show', $post->slug, false) : null;
            $unused = [];

            $post->fill([
                ...$request->safe()->only(['title', 'slug', 'blog_category_id', 'excerpt', 'content', 'meta_title', 'meta_description', 'status']),
                // A published post always has a date.
                'published_at' => $request->publishedAt()
                    ?? ($request->validated('status') === 'Published' ? $post->published_at ?? now() : null),
            ]);

            if ($request->hasFile('featured_image')) {
                $unused[] = $post->featured_image;
                $post->featured_image = ImageUpload::store($request->file('featured_image'), 'blog/images');
            } elseif ($request->boolean('remove_featured_image')) {
                $unused[] = $post->featured_image;
                $post->featured_image = null;
            }

            $unused[] = $this->fillShareImage($request, $post);
            $post->save();

            if ($oldPath) {
                Redirect::recordMove($oldPath, route('blog.show', $post->slug, false));
            }

            return $unused;
        });

        // Only after the database has accepted the change.
        array_map(Media::delete(...), $unused);
    }
}
