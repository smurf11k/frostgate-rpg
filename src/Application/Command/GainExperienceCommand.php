<?php
declare(strict_types=1);

namespace App\Application\Command;

final class GainExperienceCommand
{
    public function __construct(
        public readonly string $characterId,
        public readonly int $amount
    ) {}
}
