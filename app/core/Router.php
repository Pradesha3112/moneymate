<?php
declare(strict_types=1);

/**
 * Tiny router — supports GET/POST + exact + simple param patterns.
 * Example: $router->get('/post/{id}', [PostController::class,'show']);
 */
final class Router
{
    private array $routes = [];
    private $fallback = null;

    public function get(string $path, callable|array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, callable|array $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'path'   => rtrim($path, '/') === '' ? '/' : rtrim($path, '/'),
            'handler'=> $handler,
            'regex'  => $this->pathToRegex($path),
        ];
    }

    private function pathToRegex(string $path): string
    {
        $path = rtrim($path, '/') === '' ? '/' : rtrim($path, '/');
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    public function fallback(callable $handler): void
    {
        $this->fallback = $handler;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        // Strip base path (/moneymate) from URI
        $base = rtrim(parse_url(APP_URL, PHP_URL_PATH) ?: '', '/');
        if ($base && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim($uri, '/');

        foreach ($this->routes as $r) {
            if ($r['method'] !== $method) continue;
            if (preg_match($r['regex'], $uri, $m)) {
                $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->call($r['handler'], $params);
                return;
            }
        }

        if ($this->fallback) {
            ($this->fallback)();
            return;
        }

        http_response_code(404);
        echo '404 Not Found';
    }

    private function call(callable|array $handler, array $params): void
    {
        if (is_array($handler)) {
            [$class, $method] = $handler;
            $controller = new $class();
            $controller->$method(...array_values($params));
            return;
        }
        $handler(...array_values($params));
    }
}