<?php

namespace App\Http\Controllers\Backend\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    //logout function
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        return redirect()->route(ADMIN_LOGIN);
    }
}
