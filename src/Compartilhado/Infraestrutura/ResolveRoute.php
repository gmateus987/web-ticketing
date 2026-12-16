<?php
declare(strict_types=1);
namespace App\Compartilhado\Infraestrutura;

final readonly class ResolveRoute
{
    public function __construct(
        public ?string $method,
        public array $param,
        public array $actions,
        public ?array $allowedMethods
    ) {}
}
