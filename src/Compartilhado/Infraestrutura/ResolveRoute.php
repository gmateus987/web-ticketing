<?php
declare(strict_types=1);
namespace App\Compartilhado\Infraestrutura;

final readonly class ResolveRoute
{
    public function __construct(
        public int $stats,
        public ?array $action,
        public array $param,
        public array $methods
    ) {}
}
