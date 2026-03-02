<?php

declare(strict_types=1);

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Repositories\Inventory\InventoryRepository;

class RequestController extends Controller
{
    public function viewLines($requestId): JsonResponse
    {
        return $this->sendResponse(
            data: ['lines' => InventoryRepository::getRequestLines(requestId: (int)$requestId)],
            message: ___('Data found successfully')
        );
    }
}
