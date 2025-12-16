<?php

namespace App\Http\Controllers\Backend\Auth;

use App\Http\Controllers\Controller;
use App\Admin;
use App\AdminPasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\AdminResetPasswordMail;

class AdminForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('Backend.auth.forgot_password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admins,email'
        ]);

        $token = Str::random(64);

        AdminPasswordReset::updateOrCreate(
            ['email' => $request->email],
            [
                'token' => $token,
                'created_at' => now()
            ]
        );

        Mail::to($request->email)->send(
            new AdminResetPasswordMail($token)
        );

        return back()->with('success', 'Link đặt lại mật khẩu admin đã được gửi');
    }

    public function showResetForm($token)
    {
        $reset = AdminPasswordReset::where('token', $token)->first();

        if (!$reset) {
            return redirect()->route(ADMIN_LOGIN)
                ->with('error', 'Link không hợp lệ hoặc đã hết hạn');
        }

        return view('Backend.auth.reset_password', compact('token'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $reset = AdminPasswordReset::where('token', $request->token)->first();

        if (!$reset) {
            return redirect()->route(ADMIN_LOGIN)
                ->with('error', 'Link không hợp lệ');
        }

        Admin::where('email', $reset->email)->update([
            'password' => Hash::make($request->password)
        ]);

        AdminPasswordReset::where('email', $reset->email)->delete();

        return redirect()->route(ADMIN_LOGIN)
            ->with('success', 'Đổi mật khẩu admin thành công');
    }
}
