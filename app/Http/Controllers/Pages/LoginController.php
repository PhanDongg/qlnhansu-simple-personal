<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    //
      //
      public function getLogin() {
        return view('system.login');
    }

    public function postLogin(Request $request) {
        $credentials = $request->only('username', 'password');
        $request->validate([
            'username' => 'required',
            'password' => 'required',
                ], [
            'required' => 'Trường này bắt buộc',
        ]);

        if (Auth::guard('employee')->attempt($credentials)) {
            return redirect()->intended('/view-salary');

        }
        \Session::flash('warning', 'Tài khoản hoặc mật khẩu không chính xác.');
        return redirect(route('nv.login'));
    }

    // Logout
    public function logout() {
        Auth::guard('employee')->logout();
        return redirect(route('nv.login'));
    }
}
