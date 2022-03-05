<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    //
    public function getLogin() {
        return view('login');
    }

    public function postLogin(Request $request) {

        $credentials = $request->only('username', 'password');
        $request->validate([
            'username' => 'required',
            'password' => 'required',
                ], [
            'required' => 'Trường này bắt buộc',
        ]);
        if (Auth::attempt($credentials)) {
            if (Auth::user()->status == User::STATUS_NOT_ACTIVE) {
                Auth::logout();
                \Session::flash('warning', 'Tài khoản này đang bị khoá');
                return redirect(route('login'));
            }
            return redirect()->intended('/admin/nhanvien');
        }
        \Session::flash('warning', 'Thông tin tài khoản không chính xác.');
        return redirect(route('login'));
    }

    public function logout() {
        Auth::logout();
        return redirect(route('login'));
    }
}
