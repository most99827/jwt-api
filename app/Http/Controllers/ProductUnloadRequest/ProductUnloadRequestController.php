<?php

namespace App\Http\Controllers\ProductUnloadRequest;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoadRequest\LoadRequestStore;
use App\Models\Lookups;
use App\Models\UomConversion;
use App\Services\HelperClasses\ApiResponse;
use App\Services\Inventory\ViewLinesService;
use App\Services\UnLoadRequest\UnLoadRequestService;
use Illuminate\Http\JsonResponse;

class ProductUnloadRequestController extends Controller
{
    public function getReturnReasons(): JsonResponse
    {
        return ApiResponse::sendResponse(data: [
            'return_reason' => Lookups::lookupType('ORDER_RETURN_REASON')->get(),
        ]);
    }

    public function getProductUoms($productId): JsonResponse
    {
        return apiResponse::sendResponse(data: [
            'available_uom' => UomConversion::getUniqueUomsForProduct($productId),
        ], message: 'success');
    }

    public function submitUnloadRequest(LoadRequestStore $request, UnLoadRequestService $service): JsonResponse
    {
        $service->execute($request->validated());
        return ApiResponse::sendResponse(message: __('Requested Successfully'));
    }

    public function getLines($requestId): JsonResponse
    {
        return $this->sendResponse(
            data: ['lines' => ViewLinesService::get(requestId: $requestId)],
            message: 'Data found successfully'
        );
    }
}
