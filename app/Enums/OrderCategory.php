<?php

namespace App\Enums;

enum OrderCategory: string
{
    case ORDER     = 'ORDER';
    case RETURN    = 'RETURN';

    case COLLECTION    = 'COLLECTION';
}
