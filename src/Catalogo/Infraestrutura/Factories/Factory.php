<?php
declare(strict_types=1);
namespace App\Catalogo\Infraestrutura\Factories;

interface Factory
{
    public static function make(): object;
    public static function getRandomData(): array;
    
}