<?php
declare(strict_types=1);

namespace App\Domain\Campaign\Value;

enum EndingType: string
{
    case GOOD = 'good';
    case BAD  = 'bad';
}
