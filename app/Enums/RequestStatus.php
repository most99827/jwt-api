<?php

namespace App\Enums;

enum RequestStatus: string
{
    case INCOMPLETE = 'INCOMPLETE';
    case APPROVED   = 'APPROVED';
    case CANCELLED  = 'CANCELLED';
    case CLOSED     = 'CLOSED';
}
