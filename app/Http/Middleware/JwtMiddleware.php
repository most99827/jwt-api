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
        // ONLY check for cookie - no Authorization header fallback
        $token = $request->cookie('jwt_token');

        if (!$token) {
            return ApiResponse::sendResponse(
                message: 'Unauthorized - No token provided',
                data: ['The token could not be parsed from the request'],
                code: 401
            );
        }

        try {
            // Set the token and authenticate
            JWTAuth::setToken($token);
            $user = JWTAuth::authenticate();
            
            if (!$user) {
                return ApiResponse::sendResponse(
                    message: 'Unauthorized - User not found',
                    data: ['User not found for provided token'],
                    code: 401
                );
            }
            
        } catch (TokenExpiredException $e) {
            try {
                // Refresh the expired token
                $newToken = JWTAuth::refresh();
                JWTAuth::setToken($newToken);
                JWTAuth::authenticate();
            } catch (Exception $refreshException) {
                return ApiResponse::sendResponse(
                    message: 'Unauthorized - Token refresh failed',
                    data: [$refreshException->getMessage()],
                    code: 401
                );
            }
        } catch (Exception $e) {
            return ApiResponse::sendResponse(
                message: 'Unauthorized - Invalid token',
                data: [$e->getMessage()],
                code: 401
            );
        }

        $response = $next($request);

        // If token was refreshed, set new cookie with matching configuration
        if (isset($newToken)) {
            $ttlMinutes = config('jwt.ttl', 60);

            $cookie = cookie(
                'jwt_token',
                $newToken,
                $ttlMinutes,
                '/',
                'localhost',  // domain (explicit for cross-origin)
                false,        // secure (false for local dev)
                true,         // httpOnly
                false,
                'None'        // sameSite (None for cross-origin)
            );

            $response->withCookie($cookie);
        }

        return $response;
    }
}
