<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesListedContent;
use App\Http\Controllers\Concerns\ManagesShareImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Industry;
use App\Models\Project;
use App\Models\Redirect;
use App\Models\Service;
use App\Models\Technology;
use App\Support\ImageUpload;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use ManagesListedContent, ManagesShareImage;

    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::query()->ordered()->with('industry')->withCount('images')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Project(['is_published' => true]));
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = $this->save($request, new Project(['sort_order' => $this->nextPosition(Project::class)]));

        return redirect()->route('admin.projects.index')->with('success', "{$project->title} was added.");
    }

    public function edit(Project $project): View
    {
        return $this->form($project->load(['industry', 'images', 'technologies', 'services']));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $this->save($request, $project);

        return redirect()->route('admin.projects.index')->with('success', "{$project->title} was updated.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        $files = [$project->cover_image, $project->og_image, ...$project->images()->pluck('path')];
        $project->delete();
        array_map(Media::delete(...), $files);

        return redirect()->route('admin.projects.index')->with('success', "{$project->title} was deleted.");
    }

    public function publish(Project $project): RedirectResponse
    {
        return $this->togglePublished($project, $project->title);
    }

    public function reorder(Request $request): JsonResponse
    {
        return $this->saveOrder($request, Project::class);
    }

    private function form(Project $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
            'industries' => Industry::orderBy('name')->pluck('name'),
            'technologies' => Technology::orderBy('name')->pluck('name'),
            'services' => Service::query()->ordered()->pluck('title', 'id'),
        ]);
    }

    private function save(ProjectRequest $request, Project $project): Project
    {
        $data = $request->validated();
        $unused = [];

        DB::transaction(function () use ($request, $project, $data, &$unused) {
            $oldPath = $project->exists ? route('portfolio.details', $project, false) : null;

            $project->fill([
                ...$request->safe()->only([
                    'title', 'slug', 'client_name', 'summary', 'problem', 'solution', 'live_url', 'completed_on',
                    'meta_title', 'meta_description', 'is_featured', 'is_published',
                ]),
                'features' => $data['features'] ?: null,
                'results' => $data['results'] ?: null,
                'industry_id' => $this->industryId($data['industry'] ?? null),
            ]);

            if ($request->hasFile('cover')) {
                $unused[] = $project->cover_image;
                $project->cover_image = ImageUpload::store($request->file('cover'), 'projects');
            }

            $unused[] = $this->fillShareImage($request, $project);
            $project->save();
            $project->technologies()->sync(Technology::idsFor($data['technologies']));
            $project->services()->sync($data['services'] ?? []);

            foreach ($project->images()->get() as $image) {
                $change = $data['images'][$image->id] ?? [];

                if ($change['delete'] ?? false) {
                    $unused[] = $image->path;
                    $image->delete();
                } elseif (filled($change['alt_text'] ?? null)) {
                    $image->update(['alt_text' => $change['alt_text']]);
                }
            }

            $position = (int) $project->images()->max('sort_order');

            foreach ($request->file('screenshots', []) as $file) {
                $project->images()->create([
                    'path' => ImageUpload::store($file, 'projects'),
                    'alt_text' => "{$project->title} screenshot",
                    'sort_order' => ++$position,
                ]);
            }

            if ($oldPath) {
                Redirect::recordMove($oldPath, route('portfolio.details', $project, false));
            }
        });

        // Only after the database has accepted the change.
        array_map(Media::delete(...), $unused);

        return $project;
    }

    private function industryId(?string $name): ?int
    {
        $slug = Str::slug((string) $name);

        return $slug === '' ? null : Industry::firstOrCreate(['slug' => $slug], ['name' => trim($name)])->id;
    }
}
