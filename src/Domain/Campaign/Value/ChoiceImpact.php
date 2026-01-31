<?php
declare(strict_types=1);

namespace App\Domain\Campaign\Value;

enum ChoiceImpact: int
{
    case GOOD = 1;  // чесно/жертовно
    case BAD  = -1; // жадібно/обман
}
