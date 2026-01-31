<?php
declare(strict_types=1);

namespace App\Domain\Character\Event;

use App\Domain\Common\DomainEvent;

final class LevelUpEvent implements DomainEvent
{
    public function __construct(
        public readonly string $playerId,
        public readonly string $characterId,
        public readonly int $newLevel,
        private readonly \DateTimeImmutable $at = new \DateTimeImmutable()
    ) {}

    public function occurredAt(): \DateTimeImmutable { return $this->at; }
}
