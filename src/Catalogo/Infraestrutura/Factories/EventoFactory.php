<?php
declare(strict_types=1);
namespace App\Catalogo\Infraestrutura\Factories;

use App\Catalogo\Dominio\Evento;

class EventoFactory implements Factory
{
    private static array $names = [
        "Tech Summit Brasil",
        "Noite de Gala Beneficente",
        "Festival Gastronômico Sabores do Mundo",
        "Maratona da Cidade",
        "Congresso Nacional de Inovação"
    ];

    public static function make(): Evento
    {
        $data = self::getRandomData();
        return new Evento(
            $data['id'],
            $data['name'],
            LocalFactory::make(),
            [
                SessaoFactory::make(),
                SessaoFactory::make(),
            ]
        );
    }

    public static function getRandomData(): array
    {
        $names = self::$names;
        $randNum = rand(1, \count($names));
        $randId = rand(1, 100);
        return ['id' => $randId, 'name' => $names[$randNum -1]];
    }
    
        
}
