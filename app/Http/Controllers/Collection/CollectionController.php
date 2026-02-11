<?php

namespace App\Http\Controllers\Collection;

use App\Actions\Collection\CollectionPaymentAction;
use App\Http\Requests\Collections\CollectionPaymentRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\HelperClasses\ApiResponse;
use App\Repositories\Collections\CollectionRepository;

class CollectionController extends Controller
{
    public function getCustomersSite($site_id, CollectionRepository $collectionRepository)
    {
        return ApiResponse::sendResponse(
            data: $collectionRepository->getCollectionsSite($site_id),
            message: "Data fetched Successfully"
        );
    }

    /**
     * @throws \Throwable
     */
    public function collectPayment(CollectionPaymentAction $action, CollectionPaymentRequest $request)
    {
        $insertedRows = $action($request->validated());
        return ApiResponse::sendResponse(
            data: ['inserted_rows' => $insertedRows],
            message: "Successfully collected $insertedRows payments"
        );
    }
}
