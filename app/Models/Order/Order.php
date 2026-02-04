<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'fs_sales_orders';

    protected $primaryKey = 'order_id';

    protected $guarded = [];

    public function orderValue()
    {
        return $this->hasMany(OrderLine::class, 'order_id', 'order_id')->sum('sales_price');
    }
}
