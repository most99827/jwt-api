<?php

declare(strict_types=1);

namespace App\Repositories\Customers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class CustomerRepository
{
    public static function getCustomers(string $search = ''): Collection
    {
        return DB::table('FS_REP_CUSTOMERS')
            ->select(
                'FS_I_LKP_CUSTOMER_SITES.ADDRESS',
                'FS_I_LKP_CUSTOMER_SITES.CITY',
                'FS_I_LKP_CUSTOMERS.CUSTOMER_NAME',
                'FS_I_LKP_CUSTOMERS.CUSTOMER_CODE',
                'FS_I_LKP_CUSTOMERS.CLASS_CODE',
                'FS_I_LKP_CUSTOMERS.PHONE',
                'FS_SALES_VISITS.BEGIN_DATE',
            )
            ->join('FS_I_LKP_CUSTOMER_SITES', 'FS_REP_CUSTOMERS.SITE_ID', '=', 'FS_I_LKP_CUSTOMER_SITES.SITE_ID')
            ->join('FS_I_LKP_CUSTOMERS', 'FS_REP_CUSTOMERS.CUSTOMER_ID', '=', 'FS_I_LKP_CUSTOMERS.CUSTOMER_ID')
            ->leftJoin('FS_SALES_VISITS', 'FS_REP_CUSTOMERS.CUSTOMER_ID', '=', 'FS_SALES_VISITS.CUSTOMER_ID')
            ->where('FS_REP_CUSTOMERS.SALESREP_ID', auth('api')->user()->salesrep_id)
            ->where('FS_REP_CUSTOMERS.IS_ACTIVE', 'Y')
            ->when($search, function ($query) use ($search) {
                $query->where('FS_I_LKP_CUSTOMERS.CUSTOMER_NAME', 'like', "%{$search}%")
                    ->orWhere('FS_I_LKP_CUSTOMERS.CUSTOMER_CODE', 'like', "%{$search}%")
                    ->orWhere('FS_I_LKP_CUSTOMER_SITES.ADDRESS', 'like', "%{$search}%")
                    ->orWhere('FS_I_LKP_CUSTOMER_SITES.CITY', 'like', "%{$search}%")
                    ->orWhere('FS_I_LKP_CUSTOMERS.PHONE', 'like', "%{$search}%");
            })
            ->get();
    }
}
