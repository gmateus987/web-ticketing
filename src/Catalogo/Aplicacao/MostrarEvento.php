<?php
declare(strict_types=1);
namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Evento;
use App\Catalogo\Dominio\Eventos;

class MostrarEvento
{
    public function __construct(private Eventos $eventos) {}

    public function execute($id)
    {
        return $this->eventos->getEventById($id);
    }
}
