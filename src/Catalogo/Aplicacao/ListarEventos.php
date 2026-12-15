<?php
declare(strict_types=1);
namespace App\Catalogo\Aplicacao;

use App\Catalogo\Dominio\Evento;

class ListarEventos
{
    public function index()
    {
        return Evento::get();
    }    
}
