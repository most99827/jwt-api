<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Database\Eloquent\Collection;
use App\Models\SalesRoute;

class SalesRouteQueryable
{
    public function salesRouteActiveForSalesRep(): Collection
    {
        return SalesRoute::query()->activeForSalesRep()
            ->select('route_id', 'route_name')
            ->whereHas('routes.customer')
            ->whereHas('routes.site')
            ->with([
                'routes:id,route_id,customer_id,site_id',
                'routes.site'  => function ($query) {
                    $query->select('site_id', 'site_code', 'address', 'city', 'customer_id', 'latitude', 'longitude');
                },
                'routes.customer' => function ($query) {
                    $query->select('customer_id', 'customer_code', 'customer_name', 'class_code', 'phone')
                        ->with(['lastOrder' => function ($q) {
                            $q->select('fs_sales_orders.created_at', 'fs_sales_orders.customer_id');
                        }]);
                }
            ])
            ->get();
    }
}
