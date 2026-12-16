<?php
declare(strict_types=1);
namespace App\Catalogo\Dominio;

class Setor
{
    public function __construct(
        public string $name,
        public int $priceInCents
    ) {}
}
