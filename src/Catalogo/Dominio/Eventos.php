<?php
declare(strict_types=1);
namespace App\Catalogo\Dominio;

interface Eventos
{
    public function getEvents(): array;
    public function getEventById(int $id): ?object;
    public function getSessions(): ?array;
    public function getSessionsById(int $id): ?array;
    
}