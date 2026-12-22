<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function addRoute(string $method, string $path, string $controller, string $action, array $middlewares = []): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'controller' => $controller,
            'action' => $action,
            'middlewares' => $middlewares
        ];
    }

    private function matchpath(string $routepath, string $uri): ?array
    {
        $pattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([^/]+)', $routepath);
        $pattern = '#^' . $pattern . '$#';
        if (preg_match($pattern, $uri, $matches)) {
            array_shift($matches);
            return $matches;
        }
        return null;
    }

    public function dispatch(string $uri, string $method): void
    {
        $cleaned = parse_url($uri, PHP_URL_PATH) ?: '/';
        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }
            $params = $this->matchpath($route['path'], $cleaned);
            if ($params !== null) {
                foreach ($route['middlewares'] as $middlewaresClass) {
                    $middlewares = new $middlewaresClass();
                    $middlewares->handle();
                }
                $controller = new $route['controller']();
                $controller->{$route['action']}(...$params);
                return;
            }
        }
        http_response_code(404);
        require_once __DIR__ . '/../Views/errors/404.php';
    }
}
