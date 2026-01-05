<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\HelperClasses\ApiResponse;
use App\Http\Requests\LoginRequest;

use App\Http\Requests\Auth\CheckOtpRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\OtpSendSMSRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\UserNeedActionOTPSendRequest;
use App\Http\Resources\CityResource;
use App\Http\Resources\UserInfoResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Services\Auth\AuthUserForgotPasswordService;
class AuthController extends Controller
{
    // Register a new user
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'active_flag' => 1
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return ApiResponse::sendResponse(['token' => $token, 'user' => new UserInfoResource($user)], __('User registered successfully'), 201);
    }

    // Login user using email or phone number
    public function login(LoginRequest $request)
    {
        if (Auth::attempt($request->validated())) {

            $user = Auth::user();
            if (! $user->active_flag) {
                return ApiResponse::sendResponse([], __('Your account is not active please call to the administrator.'), 403);
            }
            
            // if ($user->email_verified_at === null) {
            //     return ApiResponse::sendResponse([], __('Your email is not verified. Please verify your email to proceed.'), 403);
            // }

            $token = $user->createToken('auth_token')->plainTextToken;

            return ApiResponse::sendResponse(['token' => $token, 'user' => new UserInfoResource($user)], __('Logged In successfully'), 200);
        }

        return ApiResponse::sendResponse([], __('Invalid credentials'), 401);
    }

    // Forgot password
    public function forgotPassword(ForgotPasswordRequest $request, AuthUserForgotPasswordService $authUserForgotPasswordService)
    {
        $authUserForgotPasswordService->sendOTPCodeByEmail($request->email);
        
        $status = __('We have e-mailed your password reset code!. check your email.');

        return ApiResponse::sendResponse([], $status, 200);
    }
    
    public function checkOtp(CheckOtpRequest $request, AuthUserForgotPasswordService $authUserForgotPasswordService)
    {
        $userOtp = $authUserForgotPasswordService->checkOTPByEmail($request->email, $request->code);
        
        if ($userOtp['status'] == false) {
            return ApiResponse::sendResponse([], $userOtp['message'], 422);
        }

        return ApiResponse::sendResponse([], $userOtp['message'], 200);
    }

    // Reset password
    public function resetPassword(ResetPasswordRequest $request, AuthUserForgotPasswordService $authUserForgotPasswordService)
    {
        $user = $authUserForgotPasswordService->updatePasswordByEmail($request->email, $request->password);
        return ApiResponse::sendResponse(['user' => new UserInfoResource($user)], __('Password reset successfully'), 200);
    }
    
    // Logout user
    public function logout(Request $request)
    {
        // Revoke all tokens
        $request->user()->tokens()->delete();

        return ApiResponse::sendResponse([], __('Logged out successfully'), 200);
    }

}
