<?php

namespace App\Http\Controllers\FrontEnd\Auth;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use App\Mail\VerifyAccountMail;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    /**
     * Show register page
     */
    public function showRegister()
    {
        return view('FrontEnd.register');
    }

    /**
     * Handle register
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'username' => 'required|unique:users,username'
        ]);

        $token = Str::uuid();

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'level' => 1,
            'status' => 0,
            'email_verify_token' => $token,
        ]);

        // Gửi mail xác thực

        Mail::to($request->email)->send(
            new VerifyAccountMail($token)
        );

        return redirect('/login')->with('success', 'Vui lòng kiểm tra email để kích hoạt tài khoản');
    }

    /**
     * Verify email
     */
    public function verifyEmail($token)
    {
        $user = User::where('email_verify_token', $token)->firstOrFail();

        $user->email_verified_at = now();
        $user->email_verify_token = null;
        $user->status = 1;
        $user->save();

        return redirect('/login')->with('success', 'Xác thực thành công, vui lòng đăng nhập');
    }
}
