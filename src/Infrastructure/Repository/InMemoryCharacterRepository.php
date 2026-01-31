<?php
declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Character\Character;

final class InMemoryCharacterRepository implements CharacterRepository
{
    /** @var array<string, Character> */
    private array $store = [];

    public function __construct(Character $seed)
    {
        $this->store[$seed->id()->value()] = $seed;
    }

    public function get(string $characterId): Character
    {
        if (!isset($this->store[$characterId])) {
            throw new \RuntimeException("Character not found: {$characterId}");
        }
        return $this->store[$characterId];
    }

    public function save(Character $character): void
    {
        $this->store[$character->id()->value()] = $character;
    }
}
