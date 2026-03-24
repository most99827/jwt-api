<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Database\Eloquent\Collection;
use App\Models\SalesRoute;

class SalesRouteQueryable
{
    public function salesRouteActiveForSalesRep(): Collection
    {
        return SalesRoute::query()
            ->activeForSalesRep()
            ->select('route_id', 'route_name')
            ->whereHas('routes.site')
            ->with([
                'routes:route_id,site_id',
                'routes.site' => function ($query) {
                    $query->select(
                        'site_id',
                        'customer_id',
                        'site_code',
                        'site_name',
                        'address',
                        'city',
                        'latitude',
                        'longitude'
                    )
                        ->with([
                            'lastOrder' => function ($q) {
                                $q->select(
                                    'fs_sales_orders.site_id',
                                    'fs_sales_orders.created_at'
                                );
                            },
                            'customer' => function ($q) {
                                $q->select(
                                    'fs_i_lkp_customers.customer_id',
                                    'customer_code',
                                    'customer_name',
                                    'class_code',
                                    'phone'
                                );
                            }
                        ]);
                }
            ])
            ->get();
    }
}
