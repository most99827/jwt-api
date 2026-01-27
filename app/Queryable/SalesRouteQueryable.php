<?php declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Database\Eloquent\Collection;
use App\Models\SalesRoute;

class SalesRouteQueryable
{
    public function salesRouteActiveForSalesRep(int|string $salesrepId = null): Collection
    {
        return SalesRoute::activeForSalesRep(salesrepId: $salesrepId)
            ->select('route_id', 'route_name')
            ->withWhereHas('routes.customer', function ($query) {
                $query->select(['customer_id', 'customer_code', 'customer_name', 'class_code']);
            })
            ->withWhereHas('routes.site', function ($query) {
                $query->select(['site_id', 'site_code', 'site_name', 'address', 'city', 'customer_id']);
            })
            ->get();
    }
}