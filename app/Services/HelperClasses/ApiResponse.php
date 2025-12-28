<?php

namespace App\Services\HelperClasses;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class ApiResponse
{
    public static function rollback($e, $message ="Something went wrong! Process not completed"){
        DB::rollBack();
        self::throw($e, $message);
    }

    public static function throw($e, $message ="Something went wrong! Process not completed"){
        Log::info($e);
        throw new HttpResponseException(response()->json(["message"=> $message], 500));
    }

    public static function sendResponse($result, $message = '', $code=200) {

        if (request()->is('api/*')) {
            $response=[
                'success' => $code >= 300? false : true,
                'status_code' => $code,
                'message' => $message,
                'data'    => $result
            ];
        } else {
            $response = $result;
        }

        return response()->json($response, $code);
    }

}
