<?php
declare(strict_types=1);

namespace App\Infrastructure\Handler;

use App\Domain\Campaign\Event\ChoiceMadeEvent;

final class LogChoiceMadeHandler
{
    public function __invoke(ChoiceMadeEvent $e): void
    {
        echo "[STORY] choice='{$e->choiceKey}' | morality={$e->moralityAfter}\n";
    }
}
