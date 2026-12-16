<?php
declare(strict_types=1);
namespace App\Catalogo\Infraestrutura\Factories;

use App\Catalogo\Dominio\Local;

class LocalFactory implements Factory
{
    private static array $names = [
        "Torre Eiffel",
        "Coliseu",
        "Estátua da Liberdade",
        "Cristo Redentor",
        "Big Ben"
    ];

    private static array $cities = [
        'Paris',
        'Roma',
        'Nova York',
        'Rio de Janeiro',
        'Londres'
    ];

    public static function make(): Local
    {
        $data = self::getRandomData();
        return new Local($data['name'], $data['city']);
    }

    public static function getRandomData(): array
    {
        $names = self::$names;
        $cities = self::$cities;
        $randNum = rand(1, \count($names));
        $index = $randNum - 1;
    
        return ['name' => $names[$index], 'city' => $cities[$index]];
    }
    
        
}
