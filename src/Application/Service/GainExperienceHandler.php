<?php
declare(strict_types=1);

namespace App\Application\Service;

use App\Application\Command\GainExperienceCommand;
use App\Infrastructure\Repository\CharacterRepository;
use App\Infrastructure\EventBus\EventBus;

final class GainExperienceHandler
{
    public function __construct(
        private CharacterRepository $characters,
        private EventBus $bus
    ) {}

    public function handle(GainExperienceCommand $cmd): void
    {
        $character = $this->characters->get($cmd->characterId);

        $character->gainExperience($cmd->amount);

        $this->characters->save($character);

        $events = $character->pullDomainEvents();
        $this->bus->publishAll($events);
    }
}
