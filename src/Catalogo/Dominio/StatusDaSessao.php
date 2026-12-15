<?php
declare(strict_types=1);
namespace App\Catalogo\Dominio;

class StatusDaSessao
{
    private static array $status = [
        [
            'id' => 1,
            'status' => 'Status 1',
        ],
        [
            'id' => 2,
            'status' => 'Status 2',
        ],
        [
            'id' => 3,
            'status' => 'Status 3',
        ],
    ];

    public static function get(): array
    {
        return self::$status;
    }

    public static function getById($id): array
    {
        $status = self::$status;
        $getIndexes = array_flip(array_column($status, 'id'));
        if (!isset($getIndexes[$id])) {
            return [];
        }

        return $status[$getIndexes[$id]];
    }
    
}
