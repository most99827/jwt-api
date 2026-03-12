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
        $response = $next($request);
        try {
            // JWTAuth::parseToken()->authenticate();
            $token = JWTAuth::getToken();
            JWTAuth::checkOrFail($token);
        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            $token = JWTAuth::parseToken()->refresh();
            $response->headers->set('Authorization', "Bearer $token");
            info('Token refreshed');
        } catch (Exception $e) {
            return ApiResponse::sendResponse(message: ___('Unauthorized'), code: 401);
        }

        return $response;
    }
}
