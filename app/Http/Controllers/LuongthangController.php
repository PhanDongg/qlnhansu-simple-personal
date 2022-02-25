<?php

namespace App\Http\Controllers;

use App\Models\Luongthang;
use App\Models\Nhanvien;
use Illuminate\Http\Request;

class LuongthangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //

        $luongthangs = Luongthang::all();

        return view('pages.luongthang.listLuongthang', ['luongthangs' => $luongthangs]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        // $id = 4;
        $nhanvien = Nhanvien::all();
        // $luongthang = Nhanvien::find(4)->nhatky()->select('luong_thang')->get();
        // dd($luongthang);
        return view('pages.luongthang.addLuongthang', ['nhanvien' => $nhanvien]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $id = $request->nhanvien_id;
        $ngay_cong = $request->tong_ngay_cong;
        $ngay_nghi_co_luong = $request->ngay_nghi_co_luong;
        $ngay_nghi_khong_luong = $request->ngay_nghi_khong_luong;
        $luong_nghi_phep = $request->luong_nghi_phep;
        $hoa_hong_thang_5 = $request->hoa_hong_thang_5;
        $hoa_hong_thang_6 = $request->hoa_hong_thang_6;
        $thuong_ky_truoc = $request->thuong_ky_truoc;
        $da_ung = $request->da_ung;
        $nhanvien = Nhanvien::find($id)->nhatky()->get();
        foreach($nhanvien as $nv) {
            $luongthang = $nv->luong_thang;
            $tro_cap_quan_ly = $nv->tro_cap_quan_ly;
            $bao_hiem = $nv->bao_hiem;
            $quy_cong_doan = $nv->quy_cong_doan;
        }

        if($ngay_nghi_khong_luong != 0) {
            $luong_tru_ngay_nghi = (($luongthang + $tro_cap_quan_ly) / $ngay_cong ) * $ngay_nghi_khong_luong;
        }
        $tong_luong = ($luongthang  + $tro_cap_quan_ly) - $luong_tru_ngay_nghi;
        $luong_duoc_nhan = ($tong_luong + $luong_nghi_phep + $hoa_hong_thang_5 + $hoa_hong_thang_6 + $thuong_ky_truoc) - ($bao_hiem + $quy_cong_doan) - $da_ung ;
        $luong_duoc_nhan = number_format($luong_duoc_nhan, 0,'.',',');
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
            'luong_duoc_nhan' => $luong_duoc_nhan
        ]);
        $db = Luongthang::create($data);
        if ($db) {
            return redirect()->back()->with('thanhcong', 'Thêm mới thành công');
        } else {
            return redirect()->back()->with('thanhcong', 'Thêm mới không thành công');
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
        $luongthang = Luongthang::find($id);
        $data = json_decode($luongthang->data_luong);
        return view('pdf-view', ['data' => $data, 'luongthang' => $luongthang]);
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
        $nhanvien = Nhanvien::all();
        $luongthangs = Luongthang::find($id);
        $data_luong = json_decode($luongthangs->data_luong);
        // dd($data_luong);
        return view('pages.luongthang.editLuongthang',['luongthang' => $luongthangs, 'nhanvien' => $nhanvien, 'dataluong' => $data_luong]);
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
        $nhanvien_id = $request->nhanvien_id;
        // dd($nhanvien_id);
        $ngay_cong = $request->tong_ngay_cong;
        $ngay_nghi_co_luong = $request->ngay_nghi_co_luong;
        $ngay_nghi_khong_luong = $request->ngay_nghi_khong_luong;
        $luong_nghi_phep = $request->luong_nghi_phep;
        $hoa_hong_thang_5 = $request->hoa_hong_thang_5;
        $hoa_hong_thang_6 = $request->hoa_hong_thang_6;
        $thuong_ky_truoc = $request->thuong_ky_truoc;
        $da_ung = $request->da_ung;
        $nhanvien = Nhanvien::find($nhanvien_id)->nhatky()->get();
        foreach($nhanvien as $nv) {
            $luongthang = $nv->luong_thang;
            $tro_cap_quan_ly = $nv->tro_cap_quan_ly;
            $bao_hiem = $nv->bao_hiem;
            $quy_cong_doan = $nv->quy_cong_doan;
        }

        if($ngay_nghi_khong_luong != 0) {
            $luong_tru_ngay_nghi = (($luongthang + $tro_cap_quan_ly) / $ngay_cong ) * $ngay_nghi_khong_luong;
        }
        $tong_luong = ($luongthang  + $tro_cap_quan_ly) - $luong_tru_ngay_nghi;
        $luong_duoc_nhan = ($tong_luong + $luong_nghi_phep + $hoa_hong_thang_5 + $hoa_hong_thang_6 + $thuong_ky_truoc) - ($bao_hiem + $quy_cong_doan) - $da_ung ;
        $luong_duoc_nhan = number_format($luong_duoc_nhan, 0,'.',',');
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
            'luong_duoc_nhan' => $luong_duoc_nhan
        ]);
        $db = Luongthang::find($id)->update($data);
        if ($db) {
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
        $delete = Luongthang::find($id)->delete();
        if($delete) {
            return Redirect()->back()->with('thanhcong', 'Xóa thành công');
        }
        else {
            return Redirect()->back()->with('thanhcong', 'Xóa không thành công');
        }
    }
}
