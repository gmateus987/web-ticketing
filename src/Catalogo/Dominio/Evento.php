<?php
declare(strict_types=1);
namespace App\Catalogo\Dominio;

class Evento
{
    private static array $events = [
        [
            'id' => 1,
            'evento' => 'Exemplo 1',
            'date' => '2023-07-01',
            'place' => 'Praça'
        ],
        [
            'id' => 2,
            'evento' => 'Exemplo 2',
            'date' => '2025-10-08',
            'place' => 'Mocinha'
        ],
        [
            'id' => 3,
            'evento' => 'Exemplo 3',
            'date' => '2026-04-01',
            'place' => 'Ipe Web'
        ],
    ];

    public static function get(): array
    {
        return self::$events;
    }

    public static function getById($id): ?array
    {
        $events = self::$events;
        $getIndexes = array_flip(array_column($events, 'id'));
        if (!isset($getIndexes[$id])) {
            return null;
        }

        return $events[$getIndexes[$id]];
    }
    
}
