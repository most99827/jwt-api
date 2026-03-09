<?php

namespace App\Http\Controllers\Collection;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Payment\PaymentService;
use App\Services\HelperClasses\ApiResponse;
use App\Services\Location\LocationValidation;
use App\Queryable\CustomerLocationBySiteQueryable;
use App\Actions\Collection\CollectionPaymentAction;
use App\Repositories\Collections\CollectionRepository;
use App\Http\Requests\Collections\CollectionPaymentRequest;

class CollectionController extends Controller
{
    public function getCollectionData(
        $site_id,
        CollectionRepository $collectionRepository,
        PaymentService $paymentService
    ): JsonResponse
    {
        return ApiResponse::sendResponse(
            data: [
                'collections' => $collectionRepository->getCollectionsSite($site_id),
                'site_location' => $collectionRepository->getLocationSite($site_id),
                'payment_methods' => $paymentService->loadPaymentMethods()
            ],
            message: ___('Data fetched Successfully')
        );
    }

    public function pay(CollectionPaymentAction $action, CollectionPaymentRequest $request, LocationValidation $locationValidation, CustomerLocationBySiteQueryable $customerLocationBySiteQueryable)
    {
        if (config('location.service_active')) {
            $customerSite = $customerLocationBySiteQueryable->firstOrFail(siteId: $request->integer('site_id'));
            if (
                !$locationValidation->isWithinGeofence(
                    salespersonLat: $request->validated('salesperson_lat'),
                    salespersonLon: $request->validated('salesperson_lon'),
                    customerLat: $customerSite->getAttribute('latitude'),
                    customerLon: $customerSite->getAttribute('longitude')
                )
            ) {
                return $this->jsonErrorResponse(errors: ___('Your Location is not within geofence of customer!'));
            }
        }
        $insertedRows = $action($request->validated());
        return ApiResponse::sendResponse(
            data: ['inserted_rows' => $insertedRows],
            message: ___('Successfully collected :insertedRows payments', ['insertedRows' => $insertedRows])
        );
    }
}
