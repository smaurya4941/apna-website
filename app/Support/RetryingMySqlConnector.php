<?php

namespace App\Support;

use Illuminate\Database\Connectors\MySqlConnector;
use Illuminate\Support\Sleep;
use Illuminate\Support\Str;
use PDO;
use PDOException;

/**
 * Shared hosting refuses new MySQL connections for a moment when many are opened at once.
 * Wait and try again, so that a visitor gets a slower page instead of an error.
 */
class RetryingMySqlConnector extends MySqlConnector
{
    private const REFUSED = '[2002] Operation not permitted';

    /** Milliseconds to wait before each new try. */
    private const WAITS = [100, 250, 500, 1000];

    protected function createPdoConnection($dsn, $username, #[\SensitiveParameter] $password, $options)
    {
        foreach (self::WAITS as $wait) {
            try {
                return $this->open($dsn, $username, $password, $options);
            } catch (PDOException $e) {
                if (! Str::contains($e->getMessage(), self::REFUSED)) {
                    throw $e;
                }

                Sleep::for($wait)->milliseconds();
            }
        }

        return $this->open($dsn, $username, $password, $options);
    }

    protected function open(string $dsn, ?string $username, #[\SensitiveParameter] ?string $password, array $options): PDO
    {
        return parent::createPdoConnection($dsn, $username, $password, $options);
    }
}
