<?php
declare(strict_types=1);
namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Evento;

class MostrarEvento
{
    public function index($id)
    {
        return Evento::getById($id);
    }
}
