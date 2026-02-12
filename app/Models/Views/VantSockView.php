<?php

namespace App\Models\Views;

use Illuminate\Database\Eloquent\Model;
use App\Enums\StockSource;

class VantSockView extends Model
{
    protected $table = 'V_VAN_STOCK';

    public function scopeForSalesRep($query)
    {
        return $query->where('v_van_stock.salesrep_id', auth('api')->user()->salesrep_id);
    }

    public function scopeFromWarehouse($query)
    {
        return $query->where('v_van_stock.source_code', StockSource::WAREHOUSE->value);
    }

    public function scopeAvailable($query)
    {
        return $query->where('v_van_stock.prim_quantity', '>', 0);
    }
}
