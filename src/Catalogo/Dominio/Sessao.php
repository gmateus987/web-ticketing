<?php
declare(strict_types=1);
namespace App\Catalogo\Dominio;

use DateTimeImmutable;

class Sessao
{
    public function __construct
    (
        public int $id,
        public DateTimeImmutable $date,
        public StatusDaSessao $status,
        public array $setores
    )
    {}   
}
