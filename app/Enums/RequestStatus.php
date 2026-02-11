<?php

namespace App\Enums;

enum RequestStatus: string
{
    case PENDING_APPROVAL = 'PENDING_APPROVAL';
    case APPROVED_SUPERVISOR = 'APPROVED_SUPERVISOR';
    case ACCEPTED_INVENTORY = 'ACCEPTED_INVENTORY';
    case CLOSED = 'CLOSED';
    case REJECTED = 'REJECTED';

    public function mapped(): string
    {
        return match ($this) {
            self::PENDING_APPROVAL => 'Pending',
            self::CLOSED => 'Closed',
            self::APPROVED_SUPERVISOR => 'Accepted Supervisor',
            self::ACCEPTED_INVENTORY => 'Accepted Inventory',
            self::REJECTED => 'Rejected',
        };
    }
}
