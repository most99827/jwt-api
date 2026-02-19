<?php

declare(strict_types=1);

namespace App\Http\Controllers\ProductUnloadRequest;

use Throwable;
use App\Models\Lookups;
use App\Enums\SourceCode;
use Illuminate\Http\JsonResponse;
use App\Models\Views\VantSockView;
use App\Http\Controllers\Controller;
use App\Actions\CreateLoadRequestAction;
use App\Http\Requests\LoadRequest\LoadRequestStore;

class ProductUnloadRequestController extends Controller
{
    public function getUnloadRequestsData(): JsonResponse
    {
        return $this->sendResponse(data: [
            'return_reason' => Lookups::lookupType('ORDER_RETURN_REASON')->get(),
            'products' => VantSockView::forSalesRep()->available()->get(),
            'source_code' => SourceCode::cases(),
        ]);
    }

    /**
     * @throws Throwable
     */
    public function submitUnloadRequest(
        LoadRequestStore $request,
        CreateLoadRequestAction $createLoadRequestAction
    ): JsonResponse {
        return $this->sendResponse(data: [
            'requestId' => $createLoadRequestAction->handle(data: $request->validated(), isUnLoadRequest: true),
        ]);
    }
}
