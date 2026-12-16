<?php
declare(strict_types=1);
namespace App\Catalogo\Dominio;

class Local
{
    public function __construct(
        public string $name,
        public string $city
    ) {}
}
