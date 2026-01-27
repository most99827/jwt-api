<?php declare(strict_types=1);

namespace App\Http\Controllers\SalesRoute;

use App\Queryable\SalesRouteQueryable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class SalesRouteController extends Controller
{
    public function __invoke(SalesRouteQueryable $salesRouteQueryable): JsonResponse
    {
        return $this->sendResponse(data: [
            'sales_routes' => $salesRouteQueryable->salesRouteActiveForSalesRep(),
        ]);
    }
}
