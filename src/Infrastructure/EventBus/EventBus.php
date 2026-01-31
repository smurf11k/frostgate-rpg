<?php
declare(strict_types=1);

namespace App\Infrastructure\EventBus;

use App\Domain\Common\DomainEvent;

interface EventBus
{
    public function subscribe(string $eventClass, callable $handler): void;
    public function publish(DomainEvent $event): void;

    /** @param DomainEvent[] $events */
    public function publishAll(array $events): void;
}
