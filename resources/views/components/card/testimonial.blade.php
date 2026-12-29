@props(['testimonial'])

<figure class="flex h-full flex-col rounded-panel bg-white px-6 py-7 shadow-[0_6px_25px_rgba(11,31,58,0.12)] sm:px-[30px]">
    <x-stars :rating="$testimonial->rating" class="text-accent [&>svg]:h-[18px] [&>svg]:w-[18px]" />
    <blockquote class="mt-5 flex-1 break-words leading-relaxed text-ink">{{ $testimonial->feedback }}</blockquote>
    <figcaption class="mt-7 flex items-center gap-5">
        <x-avatar :url="\App\Support\Media::url($testimonial->photo)" :initials="\App\Support\Initials::of($testimonial->client_name)" class="h-[50px] w-[50px]" />
        <span class="min-w-0 break-words">
            <span class="block font-heading text-xl font-medium leading-snug text-dark">{{ $testimonial->client_name }}</span>
            <span class="block text-ink">{{ collect([$testimonial->designation, $testimonial->company_name])->filter()->join(', ') }}</span>
        </span>
    </figcaption>
</figure>
