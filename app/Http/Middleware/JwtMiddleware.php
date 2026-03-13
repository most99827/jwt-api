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
        try {
            // JWTAuth::parseToken()->authenticate();
            JWTAuth::checkOrFail(JWTAuth::getToken());
        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            $newToken = JWTAuth::parseToken()->refresh();
        } catch (Exception $e) {
            return ApiResponse::sendResponse(message: ___('Unauthorized'), data: [$e->getMessage()], code: 401);
        }

        $response = $next($request);

        if (isset($newToken)) {
            $response->headers->set('Authorization', "Bearer $newToken");
        }
        return $response;
    }
}
