<?php

declare(strict_types=1);

namespace App\Http\Controllers\Return;

use App\Http\Requests\Return\ReturnItemRequest;
use App\Actions\Return\ReturnItemAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Throwable;

class ReturnItemController extends Controller
{
    /**
     * @throws Throwable
     */
    public function __invoke(ReturnItemRequest $returnItemRequest, ReturnItemAction $returnItemAction): JsonResponse
    {
        $returnItemAction->handle(data: $returnItemRequest->validated());
        return $this->sendResponse(message: ___('Items Returned Successfully'));
    }
}
