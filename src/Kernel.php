<?php
declare(strict_types=1);
namespace App;

use App\Compartilhado\Infraestrutura\ResolveRoute;
use Closure;
use App\Response;

class Kernel
{
    public function __construct(
        private Response $response,
        private Closure $error,
        private string $version
    ) {}

    public function handle(ResolveRoute $route): ?array
    {
        $statusCode = $this->verifyStatusCode($route);
        $body = [
            'status' => $statusCode,
            'data' => ''
        ];

        if ($this->checkAuthorizedStatusCode($statusCode)) {
            [$class, $method] = $route->methods;
            $instance = new $class();
            $match = $route->param;
            $data = $instance->$method(...$match);
            $body['data'] = !empty($data) ? json_encode($data) : '';
            $body['status'] = !empty($data) ? $body['status'] : Response::STATUS_CODE_NOT_FOUND;
        }

        return $body;
    }

    private function verifyStatusCode(ResolveRoute $route): int
    {
        if (empty($route->methods)) {
            return Response::STATUS_CODE_NOT_ALLOWED;
        }

        if (!class_exists($route->methods[0])) {
            return Response::STATUS_CODE_NOT_FOUND;
        }

        $instance = new $route->methods[0]();
        if (!method_exists($instance, $route->methods[1])) {
            return Response::STATUS_CODE_NOT_FOUND;
        }

        return Response::STATUS_CODE_OK;
    }

    private function checkAuthorizedStatusCode(int $status)
    {
        $authorizedStatus = [
            Response::STATUS_CODE_OK,
        ];

        return \in_array($status, $authorizedStatus);
    }
    
    
}
