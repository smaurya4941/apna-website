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

    public function portfolio(): View
    {
        return view('pages.portfolio', [
            'projects' => Project::published()->ordered()->with(['industry', 'technologies'])->get(),
            'industries' => $this->projectIndustries(),
        ]);
    }

    public function portfolioDetails(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->load([
            'industry', 'technologies', 'images',
            'services' => fn ($query) => $query->published()->ordered(),
        ]);

        // Projects from the same industry first, then the normal order.
        $relatedProjects = Project::published()->ordered()
            ->whereKeyNot($project->id)
            ->with('industry')
            ->get()
            ->sortBy(fn (Project $other) => $other->industry_id === $project->industry_id ? 0 : 1)
            ->take(3);

        return view('pages.portfolio-details', compact('project', 'relatedProjects'));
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

        return view('pages.testimonials', ['testimonials' => $testimonials, 'indexable' => Testimonial::anyReal()]);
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
