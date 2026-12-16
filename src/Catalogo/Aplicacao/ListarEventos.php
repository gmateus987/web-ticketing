<?php
declare(strict_types=1);
namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Evento;
use App\Catalogo\Dominio\Eventos;

class ListarEventos
{
    public function __construct(private Eventos $eventos) {}

    public function execute(): array
    {
        return $this->eventos->getEvents();
    }    
}
