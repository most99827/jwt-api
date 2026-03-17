<?php

declare(strict_types=1);

namespace App\Repositories\Home;

use Illuminate\Support\Facades\DB;

class HomeRepository
{
    public function getUserInfo()
    {
        return DB::table('t_users as u')
            ->leftJoin('fs_van_salesreps as v', function ($join) {
                $join->on('v.salesrep_id', '=', 'u.salesrep_id')
                    ->where('v.is_active', '=', 'Y');
            })
            ->leftJoin('fs_i_lkp_vans as l', 'l.van_id', '=', 'v.van_id')
            ->where('u.user_id', auth('api')->id())
            ->select('u.username', 'u.email', 'u.photo', 'l.description as van_description')
            ->first();
    }

    public function getSalesTotalCustomers()
    {
        return DB::table('fs_rep_customers')
            ->where([
                'salesrep_id' => auth('api')->user()->salesrep_id,
                // 'warehouse_id' => auth('api')->user()->van->warehouse_id,
                'is_active' => 'Y'
            ])
            ->whereNull('end_date')
            ->groupBy('customer_id')
            ->count('customer_id');
    }

    public function getSalesPendingInvoices()
    {
        return DB::table('fs_transactions')
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->where('remain_amount', '>', 0)
            ->whereDate('due_date', '<=', now()->toDateString())
            ->selectRaw('SUM(remain_amount) as invoices_amount, COUNT(*) as invoices_count')
            ->first();
    }

    public function getSalesTodayCollection()
    {
        return DB::table('fs_transactions')
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->whereDate('due_date', '=', now()->toDateString())
            ->whereDate('created_at', '!=', now()->toDateString())
            ->selectRaw('SUM(total_amount) as today_collection')
            ->first();
    }

    public function getSalesCashCollected()
    {
        return DB::table('fs_collections')
            ->leftJoin('fs_collection_payment', 'fs_collection_payment.collection_id', '=', 'fs_collections.receipt_id')
            ->where('fs_collection_payment.payment_method_id', 1)
            ->where('fs_collections.salesrep_id', auth('api')->user()->salesrep_id)
            ->whereDate('fs_collections.created_at', '=', now()->toDateString())
            ->selectRaw('SUM(fs_collection_payment.paid_amount - fs_collection_payment.charge) as cash_collected')
            ->first();
    }
}
