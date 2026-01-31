<?php
declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Campaign\CampaignRun;

final class InMemoryCampaignRepository implements CampaignRepository
{
    /** @var array<string, CampaignRun> */
    private array $store = [];

    public function __construct(CampaignRun $seed)
    {
        $this->store[$seed->id()->value()] = $seed;
    }

    public function get(string $campaignId): CampaignRun
    {
        if (!isset($this->store[$campaignId])) {
            throw new \RuntimeException("Campaign not found: {$campaignId}");
        }
        return $this->store[$campaignId];
    }

    public function save(CampaignRun $campaign): void
    {
        $this->store[$campaign->id()->value()] = $campaign;
    }
}
