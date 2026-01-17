<?php

namespace App\Services\ManageLoadRequest;

use App\Constants\LoadRequests\LoadRequestsConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ConfirmLoadRequestService
{
    public function getLoadRequestProducts(int $requestId): Collection
    {
        $eachUomId = LoadRequestsConstants::EACH_UOM;

        $query1 = DB::table('fs_request_lines as rl')
            ->select(
                'r.request_num',
                'r.request_date',
                'r.status as request_status',
                'p.product_code',
                'p.product_name',
                'p.inv_category',
                'rl.quantity',
                'rl.line_id',
                'rl.product_id',
                DB::raw("CASE
                    WHEN p.prim_uom_id = u.from_uom_id THEN u.from_uom_code
                    ELSE u.to_uom_code
                END as primary_uom"),
                DB::raw("CASE
                    WHEN COALESCE(p.sec_uom_id, {$eachUomId}) = u.to_uom_id THEN u.to_uom_code
                    ELSE u.from_uom_code
                END as secondary_uom"),
                'u.from_uom_code',
                'u.from_uom_id',
                'u.conversion_rate',
                'u.to_uom_code',
                'u.to_uom_id'
            )
            ->join('fs_requests as r', 'rl.request_id', '=', 'r.request_id')
            ->join('fs_i_lkp_products as p', function ($join) use ($requestId) {
                $join->on('rl.product_id', '=', 'p.product_id')
                    ->on('r.warehouse_id', '=', 'p.warehouse_id');
            })
            ->join('fs_i_lkp_uom_convers as u', function ($join) use ($eachUomId) {
                $join->on('p.prim_uom_id', '=', 'u.from_uom_id')
                    ->on('p.product_id', '=', 'u.product_id')
                    ->on(DB::raw("COALESCE(p.sec_uom_id, {$eachUomId})"), '=', 'u.to_uom_id');
            })
            ->where('rl.request_id', $requestId);

        $query2 = DB::table('fs_request_lines as rl')
            ->select(
                'r.request_num',
                'r.request_date',
                'r.status as request_status',
                'p.product_code',
                'p.product_name',
                'p.inv_category',
                'rl.quantity',
                'rl.line_id',
                'rl.product_id',
                DB::raw("CASE
                    WHEN p.prim_uom_id = u.from_uom_id THEN u.from_uom_code
                    ELSE u.to_uom_code
                END as primary_uom"),
                DB::raw("CASE
                    WHEN COALESCE(p.sec_uom_id, {$eachUomId}) = u.to_uom_id THEN u.to_uom_code
                    ELSE u.from_uom_code
                END as secondary_uom"),
                'u.from_uom_code',
                'u.from_uom_id',
                'u.conversion_rate',
                'u.to_uom_code',
                'u.to_uom_id'
            )
            ->join('fs_requests as r', 'rl.request_id', '=', 'r.request_id')
            ->join('fs_i_lkp_products as p', function ($join) use ($requestId) {
                $join->on('rl.product_id', '=', 'p.product_id')
                    ->on('r.warehouse_id', '=', 'p.warehouse_id');
            })
            ->join('fs_i_lkp_uom_convers as u', function ($join) use ($eachUomId) {
                $join->on('p.prim_uom_id', '=', 'u.to_uom_id')
                    ->on('p.product_id', '=', 'u.product_id')
                    ->on(DB::raw("COALESCE(p.sec_uom_id, {$eachUomId})"), '=', 'u.from_uom_id');
            })
            ->where('rl.request_id', $requestId);

        return $query1->unionAll($query2)
            ->orderBy('product_code')
            ->get();
    }
}
