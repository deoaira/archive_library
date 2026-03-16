<?php

namespace Core;

class Router
{
    protected array $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'PATCH' => [],
        'DELETE' => [],
    ];

    public function get(string $uri, string $action): void
    {
        $this->routes['GET'][$this->normalize($uri)] = $action;
    }

    public function post(string $uri, string $action): void
    {
        $this->routes['POST'][$this->normalize($uri)] = $action;
    }

    public function put(string $uri, string $action): void
    {
        $this->routes['PUT'][$this->normalize($uri)] = $action;
    }

    public function patch(string $uri, string $action): void
    {
        $this->routes['PATCH'][$this->normalize($uri)] = $action;
    }

    public function delete(string $uri, string $action): void
    {
        $this->routes['DELETE'][$this->normalize($uri)] = $action;
    }

    public function dispatch(string $uri): void
    {
        $method = $this->detectHttpMethod();
        $uri = $this->normalize($uri);

        $methodRoutes = $this->routes[$method] ?? [];

        if (isset($methodRoutes[$uri])) {
            $this->invokeAction($methodRoutes[$uri]);
            return;
        }

        foreach ($methodRoutes as $route => $action) {
            $pattern = '#^' . preg_replace('/\{[^\/]+\}/', '([^/]+)', str_replace('/', '\/', $route)) . '$#';

            if (!preg_match($pattern, $uri, $matches)) {
                continue;
            }

            array_shift($matches);
            $params = array_map('rawurldecode', $matches);
            $this->invokeAction($action, $params);
            return;
        }

        http_response_code(404);
        echo '404 Not Found';
    }

    protected function detectHttpMethod(): string
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        // HTML forms only support GET/POST, so allow method spoofing via hidden input.
        if ($method === 'POST') {
            $override = $_POST['_method'] ?? null;

            if (is_string($override) && $override !== '') {
                $override = strtoupper(trim($override));

                if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
                    $method = $override;
                }
            }
        }

        // Optional support for clients that send an override header.
        $headerOverride = $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? null;
        if (is_string($headerOverride) && $headerOverride !== '') {
            $headerOverride = strtoupper(trim($headerOverride));
            if (in_array($headerOverride, ['PUT', 'PATCH', 'DELETE'], true)) {
                $method = $headerOverride;
            }
        }

        return $method;
    }

    protected function normalize(string $uri): string
    {
        $uri = '/' . trim($uri, '/');
        return $uri === '/' ? '/' : rtrim($uri, '/');
    }

    protected function invokeAction(string $action, array $params = []): void
    {
        [$controller, $methodName] = explode('@', $action);

        $controllerClass = 'Controllers\\' . $controller;
        $controllerInstance = new $controllerClass();

        call_user_func_array([$controllerInstance, $methodName], $params);
    }
}
