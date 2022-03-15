<?php

namespace App\Http\Controllers;

use App\Models\ChamCong;
use App\Models\LuongThang;
use App\Models\NhanVien;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LuongThangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        if($request->input())
        {
            $luongthangs = LuongThang::where('thang','like','%'.$request->input('thang').'%')
            ->where('nam','like','%'.$request->input('nam').'%')
            ->whereHas('Nhanvien', function($q) use($request){
                $q->where('ho_ten','like','%'.$request->input('name').'%');
            })
            ->orderby('id','desc')
            ->paginate(10);
            return view('pages.luongthang.list', ['luongthangs' => $luongthangs]);
        }
        else {
            $luongthangs = LuongThang::orderby('id','desc')->get();
            return view('pages.luongthang.list', ['luongthangs' => $luongthangs]);
        }

    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $employeeList = LuongThang::getListEmployeeNeedCreateSalary(Carbon::now()->month, Carbon::now()->year);
        return view('pages.luongthang.add',['employeeList' => $employeeList]);
    }

    //Lấy ra danh sách nhân viên chưa tính lương trong khoảng thời gian
    public function getNV(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $nhanvien = NhanVien::select(['id', 'ho_ten'])->whereDoesntHave('luongthang', function ($q) use($request) {
                    $q->where('thang', $request->thang)->where('nam', $request->nam);
                })->orderBy('ho_ten', 'DESC')->get();
        if ($nhanvien) {
            return response()->json($nhanvien);
        }else{
            return response()->json([]);
        }
    }

    //Lấy ra số ngày nghỉ phép có lương
    public function getNB(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $ngay_nghi_co_luong = 0;
        $ngay_nghi_thang_nay = 0;

        // Lấy ra số ngày nghỉ phép của cả năm
        $nhat_ky_moi = NhanVien::findOrFail($request->nhanvien)->nhatky()->first();
        $ngay_nghi_ca_nam = $nhat_ky_moi->so_ngay_nghi_phep;

        // Lấy ra số ngày nghỉ tháng hiện tại
        $thang_hien_tai = ChamCong::whereMonth('thoi_gian_nghi' , '=', $request->thang)
        ->where('che_do_thai_san','không')
        ->whereYear('thoi_gian_nghi', '=', $request->nam)
        ->whereHas('Nhanvien', function($q) use($request)
        {
            $q->where('id', $request->nhanvien);
        })->orderby('id','desc')->get();

        foreach($thang_hien_tai as $tht) {
            $ngay_nghi_thang_nay += $tht->so_ngay_nghi;
        }

        // So sánh tháng đầu
        if($request->thang == 1) {
            $hs = $ngay_nghi_ca_nam - $ngay_nghi_thang_nay;
            if($hs < 0) {
                return response()->json([
                    $ngay_nghi_ca_nam,
                    $ngay_nghi_thang_nay,
                ] );
            }
            else {
                $ngay_nghi_co_luong = $ngay_nghi_thang_nay;
                return response()->json([
                    $ngay_nghi_co_luong,
                    $ngay_nghi_thang_nay,
                ] );
            }
        }
        else {

             // Lấy ra tổng số ngày nghỉ của tháng trước đó và hiện tại
            $item =  ChamCong::whereRaw('DATE_FORMAT(thoi_gian_nghi,"%m") BETWEEN 1 AND '.$request->thang)
            ->whereYear('thoi_gian_nghi', '=', $request->nam)
            ->where('che_do_thai_san', 'không')
            ->whereHas('Nhanvien', function($q) use($request){
            $q->where('id', $request->nhanvien);})->orderby('id','desc')->get();

            $tong_ngay_nghi = 0;
            foreach($item as $it) {
                $tong_ngay_nghi += $it->so_ngay_nghi;
            }

            // Tổng ngày nghỉ các tháng trước
            $itemOld = ChamCong::whereRaw('DATE_FORMAT(thoi_gian_nghi,"%m") BETWEEN 1 AND '.($request->thang -1))
            ->whereYear('thoi_gian_nghi', '=', $request->nam)
            ->where('che_do_thai_san', 'không')
            ->whereHas('Nhanvien', function($q) use($request){
            $q->where('id', $request->nhanvien); })->orderby('id','desc')->get();

            $tong_nghi_thang_truoc = 0;
            foreach($itemOld as $ito) {
                $tong_nghi_thang_truoc += $ito->so_ngay_nghi;
            }

            // Tính hiệu số
            $hieu_so = $ngay_nghi_ca_nam - $tong_ngay_nghi;
            if ($hieu_so >= 0) {
                // Ngày nghỉ có lương bằng ngày nghỉ không lương
                $ngay_nghi_thang = $ngay_nghi_thang_nay;
                return response()->json([
                    $ngay_nghi_thang,
                    $ngay_nghi_thang_nay,
                ] );
            }else if($hieu_so < 0){
                $hieu_so_truoc =  $ngay_nghi_ca_nam - $tong_nghi_thang_truoc;
                if($hieu_so_truoc > 0) {
                    $ngay_nghi_co_luong = $hieu_so_truoc;
                    return response()->json([
                        $hieu_so_truoc,
                        $ngay_nghi_thang_nay,
                    ]);
                }
                else if($hieu_so_truoc <= 0) {
                    return response()->json([
                        $ngay_nghi_co_luong,
                        $ngay_nghi_thang_nay,
                    ]);
                }
            }
        }
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $id = $request->nhanvien_id;
        $ngay_cong = $request->tong_ngay_cong;
        $ngay_nghi_co_luong = $request->ngay_nghi_co_luong;
        $ngay_nghi_khong_luong = $request->ngay_nghi_khong_luong;
        $hoa_hong_thang_5 = str_replace(',','', $request->hoa_hong_thang_5);
        $hoa_hong_thang_6 = str_replace(',','', $request->hoa_hong_thang_6);
        $thuong_ky_truoc = str_replace(',','', $request->thuong_ky_truoc);
        $da_ung = str_replace(',','', $request->da_ung);
        $nhanvien = NhanVien::find($id)->nhatky()->orderby('id','desc')->get();
        if(count($nhanvien)) {
            foreach($nhanvien as $nv) {
                $luongthang = str_replace(',','',$nv->luong_thang);
                $tro_cap_quan_ly = str_replace(',','',$nv->tro_cap_quan_ly);
                $bao_hiem = str_replace(',','',$nv->bao_hiem);
                $quy_cong_doan = str_replace(',','',$nv->quy_cong_doan);
                $luong_tb_nam_truoc = str_replace(',','',$nv->luong_tb_nam_truoc);

            };
            $luong_nghi_phep = ($ngay_nghi_co_luong/$ngay_cong) * $luong_tb_nam_truoc;
            $luong_tru_ngay_nghi = (($luongthang + $tro_cap_quan_ly) / $ngay_cong ) * $ngay_nghi_khong_luong;
            $tong_luong = ($luongthang + $tro_cap_quan_ly) - $luong_tru_ngay_nghi;
            $luong_duoc_nhan = ($tong_luong + $luong_nghi_phep + $hoa_hong_thang_5 + $hoa_hong_thang_6 + $thuong_ky_truoc) - ($bao_hiem + $quy_cong_doan) - $da_ung;
            $luong_duoc_nhan = number_format($luong_duoc_nhan, 0, '.', ',');

            $data = array();
            $data['nhanvien_id'] = $id;
            $data['thang'] = $request->thang;
            $data['nam'] = $request->nam;
            $data['data_luong'] = json_encode([
                'ngay_cong' => $ngay_cong,
                'ngay_nghi_co_luong' => $ngay_nghi_co_luong,
                'ngay_nghi_khong_luong' => $ngay_nghi_khong_luong,
                'luong_thang' => $luongthang,
                'tro_cap_quan_ly' => $tro_cap_quan_ly,
                'luong_nghi_phep' => $luong_nghi_phep,
                'hoa_hong_thang_5' => $hoa_hong_thang_5,
                'hoa_hong_thang_6' => $hoa_hong_thang_6,
                'thuong_ky_truoc' => $thuong_ky_truoc,
                'da_ung' => $da_ung,
                'luong_tru_ngay_nghi' => $luong_tru_ngay_nghi,
                'bao_hiem' => $bao_hiem,
                'quy_cong_doan' => $quy_cong_doan,
                'tong_luong' => $tong_luong,
                'luong_duoc_nhan' => $luong_duoc_nhan,
                'luong_tb_nam_truoc' => $luong_tb_nam_truoc,
            ]);
            $db = LuongThang::create($data);
            if ($db) {
                return redirect()->back()->with('thanhcong', 'Thêm mới thành công');
            } else {
                return redirect()->back()->with('thatbai', 'Thêm mới không thành công');
            }

        }
        else {
            return redirect()->back()->with('thanhcong', 'Chưa có nhật ký lương nhân viên');
        }

    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $luongthang = LuongThang::find($id);
        $data = json_decode($luongthang->data_luong);
        return view('pdf-view', ['data' => $data, 'luongthang' => $luongthang]);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $nhanvien = NhanVien::all();
        $luongthangs = LuongThang::find($id);
        $data_luong = json_decode($luongthangs->data_luong);
        return view('pages.luongthang.edit', ['luongthang' => $luongthangs, 'nhanvien' => $nhanvien, 'dataluong' => $data_luong]);
    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {
        // dd($request->all());
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $nhanvien_id = $request->nhanvien_id;
        $ngay_cong = $request->tong_ngay_cong;
        $ngay_nghi_co_luong = $request->ngay_nghi_co_luong;
        $ngay_nghi_khong_luong = $request->ngay_nghi_khong_luong;
        $hoa_hong_thang_5 = str_replace(',','', $request->hoa_hong_thang_5);
        $hoa_hong_thang_6 = str_replace(',','', $request->hoa_hong_thang_6);
        $thuong_ky_truoc = str_replace(',','', $request->thuong_ky_truoc);
        $da_ung = str_replace(',','', $request->da_ung);
        $nhanvien = NhanVien::find($nhanvien_id)->nhatky()->orderby('id','desc')->get();
        if(count($nhanvien)) {
            foreach($nhanvien as $nv) {
                $luongthang = str_replace(',','',$nv->luong_thang);
                $tro_cap_quan_ly = str_replace(',','',$nv->tro_cap_quan_ly);
                $bao_hiem = str_replace(',','',$nv->bao_hiem);
                $quy_cong_doan = str_replace(',','',$nv->quy_cong_doan);
                $luong_tb_nam_truoc = str_replace(',','',$nv->luong_tb_nam_truoc);

            };
            $luong_nghi_phep = ($ngay_nghi_co_luong/$ngay_cong) * $luong_tb_nam_truoc;
            $luong_tru_ngay_nghi = (($luongthang + $tro_cap_quan_ly) / $ngay_cong ) * $ngay_nghi_khong_luong;
            $tong_luong = ($luongthang + $tro_cap_quan_ly) - $luong_tru_ngay_nghi;
            $luong_duoc_nhan = ($tong_luong + $luong_nghi_phep + $hoa_hong_thang_5 + $hoa_hong_thang_6 + $thuong_ky_truoc) - ($bao_hiem + $quy_cong_doan) - $da_ung;
            $luong_duoc_nhan = number_format($luong_duoc_nhan, 0, '.', ',');

            $data = array();
            $data['nhanvien_id'] = $nhanvien_id;
            $data['thang'] = $request->thang;
            $data['nam'] = $request->nam;
            $data['data_luong'] = json_encode([
                'ngay_cong' => $ngay_cong,
                'ngay_nghi_co_luong' => $ngay_nghi_co_luong,
                'ngay_nghi_khong_luong' => $ngay_nghi_khong_luong,
                'luong_thang' => $luongthang,
                'tro_cap_quan_ly' => $tro_cap_quan_ly,
                'luong_nghi_phep' => $luong_nghi_phep,
                'hoa_hong_thang_5' => $hoa_hong_thang_5,
                'hoa_hong_thang_6' => $hoa_hong_thang_6,
                'thuong_ky_truoc' => $thuong_ky_truoc,
                'da_ung' => $da_ung,
                'luong_tru_ngay_nghi' => $luong_tru_ngay_nghi,
                'bao_hiem' => $bao_hiem,
                'quy_cong_doan' => $quy_cong_doan,
                'tong_luong' => $tong_luong,
                'luong_duoc_nhan' => $luong_duoc_nhan,
                'luong_tb_nam_truoc' => $luong_tb_nam_truoc,
            ]);
            $db = LuongThang::find($id)->update($data);
            if ($db) {
                return redirect()->back()->with('thanhcong', 'Cập nhật thành công');
            } else {
                return redirect()->back()->with('thatbai', 'Cập nhật không thành công');
            }

        }
        else {
            return redirect()->back()->with('thanhcong', 'Chưa có nhật ký lương nhân viên');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $delete = LuongThang::find($id)->delete();
        if ($delete) {
            return Redirect()->back()->with('thanhcong', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('thatbai', 'Xóa không thành công');
        }
    }

}
