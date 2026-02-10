<?php

declare(strict_types=1);

namespace App\Queryable;

use App\Models\LkpCustomerSite;

class CustomerSiteQueryable
{
    public function getCustomerInfo(int $siteId): LkpCustomerSite
    {
        return LkpCustomerSite::query()
            ->where('site_id', $siteId)
            ->whereHas('customer')
            ->with([
                'customer' => function ($query) {
                    $query->select('customer_id', 'customer_code', 'customer_name', 'class_code')
                        ->with(['lastOrder' => function ($q) {
                            $q->select('fs_sales_orders.created_at', 'fs_sales_orders.total_amount as order_value', 'fs_sales_orders.customer_id');
                        }])
                        ->with(['lastVisit' => function ($q) {
                            $q->select('fs_sales_visits.created_at', 'fs_sales_visits.customer_id');
                        }]);
                }
            ])
            ->select('site_id', 'site_code', 'address', 'city', 'customer_id', 'latitude', 'longitude')
            ->first();
    }

    public function getOrderCustomerInfo(int $siteId): LkpCustomerSite
    {
        return LkpCustomerSite::query()
            ->where('site_id', $siteId)
            ->whereHas('customer')
            ->with([
                'customer' => function ($query) {
                    $query->select('customer_id', 'customer_code', 'customer_name', 'class_code', 'cash_credit', 'credit_limit');
                }
            ])
            ->select('site_id', 'site_code', 'address', 'city', 'customer_id', 'latitude', 'longitude')
            ->first();
    }
}
