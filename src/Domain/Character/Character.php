<?php
declare(strict_types=1);

namespace App\Domain\Character;

use App\Domain\Common\RecordsEvents;
use App\Domain\Character\Event\ExperienceGainedEvent;
use App\Domain\Character\Event\LevelUpEvent;
use App\Domain\Character\Policy\LevelingPolicy;
use App\Domain\Player\PlayerId;

final class Character
{
    use RecordsEvents;

    private int $level = 1;
    private int $xp = 0;

    public function __construct(
        private readonly CharacterId $id,
        private readonly PlayerId $playerId,
        private readonly LevelingPolicy $levelingPolicy
    ) {}

    public function id(): CharacterId { return $this->id; }
    public function playerId(): PlayerId { return $this->playerId; }
    public function level(): int { return $this->level; }
    public function xp(): int { return $this->xp; }

    public function gainExperience(int $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException("XP must be positive");
        }

        $this->xp += $amount;
        $this->recordThat(new ExperienceGainedEvent(
            $this->playerId->value(),
            $this->id->value(),
            $amount
        ));

        while ($this->xp >= $this->levelingPolicy->xpToNextLevel($this->level)) {
            $this->xp -= $this->levelingPolicy->xpToNextLevel($this->level);
            $this->level++;

            $this->recordThat(new LevelUpEvent(
                $this->playerId->value(),
                $this->id->value(),
                $this->level
            ));
        }
    }
}
