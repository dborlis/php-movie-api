<?php

class Router
{
    private array $routes = [];

    public function get(string $path, callable $callback): void
    {
        $this->routes['GET'][$path] = $callback;
    }

    public function dispatch(Request $request): Response
    {
        $method = $request->getMethod();

        if (!isset($this->routes[$method])) {
            return Response::fromArray(['error' => 'Method not allowed'], 405);
        }

        $path = $request->getPath();
        if (!isset($this->routes[$method][$path])) {
            // Проверяем: может путь есть, но с другим методом?
            foreach ($this->routes as $routes) {
                if (isset($routes[$path])) {
                    return Response::fromArray(['error' => 'Method not allowed'], 405);
                }
            }
            return Response::fromArray(array('error' => 'Not found'), 404);
        }

        $handler = $this->routes[$method][$path];

        // Actually here it was:
        // return call_user_func($handler, $request);
        // But later I found that it's possible for callable arrays to still call them $likeThat()
        return $handler($request);
    }
}
