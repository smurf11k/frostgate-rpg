<?php
declare(strict_types=1);

namespace App\Infrastructure\Handler;

use App\Domain\Character\Event\ExperienceGainedEvent;

final class LogExperienceGainedHandler
{
    public function __invoke(ExperienceGainedEvent $e): void
    {
        echo "[LOG] XP +{$e->amount} for character {$e->characterId}\n";
    }
}
