<?php
declare(strict_types=1);

namespace App\Infrastructure\Handler;

use App\Domain\Character\Event\LevelUpEvent;

final class GiveLevelUpRewardsHandler
{
    public function __invoke(LevelUpEvent $e): void
    {
        echo "[REWARD] Bonus pack for level {$e->newLevel}\n";
    }
}
