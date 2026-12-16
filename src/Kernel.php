<?php
declare(strict_types=1);
namespace App;

use App\Compartilhado\Infraestrutura\Container;
use App\Compartilhado\Infraestrutura\ResolveRoute;
use Closure;
use App\Response;

class Kernel
{
    public function __construct(
        private Container $container,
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
            [$instance, $action] = $this->getInstance($route);
            $params = $route->param;
            $data = $instance->$action(...$params);
            $body['data'] = !empty($data) ? json_encode($data) : '';
            $body['status'] = !empty($data) ? $body['status'] : Response::STATUS_CODE_NOT_FOUND;
        }

        return $body;
    }

    private function verifyStatusCode(ResolveRoute $route): int
    {
        if (
            empty($route->actions[0]) ||
            !class_exists($route->actions[0])
        ) {
            return Response::STATUS_CODE_NOT_FOUND;
        }

        if (!\in_array($route->method, $route->allowedMethods)) {
            return Response::STATUS_CODE_NOT_ALLOWED;
        }

        [$instance, $action] = $this->getInstance($route);
            
        if (!method_exists($instance, $action)) {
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

    private function getInstance(ResolveRoute $route): array
    {
        [$class, $action] = $route->actions;
        $instance = $this->container->make($class);

        return [$instance, $action];
    }
    
    
    
}
