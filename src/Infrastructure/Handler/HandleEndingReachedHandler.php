<?php
declare(strict_types=1);

namespace App\Infrastructure\Handler;

use App\Domain\Campaign\Event\EndingReachedEvent;
use App\Domain\Campaign\Value\EndingType;

final class HandleEndingReachedHandler
{
    public function __invoke(EndingReachedEvent $e): void
    {
        if ($e->ending === EndingType::GOOD) {
            echo "[ENDING] ✅ GOOD ending reached (morality={$e->finalMorality})\n";
            echo "[REWARD] You receive: Frost Sigil + 100 coins\n";
        } else {
            echo "[ENDING] ❌ BAD ending reached (morality={$e->finalMorality})\n";
            echo "[PENALTY] Cursed Mark applied (story consequence)\n";
        }
    }
}
