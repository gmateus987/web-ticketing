<?php
declare(strict_types=1);
namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Eventos;
use App\Catalogo\Dominio\Sessao;

class MostrarSessao
{
    public function __construct(private Eventos $eventos) {}

    public function execute($id)
    {
        return $this->eventos->getSessionsById($id);
    }
}
