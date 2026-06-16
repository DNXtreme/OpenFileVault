<?php

declare(strict_types=1);

namespace App\Helpers;

class Router
{
    private array $routes = [];
    private string $groupPrefix = '';

    public function get(string $path, array $controller): self
    {
        $this->routes['GET'][$this->groupPrefix . $path] = $controller;
        return $this;
    }

    public function post(string $path, array $controller): self
    {
        $this->routes['POST'][$this->groupPrefix . $path] = $controller;
        return $this;
    }

    public function group(string $prefix, callable $callback): void
    {
        $prevPrefix = $this->groupPrefix;
        $this->groupPrefix = $prevPrefix . $prefix;
        $callback($this);
        $this->groupPrefix = $prevPrefix;
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        if (isset($this->routes[$method][$uri])) {
            $this->call($this->routes[$method][$uri]);
            return;
        }

        foreach ($this->routes[$method] ?? [] as $pattern => $controller) {
            $regex = preg_replace_callback(
                '/\\\{(\w+)\\\}/',
                function ($m) {
                    return '(?P<' . $m[1] . '>[^/]+)';
                },
                preg_quote($pattern, '#')
            );
            $regex = '#^' . $regex . '$#';

            if (preg_match($regex, $uri, $matches)) {
                $params = array_values(array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
                $this->call($controller, $params);
                return;
            }
        }

        http_response_code(404);
        require TEMPLATE_PATH . '/errors/404.php';
    }

    private function call(array $controllerInfo, array $params = []): void
    {
        [$controllerClass, $action] = $controllerInfo;

        if (!class_exists($controllerClass)) {
            http_response_code(500);
            echo 'Controller class not found: ' . Security::sanitize($controllerClass);
            return;
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            http_response_code(500);
            echo 'Action not found: ' . Security::sanitize($action);
            return;
        }

        call_user_func_array([$controller, $action], $params);
    }
}
