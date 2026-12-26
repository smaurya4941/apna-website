<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesListedContent;
use App\Http\Controllers\Concerns\ManagesShareImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Redirect;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\Media;
use App\Support\ServiceIcons;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use ManagesListedContent, ManagesShareImage;

    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::query()->ordered()->with('category')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Service(['is_published' => true]));
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = new Service([
            ...$this->details($request),
            'sort_order' => $this->nextPosition(Service::class),
        ]);
        $this->fillShareImage($request, $service);
        $service->save();

        return redirect()->route('admin.services.index')->with('success', "{$service->title} was added.");
    }

    public function edit(Service $service): View
    {
        return $this->form($service);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $unused = DB::transaction(function () use ($request, $service) {
            $oldPath = route('services.show', $service, false);
            $service->fill($this->details($request));
            $unused = $this->fillShareImage($request, $service);
            $service->save();
            Redirect::recordMove($oldPath, route('services.show', $service, false));

            return $unused;
        });

        // Only after the database has accepted the change.
        Media::delete($unused);

        return redirect()->route('admin.services.index')->with('success', "{$service->title} was updated.");
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        Media::delete($service->og_image);

        return redirect()->route('admin.services.index')->with('success', "{$service->title} was deleted.");
    }

    public function publish(Service $service): RedirectResponse
    {
        return $this->togglePublished($service, $service->title);
    }

    public function reorder(Request $request): JsonResponse
    {
        return $this->saveOrder($request, Service::class);
    }

    private function form(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'categories' => ServiceCategory::query()->ordered()->pluck('name', 'id'),
            'icons' => ServiceIcons::all(),
            'currentIcon' => ServiceIcons::keyOf($service->icon),
        ]);
    }

    /** @return array<string, mixed> */
    private function details(ServiceRequest $request): array
    {
        $details = $request->validated();
        $icon = $details['icon'] ?? null;

        return [
            ...Arr::except($details, ['icon', 'share_image', 'remove_share_image']),
            // Empty steps bring back the standard process.
            'features' => $details['features'] ?: null,
            'process' => $details['process'] ?: null,
            // No choice means: keep the icon the service already has.
            ...($icon ? ['icon' => ServiceIcons::all()[$icon]['svg']] : []),
        ];
    }
}
