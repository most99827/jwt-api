<?php

namespace App\Services\HelperClasses;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApiResponse
{
    public static function rollback($e, string $message = '')
    {
        DB::rollBack();
        self::throw($e, $message ?? ___('Something went wrong! Process not completed'));
    }

    public static function throw($e, string $message = '')
    {
        Log::info($e);
        throw new HttpResponseException(response()->json(['message' => $message ?? ___('Something went wrong! Process not completed')], 500));
    }

    public static function sendResponse(array|object $data = [], string $message = '', int $code = 200)
    {
        return response()->json([
            'success' => $code >= 300 ? false : true,
            'status_code' => $code,
            'message' => $message ?? ___('Request Processed Successfully'),
            'data' => $data,
        ], $code)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Expose-Headers', 'Authorization');
    }
}
