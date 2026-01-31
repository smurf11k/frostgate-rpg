<?php
declare(strict_types=1);

namespace App\Infrastructure\Handler;

use App\Domain\Character\Event\LevelUpEvent;

final class ShowLevelUpAnimationHandler
{
    public function __invoke(LevelUpEvent $e): void
    {
        $level = $e->newLevel;

        usleep(120_000);

        $this->pulse("[ UI ] LEVEL UP", 3);

        $frames = [
            "        ✦        ",
            "     ✦  ✦  ✦     ",
            "  ✦   ★ LEVEL {$level} ★   ✦  ",
            "     ✦  ✦  ✦     ",
            "        ✦        ",
        ];

        foreach ($frames as $line) {
            echo "\r" . str_pad($line, 60, " ", STR_PAD_BOTH);
            usleep(140_000);
        }

        echo PHP_EOL;

        $this->progressBar("Power increased", 24, 35_000);

        echo "🏆  You reached LEVEL {$level}!" . PHP_EOL;
        echo str_repeat("═", 46) . PHP_EOL . PHP_EOL;
    }

    private function pulse(string $text, int $times): void
    {
        for ($i = 0; $i < $times; $i++) {
            echo "\r" . $text;
            usleep(90_000);
            echo "\r" . str_repeat(" ", strlen($text));
            usleep(90_000);
        }
        echo "\r" . $text . PHP_EOL;
    }

    private function progressBar(string $label, int $width, int $delay): void
    {
        echo $label . ": [";
        for ($i = 0; $i <= $width; $i++) {
            echo "█";
            usleep($delay);
        }
        echo "]" . PHP_EOL;
    }
}
