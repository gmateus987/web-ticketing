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

    public function handle(ResolveRoute $route): string {
        [$class, $method] = $route->action;
        $instance = new $class();
        $match = $route->param;
        $action = $instance->$method(...$match);

        return json_encode($action());
    }
    
}
