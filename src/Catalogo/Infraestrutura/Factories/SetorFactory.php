<?php
declare(strict_types=1);
namespace App\Catalogo\Infraestrutura\Factories;

use App\Catalogo\Dominio\Setor;


class SetorFactory implements Factory
{
    private static array $names = [
        "Área VIP",
        "Lounge",
        "Pista",
        "Camarote",
        "Backstage"
    ];

    public static function make(): Setor
    {
        $data = self::getRandomData();
        return new Setor($data['name'], $data['price']);
    }

    public static function getRandomData(): array
    {
        $names = self::$names;
        $randNum = rand(1, \count($names));
        $randPrice = rand(8000, 100000);
        return ['name' => $names[$randNum -1], 'price' => $randPrice];
    }
  
}
