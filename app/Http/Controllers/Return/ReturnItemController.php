<?php

declare(strict_types=1);

namespace App\Http\Controllers\Return;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ReturnItemController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return $this->sendResponse(data: [
            'request' => request()->all(),
        ]);
    }
}
