<?php
declare(strict_types=1);
namespace App\Catalogo\Infraestrutura;

use App\Catalogo\Dominio\Evento;
use App\Catalogo\Dominio\Eventos;
use App\Catalogo\Infraestrutura\Factories\EventoFactory;

class EventosEmMemoria implements Eventos
{
    private array $events;

    public function __construct() {
        $this->events = [
            EventoFactory::make(),
            EventoFactory::make(),
            EventoFactory::make(),
            EventoFactory::make()
        ];
    }

    public function getEvents(): array
    {
        return $this->events;
    }
    public function getEventById(int $id): ?Evento
    {
        $events = $this->events;
        $getIndexes = array_flip(array_column($events, 'id'));
        if (!isset($getIndexes[$id])) {
            return null;
        }

        return $events[$getIndexes[$id]];
    }
    public function getSessions(): ?array
    {
        $sessions = [];
        foreach ($this->events as $event) {
            array_push($sessions, $event->sessions);
        }

        return $sessions;
    }

    public function getSessionsById(int $id): ?array
    {
        $data = [];
        foreach ($this->events as $event) {
            $getIndexes = array_flip(array_column($event->sessions, 'id'));
            if (!isset($getIndexes[$id])) {
                continue;
            }

            $data[] = $event->sessions[$getIndexes[$id]];
        }

        return $data ?: null;
    }
    
}
