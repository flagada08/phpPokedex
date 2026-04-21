<?php

namespace Pokedex\Core;

class Router {

    private array $routes = [];
    private array $namedRoutes = [];

    public function get(string $path, array $action, ?string $name = null) {
        $this->routes['GET'][$path] = $action;

        if ($name) {
            $this->namedRoutes[$name] = $path;
        }
    }

    public function url(string $name, array $params = []) {
        if (!isset($this->namedRoutes[$name])) {
            throw new \Exception("Route '$name' non définie");
        }

        $path = $this->namedRoutes[$name];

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

                [$controller, $method] = $action;

                $controller = new $controller();

                return call_user_func_array([$controller, $method], $matches);
            }
        }

        http_response_code(404);
        echo "404 NOT FOUND";
    }
}