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
        return Product::query()->select('product_id','product_name','product_code','inv_category')
            ->whereAny([
            'product_code',
            'product_name'
        ],'like','%'.$request->get('search').'%')->take(10)->get();
    }
}
