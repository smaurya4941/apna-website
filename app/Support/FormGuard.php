<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/** Hidden fields that tell people and spam programs apart. See the x-form.guard component. */
class FormGuard
{
    /** Hidden from people. Programs that fill in every field give themselves away. */
    public const TRAP = 'confirm_details';

    /** When the form was opened, encrypted so that it cannot be made up. */
    public const TOKEN = 'form_token';

    /** Nobody can read and fill in a form faster than this. */
    private const MIN_SECONDS = 3;

    private const MAX_LINKS = 5;

    /** After a failed check the first token is kept, so a quick correction does not look like spam. */
    public static function token(mixed $old = null): string
    {
        return self::openedAt($old) ? $old : Crypt::encryptString('form:'.now()->timestamp);
    }

    /** Why a submission looks like spam, or null when it looks fine. */
    public static function spamReason(mixed $trap, mixed $token, string $message): ?string
    {
        $openedAt = self::openedAt($token);

        return match (true) {
            filled($trap) => 'A field that people cannot see was filled in',
            $openedAt === null => 'Not sent from the form on the website',
            now()->timestamp - $openedAt < self::MIN_SECONDS => 'Sent faster than a person can type',
            preg_match('/\[url[=\]]|<a\s[^>]*href/i', $message) === 1 => 'Contains link code',
            preg_match_all('#https?://#i', $message) > self::MAX_LINKS => 'Contains many links',
            default => null,
        };
    }

    private static function openedAt(mixed $token): ?int
    {
        try {
            $value = is_string($token) ? Crypt::decryptString($token) : '';
        } catch (DecryptException) {
            return null;
        }

        return preg_match('/^form:(\d+)$/', $value, $match) ? (int) $match[1] : null;
    }
}
