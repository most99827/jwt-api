<?php

declare(strict_types=1);

namespace App\Http\Controllers\ProductUnloadRequest;

use App\Enums\SourceCode;
use App\Http\Requests\LoadRequest\LoadRequestStore;
use App\Actions\CreateLoadRequestAction;
use App\Http\Controllers\Controller;
use App\Models\Views\VantSockView;
use Illuminate\Http\JsonResponse;
use App\Models\UomConversion;
use App\Models\Lookups;
use Throwable;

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
        $createLoadRequestAction->handle(data: $request->validated(), isUnLoadRequest: true);
        return $this->sendResponse(message: __('Requested Successfully'));
    }
}
