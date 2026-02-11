<?php

declare(strict_types=1);

namespace App\Http\Controllers\LoadRequest;

use App\Http\Requests\LoadRequest\LoadRequestStore;
use App\Actions\CreateLoadRequestAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Throwable;

class LoadRequestController extends Controller
{
    /**
     * @throws Throwable
     */
    public function store(
        LoadRequestStore $loadRequestStore,
        CreateLoadRequestAction $createLoadRequestAction
    ): JsonResponse {
        return $this->sendResponse(data: [
            'requestId' => $createLoadRequestAction->handle(data: $loadRequestStore->validated())
        ]);
    }
}
