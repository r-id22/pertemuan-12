<?php

declare(strict_types=1);

namespace App\Core;

use Closure;

class Router
{
    /** @var array<string, array<string, Closure|array{0: class-string, 1: string}>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, Closure|array $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, Closure|array $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(string $requestUri, string $requestMethod): void
    {
        $method = strtoupper($requestMethod);
        $path = parse_url($requestUri, PHP_URL_PATH) ?? '/';
        $normalizedPath = $this->normalize($path);

        $handler = $this->routes[$method][$normalizedPath] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo '<h1>404 - Halaman Tidak Ditemukan</h1>';
            echo '<p>Rute <code>' . htmlspecialchars($normalizedPath, ENT_QUOTES, 'UTF-8') . '</code> tidak terdaftar.</p>';
            echo '<p><a href="/">Kembali ke Beranda</a></p>';
            return;
        }

        if (is_array($handler)) {
            [$controllerClass, $methodName] = $handler;
            $controller = new $controllerClass();
            $controller->$methodName();
            return;
        }

        $handler();
    }

    private function normalize(string $path): string
    {
        $trimmed = '/' . trim($path, '/');
        return $trimmed === '//' ? '/' : $trimmed;
    }
}
