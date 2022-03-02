<?php

namespace App\Http\Controllers;

use App\Http\Requests\NhatkyluongRequest;
use App\Models\Nhanvien;
use App\Models\Nhatkyluong;
use Illuminate\Http\Request;

class NhatkyluongController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $nhatkyluong = Nhatkyluong::all();
        return view('pages.nhatkyluong.listNhatkyluong', ['nhatkyluong' => $nhatkyluong]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $nhanvien = Nhanvien::all();
        return view('pages.nhatkyluong.addNhatkyluong', ['nhanvien' => $nhanvien]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $data = array();
        // $data['luong_thang'] = str_replace(',','',$request->luong_thang);
        // $data['nhanvien_id'] = $request->nhanvien_id;
        // $data['tro_cap_quan_ly'] = str_replace(',','',$request->tro_cap_quan_ly);
        // $data['bao_hiem'] = str_replace(',','',$request->bao_hiem);
        // $data['quy_cong_doan'] = str_replace(',','',$request->quy_cong_doan);
        // $data['ngay_ap_dung'] = $request->ngay_ap_dung;
        // $data['ngay_ket_thuc'] = $request->ngay_ket_thuc;
        // $data['luong_tb_nam_truoc'] = str_replace(',','',$request->luong_tb_nam_truoc);
        $data = $request->all();
        $nhatkyluong = Nhatkyluong::create($data);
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
        $nhatkyluong = Nhatkyluong::find($id);
        $nhanvien = Nhanvien::all();
        return view('pages.nhatkyluong.editNhatkyluong', ['nhatkyluong' => $nhatkyluong, 'nhanvien' => $nhanvien]);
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
        $data = array();
        $data = request()->all();
        $nhatkkyluong = Nhatkyluong::find($id)->update($data);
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
        Nhatkyluong::find($id)->delete();
        return Redirect()->back()->with('thanhcong', 'Xóa thành công');

    }
}
