<?php

namespace App\Support;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, array $handler): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler,
        ];
    }

    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $this->matchPath($route['path'], $requestPath, $params)) {
                // Execute middleware
                if (isset($route['middleware'])) {
                    foreach ($route['middleware'] as $middleware) {
                        $middlewareInstance = new $middleware['class'](...$middleware['params']);
                        $middlewareInstance->handle();
                    }
                }

                [$controller, $method] = $route['handler'];

                if (class_exists($controller)) {
                    $controllerInstance = new $controller();
                    if (method_exists($controllerInstance, $method)) {
                        call_user_func_array([$controllerInstance, $method], $params);
                        return;
                    }
                }
            }
        }

        // Handle 404 Not Found
        http_response_code(404);
        echo "404 Not Found";
    }

    public function middleware(string $middleware, ...$params): self
    {
        if (!empty($this->routes)) {
            $this->routes[count($this->routes) - 1]['middleware'][] = [
                'class' => $middleware,
                'params' => $params,
            ];
        }
        return $this;
    }

    private function matchPath(string $routePath, string $requestPath, &$params = []): bool
    {
        $routePath = trim($routePath, '/');
        $requestPath = trim($requestPath, '/');

        $routeParts = explode('/', $routePath);
        $requestParts = explode('/', $requestPath);

        if (count($routeParts) !== count($requestParts)) {
            return false;
        }

        $params = [];
        foreach ($routeParts as $key => $part) {
            if (preg_match('/^\{(.+?)\}$/', $part, $matches)) {
                $params[$matches[1]] = $requestParts[$key];
            } elseif ($part !== $requestParts[$key]) {
                return false;
            }
        }

        return true;
    }
}
