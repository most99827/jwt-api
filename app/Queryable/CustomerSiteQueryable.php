<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Database\Eloquent\Collection;
use App\Models\LkpCustomerSite;

class CustomerSiteQueryable
{
    public function getCustomerInfo(int $siteId): Collection
    {
        return LkpCustomerSite::query()
            ->where('site_id', $siteId)
            ->whereHas('customer')
            ->with([
                'customer' => function ($query) {
                    $query->select('customer_id', 'customer_code', 'customer_name', 'class_code')
                        ->with(['lastOrder' => function ($q) {
                            $q->select('fs_sales_orders.created_at', 'order_id');
                            $q->with('orderValue');
                        }])
                        ->with(['lastVisit' => function ($q) {
                            $q->select('fs_sales_visits.created_at');
                        }]);
                }])
            ->select('site_id', 'site_code', 'address', 'city', 'customer_id')
            ->get();
    }
}
