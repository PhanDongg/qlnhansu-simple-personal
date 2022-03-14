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

        $request->validate([
            'ngay_ap_dung' => 'date',
            'ngay_ket_thuc' => 'date | after_or_equal:ngay_ap_dung',
        ],
        [
            'ngay_ket_thuc.after_or_equal' => 'Ngày kết thúc không hợp lệ'
        ]);

        $old_date = NhatKyLuong::latest('ngay_ap_dung')->where('nhanvien_id', $request->nhanvien_id)->first('ngay_ap_dung');

        $flag = true;
        if($old_date) {
            $old_date = strtotime($old_date->ngay_ap_dung);
            $new_date = strtotime ( '-1 month' , strtotime ( $request->ngay_ap_dung ) ) ;

            if($new_date < $old_date) $flag = false;
        }

        if($flag) {
            $nhatkyluong = NhatKyLuong::create($request->all());

            if ($nhatkyluong) {
                return redirect()->back()->with('thanhcong', 'Tạo mới thành công');
            } else {
                return redirect()->back()->with('thatbai', 'Tạo mới không thành công');
            }
        }

        dd('that bai');
        return redirect()->back()->with('thatbai', 'Ngày áp dụng không hợp lệ');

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

        $request->validate([
            'ngay_ap_dung' => 'date',
            'ngay_ket_thuc' => 'date | after_or_equal:ngay_ap_dung',
        ],
        [
            'ngay_ket_thuc.after_or_equal' => 'Ngày kết thúc không hợp lệ'
        ]);

        // Lấy ngày áp dụng gần nhất của nv
        $old_date = NhatKyLuong::latest('ngay_ap_dung')
        ->where(
            [
                ['nhanvien_id', $request->nhanvien_id],
                ['id', '<>', $id]
            ]
        )
        ->first('ngay_ap_dung');

        $flag = true;

        // Kiểm tra ngày áp dụng nếu tồn tại nhật ký cũ
        if($old_date) {
            $old_date = strtotime($old_date->ngay_ap_dung);
            $new_date = strtotime ( '-1 month' , strtotime($request->ngay_ap_dung) ) ;

            // kiểm tra thời gian thỏa mãn
            if($new_date < $old_date) {
                $flag = false;
            }
        }

        // Cập nhật nhật ký lương
        if($flag) {
            $nhatkkyluong = NhatKyLuong::find($id)->update($request->all());

            if($nhatkkyluong) {
                return redirect()->back()->with('thanhcong', 'Cập nhật thành công');
            } else {
                return redirect()->back()->with('thatbai', 'Cập nhật không thành công');
            }
        }
        dd('that bai');
        return redirect()->back()->with('thatbai', 'Ngày áp dụng không hợp lệ');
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
