<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    //
      //
      public function getLogin() {
        return view('admin.login');
    }

    public function postLogin(Request $request) {

        $credentials = $request->only('username', 'password');
        $request->validate([
            'username' => 'required',
            'password' => 'required',
                ], [
            'required' => 'Trường này bắt buộc',
        ]);
        if (Auth::guard('web')->attempt($credentials)) {
            if (Auth::user()->status == User::STATUS_NOT_ACTIVE) {
                Auth::logout();
                \Session::flash('warning', 'Tài khoản này đang bị khoá');
                return redirect(route('login'));
            }
            return redirect()->intended('/admin/employee');
        }
        \Session::flash('warning', 'Tài khoản hoặc mật khẩu không chính xác.');
        return redirect()->route('login-admin');


    }

    public function logout() {

        Auth::logout();
        return redirect(route('login-admin'));
    }
}
