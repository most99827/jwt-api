<?php

declare(strict_types=1);

namespace App\Http\Controllers\Visits;

use App\Queryable\SalesRouteQueryable;
use App\Queryable\CustomerSiteQueryable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\Views\VantSockView;

class VisitController extends Controller
{
    public function getSalesRoutes(SalesRouteQueryable $salesRouteQueryable): JsonResponse
    {
        return $this->sendResponse(data: $salesRouteQueryable->salesRouteActiveForSalesRep());
    }

    public function getCustomerInfo(CustomerSiteQueryable $customerSiteQueryable, int $siteId): JsonResponse
    {
        return $this->sendResponse(data: $customerSiteQueryable->getCustomerInfo(siteId: $siteId));
    }

    public function getVanItems(): JsonResponse
    {
        return $this->sendResponse(data: VantSockView::query()
            ->where('prim_quantity', '>', 0)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)->get());
    }
}
