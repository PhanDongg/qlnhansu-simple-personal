<?php

namespace App\Http\Controllers;

use App\Models\NhanVien;
use App\Models\NhatKyLuong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NhatKyLuongController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $nhatkyluong = NhatKyLuong::all();
        return view('pages.nhatkyluong.list', ['nhatkyluong' => $nhatkyluong]);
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
        $employeeList = NhanVien::all();
        return view('pages.nhatkyluong.add',['employeeList' => $employeeList]);
    }


    public function getNV(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $nhanvien = NhanVien::select(['id', 'ho_ten'])->whereDoesntHave('nhatky', function ($q) use($request) {
                    $q->whereDate('ngay_ap_dung', '<=' , $request->ngay_ap_dung)
                    ->whereDate('ngay_ket_thuc','>=' ,$request->ngay_ket_thuc);
                })->orderBy('ho_ten', 'DESC')->get();
        if ($nhanvien) {
            return response()->json($nhanvien);
        }else{
            return response()->json([]);
        }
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $data = array();
        $data = $request->all();
        $nhatkyluong = NhatKyLuong::create($data);
        if ($nhatkyluong) {
            return redirect()->back()->with('thanhcong', 'Tạo mới thành công');
        } else {
            return redirect()->back()->with('thanhcong', 'Tạo mới không thành công');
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
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $nhatkyluong = NhatKyLuong::find($id);
        $nhanvien = NhanVien::all();
        return view('pages.nhatkyluong.edit', ['nhatkyluong' => $nhatkyluong, 'nhanvien' => $nhanvien]);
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
        $data = array();
        $data = request()->all();
        $nhatkkyluong = NhatKyLuong::find($id)->update($data);
        if($nhatkkyluong) {
            return redirect()->back()->with('thanhcong', 'Cập nhật thành công');
        } else {
            return redirect()->back()->with('thanhcong', 'Cập nhật không thành công');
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
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        NhatKyLuong::find($id)->delete();
        return Redirect()->back()->with('thanhcong', 'Xóa thành công');
    }

}
