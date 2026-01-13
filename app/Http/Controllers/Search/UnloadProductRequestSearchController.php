<?php

namespace App\Http\Controllers\Search;

use App\Http\Controllers\Controller;
use App\Models\VanStock;
use App\Services\HelperClasses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Collection;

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
                'filuc.FROM_UOM_CODE',
                'filuc.TO_UOM_CODE',
                'filuc.CONVERSION_RATE'
            )
            ->join('FS_I_LKP_UOM_CONVERS as filuc', function ($join) {
                $join->on('filuc.PRODUCT_ID', '=', 'fs_van_stock.PRODUCT_ID')
                    ->on('filuc.FROM_UOM_ID', '=', 'fs_van_stock.PRIM_UOM_ID')
                    ->on('filuc.TO_UOM_ID', '=', 'fs_van_stock.SEC_UOM_ID');
            })
            ->with(['product' => function ($query) {
                $query->select('product_id', 'product_name', 'product_code', 'inv_category');
            }])
            ->where(function ($q) use ($searchTerm) {
                $q->whereRaw('fs_van_stock.source_code LIKE ?', ["%{$searchTerm}%"]);
            })
            ->take(10)
            ->get();
    }
}
