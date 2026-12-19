<?php
namespace App\Core;

class Router
{
    private array $routes = [
        'GET'  => [],
        'POST' => [],
    ];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Retirer le chemin de base (/euroshop) si présent
        $basePath = parse_url(BASE_URL, PHP_URL_PATH);
        if ($basePath && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        $uri = $this->normalize($uri ?: '/');

        // 1. Match exact
        if (isset($this->routes[$method][$uri])) {
            $this->call($this->routes[$method][$uri]);
            return;
        }

        // 2. Match avec paramètres {id}
        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            if (strpos($route, '{') === false) continue;
            $pattern = '#^' . preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $route) . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $this->call($handler, $matches);
                return;
            }
        }

        // 3. 404
        http_response_code(404);
        require BASE_PATH . '/views/errors/404.php';
    }

    private function call(array $handler, array $params = []): void
    {
        [$class, $method] = $handler;
        $fqcn = strpos($class, 'App\\') === 0 ? $class : 'App\\Controllers\\' . $class;
        if (!class_exists($fqcn)) {
            die("Contrôleur introuvable : {$fqcn}");
        }
        $controller = new $fqcn();
        call_user_func_array([$controller, $method], $params);
    }
}
