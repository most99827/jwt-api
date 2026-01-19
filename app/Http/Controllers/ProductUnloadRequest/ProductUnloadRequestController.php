<?php declare(strict_types=1);

namespace App\Http\Controllers\ProductUnloadRequest;

use App\Http\Requests\LoadRequest\LoadRequestStore;
use App\Services\Inventory\ViewLinesService;
use App\Services\HelperClasses\ApiResponse;
use App\Actions\CreateLoadRequestAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\UomConversion;
use App\Models\Lookups;
use Throwable;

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

    /**
     * @throws Throwable
     */
    public function submitUnloadRequest(LoadRequestStore $request, CreateLoadRequestAction $createLoadRequestAction): JsonResponse
    {
        $createLoadRequestAction->handle(data: $request->validated(), isUnloadRequest: true);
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
