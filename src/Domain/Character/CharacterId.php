<?php
declare(strict_types=1);

namespace App\Domain\Character;

final class CharacterId
{
    public function __construct(private string $value)
    {
        if ($value === '') throw new \InvalidArgumentException("CharacterId is empty");
    }
    public function value(): string { return $this->value; }
}
