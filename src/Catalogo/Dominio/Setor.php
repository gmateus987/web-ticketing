<?php
declare(strict_types=1);
namespace App\Catalogo\Dominio;

class Setor
{
    private static array $sectors = [
        [
            'id' => 1,
            'sector' => 'Setor 1',
        ],
        [
            'id' => 2,
            'sector' => 'Setor 2',
        ],
        [
            'id' => 3,
            'sector' => 'Setor 3',
        ],
    ];

    public static function get(): array
    {
        return self::$sectors;
    }

    public static function getById($id): array
    {
        $sectors = self::$sectors;
        $getIndexes = array_flip(array_column($sectors, 'id'));
        if (!isset($getIndexes[$id])) {
            return [];
        }

        return $sectors[$getIndexes[$id]];
    }
    
}
