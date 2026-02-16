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
use App\Repositories\Visit\VisitRepository;
use App\Http\Requests\Visit\SaveActivityRequest;
use App\Services\Visit\SaveVisitActivity;
use App\Enums\VisitActivity;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function getSalesRoutes(SalesRouteQueryable $salesRouteQueryable, CustomerSiteQueryable $customerSiteQueryable): JsonResponse
    {
        return $this->sendResponse(data: [
            'sales_routes' => $salesRouteQueryable->salesRouteActiveForSalesRep(),
            'active_visit' => $customerSiteQueryable->getActiveVisit(),
            'counter_data' => $customerSiteQueryable->counter()
        ]);
    }

    public function loadStartPage(CustomerSiteQueryable $customerSiteQueryable, VisitRepository $visitRepository, $siteId): JsonResponse
    {
        return $this->sendResponse(data: [
            'customer_info' => $customerSiteQueryable->getCustomerInfo(siteId: (int)$siteId),
            'sales_activities' => $visitRepository->getSalesActivities()
        ]);
    }

    public function getDetails(CustomerSiteQueryable $customerSiteQueryable, $siteId, Request $request): JsonResponse
    {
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

    public function saveActivity(SaveActivityRequest $request): JsonResponse
    {
        SaveVisitActivity::execute(
            siteId: (int)$request->validated()['site_id'],
            activityCode: VisitActivity::from($request->validated()['activity_code']),
            moduleId: null
        );
        return $this->sendResponse(message: 'Activity saved successfully');
    }

    public function checkActive(CustomerSiteQueryable $customerSiteQueryable): JsonResponse
    {
        $activeVisit = $customerSiteQueryable->getActiveVisit();
        return $this->sendResponse(data: ['active_visit' => $activeVisit]);
    }


    public function counter(CustomerSiteQueryable $customerSiteQueryable): JsonResponse
    {
        $data = $customerSiteQueryable->counter();
        return $this->sendResponse(data: $data);
    }
}
