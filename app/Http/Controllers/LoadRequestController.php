<?php declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LoadRequest\LoadRequestStore;
use App\Services\HelperClasses\ApiResponse;
use App\Actions\CreateLoadRequestAction;
use Illuminate\Http\JsonResponse;

class LoadRequestController extends Controller
{
    public function store(LoadRequestStore $loadRequestStore,CreateLoadRequestAction $createLoadRequestAction): JsonResponse
    {
        dd($loadRequestStore->validated());
        return ApiResponse::sendResponse();
    }
}
