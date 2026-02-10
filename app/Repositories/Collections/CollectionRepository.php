<?php

namespace App\Repositories\Collections;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CollectionRepository
{
    public function getCollectionsSite($site_id)
    {
        $today = Carbon::now()->toDateString();
        return DB::table("fs_transactions as trx")
            ->join('fs_i_lkp_customer_sites as site', 'site.site_id', '=', 'trx.site_id')
            ->join('fs_i_lkp_customers', function ($join) {
                $join->on('trx.customer_id', '=', 'fs_i_lkp_customers.customer_id')
                    ->where('fs_i_lkp_customers.cash_credit', 'credit');
            })
            ->select(
                'site.city',
                'trx.site_id',
                'site.address',
                'trx.due_date',
                'trx.trx_date',
                'trx.trx_class',
                'trx.trx_number',
                'site.site_code',
                'site.site_name',
                'trx.customer_id',
                'trx.currency_code',
                'trx.transaction_id',
                'trx.total_amount as amount',
            )
            ->where('trx.site_id', $site_id)
            ->where('trx.trx_class', 'INV')
            ->where('trx.salesrep_id', 1)
            ->whereDate('trx.due_date', '<=', $today)
            ->get();
    }
}
