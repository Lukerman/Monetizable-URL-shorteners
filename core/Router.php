<?php
namespace Core;

class Router {
    private $routes = [];

    public function add($method, $path, $callback) {
        $path = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $path);
        $this->routes[] = [
            'method' => $method,
            'path' => "#^" . $path . "$#",
            'callback' => $callback
        ];
    }

    public function get($path, $callback) { $this->add('GET', $path, $callback); }
    public function post($path, $callback) { $this->add('POST', $path, $callback); }

    public function dispatch($method, $uri) {
        $uri = parse_url($uri, PHP_URL_PATH);
        // remove trailing slash
        $uri = rtrim($uri, '/');
        if (empty($uri)) $uri = '/';

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['path'], $uri, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = $value;
                    }
                }

                if (is_array($route['callback'])) {
                    $controllerName = $route['callback'][0];
                    $action = $route['callback'][1];
                    $controller = new $controllerName();
                    return call_user_func_array([$controller, $action], $params);
                }
                return call_user_func_array($route['callback'], $params);
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }
}
