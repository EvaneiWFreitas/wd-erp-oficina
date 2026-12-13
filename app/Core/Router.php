<?php
namespace App\Core;

class Router
{
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, $action): void
    {
        $this->routes['GET'][] = [$this->compile($path), $action];
    }

    public function post(string $path, $action): void
    {
        $this->routes['POST'][] = [$this->compile($path), $action];
    }

    private function compile(string $path): string
    {
        $path = '/' . trim($path, '/');
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (!in_array($method, ['GET', 'POST'], true)) $method = 'GET';

        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
        $base = base_url();
        if ($base && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim(rawurldecode($uri), '/');
        if ($uri === '//') $uri = '/';

        foreach ($this->routes[$method] as [$pattern, $action]) {
            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);
                $this->call($action, array_values($params));
                return;
            }
        }
        if ($method === 'GET') {
            http_response_code(404);
            View::render('errors/404', [], null);
            return;
        }
        http_response_code(405);
        echo 'Método não permitido.';
    }

    private function call($action, array $params): void
    {
        if (is_string($action) && str_contains($action, '@')) {
            [$class, $method] = explode('@', $action, 2);
            if (!class_exists($class) && !str_contains($class, '\\')) {
                $class = 'App\\Controllers\\' . $class;
            }
            $controller = new $class();
            $controller->$method(...$params);
            return;
        }
        if (is_callable($action)) {
            $action(...$params);
            return;
        }
        throw new \RuntimeException('Rota inválida.');
    }
}
