<?php declare(strict_types=1);

namespace App\Http\Controllers\Search;

use App\Services\HelperClasses\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductLoadRequestSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        return ApiResponse::sendResponse(data: [
            'products' => $this->query($request)
        ]);
    }

    private function query(Request $request)
    {
        //auth()->user()->van->warehouse_id;
        return Product::query()->select(
            'fs_i_lkp_products.product_id',
            'fs_i_lkp_products.product_name',
            'fs_i_lkp_products.product_code',
            'fs_i_lkp_products.inv_category',
            'fs_i_lkp_products.prim_uom_id',
            'fs_i_lkp_products.sec_uom_id',
            'prim_uom.uom_name as uom_name_prime',
            'prim_uom.uom_id as uom_id_prime',
            'sec_uom.uom_name as uom_name_sec',
            'sec_uom.uom_id as uom_id_sec'
        )
            ->leftJoin('fs_i_lkp_uoms as prim_uom', function ($join) {
                $join->on('fs_i_lkp_products.prim_uom_id', '=', 'prim_uom.uom_id');
            })
            ->leftJoin('fs_i_lkp_uoms as sec_uom', function ($join) {
                $join->on('fs_i_lkp_products.sec_uom_id', '=', 'sec_uom.uom_id');
            })
            ->whereAny([
                'product_code',
                'product_name'
            ], 'like', '%'.$request->get('search').'%')
            ->take(50)
            ->get();
    }
}
