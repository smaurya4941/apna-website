<?php

namespace App\Http\Controllers;

use App\Http\Middleware\RememberLeadOrigin;
use App\Http\Requests\EnquiryRequest;
use App\Models\Lead;
use App\Models\Service;
use App\Support\LeadMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class EnquiryController extends Controller
{
    public function store(EnquiryRequest $request): RedirectResponse
    {
        if (! $this->isRepeat($request)) {
            $lead = $this->save($request);

            // After the visitor has their answer, so a slow mail server does not keep them waiting.
            if ($lead->spam_reason === null) {
                defer(fn () => LeadMailer::deliver($lead));
            }
        }

        // Spam gets the same answer, so its sender learns nothing.
        return redirect()->back()->with('success', 'Your message has been received. We will contact you shortly.');
    }

    /** The same form sent twice, for example by a second click or by going back. */
    private function isRepeat(EnquiryRequest $request): bool
    {
        return ! $request->hasFile('file') && Lead::where('email', $request->validated('email'))
            ->where('message', $request->fullMessage())
            ->where('project_type', $request->validated('project_type'))
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();
    }

    private function save(EnquiryRequest $request): Lead
    {
        $path = null;

        try {
            return DB::transaction(function () use ($request, &$path) {
                $spamReason = $request->spamReason();
                $service = $request->validated('project_type');

                $lead = new Lead([
                    ...$request->session()->get(RememberLeadOrigin::SESSION_KEY, []),
                    ...$request->safe()->except('file', 'article'),
                    'message' => $request->fullMessage(),
                    'service_id' => $service ? Service::where('title', $service)->value('id') : null,
                    'status' => 'New',
                    'priority' => 'Medium',
                    'source' => 'Contact Form',
                ]);
                $lead->forceFill([
                    'spam_reason' => $spamReason,
                    'mail_retry_at' => $spamReason === null ? now()->addMinute() : null,
                ])->save();
                $lead->record('Lead Created', 'Lead submitted inquiry via Contact Form.');

                if ($file = $request->file('file')) {
                    // Private disk: only admins can download it, through the admin panel.
                    $path = $file->store('leads/'.now()->format('Y/m')."/lead_{$lead->id}", 'local');

                    if (! $path) {
                        throw new \RuntimeException('The attached file could not be saved.');
                    }

                    $name = Str::limit($file->getClientOriginalName(), 200, '');
                    $lead->files()->create([
                        'original_name' => $name,
                        'file_path' => $path,
                        'file_type' => Str::lower($file->getClientOriginalExtension()),
                        'file_size' => $file->getSize(),
                        'category' => 'Other',
                    ]);
                    $lead->record('File Uploaded', "Uploaded: {$name}");
                }

                return $lead;
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }
    }
}
