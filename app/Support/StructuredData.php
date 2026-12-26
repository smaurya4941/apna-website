<?php

namespace App\Support;

use App\Models\BlogPost;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Schema.org data for the <x-json-ld> component. It may only repeat what a visitor can see on the page.
 * There is no review data on purpose: the testimonials are still samples.
 */
class StructuredData
{
    /** @return array<string, mixed> */
    public static function organization(): array
    {
        return self::clean([
            '@type' => 'Organization',
            '@id' => self::organizationId(),
            'name' => config('company.name'),
            'url' => Seo::route('home'),
            'logo' => ['@type' => 'ImageObject', 'url' => asset('logo.png'), 'width' => 512, 'height' => 512],
            'description' => config('company.description'),
            'email' => config('company.email'),
            'telephone' => config('company.phone'),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => config('company.address.locality'),
                'addressCountry' => config('company.address.country_code'),
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'telephone' => config('company.phone'),
                'email' => config('company.email'),
                'url' => Seo::route('contact'),
            ],
            'sameAs' => array_values(config('company.social')),
        ]);
    }

    /** Tells Google which name to show for the website. @return array<string, mixed> */
    public static function website(): array
    {
        return self::clean([
            '@type' => 'WebSite',
            '@id' => Seo::route('home').'#website',
            'name' => config('company.name'),
            'url' => Seo::route('home'),
            'publisher' => ['@id' => self::organizationId()],
        ]);
    }

    /** @return array<string, mixed> */
    public static function service(Service $service): array
    {
        return self::clean([
            '@type' => 'Service',
            '@id' => Seo::canonical().'#service',
            'name' => $service->title,
            'serviceType' => $service->title,
            'category' => $service->category?->name,
            'description' => $service->meta_description ?? $service->summary,
            'url' => Seo::canonical(),
            'provider' => ['@id' => self::organizationId()],
            'areaServed' => ['@type' => 'Country', 'name' => config('company.address.country')],
        ]);
    }

    /** @return array<string, mixed> */
    public static function article(BlogPost $post): array
    {
        $published = $post->published_at ?? $post->created_at;
        $author = $post->authorName();

        return self::clean([
            '@type' => 'BlogPosting',
            '@id' => Seo::canonical().'#article',
            'mainEntityOfPage' => Seo::canonical(),
            'headline' => $post->title,
            'description' => $post->searchDescription(),
            'image' => [Seo::image($post->og_image, $post->featured_image)['url']],
            'articleSection' => $post->category?->name,
            'author' => $author
                ? ['@type' => 'Person', 'name' => $author, 'worksFor' => ['@id' => self::organizationId()]]
                : ['@type' => 'Organization', '@id' => self::organizationId(), 'name' => config('company.name'), 'url' => Seo::route('home')],
            'publisher' => ['@id' => self::organizationId()],
            'datePublished' => $published->toIso8601String(),
            'dateModified' => $post->updated_at->max($published)->toIso8601String(),
        ]);
    }

    /**
     * @param  Collection<int, TeamMember>  $members
     * @return list<array<string, mixed>>
     */
    public static function people(Collection $members): array
    {
        return $members->map(fn (TeamMember $member) => self::clean([
            '@type' => 'Person',
            '@id' => Seo::route('team').'#'.$member->slug,
            'name' => $member->name,
            'jobTitle' => $member->designation,
            'description' => $member->bio,
            'image' => $member->photo_url,
            'url' => Seo::route('team').'#'.$member->slug,
            'sameAs' => array_values(array_filter($member->social_links ?? [])),
            'worksFor' => ['@id' => self::organizationId()],
        ]))->values()->all();
    }

    /**
     * @param  array<string, string>  $crumbs  Label => address of the pages above this one
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $crumbs, string $current): array
    {
        // Links to a part of a page are not pages of their own.
        $pages = array_filter($crumbs, fn (string $url) => ! Str::contains($url, '#'));
        $items = [];

        foreach ($pages as $label => $url) {
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $label, 'item' => $url];
        }

        // Google takes the address of the last item from the page itself.
        $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $current];

        return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    private static function organizationId(): string
    {
        return Seo::route('home').'#organization';
    }

    /** Leaves out what is not filled in. */
    private static function clean(array $data): array
    {
        return array_filter($data, fn ($value) => filled($value));
    }
}
