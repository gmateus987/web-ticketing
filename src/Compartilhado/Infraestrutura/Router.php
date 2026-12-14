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
        return rtrim($path, '/');
    }

    private function checkRoute(string $url, string $method, array $params)
    {
        $allowedMethods = [];

        foreach (self::$routes as $route) {
            preg_match_all('/\{(\w+)\}/', $route[1], $names);
            $pattern = preg_replace('/\{\w+\}/', '([0-9]+)', $route[1]);

            if (!preg_match('@^' . $pattern . '$@', $url, $matches)) {
                continue;
            }

            $allowedMethods[] = $route[2];

            if ($route[2] !== $method) {
                continue;
            }

            array_shift($matches);

            return new ResolveRoute(
                Response::STATUS_CODE_OK,
                $route[1],
                array_combine($names[1], $matches) ?? [],
                []
            );
        }

        return new ResolveRoute(
            empty($allowedMethods) ? Response::STATUS_CODE_NOT_ALLOWED : Response::STATUS_CODE_NOT_FOUND,
            null,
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
