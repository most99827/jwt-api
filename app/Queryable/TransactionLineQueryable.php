<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final readonly class TransactionLineQueryable
{

    public function transactionLines(int $siteId, ?int $transactionId = null): Collection
    {
        return $transactionId
            ? $this->referencedLines($siteId, $transactionId)
            : $this->unreferencedLines($siteId);
    }

    private function referencedLines(int $siteId, int $transactionId): Collection
    {
        $refColumns = [
            'customer_id',
            'site_id',
            'trx_line_id',
            'unit_price',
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
            'price_list_id',
        ];

        $inner = DB::table('v_available_product_ref_return')
            ->leftJoin('v_available_product_unref_return', function ($join) {
                $join->on('v_available_product_unref_return.site_id', '=', 'v_available_product_ref_return.site_id')
                    ->on('v_available_product_unref_return.product_id', '=', 'v_available_product_ref_return.product_id');
            })
            ->select(array_merge(
                array_map(fn($col) => "v_available_product_ref_return.{$col}", $refColumns),
                [
                    DB::raw("
                    CASE
                        WHEN v_available_product_unref_return.available_to_return < v_available_product_ref_return.available_to_return
                             AND v_available_product_unref_return.available_to_return >= 0
                        THEN v_available_product_unref_return.available_to_return
                        ELSE v_available_product_ref_return.available_to_return
                    END AS available_to_return
                "),
                ]
            ))
            ->where('v_available_product_ref_return.site_id', $siteId)
            ->where('v_available_product_ref_return.transaction_id', $transactionId);

        return DB::query()
            ->fromSub($inner, 'sub')
            ->where('available_to_return', '>', 0)
            ->get();
    }

    private function unreferencedLines(int $siteId): Collection
    {
        return DB::table('v_available_product_unref_return')
            ->where('site_id', $siteId)
            ->where('available_to_return', '>', 0)
            ->get();
    }
}
