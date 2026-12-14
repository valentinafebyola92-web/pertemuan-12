<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<string, array<string, callable>> */
    private array $routes = [
        'GET'  => [],
        'POST' => [],
    ];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, callable $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $httpMethod = strtoupper($method);
        $parsedPath = parse_url($uri, PHP_URL_PATH);
        $path = $this->normalize(is_string($parsedPath) ? $parsedPath : '/');

        $handler = $this->routes[$httpMethod][$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo '<h1>404 - Halaman Tidak Ditemukan</h1>';
            echo '<p><a href="index.php?route=/">Kembali ke Daftar Alat Tulis</a></p>';
            return;
        }

        $handler();
    }

    private function normalize(string $path): string
    {
        $clean = trim($path);
        if ($clean === '' || $clean === '/') {
            return '/';
        }

        return '/' . trim($clean, '/');
    }
}
