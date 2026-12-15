<?php
declare(strict_types=1);
namespace App\Catalogo\Dominio;

class Sessao
{
    private static array $sessions = [
        [
            'id' => 1,
            'session' => 'efghijkl',
        ],
        [
            'id' => 2,
            'session' => 'abcdijkl',
        ],
        [
            'id' => 3,
            'session' => 'abcdefgh',
        ],
    ];

    public static function get(): array
    {
        return self::$sessions;
    }

    public static function getById($id): array
    {
        $sessions = self::$sessions;
        $getIndexes = array_flip(array_column($sessions, 'id'));
        if (!isset($getIndexes[$id])) {
            return [];
        }

        return $sessions[$getIndexes[$id]];
    }
    
}
