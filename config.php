<?php

declare(strict_types=1);

$config = [];

foreach (['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'] as $name) {
    $value = getenv($name);
    if ($value === false || $value === '') {
        throw new RuntimeException('A required database environment variable is missing.');
    }

    $config[$name] = $value;
}

return $config;
