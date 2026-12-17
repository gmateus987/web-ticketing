<?php
declare(strict_types=1);
namespace App\Catalogo\Infraestrutura\Factories;

use App\Catalogo\Dominio\Sessao;
use App\Catalogo\Dominio\StatusDaSessao;
use App\Catalogo\Infraestrutura\Factories\SetorFactory;
use DateTimeImmutable;

class SessaoFactory implements Factory
{
    private static array $dateTimes = [
        "1972-08-10",
        "1996-05-31",
        "2004-12-07",
        "2026-12-25",
        "2026-12-31"
    ];

    public static function make(): Sessao
    {
        $data = self::getRandomData();
        return new Sessao(
            $data['id'],
            $data['date'],
            $data['status'],
            [
                SetorFactory::make(),
                SetorFactory::make()
            ]
        );
    }

    public static function getRandomData(): array
    {
        $dates = self::$dateTimes;
        $randNum = rand(1, \count($dates));
        $randId = rand(1, 2);
        return ['id' => $randId, 'date' => new DateTimeImmutable($dates[$randNum -1]), 'status' => self::getRandomStatus()];
    }

    public static function getRandomStatus(): StatusDaSessao
    {
        $status = [
            StatusDaSessao::DISPONIVEL,
            StatusDaSessao::ENCERRADA,
            StatusDaSessao::ESGOTADA
        ];

        return $status[array_rand($status, 1)];
    }
    
    
        
}
