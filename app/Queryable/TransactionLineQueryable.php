<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\TransactionLine;

final readonly class TransactionLineQueryable
{
    public function transactionLines(?int $transactionId = null): Collection
    {
        return TransactionLine::distinct()
            ->select([
                'fs_transaction_lines.trx_line_id',
                'fs_transaction_lines.transaction_id',
                'fs_transaction_lines.quantity',
                'v_products.product_id',
                'v_products.product_name',
                'v_products.product_code',
                'v_products.conversion_rate',
                'v_products.inv_category',
                'v_products.prim_uom_id',
                'v_products.to_uom_id',
                'v_products.to_uom_code',
                'v_products.from_uom_id',
                'v_products.from_uom_code',
                'fs_i_lkp_uoms.uom_id',
                'fs_i_lkp_uoms.uom_code',
                DB::raw('fs_transaction_lines.quantity - COALESCE(returned_data.returned_qty, 0) AS available_to_return')
            ])
            ->leftJoin(DB::raw('(SELECT ref_invoice_line_id, SUM(ordered_quantity) as returned_qty 
                                 FROM fs_sales_order_lines 
                                 GROUP BY ref_invoice_line_id) returned_data'),
                'returned_data.ref_invoice_line_id', '=', 'fs_transaction_lines.trx_line_id')
            ->join('fs_i_lkp_uoms', 'fs_i_lkp_uoms.uom_id', '=', 'fs_transaction_lines.uom_id')
            ->join('v_products', function ($join) {
                $join->on('fs_transaction_lines.product_id', '=', 'v_products.product_id')
                    ->on('fs_transaction_lines.warehouse_id', '=', 'v_products.warehouse_id');
            })
            ->when($transactionId, function ($query, $transactionId) {
                $query->where('fs_transaction_lines.transaction_id', $transactionId);
            })
            ->whereRaw('fs_transaction_lines.quantity > COALESCE(returned_data.returned_qty, 0)')
            ->get();
    }
}
