<?php

declare(strict_types=1);

return [
    'host' => getenv('DB_HOST') ?: 'db',
    'database' => getenv('DB_NAME') ?: 'blog',
    'user' => getenv('DB_USER') ?: 'blog_user',
    'password' => getenv('DB_PASSWORD') ?: '',
];
