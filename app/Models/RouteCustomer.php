<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteCustomer extends Model
{
    protected $table = 'fs_route_customers';

    protected $primaryKey = 'id';

    protected $guarded = ['id'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(LkpCustomer::class, 'customer_id', 'customer_id');
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(LkpCustomerSite::class, 'customer_id', 'customer_id');
    }
}
