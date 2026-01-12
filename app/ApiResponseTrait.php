<?php

namespace App;

trait ApiResponseTrait
{
    protected function sendResponse(
        array|object $data = [],
        string $message = 'Request Processed Successfully',
        int $code = 200,
        array $headers = [],
        array $cookies = []
    ) {
        return response()->json([
            'success' => $code < 300,
            'status_code' => $code,
            'message' => $message,
            'data' => $data,
        ], $code)
        ->withHeaders($headers)
        ->withCookie($cookies);
    }
}
