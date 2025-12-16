<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var $token
     */
    protected $token;


    public function __construct($token)
    {
        $this->token = $token;
    }

    public function build()
    {
        return $this->subject('Admin - Đặt lại mật khẩu')
            ->view('emails.admin_reset_password')
            ->with(['token' => $this->token]);
    }
}
