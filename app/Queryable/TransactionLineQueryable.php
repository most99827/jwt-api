<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final readonly class TransactionLineQueryable
{
    public function transactionLines(?int $transactionId = null): Collection
    {
        //return DB::table('v_fs_transaction_lines')->select([
        //            DB::raw($transactionId ? 'trx_line_id' : '0 as trx_line_id'),
        //            'transaction_id',
        //            'quantity',
        //            'product_id',
        //            'product_name',
        //            'product_code',
        //            'conversion_rate',
        //            'inv_category',
        //            'prim_uom_id',
        //            'to_uom_id',
        //            'to_uom_code',
        //            'from_uom_id',
        //            'from_uom_code',
        //            'uom_id',
        //            'uom_code',
        //            DB::raw('SUM(available_to_return) as available_to_return'),
        //        ])
        //            ->when($transactionId, function ($query, $transactionId) {
        //                $query->where('transaction_id', $transactionId);
        //            })
        //            ->groupBy(array_filter([
        //                $transactionId ? 'trx_line_id' : null,  // Only include if $transactionId exists
        //                'transaction_id',
        //                'quantity',
        //                'product_id',
        //                'product_name',
        //                'product_code',
        //                'conversion_rate',
        //                'inv_category',
        //                'prim_uom_id',
        //                'to_uom_id',
        //                'to_uom_code',
        //                'from_uom_id',
        //                'from_uom_code',
        //                'uom_id',
        //                'uom_code',
        //            ]))
        //            ->having(DB::raw('SUM(available_to_return)'), '>', 0)
        //            ->get();

        return DB::table('v_fs_transaction_lines')->select([
            DB::raw($transactionId ? 'trx_line_id' : '0 as trx_line_id'),
            'transaction_id',
            'quantity',
            'product_id',
            'product_name',
            'product_code',
            'conversion_rate',
            'inv_category',
            'prim_uom_id',
            'to_uom_id',
            'to_uom_code',
            'from_uom_id',
            'from_uom_code',
            'uom_id',
            'uom_code',
            DB::raw('SUM(available_to_return) as available_to_return'),
        ])
            ->when($transactionId, function ($query, $transactionId) {
                $query->where('transaction_id', $transactionId);
            })
            ->groupBy([
                'trx_line_id',
                'transaction_id',
                'quantity',
                'product_id',
                'product_name',
                'product_code',
                'conversion_rate',
                'inv_category',
                'prim_uom_id',
                'to_uom_id',
                'to_uom_code',
                'from_uom_id',
                'from_uom_code',
                'uom_id',
                'uom_code',
            ])
            ->having(DB::raw('SUM(available_to_return)'), '>', 0)
            ->get();
    }
}
