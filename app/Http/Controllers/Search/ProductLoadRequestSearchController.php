<?php

declare(strict_types=1);

namespace App\Http\Controllers\Search;

use Illuminate\Database\Eloquent\Collection;
use App\Services\HelperClasses\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\ProductView;

class ProductLoadRequestSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        return ApiResponse::sendResponse(data: [
            'products' => $this->query($request)
        ]);
    }

    private function query(Request $request): Collection
    {
        return ProductView::query()
            ->where('warehouse_id', auth()->user()->van->warehouse_id)
            ->whereAny([
                'product_code',
                'product_name'
            ], 'like', '%' . $request->get('search') . '%')
            ->take(100)
            ->get();
    }
}
