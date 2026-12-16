<?php
declare(strict_types=1);
namespace App\Compartilhado\Infraestrutura;

use App\Request;
use App\Response;

class Router
{
    private static array $routes = [];

    public function dispatch(string $url, string $method)
    {
        $urlParams = explode('?', $url, 2);
        $path = $urlParams[0];
        $query = $urlParams[1] ?? '';
        parse_str($query, $params);

        return $this->checkRoute(
            self::standardizeRoute($path),
            $method,
            $params
        );
    }

    public static function standardizeRoute(string $path): string
    {
        if ($path !== '/') {
            return rtrim($path, '/');
        }

        return $path;
    }

    private function checkRoute(string $url, string $method, array $params)
    {
        $allowedMethods = [];

        foreach (self::$routes as $route) {
            preg_match_all('/\{(\w+)\}/', $route[0], $names);
            $pattern = preg_replace('/\{\w+\}/', '([0-9]+)', $route[0]);

            if (!preg_match('@^' . $pattern . '$@', $url, $matches)) {
                continue;
            }

            if ($route[1] !== $method) {
                continue;
            }
            $allowedMethods[] = $route[1];
            $actions = explode('@', $route[2]);

            array_shift($matches);

            $params = array_map(
                    fn($param) => is_numeric($param) ? (int) $param : $param,
                    array_combine($names[1], $matches)
                );


            return new ResolveRoute(
                $method,
                $params,
                $actions,
                $allowedMethods
            );
        }

        return new ResolveRoute(
            null,
            [],
            [],
            $allowedMethods
        );
    }

    private static function create(string $path, string $action, string $method): void
    {
        self::$routes[] = [
            $path,
            $action,
            $method
        ];
    }

    public static function get(string $path, string $action): void
    {
        self::create($path, Request::METHOD_GET, $action);
    }

    public static function post(string $path, string $action): void
    {
        self::create($path, Request::METHOD_POST, $action);
    }

    public static function put(string $path, string $action): void
    {
        self::create($path, Request::METHOD_PUT, $action);
    }

    public static function delete(string $path, string $action): void
    {
        self::create($path, Request::METHOD_DELETE, $action);
    }
    
}
