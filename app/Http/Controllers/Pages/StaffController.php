<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ChamCong;
use App\Models\LuongThang;
use App\Models\NhanVien;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
  public function viewLuong(Request $request) {

    $data = Auth::guard('nhanvien')->user();

    if($request->input()) {

        $list = NhanVien::findOrFail($data->id)->luongthang()
        ->where('thang','like','%'.$request->input('thang').'%')
        ->where('nam','like','%'.$request->input('nam').'%')
        ->orderby('id','desc')
        ->paginate(10);
        return view('system.view-luong', compact('list'));
    }
    else {
        $list = NhanVien::findOrFail($data->id)->luongthang()->orderby('id', 'desc')->get();
        return view('system.view-luong', compact('list'));
    }

  }

  public function show($id) {
    $luongthang = LuongThang::find($id);
    $data = json_decode($luongthang->data_luong);
    return view('pdf-view', ['data' => $data, 'luongthang' => $luongthang]);
  }

  public function viewNhatKy(Request $request) {
    $year = Carbon::now();
    $data = Auth::guard('nhanvien')->user();
    if($request->input()) {

        // Tổng ngày nghỉ phép của năm
        $staff = NhanVien::findOrFail($data->id)->nhatky()->first();
        $offDay = $staff->so_ngay_nghi_phep;

        // Lấy ra danh sách nghỉ theo tháng và năm
        if($request->nam and $request->thang) {

            // Tổng ngày nghỉ ứng với tháng năm
            $lists = NhanVien::findOrFail($data->id)->chamcong()
            ->whereMonth('thoi_gian_nghi', $request->thang)
            ->whereYear('thoi_gian_nghi', $request->nam)->orderby('id', 'desc')->get();
            $countDay = $lists->sum('so_ngay_nghi');

            // Các ngày nghỉ đã dùng ứng với tháng năm
            $salaryMonth = NhanVien::findOrFail($data->id)->luongthang()
            ->where('thang', '<=' ,$request->thang)
            ->where('nam', $request->nam)
            ->get();
            $useDay = 0;
            foreach($salaryMonth as $sm) {
                $data =  json_decode($sm->data_luong);
                $useDay += $data->ngay_nghi_co_luong;
            }

            // Tính ngày nghỉ phép còn lại của năm
            $restDay = $offDay - $useDay;
            if($restDay <= 0) {
                $restDay = 0;
                return view('system.view-nhatky', compact('lists','countDay','offDay','restDay'));
            }
            else {
                return view('system.view-nhatky', compact('lists','countDay','offDay','restDay'));
            }
        }

        // Lấy ra danh sách nghỉ theo tháng
        else if($request->thang) {
            $lists = NhanVien::findOrFail($data->id)->chamcong()
            ->whereMonth('thoi_gian_nghi', $request->thang)->orderby('id', 'desc')->get();
            $countDay = '';
            $offDay = '';
            $restDay = '';
            return view('system.view-nhatky', compact('lists','countDay','offDay','restDay'));
        }

        // lấy ra danh sách nghỉ theo năm
        else {
            // Tổng ngày nghỉ của năm
            $lists = NhanVien::findOrFail($data->id)->chamcong()
            ->whereYear('thoi_gian_nghi', $request->nam)->orderby('id', 'desc')->get();
            $countDay = $lists->sum('so_ngay_nghi');

            // Các ngày nghỉ đã dùng của năm
            $salaryMonth = NhanVien::findOrFail($data->id)->luongthang()
            ->where('nam', $request->nam)->get();
            $useDay = 0;
            foreach($salaryMonth as $sm) {
                $data =  json_decode($sm->data_luong);
                $useDay += $data->ngay_nghi_co_luong;
            }

            // Tính ngày nghỉ phép còn lại của năm
            $restDay = $offDay - $useDay;
            if($restDay <= 0) {
                $restDay = 0;
                return view('system.view-nhatky', compact('lists','countDay','offDay','restDay'));
            }
            else {
                return view('system.view-nhatky', compact('lists','countDay','offDay','restDay'));
            }
        }
    }

    // Lấy ra danh sách nghỉ mặc định
    else {
        $lists = NhanVien::findOrFail($data->id)->chamcong()
        ->whereYear('thoi_gian_nghi', $year->year)
        ->orderby('id', 'desc')->get();
        return view('system.view-nhatky', compact('lists'));
    }

  }
}
