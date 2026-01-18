<?php

namespace App\Http\Controllers\LoadRequest;

use App\Http\Controllers\Controller;
use App\Services\HelperClasses\ApiResponse;
use App\Services\ManageLoadRequest\ConfirmLoadRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ManageLoadRequestController extends Controller
{
    protected $confirmLoadRequestService;

    public function __construct(ConfirmLoadRequestService $confirmLoadRequestService)
    {
        $this->confirmLoadRequestService = $confirmLoadRequestService;
    }

    public function getLoadRequestProducts(Request $request, $request_id): JsonResponse
    {
        $type = $request->get('type', 'LOAD');
        return ApiResponse::sendResponse(
            data: [
                'loadRequestProducts' => $this->confirmLoadRequestService->getLoadRequestProducts($request_id, $type),
            ],
            message: 'success'
        );
    }
}
