<?php

declare(strict_types=1);

namespace App\Http;

final class Router
{
    /** @var array<string, callable(Request): Response> */
    private array $routes = [];

    /** @param callable(Request): Response $handler */
    public function add(string $method, string $path, callable $handler): self
    {
        $this->routes[strtoupper($method) . ' ' . $path] = $handler;

        return $this;
    }

    public function dispatch(Request $request): Response
    {
        $handler = $this->routes[$request->method . ' ' . $request->path] ?? null;

        return $handler ? $handler($request) : Response::text(404, 'Not Found');
    }
}
