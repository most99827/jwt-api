<?php

declare(strict_types=1);

namespace App\Http\Controllers\Visits;

use App\Queryable\SalesRouteQueryable;
use App\Queryable\CustomerSiteQueryable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Visit\StartVisitRequest;
use App\Http\Requests\Visit\EndVisitRequest;
use App\Actions\Visit\StartVisitAction;
use App\Actions\Visit\EndVisitAction;
use Illuminate\Http\Request;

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

    public function getDetails(CustomerSiteQueryable $customerSiteQueryable, $siteId, Request $request): JsonResponse
    {
        if ($request->tab === 'summary') {
            return $this->sendResponse(data: $customerSiteQueryable->getVisitSummary(siteId: (int)$siteId));
        } else if ($request->tab === 'history') {
            return $this->sendResponse(data: $customerSiteQueryable->getVisitHistory(siteId: (int)$siteId));
        }

        return $this->sendResponse(data: [
            'summary' => $customerSiteQueryable->getVisitSummary(siteId: (int)$siteId),
            'history' => $customerSiteQueryable->getVisitHistory(siteId: (int)$siteId)
        ]);
    }

    public function start(StartVisitAction $startVisitAction, StartVisitRequest $request): JsonResponse
    {
        $startDate = $startVisitAction->execute(data: $request->validated());
        return $this->sendResponse(data: ['begin_date' => $startDate]);
    }

    public function end(EndVisitAction $startVisitAction, EndVisitRequest $request): JsonResponse
    {
        $startVisitAction->execute(siteId: (int)$request->validated()['site_id']);
        return $this->sendResponse();
    }
}
