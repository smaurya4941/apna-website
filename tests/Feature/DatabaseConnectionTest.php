<?php

namespace Tests\Feature;

use App\Support\RetryingMySqlConnector;
use Illuminate\Support\Sleep;
use PDO;
use PDOException;
use Tests\TestCase;

class DatabaseConnectionTest extends TestCase
{
    private const REFUSED = 'SQLSTATE[HY000] [2002] Operation not permitted';

    protected function setUp(): void
    {
        parent::setUp();

        Sleep::fake();
    }

    public function test_mysql_uses_the_retrying_connector(): void
    {
        $this->assertInstanceOf(RetryingMySqlConnector::class, $this->app->make('db.connector.mysql'));
    }

    public function test_a_refused_connection_is_tried_again(): void
    {
        $connector = $this->connectorThatFails(2, self::REFUSED);

        $this->assertInstanceOf(PDO::class, $connector->createConnection('mysql:', [], []));
        $this->assertSame(3, $connector->tries);
        Sleep::assertSleptTimes(2);
    }

    public function test_it_gives_up_when_the_server_keeps_refusing(): void
    {
        $connector = $this->connectorThatFails(99, self::REFUSED);

        try {
            $connector->createConnection('mysql:', [], []);
            $this->fail('The error was hidden.');
        } catch (PDOException $e) {
            $this->assertSame(self::REFUSED, $e->getMessage());
        }

        $this->assertSame(5, $connector->tries);
    }

    public function test_other_errors_are_not_tried_again(): void
    {
        $connector = $this->connectorThatFails(99, 'SQLSTATE[HY000] [1045] Access denied');

        try {
            $connector->createConnection('mysql:', [], []);
            $this->fail('The error was hidden.');
        } catch (PDOException) {
            $this->assertSame(1, $connector->tries);
        }

        Sleep::assertNeverSlept();
    }

    private function connectorThatFails(int $times, string $message): RetryingMySqlConnector
    {
        return new class($times, $message) extends RetryingMySqlConnector
        {
            public int $tries = 0;

            public function __construct(private int $times, private string $message) {}

            protected function open(string $dsn, ?string $username, #[\SensitiveParameter] ?string $password, array $options): PDO
            {
                if (++$this->tries <= $this->times) {
                    throw new PDOException($this->message);
                }

                return new PDO('sqlite::memory:');
            }
        };
    }
}
