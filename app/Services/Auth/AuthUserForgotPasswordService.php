<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthUserForgotPasswordService
{
    public function sendOTPCodeByEmail($email)
    {
        $user = User::where('email', $email)->first();
        if (!$user) {
            return false;
        }

        $otp = rand(100000, 999999);
        $user->otp_code = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        // In a real implementation, you would send an email here
        // For now, we'll just log it
        info('OTP code for ' . $email . ': ' . $otp);

        return true;
    }

    public function checkOTPByEmail($email, $code)
    {
        $user = User::where('email', $email)
            ->where('otp_code', $code)
            ->where('otp_expires_at', '>', now())
            ->first();

        if (!$user) {
            return ['status' => false, 'message' => 'Invalid or expired OTP code'];
        }

        return ['status' => true, 'message' => 'OTP code verified successfully'];
    }

    public function updatePasswordByEmail($email, $password)
    {
        $user = User::where('email', $email)->first();
        if (!$user) {
            return null;
        }

        $user->password = Hash::make($password);
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        return $user;
    }
}
