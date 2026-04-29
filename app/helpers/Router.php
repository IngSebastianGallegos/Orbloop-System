<?php
namespace App\Helpers;

class Router {
    private static $routes = [];

    public static function get($uri, $callback) {
        self::addRoute('GET', $uri, $callback);
    }

    public static function post($uri, $callback) {
        self::addRoute('POST', $uri, $callback);
    }

    private static function addRoute($method, $uri, $callback) {
        // Simple URI matching, supporting basic parameters later if needed
        self::$routes[] = [
            'method' => $method,
            'uri' => $uri,
            'callback' => $callback
        ];
    }

    public static function dispatch($requestUri, $requestMethod) {
        // Remove query string
        $uri = parse_url($requestUri, PHP_URL_PATH);
        // Clean base path if running in a subdirectory
        $basePath = static::getBasePath();
        if ($basePath !== '' && stripos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        if ($uri === '' || $uri === '/') {
            $uri = '/';
        }

        // Remove .php extension for backward compatibility
        if (str_ends_with($uri, '.php')) {
            $uri = substr($uri, 0, -4);
        }

        foreach (self::$routes as $route) {
            // Very simple match initially. Can improve for regex later.
            // Map legacy routes like /login_cliente.php to /login_cliente.php or similar
            if ($route['method'] === $requestMethod) {
                // If the route has a wildcard or exact match
                if ($route['uri'] === $uri) {
                    self::callRoute($route['callback']);
                    return;
                }
            }
        }

        // If no route found, show custom 404
        $errorController = new \App\Controllers\ErrorController();
        $errorController->show(404);
    }

    private static function callRoute($callback) {
        if (is_callable($callback)) {
            call_user_func($callback);
        } else if (is_array($callback) && count($callback) == 2) {
            $controller = new $callback[0]();
            $method = $callback[1];
            $controller->$method();
        } else {
            echo "Invalid route callback.";
        }
    }

    private static function getBasePath() {
        // e.g. /Proyectos/TDP/PYTS/Orbloop/public/index.php -> /Proyectos/TDP/PYTS/Orbloop
        $scriptName = $_SERVER['SCRIPT_NAME'];
        // Remove /public/index.php
        return str_replace('/public/index.php', '', $scriptName);
    }
}
