<?php
declare(strict_types=1);

namespace App\Domain\Player;

final class PlayerId
{
    public function __construct(private string $value)
    {
        if ($value === '') throw new \InvalidArgumentException("PlayerId is empty");
    }
    public function value(): string { return $this->value; }
}
