<?php
declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Character\Character;

interface CharacterRepository
{
    public function get(string $characterId): Character;
    public function save(Character $character): void;
}
