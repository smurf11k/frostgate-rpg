<?php
declare(strict_types=1);

namespace App\Domain\Character\Policy;

final class LevelingPolicy
{
    public function xpToNextLevel(int $currentLevel): int
    {
        // 1->2:100, 2->3:150, 3->4:200...
        return 50 + ($currentLevel * 50);
    }
}
