<?php

namespace App\Http\Controllers\Backend\Auth;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:admin')->except('logout');
    }

    /**
     * Get login form
     */
    public function showFormAdminLogin()
    {
        return view('Backend.Auth.login');
    }

    /**
     * Post login form
     * @param string $email
     * @param string $password
     */
    public function login(Request $request)
    {

        $data = $request->except('_token');

        $validateData = $this->validateData($data);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData->errors())->withInput();
        }

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (
            method_exists($this, 'hasTooManyLoginAttempts')
            &&
            $this->hasTooManyLoginAttempts($data)
        ) {
            $this->fireLockoutEvent($data);

            return $this->sendLockoutResponse($data);
        }
        if ($this->attemptLogin($data)) {
            return redirect()->route(ADMIN_HOME);

        }

        return redirect()->back()->with(['message_type' => 'alert-danger', 'message_content' => __('messages.common.password_login_not_match')]);
    }

    /**
     * Attempt to log the user into the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin($credentials)
    {
        return Auth::guard('admin')->attempt($credentials);
    }

    /**
     * Vaidate data login
     * @param array @data
     */
    public function validateData($data)
    {
        $validator = Validator::make(
            $data,
            [
                'email' => 'required|email',
                'password' => 'required',
            ]
        );

        $validator->setAttributeNames([
            'email' => __('Email không đúng'),
            'password' => __('Mật khẩu không đúng')
        ]);

        return $validator;
    }

    public function guard()
    {
        return Auth::guard('admin');
    }
}
