<?php

namespace App\Http\Controllers\Search;

use App\Http\Controllers\Controller;
use App\Models\VanStock;
use App\Services\HelperClasses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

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
        $user = auth('api')->user()?->salesrep_id;
        $searchTerm = strtoupper($request->get('search'));

        return DB::table('v_van_stock as vs')
            ->where('vs.salesrep_id', $user)
            ->where('vs.item_status', 'Active')
            ->where(function ($q) use ($searchTerm) {
                $q->whereRaw('vs.product_code LIKE ?', ["%{$searchTerm}%"]);
            })
            ->get();
    }
}
