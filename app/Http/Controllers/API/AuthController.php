<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\CheckOtpRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserInfoResource;
use App\Services\Auth\AuthUserForgotPasswordService;
use App\Services\HelperClasses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        try {
            if (!$token = JWTAuth::attempt($request->validated())) {
                return ApiResponse::sendResponse(message: __('Invalid credentials'), code: 401);
            }
        } catch (JWTException $e) {
            return ApiResponse::sendResponse(message: __('Could not create token'), code: 500);
        }

        $user = Auth::user();
        if (! $user->active_flag) {
            return ApiResponse::sendResponse([], __('Your account is not active please call to the administrator.'), 403);
        }

        return ApiResponse::sendResponse(data: ['token' => $token, 'user' => new UserInfoResource($user)], message: __('Logged In successfully'), code: 200);
        // 'expires_in' => auth('api')->factory()->getTTL() * 60,
    }

    public function forgotPassword(ForgotPasswordRequest $request, AuthUserForgotPasswordService $authUserForgotPasswordService)
    {
        $authUserForgotPasswordService->sendOTPCodeByEmail($request->email);
        $message = __('We have e-mailed your password reset code!. check your email.');

        return ApiResponse::sendResponse(message: $message, code: 200);
    }

    public function checkOtp(CheckOtpRequest $request, AuthUserForgotPasswordService $authUserForgotPasswordService)
    {
        $userOtp = $authUserForgotPasswordService->checkOTPByEmail($request->email, $request->code);
        if ($userOtp['status'] == false) {
            return ApiResponse::sendResponse(message: $userOtp['message'], code: 422);
        }

        return ApiResponse::sendResponse(message: $userOtp['message'], code: 200);
    }

    public function resetPassword(ResetPasswordRequest $request, AuthUserForgotPasswordService $authUserForgotPasswordService)
    {
        $user = $authUserForgotPasswordService->updatePasswordByEmail($request->email, $request->password);

        return ApiResponse::sendResponse(data: ['user' => new UserInfoResource($user)], message: __('Password reset successfully'), code: 200);
    }

    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (JWTException $e) {
            return ApiResponse::sendResponse(message: __('Failed to logout, please try again'), code: 500);
        }      

        return ApiResponse::sendResponse(message: __('Logged out successfully'), code: 200);
    }
}
