<?php

namespace App\Enums;

enum RequestType: string
{
    case REGULAR   = 'REGULAR';
    case REPLENISH = 'REPLENISH';
    case RETURNS   = 'RETURNS';
    case TRANSFER  = 'TRANSFER';
    case COUNTING  = 'COUNTING';
}
