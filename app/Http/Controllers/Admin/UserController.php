<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Rules\CheckPhoneNumber;
use Illuminate\Validation\Rule;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $user = Auth::user();

        if(!$user->isAdmin()){
            return view('errors.403');
        }

        $users = User::orderBy('id','desc')->paginate(20);
<<<<<<< HEAD:app/Http/Controllers/UserController.php
        // get all record of userTable

        return view('pages.user.list')->with([
=======
        return view('admin.user.list')->with([
>>>>>>> 00aaa8143ed45cd53a1f876a529f51e6df890f92:app/Http/Controllers/Admin/UserController.php
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $user = Auth::user();
        if(!$user->isAdmin()){
            return view('errors.403');
        }
        return view('admin.user.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if(!$user->isAdmin()){
            return view('errors.403');
        }

        $data = array();
        $data = $request->all();
        $request->validate([
            'username' => 'unique:users',
            'phone' => [ 'min:10', new CheckPhoneNumber()],
        ],
        [
            'username.unique' => 'Tên đăng nhập đã tồn tại',
        ]);
        try {
            DB::beginTransaction();
            $user = new User();
            $user->fill($data);
            if(isset($data['status'])) $user->status = User::STATUS_ACTIVE;
            $user->password = Hash::make($request->input('password'));
            $user->save();

            DB::commit();
            return redirect()->back()->with('thanhcong', 'Tạo mới thành công');;
        }catch (\Exception $e){
            DB::rollBack();
            throw $e;
            return redirect()->back()->with('thatbai',  $e);;
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = Auth::user();
        if(!$user->isAdmin()){
            return view('errors.403');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if(!$user->isAdmin()){
            return view('errors.403');
        }

        $data = array();
        $data = $request->all();

        $request->validate([

            'username' => [Rule::unique('users')->ignore($id)],
            'phone' => [ 'min:10', new CheckPhoneNumber()],
            'password_confirmation' => 'required_with:password|same:password',
        ],
        [
            'unique' => 'Tên đăng nhập đã tồn tại',
            'same' => 'Mật khẩu không trùng khớp',
        ]);
        $user = User::findOrFail($id);
        try {
            DB::beginTransaction();

            $user->fill($data);
            if(isset($data['status'])) {
                $user->status = User::STATUS_ACTIVE;
            }
            else{
                $user->status = User::STATUS_NOT_ACTIVE;
            }
            if($request->input('password') != null){
                $user->password = Hash::make($request->input('password'));
            }
            $user->save();

            DB::commit();
            return redirect()->back()->with('thanhcong', 'Cập nhật thành công');;
        }catch (\Exception $e){
            DB::rollBack();
            throw $e;
            return redirect()->back()->with('thatbai', 'Cập nhật không thành công');;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        try {
            User::find($id)->delete();
        return Redirect()->back()->with('thanhcong', 'Xóa thành công');
        }
        catch (\Exception $e) {

            return Redirect()->back()->with('thatbai', 'Xóa không thành công');

        }
    }
}
