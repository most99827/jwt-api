<?php

namespace App\Http\Controllers\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    public function jsonErrorResponse(
        ?string $message = null,
        $errors = [],
        int $statusCode = 500,
        array $headers = []
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'status_code' => $statusCode,
            'message' => $message ?? ___('an error occurred while processing request'),
            'errors' => [
                'errors' => (array) $errors
            ]
        ], $statusCode)->withHeaders($headers);
    }

    protected function sendResponse(
        array|object $data = [],
        ?string $message = null,
        int $code = 200,
        array $headers = [],
    ): JsonResponse {
        return response()->json([
            'success' => $code < 300,
            'status_code' => $code,
            'message' => $message ?? ___('Request Processed Successfully'),
            'data' => $data,
        ], $code)
            ->withHeaders($headers);
    }
}
