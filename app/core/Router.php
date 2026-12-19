
<?php

class Router
{
    private array $routes = [];

    /**
     * Register GET route
     */
    public function get(string $uri, array $action): void
    {
        $this->register('GET', $uri, $action);
    }

    /**
     * Register POST route
     */
    public function post(string $uri, array $action): void
    {
        $this->register('POST', $uri, $action);
    }

    /**
     * Register route
     */
    private function register(
        string $method,
        string $uri,
        array $action
    ): void {
        $uri = '/' . trim($uri, '/');

        if ($uri === '//') {
            $uri = '/';
        }

        $this->routes[$method][$uri] = $action;
    }

    /**
     * Dispatch request
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        $uri = parse_url(
            $_SERVER['REQUEST_URI'],
            PHP_URL_PATH
        );

        $uri = '/' . trim($uri, '/');

        if ($uri === '//') {
            $uri = '/';
        }

        $action = $this->routes[$method][$uri] ?? null;

        if ($action === null) {
            http_response_code(404);
            echo '404 - Page Not Found';
            return;
        }

        [$controllerName, $controllerMethod] = $action;

        $controller = new $controllerName();

        $controller->$controllerMethod();
    }
}
