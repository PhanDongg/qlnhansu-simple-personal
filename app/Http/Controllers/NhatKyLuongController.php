<?php

namespace App\Http\Controllers;

use App\Models\NhanVien;
use App\Models\NhatKyLuong;
use DateTime;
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
        $nhatkyluong = NhatKyLuong::orderby('id', 'desc')->first();
        $old_date = $nhatkyluong->ngay_ap_dung;
        $ngay_ap_dung = date('Y-m-d', strtotime($request->ngay_ap_dung)) ;
        $new_date = strtotime ( '-1 month' , strtotime ( $ngay_ap_dung ) ) ;
        $new_date = date('Y-m-d', $new_date) ;
        if($new_date >= $old_date) {
            $data = array();
            $data = $request->all();
            $request->validate([
                'ngay_ap_dung' => 'date',
                'ngay_ket_thuc' => 'date | after_or_equal:ngay_ap_dung',
            ],
            [
                'ngay_ket_thuc.after_or_equal' => 'Ngày kết thúc không hợp lệ'
            ]);
            $nhatkyluong = NhatKyLuong::create($data);
            if ($nhatkyluong) {
                return redirect()->back()->with('thanhcong', 'Tạo mới thành công');
            } else {
                return redirect()->back()->with('thanhcong', 'Tạo mới không thành công');
            }
        }
        else if($new_date < $old_date) {
            return redirect()->back()->with('thanhcong', 'Ngày áp dụng không hợp lệ');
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
