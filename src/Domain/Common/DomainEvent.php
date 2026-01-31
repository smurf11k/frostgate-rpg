<?php
declare(strict_types=1);

namespace App\Domain\Common;

interface DomainEvent
{
    public function occurredAt(): \DateTimeImmutable;
}
