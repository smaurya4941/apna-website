<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Industry;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'services' => Service::listed()->where('is_featured', true),
            'projects' => Project::published()->ordered()
                ->where('is_featured', true)
                ->with('technologies')
                ->take(3)
                ->get(),
            'faqs' => Faq::published()->ordered()->whereNull('service_id')->get(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['services' => Service::listed()]);
    }

    public function team(): View
    {
        return view('pages.team', ['members' => TeamMember::published()->ordered()->get()]);
    }

    public function services(): View
    {
        return view('pages.services.index', ['categories' => Service::grouped()]);
    }

    public function service(Service $service): View
    {
        abort_unless($service->is_published, 404);

        return view('pages.services.show', [
            'service' => $service->load('category'),
            'projects' => $service->projects()->published()->ordered()->with('industry')->take(3)->get(),
            'relatedServices' => $service->related(),
            'faqs' => $service->faqs()->published()->ordered()->get(),
        ]);
    }

    public function portfolio(): View
    {
        return view('pages.portfolio', [
            'projects' => Project::published()->ordered()->with(['industry', 'technologies'])->get(),
            'industries' => Industry::whereHas('projects', fn ($query) => $query->published())->orderBy('name')->get(),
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

    public function estimator(): View
    {
        $projectTypes = Service::listed()->map(fn (Service $service) => [
            'value' => $service->slug,
            'label' => $service->title,
            ...($service->hasEstimate()
                ? ['basePrice' => $service->base_price, 'weeks' => $service->base_weeks]
                : ['quoteUrl' => route('contact', ['service' => $service->slug])]),
        ])->values();

        return view('pages.estimator', compact('projectTypes'));
    }

    public function testimonials(Request $request): View
    {
        $page = max(1, $request->integer('page', 1));

        $testimonials = Cache::remember('testimonials_page_'.$page, 600, fn () => Testimonial::where('is_hidden', false)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest()
            ->paginate(12));

        return view('pages.testimonials', compact('testimonials'));
    }

    public function contact(Request $request): View
    {
        $services = Service::listed();

        return view('pages.contact', [
            'categories' => Service::grouped(),
            'selectedService' => $services->firstWhere('slug', $request->string('service')->toString())?->title,
        ]);
    }
}
