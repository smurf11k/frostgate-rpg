<?php
declare(strict_types=1);

namespace App\Domain\Campaign;

final class CampaignId
{
    public function __construct(private string $value)
    {
        if ($value === '') {
            throw new \InvalidArgumentException("CampaignId is empty");
        }
    }

    public function value(): string
    {
        return $this->value;
    }
}
