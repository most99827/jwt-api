<?php

declare(strict_types=1);

namespace App\Http\Controllers\ProductUnloadRequest;

use App\Http\Requests\LoadRequest\LoadRequestStore;
use App\Repositories\Inventory\InventoryRepository;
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
        return $this->sendResponse(data: [
            'return_reason' => Lookups::lookupType('ORDER_RETURN_REASON')->get(),
        ]);
    }

    public function getProductUoms($productId): JsonResponse
    {
        return $this->sendResponse(data: [
            'available_uom' => UomConversion::getUniqueUomsForProduct($productId),
        ], message: 'success');
    }

    /**
     * @throws Throwable
     */
    public function submitUnloadRequest(
        LoadRequestStore $request,
        CreateLoadRequestAction $createLoadRequestAction
    ): JsonResponse {
        $createLoadRequestAction->handle(data: $request->validated(), isUnLoadRequest: true);
        return $this->sendResponse(message: __('Requested Successfully'));
    }

    public function getLines($requestId): JsonResponse
    {
        return $this->sendResponse(
            data: ['lines' => InventoryRepository::getRequestLines(requestId: (int)$requestId)],
            message: 'Data found successfully'
        );
    }
}
