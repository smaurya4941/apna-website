<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Mail\TestMessage;
use App\Models\Lead;
use App\Models\Setting;
use App\Support\ImageUpload;
use App\Support\MailSetup;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class SettingController extends Controller
{
    public function edit(): View
    {
        $lastRun = Cache::get('scheduler_ran_at');

        return view('admin.settings.edit', [
            'mailProblem' => MailSetup::problem(),
            'teamAddresses' => MailSetup::teamAddresses(),
            'tasksLastRan' => $lastRun ? Carbon::createFromTimestamp($lastRun) : null,
            'unsentAlerts' => Lead::query()->genuine()->whereNull('team_alerted_at')
                ->where(fn ($lead) => $lead->whereNotNull('mail_retry_at')->orWhere('mail_attempts', '>', 0))->count(),
        ]);
    }

    /** Sends now instead of later, so the admin sees the mail server's answer. */
    public function testEmail(): RedirectResponse
    {
        if ($problem = MailSetup::problem()) {
            return back()->with('error', $problem);
        }

        $addresses = implode(', ', MailSetup::teamAddresses());

        try {
            Mail::to(MailSetup::teamAddresses())->send(new TestMessage);
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'The email could not be sent. The mail server said: '.Str::limit(Str::squish($exception->getMessage()), 300));
        }

        return back()->with('success', "A test email was sent to {$addresses}. If it does not arrive, look in the spam folder.");
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        $oldImage = Setting::firstWhere('key', 'share_image')?->value;
        $image = match (true) {
            $request->hasFile('share_image') => ImageUpload::storeForSharing($request->file('share_image')),
            $request->boolean('remove_share_image') => null,
            default => $oldImage,
        };

        DB::transaction(function () use ($request, $image) {
            foreach (Setting::KEYS as $key) {
                $value = $key === 'share_image' ? $image : $request->validated($key);

                if (filled($value)) {
                    Setting::updateOrCreate(['key' => $key], ['value' => $value]);
                } else {
                    Setting::firstWhere('key', $key)?->delete();
                }
            }
        });

        // Once more after the commit: a visitor may have cached the old values meanwhile.
        Setting::forgetCache();

        if ($image !== $oldImage) {
            Media::delete($oldImage);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Company settings were saved.');
    }
}
