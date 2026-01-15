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

        return DB::table('fs_request_lines')
            ->select(
                'fs_requests.request_num',
                'fs_requests.request_date',
                'fs_requests.status as request_status',
                'fs_i_lkp_products.product_code',
                'fs_i_lkp_products.product_name',
                'fs_i_lkp_products.inv_category',
                'fs_request_lines.quantity',
                'prim_uom.uom_name as primary_uom',
                DB::raw("COALESCE(sec_uom.uom_name, 'EACH') as secondary_uom"),
                DB::raw("COALESCE(fs_i_lkp_uom_convers.conversion_rate, 1) as conversion_rate")
            )
            ->join('fs_i_lkp_products', 'fs_request_lines.product_id', '=', 'fs_i_lkp_products.product_id')
            ->leftJoin('fs_requests', 'fs_request_lines.request_id', '=', 'fs_requests.request_id')
            ->leftJoin('fs_i_lkp_uoms as prim_uom', 'fs_i_lkp_products.prim_uom_id', '=', 'prim_uom.uom_id')
            ->leftJoin(
                'fs_i_lkp_uoms as sec_uom',
                DB::raw("COALESCE(fs_i_lkp_products.sec_uom_id, {$eachUomId})"),
                '=',
                'sec_uom.uom_id'
            )
            ->leftJoin('fs_i_lkp_uom_convers', function ($join) use ($eachUomId) {
                $join->on(
                    'fs_i_lkp_uom_convers.from_uom_id',
                    '=',
                    DB::raw("COALESCE(fs_i_lkp_products.sec_uom_id, {$eachUomId})")
                )->on(
                    'fs_i_lkp_uom_convers.to_uom_id',
                    '=',
                    'fs_i_lkp_products.prim_uom_id'
                );
            })
            ->where('fs_request_lines.request_id', $requestId)
            ->distinct('fs_request_lines.product_id')
            ->get();
    }
}
