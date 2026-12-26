<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\Redirect;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::withCount('posts')->paginate(10);

        return view('admin.blog.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.blog.categories.create');
    }

    public function store(Request $request)
    {
        $this->prepareSlug($request);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_categories,slug',
            'description' => 'nullable|string|max:170',
        ]);

        BlogCategory::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.blog.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(BlogCategory $category)
    {
        return view('admin.blog.categories.edit', compact('category'));
    }

    public function update(Request $request, BlogCategory $category)
    {
        $this->prepareSlug($request);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_categories,slug,'.$category->id,
            'description' => 'nullable|string|max:170',
        ]);

        $oldPath = route('blog.category', $category->slug, false);
        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
        ]);
        Redirect::recordMove($oldPath, route('blog.category', $category->slug, false));

        return redirect()->route('admin.blog.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(BlogCategory $category)
    {
        if ($category->posts()->exists()) {
            return redirect()->route('admin.blog.categories.index')
                ->with('error', 'Move or delete the posts in this category before deleting it.');
        }

        $category->delete();

        return redirect()->route('admin.blog.categories.index')->with('success', 'Category deleted successfully.');
    }

    /** Before validation, so the address that is checked is the address that is saved. */
    private function prepareSlug(Request $request): void
    {
        $slug = $request->input('slug') ?: $request->input('name');
        $request->merge(['slug' => is_string($slug) ? Str::slug($slug) : null]);
    }
}
