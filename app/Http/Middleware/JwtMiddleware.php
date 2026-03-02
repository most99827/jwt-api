<?php

namespace App\Http\Middleware;

use App\Services\HelperClasses\ApiResponse;
use Closure;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;
use Illuminate\Http\Request;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Allow preflight requests
//        if ($request->isMethod('OPTIONS')) {
//            return response()->json([], 200);
//        }
        try {
            JWTAuth::parseToken()->authenticate();
        } catch (Exception $e) {
            return ApiResponse::sendResponse(message: ___('Unauthorized'), code: 401);
        }

        return $next($request);
    }
}
