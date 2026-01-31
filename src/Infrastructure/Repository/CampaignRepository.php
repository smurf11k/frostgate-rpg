<?php
declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Campaign\CampaignRun;

interface CampaignRepository
{
    public function get(string $campaignId): CampaignRun;
    public function save(CampaignRun $campaign): void;
}
