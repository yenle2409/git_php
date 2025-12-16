<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Constants\RouteConstant as R;

class AccountController extends Controller
{
    public function index()
    {
        return view('FrontEnd.account', [
            'user' => Auth::user()
        ]);
    }

    public function update(Request $request)
    {
    $request->validate([
        'name'   => 'required|string|max:255',
        'phone'  => 'nullable|string|max:20',
        'dob'    => 'nullable|date',
        'gender' => 'nullable|in:1,2,3',
    ]);

    $user = auth()->user();

    $user->update([
        'name'   => $request->name,
        'phone'  => $request->phone,
        'dob'    => $request->dob,
        'gender' => $request->gender,
    ]);

        $user->save();

        return redirect()
            ->route(ACCOUNT_INDEX)
            ->with('success', 'Cập nhật thông tin thành công');
    }

    public function password()
    {
        return view('FrontEnd.change_password', [
            'user' => Auth::user()
        ]);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ], [
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        $user = auth()->user();

        // Check mật khẩu hiện tại
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()
                ->back()
                ->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        // Update mật khẩu mới
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()
            ->route(ACCOUNT_INDEX)
            ->with('success', 'Đổi mật khẩu thành công');
    }   
}
