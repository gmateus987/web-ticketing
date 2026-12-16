<?php

use App\Catalogo\Aplicacao\ListarEventos;
use App\Catalogo\Aplicacao\ListarSessoes;
use App\Catalogo\Aplicacao\MostrarEvento;
use App\Catalogo\Aplicacao\MostrarHome;
use App\Catalogo\Aplicacao\MostrarSessao;
use App\Compartilhado\Infraestrutura\Router;

Router::get('/', MostrarHome::class . '@execute');
// Router::get('/saude', 'HealthController@execute');
Router::get('/eventos', ListarEventos::class . '@execute');
Router::get('/eventos/{id}', MostrarEvento::class . '@execute');
Router::get('/sessoes', ListarSessoes::class . '@execute');
Router::get('/sessoes/{id}', MostrarSessao::class . '@execute');