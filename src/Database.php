<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    /**
     * @param array{
     *     DB_HOST: string,
     *     DB_PORT: string,
     *     DB_NAME: string,
     *     DB_USER: string,
     *     DB_PASSWORD: string
     * } $config
     */
    public function __construct(private readonly array $config)
    {
    }

    public function connect(): PDO
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $this->config['DB_HOST'],
            $this->config['DB_PORT'],
            $this->config['DB_NAME'],
        );

        try {
            return new PDO($dsn, $this->config['DB_USER'], $this->config['DB_PASSWORD'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            throw new RuntimeException('Database connection failed.', 0, $exception);
        }
    }
}
