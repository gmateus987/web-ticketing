<?php
declare(strict_types=1);
namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Sessao;

class ListarSessoes
{
    public function index()
    {
        return Sessao::get();
    }    
}
