<?php

namespace App\Http\Controllers\FrontEnd\Auth;

use App\Http\Controllers\Controller;
use App\User;
use App\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\ResetPasswordMail;

class ForgotPasswordController extends Controller
{
    /**
     * Form nhập email quên mật khẩu
     */
    public function showForgotForm()
    {
        return view('FrontEnd.forgot_password');
    }

    /**
     * Gửi mail reset password
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $token = Str::random(64);

        PasswordReset::updateOrCreate(
            ['email' => $request->email],
            [
                'token' => $token,
                'created_at' => now()
            ]
        );

        Mail::to($request->email)->send(
            new ResetPasswordMail($token)
        );

        return back()->with('success', 'Vui lòng kiểm tra email để đặt lại mật khẩu');
    }

    /**
     * Form nhập mật khẩu mới
     */
    public function showResetForm($token)
    {
        $reset = PasswordReset::where('token', $token)->first();

        if (!$reset) {
            return redirect()->route(USER_LOGIN)
                ->with('error', 'Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn');
        }

        return view('FrontEnd.reset_password', compact('token'));
    }

    /**
     * Cập nhật mật khẩu mới
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $reset = PasswordReset::where('token', $request->token)->first();

        if (!$reset) {
            return redirect()->route(USER_LOGIN)
                ->with('error', 'Link đặt lại mật khẩu không hợp lệ');
        }

        User::where('email', $reset->email)->update([
            'password' => Hash::make($request->password)
        ]);

        PasswordReset::where('email', $reset->email)->delete();

        return redirect()->route(USER_LOGIN)
            ->with('success', 'Đổi mật khẩu thành công, vui lòng đăng nhập');
    }
}
