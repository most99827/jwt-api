<?php

namespace App\Http\Controllers;

use App\Services\HelperClasses\ApiResponse;
use Illuminate\Http\JsonResponse;
use App\Services\ManageLoadRequest\ConfirmLoadRequestService;

class ManageLoadRequestController extends Controller
{
    protected $confirmLoadRequestService;

    public function __construct(ConfirmLoadRequestService $confirmLoadRequestService)
    {
        $this->confirmLoadRequestService = $confirmLoadRequestService;
    }

    public function getLoadRequestProducts($request_id): JsonResponse
    {
        return ApiResponse::sendResponse(
            data: [
                'loadRequestProducts' => $this->confirmLoadRequestService->getLoadRequestProducts($request_id),
            ],
            message: 'success'
        );
    }
}
