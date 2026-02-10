<?php

namespace App\Enums;

enum VisitActivity: string
{
    case ORDER     = 'ORDER';
    case RETURN    = 'RETURN';
    case COLLECTION    = 'COLLECTION';

    public function id(): int
    {
        return match ($this) {
            self::ORDER => 1,
            self::RETURN => 2,
            self::COLLECTION => 3,
        };
    }
}
