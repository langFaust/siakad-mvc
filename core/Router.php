<?php

declare(strict_types=1);


class Router
{

    private array $routes = [];

    public function get(string $pattern, string $action): void
    {
        $this->add('GET', $pattern, $action);
    }

    public function post(string $pattern, string $action): void
    {
        $this->add('POST', $pattern, $action);
    }

    public function add(string $method, string $pattern, string $action): void
    {
        $this->routes[] = [
            'method'  => strtoupper($method),
            'pattern' => '/' . trim($pattern, '/'),
            'action'  => $action,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $path = is_string($path) ? $path : '/';

        if (BASE_URL !== '' && str_starts_with($path, BASE_URL)) {
            $path = substr($path, strlen(BASE_URL));
        }

        $path = '/' . trim($path, '/');
        $method = strtoupper($method);

        if ($method === 'POST') {
            verify_csrf();
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $route['pattern']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $path, $matches) === 1) {
                array_shift($matches);
                $this->run($route['action'], $matches);

                return;
            }
        }

        $this->abort(404, 'Halaman tidak ditemukan.');
    }

    private function run(string $action, array $params): void
    {
        [$controller, $method] = array_pad(explode('@', $action, 2), 2, 'index');

        $class = $controller;

        if (!class_exists($class) || !method_exists($class, $method)) {
            $this->abort(500, 'Controller atau method tidak ditemukan: ' . $action);
        }

        $instance = new $class();
        $instance->{$method}(...$params);
    }

    private function abort(int $status, string $message): void
    {
        http_response_code($status);

        $title = $status === 404 ? 'Halaman Tidak Ditemukan' : 'Terjadi Kesalahan';
        $detail = $message;

        require ROOT_PATH . '/views/errors/error.php';
        exit;
    }
}
