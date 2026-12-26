@props(['testimonial'])

<figure class="card flex h-full flex-col p-6">
    <p class="flex gap-0.5 text-amber-500" role="img" aria-label="{{ $testimonial->rating }} out of 5 stars">
        @for ($i = 0; $i < $testimonial->rating; $i++)
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
        @endfor
    </p>
    <blockquote class="mt-4 flex-1 leading-relaxed text-slate-700">{{ $testimonial->feedback }}</blockquote>
    <figcaption class="mt-6 flex items-center gap-3 border-t border-slate-200 pt-5">
        <x-avatar :url="\App\Support\Media::url($testimonial->photo)" :initials="\App\Support\Initials::of($testimonial->client_name)" class="h-11 w-11" />
        <span class="min-w-0">
            <span class="block font-semibold text-dark">{{ $testimonial->client_name }}</span>
            <span class="block text-sm text-slate-600">{{ collect([$testimonial->designation, $testimonial->company_name])->filter()->join(', ') }}</span>
        </span>
    </figcaption>
</figure>
