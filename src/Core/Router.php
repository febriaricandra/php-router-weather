<?php

namespace App\Core;

class Router {
    private $routes = [];
    private $notFoundHandler;

    public function get($path, $handler) {
        $this->addRoute('GET', $path, $handler);    
    }

    public function post($path, $handler) {
        $this->addRoute('POST', $path, $handler);
    }

    public function put($path, $handler) {
        $this->addRoute('PUT', $path, $handler);
    }

    public function delete($path, $handler) {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute($method, $path, $handler) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }

    public function notFound($handler) {
        $this->notFoundHandler = $handler;
    }

    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path if running in subdirectory
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        if ($scriptName !== '/') {
            $requestUri = substr($requestUri, strlen($scriptName));
        }
        
        $requestUri = $requestUri ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod) {
                $pattern = $this->convertPathToRegex($route['path']);
                if (preg_match($pattern, $requestUri, $matches)) {
                    array_shift($matches);
                    return $this->callHandler($route['handler'], $matches);
                }
            }
        }

        // 404 Not Found
        if ($this->notFoundHandler) {
            return $this->callHandler($this->notFoundHandler, []);
        }
        
        http_response_code(404);
        echo "404 Not Found";
    }

    private function convertPathToRegex($path) {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function callHandler($handler, $params) {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }

        if (is_string($handler)) {
            list($controller, $method) = explode('@', $handler);
            $controllerClass = "App\\Controllers\\$controller";
            
            if (class_exists($controllerClass)) {
                $controllerInstance = new $controllerClass();
                if (method_exists($controllerInstance, $method)) {
                    return call_user_func_array([$controllerInstance, $method], $params);
                }
            }
        }

        throw new \Exception("Handler not found");
    }

    public static function redirect($path, $statusCode = 302) {
        header("Location: $path", true, $statusCode);
        exit;
    }
}
