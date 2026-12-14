<?php
declare(strict_types=1);

// Router que gestiona les rutes GET i POST (fixes i dinàmiques) i calcula el basePath automàticament
class Router
{
    private array $routes = [];
    private string $basePath;

    // Calcula la carpeta base on està instal·lada l'aplicació a partir de SCRIPT_NAME
    public function __construct()
    {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $this->basePath = ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
    }

    // Registra una ruta GET
    public function get(string $path, array $action): void
    {
        $this->routes['GET'][trim($path, '/')] = $action;
    }

    // Registra una ruta POST
    public function post(string $path, array $action): void
    {
        $this->routes['POST'][trim($path, '/')] = $action;
    }

    // Cerca la ruta que coincideix amb la petició actual i executa el controlador corresponent
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Obtenim la URL neta (des de .htaccess o directament de REQUEST_URI)
        if (isset($_GET['url'])) {
            $url = trim($_GET['url'], '/');
        } else {
            $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
            if ($this->basePath !== '' && strpos($uri, $this->basePath) === 0) {
                $uri = substr($uri, strlen($this->basePath));
            }
            $url = trim($uri, '/');
        }

        $rutesMetode = $this->routes[$method] ?? [];

        // 1. Comprovem primer les rutes fixes (ex: /tasques/create abans de /tasques/{id})
        if (isset($rutesMetode[$url]) && strpos($url, '{') === false) {
            [$controller, $action] = $rutesMetode[$url];
            (new $controller($this->basePath))->$action();
            return;
        }

        // 2. Comprovem les rutes dinàmiques amb paràmetres (ex: /tasques/{id}/edit)
        foreach ($rutesMetode as $route => [$controller, $action]) {
            if (strpos($route, '{') === false) {
                continue;
            }

            $pattern = '#^' . preg_replace('/\{[^}]+\}/', '([^/]+)', $route) . '$#';

            if (preg_match($pattern, $url, $matches)) {
                array_shift($matches);
                (new $controller($this->basePath))->$action(...$matches);
                return;
            }
        }

        // 3. Si no troba cap ruta, mostra la pàgina 404
        $basePath = $this->basePath;
        http_response_code(404);
        require __DIR__ . '/views/home/404.php';
    }
}
