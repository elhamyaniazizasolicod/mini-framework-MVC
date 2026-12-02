<?php

declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function get(string $uri, array $action): void
    {
        $this->addRoute('GET', $uri, $action);
    }

    public function post(string $uri, array $action): void
    {
        $this->addRoute('POST', $uri, $action);
    }

    public function put(string $uri, array $action): void
    {
        $this->addRoute('PUT', $uri, $action);
    }

    public function delete(string $uri, array $action): void
    {
        $this->addRoute('DELETE', $uri, $action);
    }

    private function normalizeUri(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        return rtrim($path, '/') ?: '/';
    }

    private function addRoute(string $method, string $uri, array $action): void
    {
        $this->routes[$method][$this->normalizeUri($uri)] = $action;
    }

    public function dispatch(string $uri, string $method): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        $method = strtoupper($method);
        $uri = $this->normalizeUri($uri);

        if (!isset($this->routes[$method][$uri])) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Route introuvable',
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        [$controller, $action] = $this->routes[$method][$uri];
        $controllerInstance = new $controller();
        $controllerInstance->$action();
    }
}
