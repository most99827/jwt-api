<?php

namespace App\Models\Views;

use Illuminate\Database\Eloquent\Model;
use App\Enums\StockSource;

class VantSockView extends Model
{
    protected $table = 'V_VAN_STOCK';

    public function scopeForSalesRep($query)
    {
        return $query->where('salesrep_id', auth('api')->user()->salesrep_id);
    }

    public function scopeFromWarehouse($query)
    {
        return $query->where('source_code', StockSource::WAREHOUSE->value);
    }

    public function scopeAvailable($query)
    {
        return $query->where('prim_quantity', '>', 0);
    }
}
