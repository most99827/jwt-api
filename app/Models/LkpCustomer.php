<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order\Order;
use App\Models\Visit\Visit;
use App\Models\Views\CustomerPriceView;
use App\Models\Views\SegmentPriceView;

class LkpCustomer extends Model
{
    protected $table = 'fs_i_lkp_customers';

    protected $primaryKey = 'customer_id';

    protected $guarded = ['customer_id'];

    public function lastOrder()
    {
        return $this->hasOne(Order::class, 'customer_id', 'customer_id')->latestOfMany('order_id');
    }

    public function lastVisit()
    {
        return $this->hasOne(Visit::class, 'customer_id', 'customer_id')->latestOfMany('visit_id');
    }

    public function customerPrices()
    {
        return $this->hasOne(CustomerPriceView::class, 'customer_id', 'customer_id');
    }
    public function segmentPrices()
    {
        return $this->hasOne(SegmentPriceView::class, 'segment_code', 'class_code');
    }
    public function segment()
    {
        return $this->belongsTo(Segment::class, 'class_code', 'segment_code');
    }
}
