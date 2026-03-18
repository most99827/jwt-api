<?php

declare(strict_types=1);

namespace App\Repositories\Customers;

use App\Models\LkpCustomerSite;
use App\Models\SalesRoute;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use App\Models\Views\VantSockView;

class CustomerRepository
{
    // public static function getCustomers(): Collection
    // {

    //     $today = now()->format('l');
    //     $salesrepId = auth('api')->user()->salesrep_id;

    //     return DB::table('fs_i_lkp_customer_sites as site')
    //         ->join('fs_i_lkp_customers as customer', 'customer.customer_id', '=', 'site.customer_id')
    //         ->join('fs_route_customers as route', 'route.site_id', '=', 'site.site_id')
    //         ->leftJoin(
    //             DB::raw(' (
    //                 SELECT *
    //                 FROM (
    //                     SELECT
    //                         v.site_id,
    //                         v.created_at,
    //                         ROW_NUMBER() OVER (
    //                             PARTITION BY v.site_id
    //                             ORDER BY v.created_at DESC
    //                         ) rn
    //                     FROM fs_sales_visits v
    //                     WHERE v.end_date IS NOT NULL
    //                 )
    //                 WHERE rn = 1
    //             ) v'),
    //             function ($join) {
    //                 $join->on('v.site_id', '=', 'site.site_id');
    //             }
    //         )
    //         ->join('fs_sales_routes as sales_route', 'sales_route.route_id', '=', 'route.route_id')
    //         ->leftJoin('fs_rep_territories as rep_t', 'rep_t.salesrep_id', '=', 'sales_route.salesrep_id')
    //         ->leftJoin('fs_i_lkp_territories as territory', 'territory.territory_id', '=', 'rep_t.territory_id')

    //         ->where('route.status', 'Y')
    //         ->where('sales_route.salesrep_id', $salesrepId)

    //         ->orderByRaw("CASE WHEN sales_route.route_name = ? THEN 0 ELSE 1 END", [$today])
    //         ->orderBy('site.site_id')

    //         ->select(
    //             'sales_route.route_id',
    //             'sales_route.route_name',

    //             'route.route_id as route_route_id',
    //             'route.site_id as route_site_id',

    //             'site.site_id',
    //             'site.customer_id',
    //             'site.site_code',
    //             'site.address',
    //             'site.city',
    //             'site.latitude',
    //             'site.longitude',

    //             'v.created_at as last_visit_created_at',

    //             'customer.customer_id as customer_id',
    //             'customer.cash_credit',
    //             'customer.customer_code',
    //             'customer.customer_name',
    //             'customer.class_code',
    //             'customer.phone',

    //             'territory.territory_id',
    //             'territory.territory_name'
    //         )
    //         ->get()
    //         ->groupBy('site_id')
    //         ->map(function ($group) {
    //             return $group->first();
    //         })
    //         ->values();
    // }

    public static function getCustomers(): Collection
    {
        $salesrepId = auth('api')->user()->salesrep_id;
        $today = now()->format('l');

        return DB::table('fs_rep_customers as rc')

            ->whereNull('rc.end_date')
            ->where('rc.is_active', 'Y')
            ->where('rc.salesrep_id', $salesrepId)

            ->join('fs_i_lkp_customer_sites as site', 'site.site_id', '=', 'rc.site_id')
            ->join('fs_i_lkp_customers as customer', 'customer.customer_id', '=', 'site.customer_id')
            ->leftJoin('fs_sales_visits as v', function ($join) use ($salesrepId) {
                $join->on('v.site_id', '=', 'site.site_id')
                    ->whereNotNull('v.end_date')
                    ->where('v.salesrep_id', $salesrepId);
            })
            ->leftJoin('fs_rep_territories as rep_t', function ($join) {
                $join->on('rep_t.salesrep_id', '=', 'rc.salesrep_id')
                    ->whereNull('rep_t.end_date')
                    ->where('rep_t.is_active', 'Y');
            })

            ->leftJoin('fs_i_lkp_territories as territory', 'territory.territory_id', '=', 'rep_t.territory_id')

            ->leftJoin('fs_route_customers as route', function ($join) {
                $join->on('route.site_id', '=', 'site.site_id')
                    ->where('route.status', 'Y');
            })
            ->leftJoin('fs_sales_routes as sales_route', 'sales_route.route_id', '=', 'route.route_id')

            ->select(
                'site.site_id',
                'site.site_code',
                'site.address',
                'site.city',
                'site.latitude',
                'site.longitude',

                'customer.customer_id',
                'customer.cash_credit',
                'customer.customer_code',
                'customer.customer_name',
                'customer.class_code',
                'customer.phone',

                'v.created_at as last_visit_created_at',
                'territory.territory_name',
                'sales_route.route_name'
            )
            ->orderByRaw("
                CASE 
                    WHEN sales_route.route_name = ? THEN 1
                    ELSE 0
                END DESC
            ", [$today])
            ->get()
            ->groupBy('site_id')
            ->map(function ($group) {
                $first = $group->first();
                $routes = $group->pluck('route_name')
                    ->filter()
                    ->unique()
                    ->values();
                $first->routes = $routes;
                return $first;
            })

            ->values();
    }

    public static function getCustomerInfo($customerId): ?object
    {
        return DB::table('FS_REP_CUSTOMERS')
            ->select(
                'FS_I_LKP_CUSTOMER_SITES.SITE_ID',
                'FS_I_LKP_CUSTOMER_SITES.ADDRESS',
                'FS_I_LKP_CUSTOMER_SITES.CITY',
                'FS_I_LKP_CUSTOMERS.CUSTOMER_NAME',
                'FS_I_LKP_CUSTOMERS.CUSTOMER_CODE',
                'FS_I_LKP_CUSTOMERS.CLASS_CODE',
                'FS_I_LKP_CUSTOMERS.PHONE',
                'FS_I_LKP_CUSTOMERS.CUSTOMER_ID',
            )
            ->join('FS_I_LKP_CUSTOMER_SITES', 'FS_REP_CUSTOMERS.SITE_ID', '=', 'FS_I_LKP_CUSTOMER_SITES.SITE_ID')
            ->join('FS_I_LKP_CUSTOMERS', 'FS_REP_CUSTOMERS.CUSTOMER_ID', '=', 'FS_I_LKP_CUSTOMERS.CUSTOMER_ID')
            ->where('FS_REP_CUSTOMERS.SALESREP_ID', auth('api')->user()->salesrep_id)
            ->where('FS_REP_CUSTOMERS.IS_ACTIVE', 'Y')
            ->where('FS_REP_CUSTOMERS.CUSTOMER_ID', $customerId)
            ->first();
    }
    public static function getSalesRepVanStock(): Collection
    {
        return VantSockView::query()
            ->where('prim_quantity', '>', 0)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->get();
    }
}
