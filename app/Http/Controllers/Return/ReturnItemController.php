<?php

declare(strict_types=1);

namespace App\Http\Controllers\Return;

use App\Queryable\CustomerLocationBySiteQueryable;
use App\Http\Requests\Return\ReturnItemRequest;
use App\Services\Location\LocationValidation;
use App\Actions\Return\ReturnItemAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Throwable;

class ReturnItemController extends Controller
{
    /**
     * @throws Throwable
     */
    public function __invoke(
        ReturnItemRequest $returnItemRequest,
        ReturnItemAction $returnItemAction,
        LocationValidation $locationValidation,
        CustomerLocationBySiteQueryable $customerLocationBySiteQueryable
    ): JsonResponse {

        if (config('location.service_active')) {
            $customerSite = $customerLocationBySiteQueryable->firstOrFail(siteId: $returnItemRequest->integer('site_id'));
            if (!$locationValidation->isWithinGeofence(salespersonLat: $returnItemRequest->validated('salesperson_lat'),salespersonLon: $returnItemRequest->validated('salesperson_lon'), customerLat: $customerSite->getAttribute('latitude'), customerLon: $customerSite->getAttribute('longitude')))
            return $this->jsonErrorResponse(errors: ___('Your Location is not within geofence of customer!'),statusCode: 422);
        }

        $returnItemAction->handle(data: $returnItemRequest->validated());

        return $this->sendResponse(message: ___('Items Returned Successfully'));
    }
}
