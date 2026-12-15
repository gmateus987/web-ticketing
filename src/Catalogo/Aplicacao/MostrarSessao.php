<?php
declare(strict_types=1);
namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Sessao;

class MostrarSessao
{
    public function index($id)
    {
        return Sessao::getById($id);
    }
}
