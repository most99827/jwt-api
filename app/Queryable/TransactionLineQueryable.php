<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final readonly class TransactionLineQueryable
{
    public function transactionLines(int $siteId,?int $transactionId = null): Collection
    {
        return DB::table($transactionId ? 'v_available_product_ref_return' : 'v_available_product_unref_return')
            ->where('site_id',$siteId)
            ->when($transactionId, function ($query, $transactionId) {
                $query->where('transaction_id', $transactionId);
            })->get();
    }
}
