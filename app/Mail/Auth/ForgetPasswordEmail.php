<?php

namespace App\Mail\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForgetPasswordEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public string $userName;
    public string $email;
    public string $code;
    // public string $expire_at;

    public function __construct($userName, $email, $code)
    {
        $this->userName = $userName;
        $this->email = $email;
        $this->code = $code;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $userName = $this->userName;
        $email = $this->email;
        $code = $this->code;
        return $this->view('emails.auth.forget-password-email', compact(['userName', 'email', 'code']));
    }
}
