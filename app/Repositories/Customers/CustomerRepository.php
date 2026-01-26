<?php

declare(strict_types=1);

namespace App\Repositories\Customers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use App\Models\Views\VantSockView;

class CustomerRepository
{
    public static function getCustomers(): Collection
    {
        return DB::table('FS_REP_CUSTOMERS')
            ->select(
                'FS_I_LKP_CUSTOMER_SITES.ADDRESS',
                'FS_I_LKP_CUSTOMER_SITES.CITY',
                'FS_I_LKP_CUSTOMERS.CUSTOMER_NAME',
                'FS_I_LKP_CUSTOMERS.CUSTOMER_CODE',
                'FS_I_LKP_CUSTOMERS.CLASS_CODE',
                'FS_I_LKP_CUSTOMERS.PHONE',
                'FS_I_LKP_CUSTOMERS.CUSTOMER_ID',
                'FS_SALES_VISITS.BEGIN_DATE',
            )
            ->join('FS_I_LKP_CUSTOMER_SITES', 'FS_REP_CUSTOMERS.SITE_ID', '=', 'FS_I_LKP_CUSTOMER_SITES.SITE_ID')
            ->join('FS_I_LKP_CUSTOMERS', 'FS_REP_CUSTOMERS.CUSTOMER_ID', '=', 'FS_I_LKP_CUSTOMERS.CUSTOMER_ID')
            // ->join('FS_ROUTE_CUSTOMERS', 'FS_REP_CUSTOMERS.CUSTOMER_ID', '=', 'FS_ROUTE_CUSTOMERS.CUSTOMER_ID')
            // ->join('FS_ROUTE_TERRITORIES', 'FS_ROUTE_CUSTOMERS.TERRITORY_ID', '=', 'FS_ROUTE_TERRITORIES.TERRITORY_ID')
            ->leftJoin('FS_SALES_VISITS', 'FS_REP_CUSTOMERS.CUSTOMER_ID', '=', 'FS_SALES_VISITS.CUSTOMER_ID')
            ->where('FS_REP_CUSTOMERS.SALESREP_ID', auth('api')->user()->salesrep_id)
            ->where('FS_REP_CUSTOMERS.IS_ACTIVE', 'Y')
            ->get();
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
