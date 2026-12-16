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
$memoryEvents = new EventosEmMemoria();
$container->bind(ListarEventos::class,  fn() => new ListarEventos($memoryEvents));
$container->bind(ListarSessoes::class,  fn() => new ListarSessoes($memoryEvents));
$container->bind(MostrarEvento::class,  fn() => new MostrarEvento($memoryEvents));
$container->bind(MostrarSessao::class,  fn() => new MostrarSessao($memoryEvents));
$container->bind(MostrarHome::class,    fn() => new MostrarHome());

Bootstrap::run(Request::watch($_SERVER), $container);