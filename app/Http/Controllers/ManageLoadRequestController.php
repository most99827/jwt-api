<?php

namespace App\Http\Controllers;

use App\Services\HelperClasses\ApiResponse;
use Illuminate\Http\JsonResponse;
use App\Services\ManageLoadRequest\ConfirmLoadRequestService;
use Illuminate\Http\Request;

class ManageLoadRequestController extends Controller
{
    protected $confirmLoadRequestService;
    public function __construct(ConfirmLoadRequestService $confirmLoadRequestService)
    {
        $this->confirmLoadRequestService = $confirmLoadRequestService;
    }

    public function getLoadRequestProducts(Request $request): JsonResponse
    {
        $requestId = $request->query('request_id');
        return ApiResponse::sendResponse(
            data: [
                'loadRequestProducts' =>
                    $this->confirmLoadRequestService->getLoadRequestProducts($requestId),
            ],
            message: 'success'
        );
    }
}
