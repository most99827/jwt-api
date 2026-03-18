<?php

namespace App\Http\Middleware;

use App\Services\HelperClasses\ApiResponse;
use Closure;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Exception;
use Illuminate\Http\Request;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        try {
            JWTAuth::parseToken()->authenticate();
        } catch (TokenExpiredException $e) {
            try {
                $newToken = JWTAuth::parseToken()->refresh();
                JWTAuth::setToken($newToken);
                JWTAuth::authenticate();
            } catch (Exception $refreshException) {
                return ApiResponse::sendResponse(
                    message: __('Unauthorized'),
                    data: [$refreshException->getMessage()],
                    code: 401
                );
            }
        } catch (Exception $e) {
            return ApiResponse::sendResponse(
                message: __('Unauthorized'),
                data: [$e->getMessage()],
                code: 401
            );
        }

        $response = $next($request);

        if (isset($newToken)) {
            $response->headers->set('Authorization', "Bearer $newToken");
        }

        return $response;
    }
}
