<?php

declare(strict_types=1);

namespace App\Http\Controllers\Return;

use App\Actions\ReturnItemReferencedAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Throwable;

class ReturnItemController extends Controller
{
    /**
     * @throws Throwable
     */
    public function __invoke(ReturnItemReferencedAction $returnItemReferencedAction): JsonResponse
    {
        $returnItemReferencedAction->handle(data: request()->all());
        return $this->sendResponse(data: request()->all());
    }
}
