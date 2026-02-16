<?php

namespace App\Enums;

enum OrderReturnReason: string
{
    case CANCEL_BACKORDERS = 'CANCEL_BACKORDERS';
    case DAMAGED_ITEM      = 'DAMAGED_ITEM';
    case DEFECTIVE_ITEM    = 'DEFECTIVE_ITEM';
    case FORCE_CANCELLED   = 'FORCE_CANCELLED';
    case LATE_DELIVERY     = 'LATE_DELIVERY';
    case MISSING_ITEM      = 'MISSING_ITEM';
    case MISSING_PARTS     = 'MISSING_PARTS';
    case NOT_ORDERED       = 'NOT_ORDERED';
    case NOT_WANTED        = 'NOT_WANTED';
    case PRICE_CHANGE      = 'PRICE_CHANGE';
    case QTY_CHANGE        = 'QTY_CHANGE';
    case WRONG_ITEM        = 'WRONG_ITEM';

    private function mapped()
    {
        return match ($this) {
            self::CANCEL_BACKORDERS => 'Cancel Backorders',
            self::DAMAGED_ITEM => 'Damaged Item',
            self::DEFECTIVE_ITEM => 'Defective Item',
            self::FORCE_CANCELLED => 'Force Cancelled',
            self::LATE_DELIVERY => 'Late Delivery',
            self::MISSING_ITEM => 'Missing Item',
            self::MISSING_PARTS => 'Missing Parts',
            self::NOT_ORDERED => 'Not Ordered',
            self::NOT_WANTED => 'Not Wanted',
            self::PRICE_CHANGE => 'Price Change',
            self::QTY_CHANGE => 'Qty Change',
            self::WRONG_ITEM => 'Wrong Item',
        };
    }
}
