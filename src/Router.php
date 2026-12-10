<?php

declare(strict_types=1);

namespace App;

final class Router
{
    /** @var array<int, array{pattern: string, handler: callable}> */
    private array $routes = [];

    public function get(string $pattern, callable $handler): void
    {
        $this->routes[] = ['pattern' => $pattern, 'handler' => $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        if ($method !== 'GET') {
            header('Allow: GET');
            http_response_code(405);
            echo 'Метод не поддерживается';
            return;
        }

        foreach ($this->routes as $route) {
            if (preg_match($route['pattern'], $path, $matches) === 1) {
                $parameters = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $parameters[] = $value;
                    }
                }

                ($route['handler'])(...$parameters);
                return;
            }
        }

        throw new NotFoundException('Страница не найдена');
    }
}
