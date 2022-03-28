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
        // dd($request->all());
        $credentials = $request->only('username', 'password');
        $request->validate([
            'username' => 'required',
            'password' => 'required',
                ], [
            'required' => 'Trường này bắt buộc',
        ]);
        // dd(Auth::guard('employee'));
        if (Auth::guard('employee')->attempt($credentials)) {
            return redirect()->intended('/get-view-salary');

        }
        \Session::flash('warning', 'Thông tin tài khoản không chính xác.');
        return redirect(route('nv.login'));
    }

    // Logout
    public function logout() {
        Auth::guard('employee')->logout();
        return redirect(route('nv.login'));
    }
}
