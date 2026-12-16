<?php
declare(strict_types=1);
namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Eventos;
use App\Catalogo\Dominio\Sessao;

class ListarSessoes
{
    public function __construct(private Eventos $eventos) {}

    public function execute()
    {
        return $this->eventos->getSessions();
    }    
}
