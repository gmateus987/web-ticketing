<?php
declare(strict_types=1);
namespace App\Catalogo\Dominio;

enum StatusDaSessao: string
{
    case DISPONIVEL = 'DISPONIVEL';
    case ENCERRADA = 'ENCERRADA';
    case ESGOTADA = 'ESGOTADA';
}
