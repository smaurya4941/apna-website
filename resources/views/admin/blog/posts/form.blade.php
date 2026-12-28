@extends('layouts.admin')

@section('title', $post->exists ? 'Edit '.$post->title : 'Add post')

@section('content')
    <x-admin.header :title="$post->exists ? 'Edit post' : 'Add post'" :back="route('admin.blog.posts.index')" back-label="Back to blog posts">
        @if ($post->exists && $post->isLive())
            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="admin-button-light">View on the website</a>
        @endif
    </x-admin.header>

    <x-admin.form :action="$post->exists ? route('admin.blog.posts.update', $post) : route('admin.blog.posts.store')" :method="$post->exists ? 'PUT' : 'POST'" :cancel="route('admin.blog.posts.index')">
        <x-admin.card title="Content">
            <x-admin.input name="title" label="Title" :value="$post->title" required maxlength="255" />
            <x-admin.input name="slug" label="Page address" :value="$post->slug" maxlength="255" :hint="url('/blog').'/… Leave empty to make it from the title. After a change, the old address redirects to the new one.'" />
            <x-admin.textarea name="excerpt" label="Excerpt" :value="$post->excerpt" rows="3" maxlength="500" hint="One or two sentences for the blog list." />
            <x-admin.textarea name="content" label="Article" :value="$post->content" rows="22" required class="font-mono" :hint="'HTML. Use h2 and h3 for headings, because the title is already the main heading. Link to related services, for example: <a href=\'/services/seo-services\'>SEO services</a>.'" />
        </x-admin.card>

        <x-admin.search-listing :record="$post" :path="url('/blog')" text="excerpt" text-label="excerpt" :fallback-image="$post->featured_image" />

        <x-slot:aside>
            <x-admin.card title="Publishing">
                <x-admin.select name="status" label="Status" :value="$post->status" :options="['Draft' => 'Draft', 'Published' => 'Published', 'Scheduled' => 'Scheduled']" required />
                <x-admin.input type="datetime-local" name="published_at" label="Publish date" :value="$post->published_at?->forStaff()->format('Y-m-d\TH:i')" hint="Indian time. A scheduled post appears at this time by itself. Leave empty to publish now." />
                <x-admin.select name="blog_category_id" label="Category" :value="$post->blog_category_id" :options="$categories" placeholder="Choose a category" required />
            </x-admin.card>
            <x-admin.card title="Main picture">
                <x-admin.image name="featured_image" label="Picture" :url="\App\Support\Media::url($post->featured_image)" hint="Without a picture, the blog list shows a standard photo." />
                @if ($post->featured_image)
                    <x-admin.toggle name="remove_featured_image" label="Remove the current picture" />
                @endif
            </x-admin.card>
        </x-slot:aside>
    </x-admin.form>
@endsection
