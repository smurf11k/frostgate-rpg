<?php
declare(strict_types=1);

namespace App\Application\Command;

final class MakeChoiceCommand
{
    public function __construct(
        public readonly string $campaignId,
        public readonly string $choiceKey,
        public readonly int $impact // +1 або -1
    ) {}
}
