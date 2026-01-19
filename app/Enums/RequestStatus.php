<?php

namespace App\Enums;

enum RequestStatus: string
{
    case PENDING_APPROVAL = 'PENDING_APPROVAL';
    case APPROVED   = 'APPROVED';
    case CANCELLED  = 'CANCELLED';
    case CLOSED     = 'CLOSED';
}
