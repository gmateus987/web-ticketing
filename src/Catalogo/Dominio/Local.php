<?php
declare(strict_types=1);
namespace App\Catalogo\Dominio;

class Local
{
    private static array $locations = [
        [
            'id' => 1,
            'location' => 'Ipe Web',
        ],
        [
            'id' => 2,
            'location' => 'Mocinha',
        ],
        [
            'id' => 3,
            'location' => 'Praça',
        ],
    ];

    public static function get(): array
    {
        return self::$locations;
    }

    public static function getById($id): array
    {
        $locations = self::$locations;
        $getIndexes = array_flip(array_column($locations, 'id'));
        if (!isset($getIndexes[$id])) {
            return [];
        }

        return $locations[$getIndexes[$id]];
    }
    
}
