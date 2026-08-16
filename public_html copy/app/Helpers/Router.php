<?php
namespace App\Helpers;

class Router
{
    private static $routes = [];
    private static $currentRoute = null;

    public static function add($method, $path, $handler)
    {
        self::$routes[] = [
            'method' => strtoupper($method),
            'path'   => trim($path, '/'),
            'handler' => $handler,
        ];
    }

    public static function dispatch($method, $uri)
    {
        $method = strtoupper($method);
        $uri = trim($uri, '/');

        // Если uri пустой, считаем главной
        if ($uri === '') {
            $uri = 'index';
        }

        // Ищем маршрут
        foreach (self::$routes as $route) {
            if ($route['method'] !== $method) continue;

            // Преобразуем шаблон пути с параметрами {id}
            $pattern = preg_replace('/\{[a-z]+\}/', '([^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // убираем полное совпадение
                // Вызываем обработчик
                $handler = $route['handler'];
                if (is_callable($handler)) {
                    return call_user_func_array($handler, $matches);
                }
                // Если строка "Controller@method"
                if (is_string($handler) && strpos($handler, '@') !== false) {
                    list($controller, $method) = explode('@', $handler);
                    $controllerClass = 'App\\Controllers\\' . $controller;
                    if (class_exists($controllerClass)) {
                        $obj = new $controllerClass();
                        if (method_exists($obj, $method)) {
                            return call_user_func_array([$obj, $method], $matches);
                        }
                    }
                }
                throw new \Exception('Handler not found');
            }
        }

        // 404
        http_response_code(404);
        echo "404 Not Found";
        exit;
    }
}