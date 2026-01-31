<?php
declare(strict_types=1);

namespace App\Infrastructure\EventBus;

use App\Domain\Common\DomainEvent;

final class SimpleEventBus implements EventBus
{
    /** @var array<string, callable[]> */
    private array $handlers = [];

    public function subscribe(string $eventClass, callable $handler): void
    {
        $this->handlers[$eventClass][] = $handler;
    }

    public function publish(DomainEvent $event): void
    {
        $eventClass = $event::class;
        foreach ($this->handlers[$eventClass] ?? [] as $handler) {
            $handler($event);
        }
    }

    public function publishAll(array $events): void
    {
        foreach ($events as $event) $this->publish($event);
    }
}
