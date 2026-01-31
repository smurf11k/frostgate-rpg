<?php
declare(strict_types=1);

namespace App\Domain\Campaign;

use App\Domain\Common\RecordsEvents;
use App\Domain\Campaign\Event\ChoiceMadeEvent;
use App\Domain\Campaign\Event\EndingReachedEvent;
use App\Domain\Campaign\Value\ChoiceImpact;
use App\Domain\Campaign\Value\EndingType;
use App\Domain\Player\PlayerId;

final class CampaignRun
{
    use RecordsEvents;

    private int $sceneIndex = 0;     // 0..2 (3 сцени)
    private int $morality = 0;       // чесно = +, обман = -
    private bool $finished = false;
    private ?EndingType $ending = null;

    public function __construct(
        private readonly CampaignId $id,
        private readonly PlayerId $playerId
    ) {}

    public function id(): CampaignId { return $this->id; }
    public function playerId(): PlayerId { return $this->playerId; }

    public function sceneIndex(): int { return $this->sceneIndex; }
    public function morality(): int { return $this->morality; }
    public function isFinished(): bool { return $this->finished; }
    public function ending(): ?EndingType { return $this->ending; }

    /**
     * Доменна дія: зробити вибір у поточній сцені.
     * $choiceKey — ключ (для логів/дебагу), $impact — як впливає на моральність.
     */
    public function makeChoice(string $choiceKey, ChoiceImpact $impact): void
    {
        if ($this->finished) {
            throw new \RuntimeException("Campaign already finished");
        }

        $this->morality += $impact->value;

        $this->recordThat(new ChoiceMadeEvent(
            $this->playerId->value(),
            $this->id->value(),
            $this->sceneIndex,
            $choiceKey,
            $this->morality
        ));

        // переходимо до наступної сцени
        $this->sceneIndex++;

        // фінал після 3-х сцен
        if ($this->sceneIndex >= 3) {
            $this->finish();
        }
    }

    private function finish(): void
    {
        $this->finished = true;
        $this->ending = ($this->morality >= 1) ? EndingType::GOOD : EndingType::BAD;

        $this->recordThat(new EndingReachedEvent(
            $this->playerId->value(),
            $this->id->value(),
            $this->ending,
            $this->morality
        ));
    }
}
