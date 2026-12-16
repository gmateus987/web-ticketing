<?php

declare(strict_types=1);
use App\Bootstrap;
use App\Catalogo\Aplicacao\ListarEventos;
use App\Catalogo\Aplicacao\ListarSessoes;
use App\Catalogo\Aplicacao\MostrarEvento;
use App\Catalogo\Aplicacao\MostrarHome;
use App\Catalogo\Aplicacao\MostrarSessao;
use App\Catalogo\Infraestrutura\EventosEmMemoria;
use App\Compartilhado\Infraestrutura\Container;
use App\Request;

require_once __DIR__.'/../vendor/autoload.php';

$container = new Container();
$container->bind(ListarEventos::class,  fn() => new ListarEventos(new EventosEmMemoria()));
$container->bind(ListarSessoes::class,  fn() => new ListarSessoes(new EventosEmMemoria()));
$container->bind(MostrarEvento::class,  fn() => new MostrarEvento(new EventosEmMemoria()));
$container->bind(MostrarSessao::class,  fn() => new MostrarSessao(new EventosEmMemoria()));
$container->bind(MostrarHome::class,    fn() => new MostrarHome());

Bootstrap::run(Request::watch($_SERVER), $container);