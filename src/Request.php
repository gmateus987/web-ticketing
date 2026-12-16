<?php
declare(strict_types=1);
namespace App;

class Request
{
    public const string METHOD_GET = 'GET';
    public const string METHOD_DELETE = 'DELETE';
    public const string METHOD_PUT = 'PUT';
    public const string METHOD_POST = 'POST';

    public function __construct(
        private string $path,
        private array $queryParams,
        private string $method
    ) {}

    public function getPath(): string {
        return $this->path;
    }

    public function getParams(): array
    {
        return $this->queryParams;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public static function watch(array $server): self {
        $uri = $server['REQUEST_URI'] ?? '/';
        $query = $server['QUERY_STRING'] ?? '';
        $method = $server['REQUEST_METHOD'] ?? 'GET';

        $path = explode('?', $uri, 2);
        parse_str($query, $params);

        return new self($path[0], $params, $method);
    }
    
    
}
