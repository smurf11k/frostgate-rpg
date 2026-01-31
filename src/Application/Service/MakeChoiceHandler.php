<?php
declare(strict_types=1);

namespace App\Application\Service;

use App\Application\Command\MakeChoiceCommand;
use App\Domain\Campaign\Value\ChoiceImpact;
use App\Infrastructure\EventBus\EventBus;
use App\Infrastructure\Repository\CampaignRepository;

final class MakeChoiceHandler
{
    public function __construct(
        private CampaignRepository $campaigns,
        private EventBus $bus
    ) {}

    public function handle(MakeChoiceCommand $cmd): void
    {
        $campaign = $this->campaigns->get($cmd->campaignId);

        $impact = ($cmd->impact >= 0) ? ChoiceImpact::GOOD : ChoiceImpact::BAD;
        $campaign->makeChoice($cmd->choiceKey, $impact);

        $this->campaigns->save($campaign);

        $events = $campaign->pullDomainEvents();
        $this->bus->publishAll($events);
    }
}
