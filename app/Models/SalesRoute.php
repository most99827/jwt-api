<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SalesRoute extends Model
{
    protected $table = 'fs_sales_routes';

    protected $primaryKey = 'route_id';

    protected $guarded = ['route_id'];

    public function routes(): HasMany
    {
        return $this->hasMany(RouteCustomer::class, 'route_id', 'route_id')->where('status', 'Y');
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('status','Y');
    }

    #[Scope]
    protected function activeForSalesRep(Builder $query,int|string $salesrepId = null): void
    {
        $query->active()->where('salesrep_id', $salesrepId ?? auth()->user()->salesrep_id);
    }
}
