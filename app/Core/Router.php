<?php

namespace Pokedex\Core;

class Router {

    private array $routes = [];

    public function get(string $path, array $action) {
        $this->routes['GET'][$path] = $action;
    }

    public function url(string $path, array $params = [])
    {
        foreach ($params as $key => $value) {
            $path = str_replace('{' . $key . '}', $value, $path);
        }

        return $path;
    }

    public function run() {

        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes[$method] ?? [] as $route => $action) {

            $pattern = preg_replace('#\{[a-zA-Z]+\}#', '([0-9]+)', $route);

            if (preg_match("#^$pattern$#", $uri, $matches)) {

                array_shift($matches);

                [$controller, $actionMethod] = $action;

                $controller = new $controller($this);

                return call_user_func_array([$controller, $actionMethod], $matches);
            }
        }

        http_response_code(404);
        echo "404 NOT FOUND";
    }
}