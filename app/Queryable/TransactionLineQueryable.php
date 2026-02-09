<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Database\Eloquent\Collection;
use App\Models\TransactionLine;

class TransactionLineQueryable
{
    public function transactionLines(int $transactionId): Collection
    {
        return TransactionLine::distinct()->where('transaction_id',$transactionId)
            ->select([
                'fs_transaction_lines.trx_line_id',
                'fs_transaction_lines.quantity',

                'v_products.product_id',
                'v_products.product_name',
                'v_products.product_code',
                'v_products.conversion_rate',
                'v_products.inv_category',

                'v_products.prim_uom_id',
                'v_products.prim_uom_id',

                'v_products.to_uom_id',
                'v_products.to_uom_code',

                'v_products.from_uom_id',
                'v_products.from_uom_code',

                'fs_i_lkp_uoms.uom_id',
                'fs_i_lkp_uoms.uom_code',
            ])
            ->join('fs_i_lkp_uoms','fs_i_lkp_uoms.uom_id','=','fs_transaction_lines.uom_id')
            ->join('v_products',function ($join){
                $join->on('fs_transaction_lines.product_id','=','v_products.product_id')
                    ->on('fs_transaction_lines.warehouse_id','=','v_products.warehouse_id');
            })->get();
    }
}
