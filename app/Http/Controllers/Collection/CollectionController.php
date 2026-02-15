<?php

namespace App\Http\Controllers\Collection;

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
}
