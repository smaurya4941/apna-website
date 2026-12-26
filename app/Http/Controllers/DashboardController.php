<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\LeadTimeline;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Editors work on content only, so they do not see customer data.
        if ($request->user()->cannot('admin-only')) {
            return view('admin.content-dashboard', [
                'counts' => [
                    'team' => TeamMember::count(),
                    'services' => Service::count(),
                    'projects' => Project::count(),
                    'faqs' => Faq::count(),
                    'posts' => BlogPost::count(),
                    'testimonials' => Testimonial::count(),
                ],
            ]);
        }

        $totalLeads = Lead::query()->genuine()->count();
        $newLeads = Lead::query()->genuine()->where('status', 'New')->count();
        $activeDiscussions = Lead::query()->genuine()->whereIn('status', ['Contacted', 'Discovery Scheduled', 'Proposal Sent', 'Negotiation'])->count();
        $wonProjects = Lead::query()->genuine()->where('status', 'Won')->count();
        $lostOpportunities = Lead::query()->genuine()->where('status', 'Lost')->count();
        $monthlyLeads = Lead::query()->genuine()->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $recentLeads = Lead::query()->genuine()->latest()->take(5)->get();
        $recentActivities = LeadTimeline::with('lead')->whereHas('lead', fn ($lead) => $lead->genuine())->latest()->take(5)->get();

        $leadSources = Lead::query()->genuine()->select('source', DB::raw('count(*) as total'))
            ->groupBy('source')
            ->get();

        // Business Intelligence Analytics
        $mostRequestedService = Lead::query()->genuine()->select('project_type')->selectRaw('COUNT(*) as count')->whereNotNull('project_type')->groupBy('project_type')->orderByDesc('count')->first();
        $mostCommonBudget = Lead::query()->genuine()->select('budget')->selectRaw('COUNT(*) as count')->whereNotNull('budget')->groupBy('budget')->orderByDesc('count')->first();
        $mostCommonIndustry = Lead::query()->genuine()->select('industry')->selectRaw('COUNT(*) as count')->whereNotNull('industry')->groupBy('industry')->orderByDesc('count')->first();
        $highestConvertingSource = Lead::query()->genuine()->select('source')->selectRaw('COUNT(*) as count')->where('status', 'Won')->groupBy('source')->orderByDesc('count')->first();

        return view('admin.dashboard', compact(
            'totalLeads',
            'newLeads',
            'activeDiscussions',
            'wonProjects',
            'lostOpportunities',
            'monthlyLeads',
            'recentLeads',
            'recentActivities',
            'leadSources',
            'mostRequestedService',
            'mostCommonBudget',
            'mostCommonIndustry',
            'highestConvertingSource'
        ));
    }
}
