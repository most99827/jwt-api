<?php declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LoadRequest\LoadRequestStore;
    use App\Actions\CreateLoadRequestAction;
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
        $createLoadRequestAction->handle($loadRequestStore->validated());
        return $this->sendResponse();
    }
}
