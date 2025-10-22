<?php

namespace App\Core;


class Router
{
    protected $routes = [];


    public function add(string $method, string $path, $handler)
    {
        $this->routes[] = compact('method', 'path', 'handler');
    }


    public function get(string $path, $handler)
    {
        $this->add('GET', $path, $handler);
    }


    public function post(string $path, $handler)
    {
        $this->add('POST', $path, $handler);
    }


    protected function match(string $uri, string $method)
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            if ($route['path'] === $uri) return $route['handler'];
        }
        return null;
    }


    public function dispatch(string $uri, string $method)
    {
        $handler = $this->match($uri, $method);
        if (!$handler) {
            json_response(['error' => 'Not Found'], 404);
        }


        if (is_array($handler)) {
            [$class, $method] = $handler;
            $controller = new $class();
            return call_user_func([$controller, $method]);
        }


        if (is_callable($handler)) {
            return call_user_func($handler);
        }

        json_response(['error' => 'Invalid route handler'], 500);
    }
}
