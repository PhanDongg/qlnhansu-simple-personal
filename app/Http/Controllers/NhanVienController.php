<?php

namespace App\Http\Controllers;

use App\Http\Requests\NhanVienRequest;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class NhanVienController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        if($request->input())
        {
            $nhanvien = NhanVien::where('ho_ten','like','%'.$request->input('name').'%')
            ->where('trang_thai_nhan_vien','like','%'.$request->input('trang_thai').'%')
            ->orderby('id','desc')
            ->paginate(10);
            return view('pages.nhanvien.list', ['nhanvien' => $nhanvien]);
        }
        else {
            $nhanvien = NhanVien::orderby('id','desc')->get();
            return view('pages.nhanvien.list', ['nhanvien' => $nhanvien]);
        }
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        return view('pages.nhanvien.add');
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(NhanVienRequest $request)
    {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $request->validated();
        try {
            $data = array();
            $data = request()->all();
            $nhanvien = new NhanVien();
            $nhanvien->fill($data);
            $nhanvien->password = Hash::make(request()->input('password')) ;
            $nhanvien->save();
            return redirect()->back()->with('thanhcong', 'Tạo mới thành công');
        }
        catch  (\Exception $e){
            throw $e;
            return redirect()->back()->with('thatbai',  $e);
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
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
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
        $nhanvien = NhanVien::find($id);
        return view('pages.nhanvien.edit', ['nhanvien' => $nhanvien]);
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $request->validate(
            [
                'ho_ten' => 'min:10 | max:50',
                'so_dien_thoai' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
                'so_tai_khoan' => 'regex:/^([0-9\s\-\+\(\)]*)$/',
                'password_confirmation' => 'required_with:password|same:password',
            ],
            [
                //
                'ho_ten.min' => 'Nhập tối thiểu 10 kí tự',
                'ho_ten.max' => 'Nhập tối đa 50 kí tự',
                'so_dien_thoai.regex' => 'Chỉ được nhập chữ số',
                'so_dien_thoai.min' => 'Nhập tối thiểu 10 số',
                'so_tai_khoan.regex' => 'Chỉ được nhập chữ số',
                'same' => 'Mật khẩu không trùng khớp',
            ]
        );
        $nhanvien = NhanVien::findOrFail($id);
        try {
            $data = array();
            $data = $request->all();
            $nhanvien->fill($data);
            if($request->input('password')  != null) {
                $nhanvien->password = Hash::make(request()->input('password'));
            }
            // dd($nhanvien);
            $nhanvien->save();
            return redirect()->back()->with('thanhcong', 'Cập nhật thành công');

        }
        catch  (\Exception $e){
            throw $e;
            return redirect()->back()->with('thatbai',  $e);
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
        $id = intval($id);
        $nhatky = NhanVien::find($id)->nhatky()->get();
        $luongthang = NhanVien::find($id)->nhatky()->get();
        $chamcong = NhanVien::find($id)->nhatky()->get();
        if(count($nhatky)){
            return Redirect()->back()->with('thatbai', 'Không thể xóa vì đang được sử dụng ở bảng nhật ký');
        }
        else if(count($luongthang)) {
            return Redirect()->back()->with('thaibai', 'Không thể xóa vì đang được sử dụng ở bảng lương tháng');
        }
        else if(count($chamcong)) {
            return Redirect()->back()->with('thatbai', 'Không thể xóa vì đang được sử dụng ở bảng chấm công');
        }
         else {
            NhanVien::find($id)->delete();
            return Redirect()->back()->with('thanhcong', 'Xóa thành công');
        }
    }

}
