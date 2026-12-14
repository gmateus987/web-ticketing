<?php

use App\Compartilhado\Infraestrutura\Router;

Router::get('/', 'HomeController@index');
Router::get('/saude/{id}', 'HealthController@index');
Router::get('/eventos', 'App\Catalogo\Aplicacao\ListarEventos@index');
Router::get('/eventos/{id}', 'App\Catalogo\Aplicacao\MostrarEvento@index');