<?php

namespace App\Http\Controllers\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    protected function sendResponse(
        array|object $data = [],
        string $message = __('Request Processed Successfully'),
        int $code = 200,
        array $headers = [],
    ): JsonResponse {
        return response()->json([
            'success' => $code < 300,
            'status_code' => $code,
            'message' => $message,
            'data' => $data,
        ], $code)
        ->withHeaders($headers);
    }
}
