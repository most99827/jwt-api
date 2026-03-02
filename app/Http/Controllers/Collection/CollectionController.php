<?php

namespace App\Http\Controllers\Collection;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Payment\PaymentService;
use App\Services\HelperClasses\ApiResponse;
use App\Actions\Collection\CollectionPaymentAction;
use App\Repositories\Collections\CollectionRepository;
use App\Http\Requests\Collections\CollectionPaymentRequest;

class CollectionController extends Controller
{
    public function getCollectionData(
        $site_id,
        CollectionRepository $collectionRepository,
        PaymentService $paymentService
    ): JsonResponse {
        return ApiResponse::sendResponse(
            data:[
            'collections' => $collectionRepository->getCollectionsSite($site_id),
            'payment_methods' => $paymentService->loadPaymentMethods()
            ],
            message: ___('Data fetched Successfully')
        );
    }

    public function pay(CollectionPaymentAction $action, CollectionPaymentRequest $request)
    {
        $insertedRows = $action($request->validated());
        return ApiResponse::sendResponse(
            data: ['inserted_rows' => $insertedRows],
            message: ___('Successfully collected :insertedRows payments', ['insertedRows' => $insertedRows])
        );
    }
}
