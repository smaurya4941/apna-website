<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesListedContent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TeamMemberRequest;
use App\Models\TeamMember;
use App\Support\ImageUpload;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    use ManagesListedContent;

    public function index(): View
    {
        return view('admin.team.index', ['members' => TeamMember::query()->ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.team.form', ['member' => new TeamMember(['is_published' => true])]);
    }

    public function store(TeamMemberRequest $request): RedirectResponse
    {
        $member = TeamMember::create([
            ...$this->details($request),
            'slug' => $this->uniqueSlug($request->validated('name')),
            'photo' => $request->hasFile('photo') ? ImageUpload::store($request->file('photo'), 'team', 800) : null,
            'sort_order' => $this->nextPosition(TeamMember::class),
        ]);

        return redirect()->route('admin.team.index')->with('success', "{$member->name} was added.");
    }

    public function edit(TeamMember $member): View
    {
        return view('admin.team.form', compact('member'));
    }

    public function update(TeamMemberRequest $request, TeamMember $member): RedirectResponse
    {
        $oldPhoto = $member->photo;
        $photo = match (true) {
            $request->hasFile('photo') => ImageUpload::store($request->file('photo'), 'team', 800),
            $request->boolean('remove_photo') => null,
            default => $oldPhoto,
        };

        $member->update([...$this->details($request), 'photo' => $photo]);

        if ($photo !== $oldPhoto) {
            Media::delete($oldPhoto);
        }

        return redirect()->route('admin.team.index')->with('success', "{$member->name} was updated.");
    }

    public function destroy(TeamMember $member): RedirectResponse
    {
        $member->delete();
        Media::delete($member->photo);

        return redirect()->route('admin.team.index')->with('success', "{$member->name} was removed.");
    }

    public function publish(TeamMember $member): RedirectResponse
    {
        return $this->togglePublished($member, $member->name);
    }

    public function reorder(Request $request): JsonResponse
    {
        return $this->saveOrder($request, TeamMember::class);
    }

    /** @return array<string, mixed> */
    private function details(TeamMemberRequest $request): array
    {
        return [
            ...$request->safe()->only(['name', 'designation', 'bio', 'is_published']),
            'social_links' => array_filter($request->validated('social_links') ?? []) ?: null,
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'member';
        $slug = $base;

        for ($number = 2; TeamMember::where('slug', $slug)->exists(); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
    }
}
