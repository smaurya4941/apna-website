<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Technology;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PageController extends Controller
{
    /** Projects on one page: two rows of four cards. */
    private const PROJECTS_PER_PAGE = 8;

    public function home(): View
    {
        return view('home', [
            'services' => Service::listed(),
            'serviceCount' => Service::listed()->count(),
            'projectCount' => Project::published()->count(),
            'technologyCount' => $this->projectTechnologies()->count(),
            'industries' => $this->projectIndustries(),
            'posts' => BlogPost::published()->with('category')->latest('published_at')->take(2)->get(),
            'technologies' => $this->projectTechnologies()->take(8),
            'projects' => $this->featuredProjects(),
            'members' => TeamMember::published()->ordered()->take(4)->get(),
            // Cleared by TestimonialController when a testimonial changes.
            'testimonials' => Cache::remember('featured_testimonials', 3600, fn () => Testimonial::where('is_hidden', false)
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->latest()
                ->take(3)
                ->get()),
            'faqs' => Faq::published()->ordered()->whereNull('service_id')->get(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'members' => TeamMember::published()->ordered()->take(4)->get(),
            ...$this->companyNumbers(),
        ]);
    }

    public function team(): View
    {
        return view('pages.team', ['members' => TeamMember::published()->ordered()->get()]);
    }

    public function services(): View
    {
        return view('pages.services.index', [
            'categories' => Service::grouped(),
            'technologies' => $this->projectTechnologies(),
            'projects' => $this->featuredProjects(),
        ]);
    }

    public function service(Service $service): View
    {
        abort_unless($service->is_published, 404);

        return view('pages.services.show', [
            'service' => $service->load('category'),
            'projects' => $service->projects()->published()->ordered()->with(['industry', 'technologies'])->take(3)->get(),
            'relatedServices' => $service->related(),
            'faqs' => $service->faqs()->published()->ordered()->get(),
            ...$this->companyNumbers(),
        ]);
    }

    public function portfolio(Request $request): View
    {
        $slug = $request->query('industry');
        $industry = $slug === null ? null : Industry::where('slug', is_string($slug) ? $slug : '')->firstOrFail();

        $projects = Project::published()->ordered()
            ->when($industry, fn ($query) => $query->whereBelongsTo($industry))
            ->with('industry')
            ->paginate(self::PROJECTS_PER_PAGE)
            ->appends(array_filter(['industry' => $industry?->slug]));
        abort_if(($industry || $projects->currentPage() > 1) && $projects->isEmpty(), 404);

        return view('pages.portfolio', compact('projects', 'industry'));
    }

    public function portfolioDetails(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->load([
            'technologies', 'images', 'industry',
            'services' => fn ($query) => $query->published()->ordered(),
        ]);

        return view('pages.portfolio-details', ['project' => $project, ...$this->neighbours($project)]);
    }

    /**
     * The projects before and after this one, in the order of the Work page. The last one leads back to the first.
     *
     * @return array{previous: ?Project, next: ?Project}
     */
    private function neighbours(Project $project): array
    {
        $projects = Project::published()->ordered()->get(['id', 'title', 'slug', 'cover_image']);
        $count = $projects->count();
        $position = $projects->search(fn (Project $other) => $other->is($project));

        return [
            // With two projects, both links would open the same page.
            'previous' => $count > 2 ? $projects[($position - 1 + $count) % $count] : null,
            'next' => $count > 1 ? $projects[($position + 1) % $count] : null,
        ];
    }

    public function estimator(Request $request): View
    {
        $projectTypes = Service::listed()->map(fn (Service $service) => [
            'value' => $service->slug,
            'label' => $service->title,
            ...($service->hasEstimate()
                ? ['basePrice' => $service->base_price, 'weeks' => $service->base_weeks]
                : ['quoteUrl' => route('contact', ['service' => $service->slug])]),
        ])->values();

        $selected = $projectTypes->firstWhere('value', $request->string('service')->toString())['value'] ?? null;

        return view('pages.estimator', compact('projectTypes', 'selected'));
    }

    public function testimonials(Request $request): View
    {
        $page = max(1, $request->integer('page', 1));

        $testimonials = Cache::remember('testimonials_page_'.$page, 600, fn () => Testimonial::where('is_hidden', false)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest()
            ->paginate(12));
        abort_if($page > 1 && $testimonials->isEmpty(), 404);

        $reviewCount = Testimonial::real()->count();

        return view('pages.testimonials', [
            'testimonials' => $testimonials,
            'indexable' => $reviewCount > 0,
            'reviewCount' => $reviewCount,
            'averageRating' => round((float) Testimonial::real()->avg('rating'), 1),
            'projectCount' => Project::published()->count(),
            'members' => TeamMember::published()->ordered()->take(4)->get(),
        ]);
    }

    public function contact(Request $request): View
    {
        return view('pages.contact', [
            'selectedService' => Service::listed()->firstWhere('slug', $request->string('service')->toString())?->title,
        ]);
    }

    /** Industries with at least one published project. */
    private function projectIndustries(): Collection
    {
        return Industry::whereHas('projects', fn ($query) => $query->published())->orderBy('name')->get();
    }

    /** Technologies of the published projects, the most used first. */
    private function projectTechnologies(): Collection
    {
        return once(fn () => Technology::whereHas('projects', fn ($query) => $query->published())
            ->withCount(['projects' => fn ($query) => $query->published()])
            ->orderByDesc('projects_count')
            ->orderBy('name')
            ->get());
    }

    /** Featured projects first, then the others, so the sliders are never short. */
    private function featuredProjects(): Collection
    {
        return Project::published()
            ->orderByDesc('is_featured')
            ->ordered()
            ->with(['industry', 'technologies'])
            ->take(6)
            ->get();
    }

    /** @return array<string, int> */
    private function companyNumbers(): array
    {
        return [
            'projectCount' => Project::published()->count(),
            'serviceCount' => Service::listed()->count(),
            'industryCount' => $this->projectIndustries()->count(),
            'technologyCount' => $this->projectTechnologies()->count(),
        ];
    }
}
