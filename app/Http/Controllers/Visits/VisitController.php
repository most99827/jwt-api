<?php

declare(strict_types=1);

namespace App\Http\Controllers\Visits;

use App\Queryable\SalesRouteQueryable;
use App\Queryable\CustomerSiteQueryable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Visit\StartVisitRequest;
use App\Actions\Visit\StartVisitAction;

class VisitController extends Controller
{
    public function getSalesRoutes(SalesRouteQueryable $salesRouteQueryable): JsonResponse
    {
        return $this->sendResponse(data: $salesRouteQueryable->salesRouteActiveForSalesRep());
    }

    public function getCustomerInfo(CustomerSiteQueryable $customerSiteQueryable, $siteId): JsonResponse
    {
        return $this->sendResponse(data: $customerSiteQueryable->getCustomerInfo(siteId: (int)$siteId));
    }

    public function start(StartVisitAction $startVisitAction, StartVisitRequest $request): JsonResponse
    {
        $startDate = $startVisitAction->execute($request->validated());
        return $this->sendResponse(data: ['begin_date' => $startDate]);
    }
}
