<?php

use App\Catalogo\Aplicacao\ListarEventos;
use App\Catalogo\Aplicacao\ListarSessoes;
use App\Catalogo\Aplicacao\MostrarEvento;
use App\Catalogo\Aplicacao\MostrarHome;
use App\Catalogo\Aplicacao\MostrarSessao;
use App\Compartilhado\Infraestrutura\Router;

Router::get('/', MostrarHome::class . '@index');
// Router::get('/saude', 'HealthController@index');
Router::get('/eventos', ListarEventos::class . '@index');
Router::get('/eventos/{id}', MostrarEvento::class . '@index');
Router::get('/sessoes', ListarSessoes::class . '@index');
Router::get('/sessoes/{id}', MostrarSessao::class . '@index');