<?php
declare(strict_types=1);

namespace App\Domain\Campaign\Event;

use App\Domain\Common\DomainEvent;

final class ChoiceMadeEvent implements DomainEvent
{
    public function __construct(
        public readonly string $playerId,
        public readonly string $campaignId,
        public readonly int $sceneIndex,
        public readonly string $choiceKey,
        public readonly int $moralityAfter,
        private readonly \DateTimeImmutable $at = new \DateTimeImmutable()
    ) {}

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->at;
    }
}
