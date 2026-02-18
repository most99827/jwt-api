<?php

namespace App\Http\Controllers\Visits;

use App\Http\Controllers\Controller;
use App\Services\HelperClasses\ApiResponse;
use App\Services\VisitTemp\VisitService;
use Illuminate\Http\JsonResponse;

class VisitTempController extends Controller
{
    public function __construct(private VisitService $service)
    {
    }
    public function showVisit($visitId): JsonResponse
    {
        try {
            $visit = $this->service->find($visitId);
            if (!$visit) {
                return ApiResponse::sendResponse(
                    message: 'Visit Not Found',
                    code: 404
                );
            }
            return ApiResponse::sendResponse(
                data: $visit,
                message: 'request processed successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                message: $e->getMessage(),
                code: 404
            );
        }
    }

    public function showOrder($orderId): JsonResponse
    {
        try {
            $order = $this->service->findOrderVisit($orderId);
            if (! $order) {
                ApiResponse::sendResponse(
                    message: 'Order Not Found',
                    code: 404
                );
            }
            return ApiResponse::sendResponse(
                data: $order,
                message: 'request processed successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                message: $e->getMessage(),
                code: 404
            );
        }
    }

    public function showReturnOrder($orderId): JsonResponse
    {
        try {
            $orderReturn = $this->service->findReturnOrderVisit($orderId);
            if (! $orderReturn) {
                return ApiResponse::sendResponse(
                    message: 'Order Return Not Found',
                    code: 404
                );
            }
            return ApiResponse::sendResponse(
                data: $orderReturn,
                message: 'request processed successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                message: $e->getMessage(),
                code: 404
            );
        }
    }

    public function showCollection($orderId): JsonResponse
    {
        try {
            $collection = $this->service->findCollectionVisit($orderId);
            if (! $collection) {
                return ApiResponse::sendResponse(
                    message: 'Collection Not Found',
                    code: 404
                );
            }
            return ApiResponse::sendResponse(
                data: $collection,
                message: 'request processed successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                message: $e->getMessage(),
                code: 404
            );
        }
    }
}
