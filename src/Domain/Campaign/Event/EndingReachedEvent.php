<?php
declare(strict_types=1);

namespace App\Domain\Campaign\Event;

use App\Domain\Common\DomainEvent;
use App\Domain\Campaign\Value\EndingType;

final class EndingReachedEvent implements DomainEvent
{
    public function __construct(
        public readonly string $playerId,
        public readonly string $campaignId,
        public readonly EndingType $ending,
        public readonly int $finalMorality,
        private readonly \DateTimeImmutable $at = new \DateTimeImmutable()
    ) {}

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->at;
    }
}
