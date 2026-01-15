<?php

namespace App\Http\Controllers\Search;

use App\Http\Controllers\Controller;
use App\Models\VanStock;
use App\Services\HelperClasses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class UnloadProductRequestSearchController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        return ApiResponse::sendResponse(data:[
            'products' => $this->query($request)
        ]);
    }

    private function query(Request $request): Collection
    {
        $user = auth('api')->user()?->user_id;
        Log::info("user::" . $user);
        $searchTerm = strtoupper($request->get('search'));
        return VanStock::query()
            ->select(
                'fs_van_stock.stock_id',
                'fs_van_stock.van_id',
                'fs_van_stock.product_id',
                'fs_van_stock.warehouse_id',
                'fs_van_stock.prim_quantity',
                'fs_van_stock.sec_quantity',
                'fs_van_stock.prim_uom_id',
                'fs_van_stock.sec_uom_id',
                'vp.*'
            )
            ->join('v_products as vp', function ($join) {
                $join->on('vp.product_id', '=', 'fs_van_stock.product_id')
                    ->on('vp.warehouse_id', '=', 'fs_van_stock.warehouse_id');
            })
            ->join('FS_VAN_SALESREPS as fvs', 'fvs.van_id', '=', 'fs_van_stock.van_id')
            ->where('fvs.salesrep_id', '=', $user)
//            ->where('fvs.salesrep_id', '=', 12)
//            ->where(function ($q) use ($searchTerm) {
//                $q->whereRaw('fs_van_stock.source_code LIKE ?', ["%{$searchTerm}%"]);
//            })
            ->get();
    }
}
