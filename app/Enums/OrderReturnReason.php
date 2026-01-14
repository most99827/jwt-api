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
}
