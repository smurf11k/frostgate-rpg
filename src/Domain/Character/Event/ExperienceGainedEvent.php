<?php
declare(strict_types=1);

namespace App\Domain\Character\Event;

use App\Domain\Common\DomainEvent;

final class ExperienceGainedEvent implements DomainEvent
{
    public function __construct(
        public readonly string $playerId,
        public readonly string $characterId,
        public readonly int $amount,
        private readonly \DateTimeImmutable $at = new \DateTimeImmutable()
    ) {}

    public function occurredAt(): \DateTimeImmutable { return $this->at; }
}
