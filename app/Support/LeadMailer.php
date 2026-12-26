<?php

namespace App\Support;

use App\Mail\EnquiryReceived;
use App\Mail\NewLead;
use App\Models\Lead;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends the two emails of a new enquiry: an alert to the team and a confirmation to the customer.
 * The first try is right after the enquiry; the scheduler repeats what failed (leads:send-emails).
 */
class LeadMailer
{
    /** Minutes to wait after each failed try. After the last one the lead is marked as failed. */
    private const RETRY_MINUTES = [1, 5, 15, 60, 180, 360, 720];

    /** A confirmation that arrives later than this only confuses the customer. */
    private const REPLY_WITHIN_HOURS = 24;

    /** Leads whose emails should be tried now. @return Builder<Lead> */
    public static function due(): Builder
    {
        return Lead::query()->genuine()
            ->where('mail_retry_at', '<=', now())
            ->where('created_at', '>=', now()->subDays(3));
    }

    public static function deliver(Lead $lead): void
    {
        if (! MailSetup::ready() || ! self::claim($lead)) {
            return;
        }

        $alerted = $lead->team_alerted_at !== null
            || self::attempt($lead, 'team_alerted_at', fn () => Mail::to(MailSetup::teamAddresses())->send(new NewLead($lead)));

        $replied = ! self::replyIsDue($lead)
            || self::attempt($lead, 'customer_replied_at', fn () => Mail::to($lead->email)->send(new EnquiryReceived($lead)));

        if ($alerted && $replied) {
            $lead->forceFill(['mail_retry_at' => null])->saveQuietly();
        }
    }

    /** Only one process gets the lead, and the next try is already planned if this one is cut off. */
    private static function claim(Lead $lead): bool
    {
        $attempt = $lead->mail_attempts;
        $wait = self::RETRY_MINUTES[$attempt] ?? null;

        $claimed = Lead::whereKey($lead->id)
            ->whereNotNull('mail_retry_at')
            ->where('mail_attempts', $attempt)
            ->update(['mail_attempts' => $attempt + 1, 'mail_retry_at' => $wait === null ? null : now()->addMinutes($wait)]);

        if ($claimed) {
            $lead->refresh();
        }

        return $claimed === 1;
    }

    /** One confirmation a day per address, so the form cannot be used to flood somebody's inbox. */
    private static function replyIsDue(Lead $lead): bool
    {
        return $lead->customer_replied_at === null
            && $lead->created_at->isAfter(now()->subHours(self::REPLY_WITHIN_HOURS))
            && ! Lead::whereKeyNot($lead->id)
                ->where('email', $lead->email)
                ->where('customer_replied_at', '>=', now()->subDay())
                ->exists();
    }

    private static function attempt(Lead $lead, string $column, Closure $send): bool
    {
        try {
            $send();
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        $lead->forceFill([$column => now()])->saveQuietly();

        return true;
    }
}
