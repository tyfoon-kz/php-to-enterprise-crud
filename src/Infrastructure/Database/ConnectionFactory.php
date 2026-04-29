<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

use PDO;

final readonly class ConnectionFactory
{
    public function __construct(
        private string $dsn,
        private string $user,
        private string $password,
    ) {
    }

    public static function fromEnvironment(): self
    {
        return new self(
            self::requiredEnv('DB_DSN'),
            self::requiredEnv('DB_USER'),
            self::requiredEnv('DB_PASSWORD'),
        );
    }

    public function connect(): PDO
    {
        return new PDO($this->dsn, $this->user, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    private static function requiredEnv(string $name): string
    {
        $value = getenv($name);
        if ($value === false || $value === '') {
            throw new \RuntimeException(sprintf('Missing environment variable %s.', $name));
        }

        return $value;
    }
}
