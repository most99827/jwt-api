<?php

namespace App\Http\Controllers\Payment;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Payment\PaymentService;
use App\Services\HelperClasses\ApiResponse;
use App\Actions\Collection\CollectionPaymentAction;
use App\Http\Requests\Collections\CollectionPaymentRequest;

class PaymentController extends Controller
{
    public function getPaymentMethods(PaymentService $paymentService): JsonResponse
    {

        return ApiResponse::sendResponse(
            data: $paymentService->loadPaymentMethods(),
            message: "Data fetched Successfully"
        );
    }

    public function pay(CollectionPaymentAction $action, CollectionPaymentRequest $request)
    {
        $insertedRows = $action($request->validated());
        return ApiResponse::sendResponse(
            data: ['inserted_rows' => $insertedRows],
            message: "Successfully collected $insertedRows payments"
        );
    }
}
