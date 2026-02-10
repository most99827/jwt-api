<?php

declare(strict_types=1);

namespace App\Http\Controllers\Return;

use App\Http\Requests\Return\ReturnReferencedRequest;
use App\Actions\ReturnItemReferencedAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Throwable;

class ReturnItemController extends Controller
{
    /**
     * @throws Throwable
     */
    public function __invoke(ReturnReferencedRequest $returnReferencedRequest,ReturnItemReferencedAction $returnItemReferencedAction): JsonResponse
    {
        $returnItemReferencedAction->handle(data: $returnReferencedRequest->validated());
        return $this->sendResponse(message: 'Return item referenced successfully');
    }
}
