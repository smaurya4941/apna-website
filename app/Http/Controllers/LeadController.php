<?php

namespace App\Http\Controllers;

use App\Mail\LeadAssigned;
use App\Models\Lead;
use App\Models\User;
use App\Support\MailSetup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        // Anything but plain text in the address is ignored.
        $filters = array_filter(
            $request->only(['search', 'status', 'project_type', 'budget', 'assigned']),
            fn ($value) => is_string($value) && $value !== '' && $value !== 'All',
        );
        $showSpam = $request->boolean('spam');
        $assigned = $filters['assigned'] ?? null;

        $leads = Lead::query()->with('assignee')
            ->when($showSpam, fn ($query) => $query->spam(), fn ($query) => $query->genuine())
            ->when($filters['status'] ?? null, fn ($query, $value) => $query->where('status', $value))
            ->when($filters['project_type'] ?? null, fn ($query, $value) => $query->where('project_type', $value))
            ->when($filters['budget'] ?? null, fn ($query, $value) => $query->where('budget', $value))
            ->when($assigned, fn ($query) => match ($assigned) {
                'none' => $query->whereNull('assigned_to'),
                'me' => $query->where('assigned_to', $request->user()->id),
                default => $query->where('assigned_to', (int) $assigned),
            })
            ->when($filters['search'] ?? null, fn ($query, $value) => $query->whereAny(['name', 'email', 'company', 'phone'], 'like', "%{$value}%"))
            ->latest()->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.leads.index', [
            'leads' => $leads,
            'filters' => $filters,
            'showSpam' => $showSpam,
            'spamCount' => Lead::query()->spam()->count(),
            'team' => $this->team()->pluck('name', 'id')->except($request->user()->id),
            'projectTypes' => Lead::query()->genuine()->whereNotNull('project_type')->distinct()->orderBy('project_type')->pluck('project_type'),
            'budgets' => Lead::query()->genuine()->whereNotNull('budget')->distinct()->orderBy('budget')->pluck('budget'),
        ]);
    }

    public function pipeline(): View
    {
        return view('admin.leads.pipeline', [
            'leads' => Lead::query()->genuine()->with('assignee')->latest()->get()->groupBy('status'),
        ]);
    }

    public function show(Lead $lead): View
    {
        $lead->load(['notes.user', 'timelines.user', 'files', 'service', 'assignee']);

        // Somebody who has left stays visible on the leads they had.
        $team = $this->team()->push($lead->assignee)->filter()->unique('id')->pluck('name', 'id');

        return view('admin.leads.show', compact('lead', 'team'));
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Lead::STATUSES)],
            'priority' => ['required', Rule::in(Lead::PRIORITIES)],
            'assigned_to' => ['nullable', 'integer', Rule::in([...$this->team()->modelKeys(), $lead->assigned_to])],
        ], ['assigned_to.in' => 'Choose an active admin. Editors cannot open leads.']);

        $lead->fill($data);
        $changes = $lead->getDirty();
        $before = $lead->getOriginal();

        if ($changes === []) {
            return back()->with('success', 'There was nothing to change.');
        }

        $lead->save();
        $lead->load('assignee');

        if (isset($changes['status'])) {
            $lead->record('Status Updated', "Status changed from {$before['status']} to {$lead->status}.");
        }

        if (isset($changes['priority'])) {
            $lead->record('Priority Updated', "Priority changed from {$before['priority']} to {$lead->priority}.");
        }

        if (array_key_exists('assigned_to', $changes)) {
            $lead->record('Lead Assigned', $lead->assignee ? "Assigned to {$lead->assignee->name}." : 'No longer assigned to anyone.');
            $this->tellAssignee($lead, $request->user());
        }

        return back()->with('success', 'The lead was updated.');
    }

    public function storeNote(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:5000']]);

        $lead->notes()->create([...$data, 'user_id' => $request->user()->id]);
        $lead->record('Note Added', 'A new internal note was added.');

        return back()->with('success', 'Note added successfully.');
    }

    /** Moves a lead to the spam list or back. */
    public function spam(Request $request, Lead $lead): RedirectResponse
    {
        $isSpam = $request->validate(['is_spam' => ['required', 'boolean']])['is_spam'];

        $lead->forceFill([
            'spam_reason' => $isSpam ? "Marked by {$request->user()->name}" : null,
            // No emails for spam, and none long after the enquiry either.
            'mail_retry_at' => null,
        ])->save();
        $lead->record($isSpam ? 'Marked as Spam' : 'Not Spam', null);

        return back()->with('success', $isSpam
            ? 'Moved to spam. It is deleted after '.Lead::SPAM_DAYS.' days.'
            : 'Moved back to your leads. No confirmation email was sent, so please contact the customer.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('success', "The lead from {$lead->name} was deleted, with its notes and files.");
    }

    /** Only admins can open leads, so only they can be given one. */
    private function team()
    {
        return User::where('role', User::ROLE_ADMIN)->where('is_active', true)->orderBy('name')->get();
    }

    private function tellAssignee(Lead $lead, User $by): void
    {
        if ($lead->assignee && ! $lead->assignee->is($by) && MailSetup::ready()) {
            defer(fn () => rescue(fn () => Mail::to($lead->assignee)->send(new LeadAssigned($lead, $by->name))));
        }
    }
}
