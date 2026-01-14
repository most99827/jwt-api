<?php

namespace App\Services\Auth;

use App\Mail\Auth\ForgetPasswordEmail;
use App\Models\Setup\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Mail;

class AuthUserForgotPasswordService
{
    public function sendOTPCodeByEmail($email)
    {
        $user = User::where('email', $email)->first();
        $user->forget_pass_code = rand(100000, 999999);
        $user->forget_pass_expires_at = now()->addMinutes(20);
        $user->save();

        Mail::to($email)
            ->queue(
                new ForgetPasswordEmail(
                    $user->name,
                    $email,
                    $user->forget_pass_code
                )
            );
         return $user->forget_pass_code;   
    }

    public function checkOTPByEmail($email, $code)
    {
        $user = User::where('email', $email)->first();
        if (! $user) {
            return [
                'status' => false,
                'message' => 'The email is not found.',
            ];
        }

        if (now() >= $user->forget_pass_expires_at) {
            return [
                'status' => false,
                'message' => 'Code is expired',
            ];
        }

        if ($user->forget_pass_code != $code) {
            return [
                'status' => false,
                'message' => 'Code is not correct',
            ];
        }

        $user->forget_pass_code = null;
        $user->forget_pass_expires_at = null;
        $user->save();

        return [
            'status' => true,
            'message' => 'Code is correct',
        ];
    }

    public function updatePasswordByEmail($email, $password)
    {
        $user = User::where('email', $email)->first();
        $user->update(['password' => $password]);

        event(new PasswordReset($user));

        return $user;
    }
}
