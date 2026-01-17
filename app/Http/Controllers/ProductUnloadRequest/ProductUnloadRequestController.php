<?php

namespace App\Http\Controllers\ProductUnloadRequest;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoadRequest\LoadRequestStore;
use App\Http\Requests\LoadRequest\SubmitUnloadRequest;
use App\Models\Lookups;
use App\Models\UomConversion;
use App\Services\HelperClasses\ApiResponse;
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

//    public function submitUnloadRequest(SubmitUnloadRequest $request, UnLoadRequestService $service): JsonResponse
//    {
//        try {
//            $service->execute($request->validated());
//            return ApiResponse::sendResponse(message: __('Requested Successfully'));
//        } catch (\Exception $e) {
//            \Log::error("Unload Request Error: " . $e->getMessage());
//            return ApiResponse::sendResponse(
//                message: "Failed to submit request: " . $e->getMessage(),
//                code: 500
//            );
//        }
//    }
}
