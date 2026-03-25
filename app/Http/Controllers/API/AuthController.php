<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\CheckOtpRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserInfoResource;
use App\Services\Auth\AuthUserForgotPasswordService;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Http\Requests\Auth\ChangePasswordRequest;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        try {
            $token = JWTAuth::attempt($request->validated());
            if (! $token) {
                return $this->sendResponse(message: 'Invalid credentials', code: 401);
            }
        } catch (JWTException $e) {
            info('JWT Authentication error:', ['error' => $e->getMessage()]);
            return $this->sendResponse(message: 'Could not create token', code: 500);
        } catch (\Exception $e) {
            info('Unexpected error:', ['error' => $e->getMessage()]);
            return $this->sendResponse(message: 'An unexpected error occurred', code: 500);
        }

        $user = Auth::user();
        if (! $user->active_flag) {
            return $this->sendResponse([], 'Your account is not active please call to the administrator.', 403);
        }

        $ttlMinutes = config('jwt.ttl', 60);

        // Fixed c  ookie configuration for cross-origin requests
        $cookie = cookie(
            'jwt_token',          // name
            $token,               // value
            $ttlMinutes,          // minutes
            '/',                  // path
            null,                 // domain
            false,                // secure (false for local dev)
            true,                 // httpOnly
            false,                // raw
            'Lax'                 // sameSite (Lax is sufficient for localhost)
        );

        return $this->sendResponse(
            data: ['user' => new UserInfoResource($user)],
            message: 'Logged In successfully',
            code: 200
        )->withCookie($cookie);
    }

    public function forgotPassword(ForgotPasswordRequest $request, AuthUserForgotPasswordService $authUserForgotPasswordService)
    {
        $authUserForgotPasswordService->sendOTPCodeByEmail($request->email);
        $message = 'We have e-mailed your password reset code!. check your email.';

        return $this->sendResponse(message: $message, code: 200);
    }

    public function checkOtp(CheckOtpRequest $request, AuthUserForgotPasswordService $authUserForgotPasswordService)
    {
        $userOtp = $authUserForgotPasswordService->checkOTPByEmail($request->email, $request->code);
        if ($userOtp['status'] == false) {
            return $this->sendResponse(message: $userOtp['message'], code: 422);
        }

        return $this->sendResponse(message: $userOtp['message'], code: 200);
    }

    public function resetPassword(ResetPasswordRequest $request, AuthUserForgotPasswordService $authUserForgotPasswordService)
    {
        $user = $authUserForgotPasswordService->updatePasswordByEmail($request->email, $request->password);

        return $this->sendResponse(data: ['user' => new UserInfoResource($user)], message: 'Password reset successfully', code: 200);
    }

    public function logout()
    {
        try {
            JWTAuth::parseToken()->invalidate();
        } catch (JWTException $e) {
            return $this->sendResponse(message: 'Failed to logout, please try again', code: 500);
        }

        // Expire the HttpOnly cookie immediately
        $cookie = cookie()->forget('jwt_token');

        return $this->sendResponse(message: 'Logged out successfully', code: 200)
            ->withCookie($cookie);
    }

    public function changePassword(ChangePasswordRequest $request, AuthUserForgotPasswordService $authUserForgotPasswordService)
    {
        $user = auth('api')->user();
        if (!$user) {
            return $this->sendResponse(message: 'Unauthenticated', code: 401);
        }
        $user = $authUserForgotPasswordService->updatePasswordByEmail($user->email, $request->password);

        return $this->sendResponse(data: ['user' => new UserInfoResource($user)], message: 'Password changed successfully', code: 200);
    }
}
